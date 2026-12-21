<?php

namespace App\Support;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;

class Analytics
{
    public const PLACEMENTS = ['header_desktop', 'header_mobile', 'hero', 'closing', 'article', 'floating_chat', 'contact'];

    public static function context(): ?string
    {
        if (! config('analytics.enabled') || Auth::guard('admin')->check() || ! request()->routeIs('home', 'about', 'articles.index', 'articles.show', 'donation', 'gallery', 'contact', 'guide', 'experiences.*')) {
            return null;
        }

        return Crypt::encryptString(json_encode(['path' => '/'.request()->path(), 'locale' => app()->getLocale(), 'expires' => now()->addDay()->timestamp], JSON_THROW_ON_ERROR));
    }
}
