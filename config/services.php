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

    'n8n' => [
        'lead' => [
            'webhook_url' => env('N8N_WEBHOOK_URL'),
            'secret' => env('N8N_WEBHOOK_SECRET'),
            'username' => env('N8N_WEBHOOK_USERNAME'),
            'password' => env('N8N_WEBHOOK_PASSWORD'),
            'timeout' => (int) env('N8N_WEBHOOK_TIMEOUT', 10),
            'rate_limit_per_minute' => (int) env('N8N_LEAD_RATE_LIMIT_PER_MINUTE', 5),
            'rate_limit_per_hour' => (int) env('N8N_LEAD_RATE_LIMIT_PER_HOUR', 30),
        ],
        'chat' => [
            'enabled' => (bool) env('N8N_CHAT_ENABLED', true),
            'webhook_url' => env('N8N_CHAT_WEBHOOK_URL'),
            'username' => env('N8N_CHAT_USERNAME'),
            'password' => env('N8N_CHAT_PASSWORD'),
            'connect_timeout' => (int) env('N8N_CHAT_CONNECT_TIMEOUT', 5),
            'timeout' => (int) env('N8N_CHAT_TIMEOUT', 20),
            'message_max_length' => (int) env('N8N_CHAT_MESSAGE_MAX_LENGTH', 2000),
            'response_max_length' => (int) env('N8N_CHAT_RESPONSE_MAX_LENGTH', 10000),
            'rate_limit_per_minute' => (int) env('N8N_CHAT_RATE_LIMIT_PER_MINUTE', 10),
            'rate_limit_per_hour' => (int) env('N8N_CHAT_RATE_LIMIT_PER_HOUR', 30),
            'session_limit_per_hour' => (int) env('N8N_CHAT_SESSION_LIMIT_PER_HOUR', 20),
            'global_limit_per_day' => (int) env('N8N_CHAT_GLOBAL_LIMIT_PER_DAY', 250),
        ],
    ],

];
