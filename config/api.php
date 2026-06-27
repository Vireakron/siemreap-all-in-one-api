<?php

return [
    'version' => env('API_VERSION', 'v1'),
    'support_email' => env('API_SUPPORT_EMAIL', 'hello@siemreap.local'),
    'pagination' => [
        'default' => 15,
        'max' => 100,
    ],
];
