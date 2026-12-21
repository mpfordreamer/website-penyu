<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;

class SetLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->route('locale');
        if (! in_array($locale, ['en', 'id'], true)) {
            $locale = config('penyu.default_locale', 'en');
        }
        if ($request->is('admin', 'admin/*')) {
            $locale = 'id';
        }
        app()->setLocale($locale);
        URL::defaults(['locale' => $locale]);

        return $next($request);
    }
}
