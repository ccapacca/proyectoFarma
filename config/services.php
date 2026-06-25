<?php

return [
    'postmark' => [
        'key' => env('POSTMARK_API_KEY'),
    ],

    'resend' => [
        'key' => env('RESEND_API_KEY'),
    ],

    'ses' => [
        'key'    => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    'groq' => [
        'api_key'     => env('GROQ_API_KEY'),
        'model'       => env('GROQ_MODEL', 'llama3-8b-8192'),
        'endpoint'    => env('GROQ_ENDPOINT', 'https://api.groq.com/openai/v1/chat/completions'),
        'max_tokens'  => env('GROQ_MAX_TOKENS', 1000),
        'temperature' => env('GROQ_TEMPERATURE', 0.7),
    ],

    'mercadopago' => [
        'access_token' => env('MERCADOPAGO_ACCESS_TOKEN'),
        'public_key'   => env('MERCADOPAGO_PUBLIC_KEY'),
    ],

    'twilio' => [
        'account_sid' => env('TWILIO_SID'),
        'auth_token'  => env('TWILIO_TOKEN'),
        'from'        => env('TWILIO_FROM'),
    ],

    'cloudinary' => [
        'url' => env('CLOUDINARY_URL'),
    ],

    'pipeline' => [
        'url' => env('PIPELINE_URL', 'http://localhost:5000'),
        'key' => env('PIPELINE_API_KEY'),
    ],
];
