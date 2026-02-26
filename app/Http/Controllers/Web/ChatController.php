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
            'visitor_name' => ['nullable', 'string', 'max:255'],
            'visitor_email' => ['nullable', 'email', 'max:255'],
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

        if ($validator->validated()['visitor_name'] ?? null) {
            $conversation->update(['visitor_name' => trim($validator->validated()['visitor_name'])]);
        }
        if ($validator->validated()['visitor_email'] ?? null) {
            $conversation->update(['visitor_email' => trim($validator->validated()['visitor_email'])]);
        }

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

        // Generate AI response
        $aiResult = $this->chatAi->getResponse(
            $message,
            $history,
            $conversation->locale ?? app()->getLocale()
        );

        // Save assistant message
        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'role' => 'assistant',
            'content' => $aiResult['content'],
            'ai_model' => $aiResult['ai_model'] ?? null,
            'tokens_used' => $aiResult['tokens_used'] ?? null,
        ]);

        $conversation->increment('message_count');
        $conversation->update(['last_message_at' => now()]);

        return response()->json([
            'success' => true,
            'response' => $aiResult['content'],
            'session_id' => $conversation->session_id,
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
