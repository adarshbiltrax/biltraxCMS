<?php

return [
    'paths' => [
        'team-members',
        'team-members/*',
        'demoperpose-mail',
        'newCareers-form'
    ],

    'allowed_methods' => ['*'],

    'allowed_origins' => [
        'http://localhost:5173',
        'http://127.0.0.1:5173',
        'http://localhost:5174',
        'http://127.0.0.1:5174',
        // 'http://localhost:5175',
        // 'http://vercal app deployed url',
        'https://biltraxwebsite.vercel.app',
    ],

    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => false,
];
