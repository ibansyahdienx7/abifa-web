<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class ChatAiService
{
    protected function getWhatsAppFallback(string $locale): string
    {
        $wa = config('app.whatsapp');
        $waClean = preg_replace('/[^0-9]/', '', $wa);

        if ($locale === 'en') {
            return " Untuk info lebih lanjut, hubungi WhatsApp +{$wa} atau https://wa.me/{$waClean}.";
        }

        return " Untuk info lebih lanjut, hubungi WhatsApp +{$wa} atau https://wa.me/{$waClean}.";
    }

    /**
     * Generate AI response. Uses AICC API (OpenAI-compatible) if configured, otherwise rule-based FAQ.
     */
    public function getResponse(string $userMessage, array $conversationHistory = [], string $locale = 'id'): array
    {
        $apiKey = config('services.aicc.api_key');

        if (!empty($apiKey) && Str::startsWith($apiKey, 'sk-')) {
            return $this->getAiccResponse($userMessage, $conversationHistory, $locale);
        }

        Log::info('ChatAiService: No valid AICC API key, using rule-based', [
            'has_key' => !empty($apiKey),
        ]);

        return $this->getRuleBasedResponse($userMessage, $locale);
    }

    /**
     * AICC API: https://docs.ai.cc/api-reference/endpoint/chat/openai
     * Supports Chat Completions (/v1/chat/completions) and Responses API (/v1/responses)
     */
    protected function getAiccResponse(string $userMessage, array $history, string $locale): array
    {
        $systemPrompt = $this->getSystemPrompt($locale);
        $apiUrl = config('services.aicc.api_url', 'https://api.ai.cc/v1/chat/completions');
        $apiMode = config('services.aicc.api_mode', 'chat');
        $model = config('services.aicc.model', 'gpt-4o');
        $maxTokens = config('services.aicc.max_tokens', 500);
        $temperature = config('services.aicc.temperature', 0.7);

        $models = array_unique([$model, 'gpt-4o', 'gpt-4o-mini']);

        foreach ($models as $m) {
            try {
                $payload = $this->buildAiccPayload($apiMode, $systemPrompt, $history, $userMessage, $m, $maxTokens, $temperature);
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.aicc.api_key'),
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post($apiUrl, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $content = trim($this->extractAiccContent($data, $apiMode));
                    if ($content !== '') {
                        $usage = $data['usage'] ?? [];
                        $tokens = $usage['total_tokens'] ?? null;
                        if ($tokens === null && isset($usage['prompt_tokens'], $usage['completion_tokens'])) {
                            $tokens = $usage['prompt_tokens'] + $usage['completion_tokens'];
                        }
                        return [
                            'content' => $content,
                            'ai_model' => $data['model'] ?? $m,
                            'tokens_used' => $tokens,
                        ];
                    }
                    Log::warning('ChatAiService: AICC returned empty content', ['model' => $m]);
                } else {
                    $err = $response->json() ?? [];
                    Log::warning('ChatAiService: AICC API failed', [
                        'status' => $response->status(),
                        'model' => $m,
                        'body' => substr($response->body(), 0, 300),
                    ]);
                    $code = $err['error']['code'] ?? null;
                    if ($code === 'model_not_found' || str_contains((string) ($err['error']['message'] ?? ''), 'model')) {
                        continue;
                    }
                    break;
                }
            } catch (\Exception $e) {
                Log::warning('ChatAiService: AICC request exception', ['model' => $m, 'error' => $e->getMessage()]);
                report($e);
                break;
            }
        }

        return $this->getRuleBasedResponse($userMessage, $locale);
    }

    /**
     * Build request payload for AICC.
     * Chat: messages, max_tokens. Responses: input, instructions, max_output_tokens.
     */
    protected function buildAiccPayload(string $mode, string $systemPrompt, array $history, string $userMessage, string $model, int $maxTokens, float $temperature): array
    {
        if ($mode === 'responses') {
            $input = [];
            foreach (array_slice($history, -10) as $msg) {
                $role = $msg['role'] === 'user' ? 'user' : 'assistant';
                $input[] = ['role' => $role, 'content' => $msg['content'], 'type' => 'message'];
            }
            $input[] = ['role' => 'user', 'content' => $userMessage, 'type' => 'message'];
            return [
                'model' => $model,
                'instructions' => $systemPrompt,
                'input' => $input,
                'max_output_tokens' => $maxTokens,
                'temperature' => $temperature,
            ];
        }

        $messages = [['role' => 'system', 'content' => $systemPrompt]];
        foreach (array_slice($history, -10) as $msg) {
            $messages[] = [
                'role' => $msg['role'] === 'user' ? 'user' : 'assistant',
                'content' => $msg['content'],
            ];
        }
        $messages[] = ['role' => 'user', 'content' => $userMessage];
        return [
            'model' => $model,
            'messages' => $messages,
            'max_tokens' => $maxTokens,
            'temperature' => $temperature,
        ];
    }

    /**
     * Extract text from AICC response.
     * Chat: choices[0].message.content
     * Responses: output[].content[].text atau output[type=message].content[type=output_text].text
     */
    protected function extractAiccContent(array $data, string $mode): string
    {
        if ($mode === 'responses') {
            $output = $data['output'] ?? [];
            foreach ($output as $item) {
                if (($item['type'] ?? '') !== 'message') {
                    continue;
                }
                foreach ($item['content'] ?? [] as $part) {
                    if (($part['type'] ?? '') === 'output_text' && isset($part['text'])) {
                        return (string) trim($part['text']);
                    }
                    if (isset($part['text'])) {
                        return (string) trim($part['text']);
                    }
                }
            }
            return '';
        }
        $content = $data['choices'][0]['message']['content'] ?? null;
        return $content !== null ? (string) trim($content) : '';
    }

    protected function getSystemPrompt(string $locale): string
    {
        $brand = config('app.brand');
        $email = config('app.email');
        $whatsapp = config('app.whatsapp');
        $address = config('app.address');

        $waUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $whatsapp);
        $base = rtrim(config('app.url'), '/');

        if ($locale === 'en') {
            return "You are a helpful AI assistant for {$brand}, a company specializing in LIMS (Laboratory Information Management System), GxP consultation, Computer System Validation (CSV), CQV, and training for pharmaceutical, biopharmaceutical, and food & beverage industries. Answer concisely and professionally. Contact: Email {$email}, WhatsApp +{$whatsapp}. Address: {$address}. LINKS: Your answers can include clickable links. When referring to pages, use full URLs or paths: {$base}/services, {$base}/contact, {$base}/pricing, {$base}/services/lims, {$base}/services/gxp-consultation, {$base}/services/csv, {$base}/services/training. For WhatsApp use: {$waUrl}. IMPORTANT: If the question is not fully answered or user needs detailed info (pricing, quotes, negotiation), END your response with: 'For more info, contact WhatsApp +{$whatsapp} or {$waUrl}'.";
        }

        return "Anda adalah asisten AI yang membantu untuk {$brand}, perusahaan spesialis LIMS (Laboratory Information Management System), konsultasi GxP, Computer System Validation (CSV), CQV, dan pelatihan untuk industri farmasi, biopharmaceutical, serta food & beverages. Jawab dengan singkat dan profesional. Kontak: Email {$email}, WhatsApp +{$whatsapp}. Alamat: {$address}. LINK: Jawaban Anda dapat berisi link yang bisa diklik. Saat merujuk halaman, gunakan URL lengkap atau path: {$base}/services, {$base}/contact, {$base}/pricing, {$base}/services/lims, {$base}/services/gxp-consultation, {$base}/services/csv, {$base}/services/training. Untuk WhatsApp gunakan: {$waUrl}. PENTING: Jika pertanyaan belum terjawab lengkap atau user butuh info detail (harga, penawaran, negosiasi), AKHIRI jawaban dengan: 'Untuk info lebih lanjut, hubungi WhatsApp +{$whatsapp} atau {$waUrl}'.";
    }

    protected function getRuleBasedResponse(string $message, string $locale): array
    {
        $msg = mb_strtolower(trim($message));
        $isEn = $locale === 'en';

        // Greetings
        if (preg_match('/^(halo|hai|hi|hello|selamat|good)\s*(morning|siang|sore|malam)?/u', $msg)) {
            $content = $isEn
                ? "Hello! I'm the AI assistant for PT. Abifa Teknik Indonesia. How can I help you today? You can ask about our LIMS, GxP, CSV, training, or contact information."
                : "Halo! Saya asisten AI PT. Abifa Teknik Indonesia. Ada yang bisa saya bantu? Anda bisa bertanya tentang LIMS, GxP, CSV, pelatihan, atau informasi kontak kami.";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        $wa = config('app.whatsapp');
        $waUrl = 'https://wa.me/' . preg_replace('/[^0-9]/', '', $wa);

        // LIMS
        if (Str::contains($msg, ['lims', 'laboratory information'])) {
            $content = $isEn
                ? "PT. Abifa Teknik Indonesia provides LIMS (Laboratory Information Management System) implementation and support for pharmaceutical, biopharmaceutical, and food & beverage industries. Visit /services/lims for details. For pricing, contact us via WhatsApp {$waUrl}."
                : "PT. Abifa Teknik Indonesia menyediakan implementasi dan dukungan LIMS (Laboratory Information Management System) untuk industri farmasi, biopharmaceutical, dan food & beverages. Kunjungi /services/lims untuk detail. Untuk harga, hubungi kami via WhatsApp {$waUrl}.";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // GxP
        if (Str::contains($msg, ['gxp', 'good practice'])) {
            $content = $isEn
                ? "We offer GxP consultation services for regulated industries. Visit /services/gxp-consultation for more information." . $this->getWhatsAppFallback($locale)
                : "Kami menyediakan layanan konsultasi GxP untuk industri teratur. Kunjungi /services/gxp-consultation untuk informasi lebih lanjut." . $this->getWhatsAppFallback($locale);
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // CSV
        if (Str::contains($msg, ['csv', 'computer system validation', 'validasi'])) {
            $content = $isEn
                ? "Computer System Validation (CSV) is one of our core services. Visit /services/csv for details." . $this->getWhatsAppFallback($locale)
                : "Computer System Validation (CSV) adalah salah satu layanan inti kami. Kunjungi /services/csv untuk detail." . $this->getWhatsAppFallback($locale);
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // Training
        if (Str::contains($msg, ['training', 'pelatihan', 'kursus'])) {
            $content = $isEn
                ? "We provide training programs for LIMS, GxP, and compliance. Visit /services/training for more." . $this->getWhatsAppFallback($locale)
                : "Kami menyediakan program pelatihan untuk LIMS, GxP, dan compliance. Kunjungi /services/training untuk info lebih lanjut." . $this->getWhatsAppFallback($locale);
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // Contact / Harga / Price
        if (Str::contains($msg, ['kontak', 'contact', 'hubungi', 'harga', 'price', 'whatsapp', 'email', 'alamat'])) {
            $content = $isEn
                ? "Contact us: Email " . config('app.email') . ", WhatsApp +{$wa} ({$waUrl}). Address: " . config('app.address') . ". Visit /contact for the form. For pricing, contact us via WhatsApp."
                : "Hubungi kami: Email " . config('app.email') . ", WhatsApp +{$wa} ({$waUrl}). Alamat: " . config('app.address') . ". Kunjungi /contact untuk form. Untuk harga, hubungi via WhatsApp.";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // Layanan / Services
        if (Str::contains($msg, ['layanan', 'services', 'produk', 'product'])) {
            $content = $isEn
                ? "Our services: LIMS implementation, GxP consultation, CSV, CQV & Audit, Training. Visit /services for the full list." . $this->getWhatsAppFallback($locale)
                : "Layanan kami: Implementasi LIMS, Konsultasi GxP, CSV, CQV & Audit, Pelatihan. Kunjungi /services untuk daftar lengkap." . $this->getWhatsAppFallback($locale);
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // Default
        $content = $isEn
            ? "I'm the AI assistant for PT. Abifa Teknik Indonesia. Ask me about our LIMS, GxP, CSV, training, or contact info. Visit /contact or WhatsApp {$waUrl} for more."
            : "Saya asisten AI PT. Abifa Teknik Indonesia. Tanyakan tentang LIMS, GxP, CSV, pelatihan, atau info kontak kami. Kunjungi /contact atau hubungi WhatsApp {$waUrl} untuk info lebih lanjut.";

        return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
    }
}
