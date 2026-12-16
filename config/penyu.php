<?php

$whatsappNumber = env('PENYU_WHATSAPP_NUMBER', '');

$policy = static function (string $name, string $locale): string {
    $path = resource_path('content/'.$name.'.'.$locale.'.txt');
    return is_file($path) ? trim((string) file_get_contents($path)) : '';
};

return [
    'default_locale' => in_array(env('APP_LOCALE', 'en'), ['en', 'id'], true) ? env('APP_LOCALE', 'en') : 'en',
    'inquiries_enabled' => (bool) env('PENYU_INQUIRIES_ENABLED', false),
    'notifications_enabled' => (bool) env('PENYU_NOTIFICATIONS_ENABLED', false),
    'operator_email' => env('PENYU_OPERATOR_EMAIL', ''),
    'contact_email' => env('PENYU_CONTACT_EMAIL', ''),
    'contact_phone' => env('PENYU_CONTACT_PHONE', ''),
    'whatsapp_url' => is_string($whatsappNumber) && preg_match('/\A[1-9][0-9]{7,14}\z/', $whatsappNumber)
        ? 'https://wa.me/'.$whatsappNumber : null,
    'contact_address' => env('PENYU_CONTACT_ADDRESS', ''),
    'privacy_text' => ['en' => $policy('privacy', 'en'), 'id' => $policy('privacy', 'id')],
    'terms_text' => ['en' => $policy('terms', 'en'), 'id' => $policy('terms', 'id')],
    'privacy_approved' => (bool) env('PENYU_PRIVACY_APPROVED', false),
    'privacy_version' => env('PENYU_PRIVACY_VERSION', ''),
    'terms_approved' => (bool) env('PENYU_TERMS_APPROVED', false),
    'retention_days' => (int) env('PENYU_RETENTION_DAYS', 0),
    'retention_enforcement_enabled' => (bool) env('PENYU_RETENTION_ENFORCEMENT_ENABLED', false),
    'notification_attempts' => max(1, (int) env('PENYU_NOTIFICATION_ATTEMPTS', 5)),
    'notification_lease_seconds' => 300,
    'submission_ttl_seconds' => 3600,
    'hero_image' => env('PENYU_HERO_IMAGE', ''),
    'banner_image' => env('PENYU_BANNER_IMAGE', ''),
    'hero_alt' => ['en' => env('PENYU_HERO_ALT_EN', ''), 'id' => env('PENYU_HERO_ALT_ID', '')],
];
