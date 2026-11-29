<?php

return [
    'api_url' => env('VK_API_URL', 'https://api.vk.com/method/'),
    'api_version' => env('VK_API_VERSION', '5.199'),
    // Пауза между запросами к API, чтобы не упереться в лимит ВК
    'request_delay_ms' => (int) env('VK_REQUEST_DELAY_MS', 350),
];
