<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ChatAiService
{
    /**
     * Generate AI response. Uses OpenAI API if configured, otherwise rule-based FAQ.
     */
    public function getResponse(string $userMessage, array $conversationHistory = [], string $locale = 'id'): array
    {
        $apiKey = config('services.openai.api_key');

        if ($apiKey && Str::startsWith($apiKey, 'sk-')) {
            return $this->getOpenAiResponse($userMessage, $conversationHistory, $locale);
        }

        return $this->getRuleBasedResponse($userMessage, $locale);
    }

    protected function getOpenAiResponse(string $userMessage, array $history, string $locale): array
    {
        $systemPrompt = $this->getSystemPrompt($locale);
        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach (array_slice($history, -10) as $msg) {
            $messages[] = [
                'role' => $msg['role'] === 'user' ? 'user' : 'assistant',
                'content' => $msg['content'],
            ];
        }
        $messages[] = ['role' => 'user', 'content' => $userMessage];

        $models = array_filter([
            config('services.openai.model', 'gpt-4o-mini'),
            'gpt-4o-mini',
            'gpt-3.5-turbo',
        ]);
        $models = array_unique(array_values($models));

        foreach ($models as $model) {
            try {
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . config('services.openai.api_key'),
                    'Content-Type' => 'application/json',
                ])->timeout(30)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => $model,
                    'messages' => $messages,
                    'max_tokens' => 500,
                    'temperature' => 0.7,
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $content = $data['choices'][0]['message']['content'] ?? '';
                    $tokens = $data['usage']['total_tokens'] ?? null;
                    $usedModel = $data['model'] ?? $model;

                    return [
                        'content' => trim($content),
                        'ai_model' => $usedModel,
                        'tokens_used' => $tokens,
                    ];
                }

                $err = $response->json();
                $code = $err['error']['code'] ?? null;
                $msg = $err['error']['message'] ?? $response->body();
                if ($code === 'model_not_found' || str_contains((string) $msg, 'model')) {
                    continue;
                }
                break;
            } catch (\Exception $e) {
                report($e);
                break;
            }
        }

        return $this->getRuleBasedResponse($userMessage, $locale);
    }

    protected function getSystemPrompt(string $locale): string
    {
        $brand = config('app.brand');
        $email = config('app.email');
        $whatsapp = config('app.whatsapp');
        $address = config('app.address');

        if ($locale === 'en') {
            return "You are a helpful AI assistant for {$brand}, a company specializing in LIMS (Laboratory Information Management System), GxP consultation, Computer System Validation (CSV), CQV, and training for pharmaceutical, biopharmaceutical, and food & beverage industries. Answer concisely and professionally. Contact: Email {$email}, WhatsApp +{$whatsapp}. Address: {$address}. For pricing, suggest contacting via WhatsApp.";
        }

        return "Anda adalah asisten AI yang membantu untuk {$brand}, perusahaan spesialis LIMS (Laboratory Information Management System), konsultasi GxP, Computer System Validation (CSV), CQV, dan pelatihan untuk industri farmasi, biopharmaceutical, serta food & beverages. Jawab dengan singkat dan profesional. Kontak: Email {$email}, WhatsApp +{$whatsapp}. Alamat: {$address}. Untuk harga, sarankan menghubungi via WhatsApp.";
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

        // LIMS
        if (Str::contains($msg, ['lims', 'laboratory information'])) {
            $content = $isEn
                ? "PT. Abifa Teknik Indonesia provides LIMS (Laboratory Information Management System) implementation and support for pharmaceutical, biopharmaceutical, and food & beverage industries. Visit /services/lims for details. For pricing, please contact us via WhatsApp: " . config('app.whatsapp') . "."
                : "PT. Abifa Teknik Indonesia menyediakan implementasi dan dukungan LIMS (Laboratory Information Management System) untuk industri farmasi, biopharmaceutical, dan food & beverages. Kunjungi /services/lims untuk detail. Untuk harga, hubungi kami via WhatsApp: " . config('app.whatsapp') . ".";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // GxP
        if (Str::contains($msg, ['gxp', 'good practice'])) {
            $content = $isEn
                ? "We offer GxP consultation services for regulated industries. Visit /services/gxp-consultation for more information."
                : "Kami menyediakan layanan konsultasi GxP untuk industri teratur. Kunjungi /services/gxp-consultation untuk informasi lebih lanjut.";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // CSV
        if (Str::contains($msg, ['csv', 'computer system validation', 'validasi'])) {
            $content = $isEn
                ? "Computer System Validation (CSV) is one of our core services. Visit /services/csv for details."
                : "Computer System Validation (CSV) adalah salah satu layanan inti kami. Kunjungi /services/csv untuk detail.";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // Training
        if (Str::contains($msg, ['training', 'pelatihan', 'kursus'])) {
            $content = $isEn
                ? "We provide training programs for LIMS, GxP, and compliance. Visit /services/training for more."
                : "Kami menyediakan program pelatihan untuk LIMS, GxP, dan compliance. Kunjungi /services/training untuk info lebih lanjut.";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // Contact / Harga / Price
        if (Str::contains($msg, ['kontak', 'contact', 'hubungi', 'harga', 'price', 'whatsapp', 'email', 'alamat'])) {
            $wa = config('app.whatsapp');
            $content = $isEn
                ? "Contact us: Email " . config('app.email') . ", WhatsApp +{$wa}. Address: " . config('app.address') . ". For pricing, please WhatsApp us."
                : "Hubungi kami: Email " . config('app.email') . ", WhatsApp +{$wa}. Alamat: " . config('app.address') . ". Untuk harga, silakan hubungi via WhatsApp.";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // Layanan / Services
        if (Str::contains($msg, ['layanan', 'services', 'produk', 'product'])) {
            $content = $isEn
                ? "Our services: LIMS implementation, GxP consultation, CSV, CQV & Audit, Training. Visit /services for the full list."
                : "Layanan kami: Implementasi LIMS, Konsultasi GxP, CSV, CQV & Audit, Pelatihan. Kunjungi /services untuk daftar lengkap.";
            return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
        }

        // Default
        $content = $isEn
            ? "I'm the AI assistant for PT. Abifa Teknik Indonesia. Ask me about our LIMS, GxP, CSV, training, or contact info. For specific questions, visit /contact or WhatsApp us at +" . config('app.whatsapp') . "."
            : "Saya asisten AI PT. Abifa Teknik Indonesia. Tanyakan tentang LIMS, GxP, CSV, pelatihan, atau info kontak kami. Untuk pertanyaan spesifik, kunjungi /contact atau hubungi WhatsApp +" . config('app.whatsapp') . ".";

        return ['content' => $content, 'ai_model' => 'rule-based', 'tokens_used' => null];
    }
}
