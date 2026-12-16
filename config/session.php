<?php

return [
    'driver' => env('SESSION_DRIVER', 'file'),
    'lifetime' => (int) env('SESSION_LIFETIME', 60),
    'expire_on_close' => false,
    'encrypt' => (bool) env('SESSION_ENCRYPT', true),
    'files' => storage_path('framework/sessions'),
    'connection' => env('SESSION_CONNECTION'),
    'table' => 'sessions', 'store' => null,
    'lottery' => [2, 100], 'cookie' => 'penyu_session', 'path' => '/',
    'domain' => null, 'secure' => (bool) env('SESSION_SECURE_COOKIE', true),
    'http_only' => true, 'same_site' => 'lax', 'partitioned' => false,
];
