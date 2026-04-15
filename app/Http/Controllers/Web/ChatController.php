<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Services\ChatAiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ChatController extends Controller
{
    public function __construct(
        protected ChatAiService $chatAi
    ) {}

    /**
     * Send a message and get AI response. Stores in database.
     */
    public function send(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:64'],
            'locale' => ['nullable', 'string', 'in:id,en'],
            'visitor_name' => ['nullable', 'string', 'max:255'],
            'visitor_email' => [
                'nullable',
                'string',
                'max:255',
                function ($attr, $value, $fail) {
                    if ($value !== null && $value !== '' && $value !== '-' && !filter_var($value, FILTER_VALIDATE_EMAIL)) {
                        $fail(__('validation.email'));
                    }
                },
            ],
        ], [
            'message.required' => __('validation.required', ['attribute' => 'Pesan']),
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $message = trim($validator->validated()['message']);
        $sessionId = $validator->validated()['session_id'] ?? $this->generateSessionId($request);

        $conversation = ChatConversation::firstOrCreate(
            ['session_id' => $sessionId],
            [
                'visitor_ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'locale' => app()->getLocale(),
            ]
        );

        $visitorName = trim($validator->validated()['visitor_name'] ?? '') ?: '-';
        $visitorEmail = trim($validator->validated()['visitor_email'] ?? '') ?: '-';
        $update = ['visitor_name' => $visitorName, 'visitor_email' => $visitorEmail];
        if ($locale = $validator->validated()['locale'] ?? null) {
            $update['locale'] = $locale;
        }
        $conversation->update($update);

        // Save user message
        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'user',
            'content' => $message,
        ]);

        // Get history for context (last 10 messages)
        $history = $conversation->messages()
            ->orderBy('created_at')
            ->get()
            ->map(fn ($m) => ['role' => $m->role, 'content' => $m->content])
            ->toArray();

        // Generate AI response via ChatAiService (OpenAI or rule-based - always from AI)
        $locale = $validator->validated()['locale'] ?? $conversation->locale ?? app()->getLocale();
        $aiResult = $this->chatAi->getResponse($message, $history, $locale);

        $aiContent = $aiResult['content'] ?? '';
        if ($aiContent === '') {
            $aiContent = $locale === 'en'
                ? 'I apologize, I could not generate a response. Please try again or contact us via WhatsApp for more information.'
                : 'Maaf, saya tidak bisa menghasilkan respons. Silakan coba lagi atau hubungi kami via WhatsApp untuk info lebih lanjut.';
        }

        $aiModel = $aiResult['ai_model'] ?? config('services.aicc.model', 'gpt-4o');

        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $aiContent,
            'ai_model' => $aiModel,
            'tokens_used' => $aiResult['tokens_used'] ?? null,
        ]);

        $conversation->increment('message_count');
        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'success' => true,
            'response' => $aiContent,
            'session_id' => $conversation->session_id,
            'ai_model' => $aiModel,
        ]);
    }

    /**
     * Clear conversation and messages from database by session_id.
     */
    public function clear(Request $request): JsonResponse
    {
        $sessionId = $request->input('session_id');
        if (!$sessionId) {
            return response()->json(['success' => true]);
        }

        ChatConversation::where('session_id', $sessionId)->delete();

        return response()->json(['success' => true]);
    }

    /**
     * Get conversation history (for widget to restore on reopen).
     */
    public function history(Request $request): JsonResponse
    {
        $sessionId = $request->query('session_id');
        if (!$sessionId) {
            return response()->json(['messages' => []]);
        }

        $conversation = ChatConversation::where('session_id', $sessionId)->first();
        if (!$conversation) {
            return response()->json(['messages' => []]);
        }

        $messages = $conversation->messages()
            ->orderBy('created_at')
            ->get()
            ->map(fn ($m) => [
                'role' => $m->role,
                'content' => $m->content,
                'created_at' => $m->created_at->toIso8601String(),
            ])
            ->values();

        return response()->json(['messages' => $messages]);
    }

    protected function generateSessionId(Request $request): string
    {
        return 'chat_' . bin2hex(random_bytes(16));
    }
}
