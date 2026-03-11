<?php

return [
    'ws_url' => env('MINARA_CHATBOT_WS_URL', env('CHATBOT_WS_URL', 'wss://aranus-api-chatbot.hf.space/ws/chat')),

    'save_url' => env('MINARA_CHATBOT_SAVE_URL', '/chat-log'),
    'suggested_url' => env('MINARA_CHATBOT_SUGGESTED_URL', '/widget/suggested'),

    'source' => env('MINARA_CHATBOT_SOURCE', 'internship'),

    'bot_name' => env('MINARA_CHATBOT_BOT_NAME', 'Minara Assistant'),
    'panel_title' => env('MINARA_CHATBOT_PANEL_TITLE', 'Minara Assistant'),
    'greeting' => env('MINARA_CHATBOT_GREETING', 'Haloo! <br>Saya Minara dari <b>Aranus Technology</b>, siap membantu anda.'),

    'logo_url' => env('MINARA_CHATBOT_LOGO_URL', '/vendor/minara-chatbot/icon-aranus.png'),

    'default_suggested' => [
        'Apa itu Aranus Technology dan layanan apa saja yang disediakan?',
        'Bagaimana sistem magang di Internship Corner Aranus?',
        'Apa saja syarat dan cara mendaftar magang?',
        'Dimana alamat kantor Aranus dan bagaimana cara menghubungi admin?',
    ],

    'routes' => [
        'enabled' => env('MINARA_CHATBOT_ROUTES_ENABLED', true),
        'prefix' => env('MINARA_CHATBOT_ROUTES_PREFIX', ''),
        'middleware' => ['web'],
        'save_path' => env('MINARA_CHATBOT_SAVE_PATH', 'chat-log'),
        'suggested_path' => env('MINARA_CHATBOT_SUGGESTED_PATH', 'widget/suggested'),
    ],
];
