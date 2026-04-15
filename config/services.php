<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID'),
        'client_secret' => env('GOOGLE_CLIENT_SECRET'),
        'redirect' => env('GOOGLE_REDIRECT_URI', rtrim((string) env('APP_URL', ''), '/') . '/auth/google/redirect'),
    ],

    /*
    |--------------------------------------------------------------------------
    | AICC API (optional - for live chat AI assistant)
    |--------------------------------------------------------------------------
    | Ref: https://docs.ai.cc/api-reference/endpoint/chat/openai
    | Supports: /v1/chat/completions (Chat) atau /v1/responses (Responses API)
    | Buat API key: https://api.ai.cc/console/token
    */
    'aicc' => [
        'api_key' => env('AICC_API_KEY'),
        'api_url' => env('AICC_API_URL', 'https://api.ai.cc/v1/chat/completions'),
        'api_mode' => env('AICC_API_MODE', 'chat'), // 'chat' | 'responses'
        'model' => env('AICC_MODEL', 'gpt-4o'),
        'max_tokens' => (int) env('AICC_MAX_TOKENS', 500),
        'temperature' => (float) env('AICC_TEMPERATURE', 0.7),
    ],

];
