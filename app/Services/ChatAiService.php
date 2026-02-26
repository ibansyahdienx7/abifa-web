<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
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
