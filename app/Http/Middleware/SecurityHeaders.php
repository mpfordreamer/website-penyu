<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        abort_if((int) $request->server('CONTENT_LENGTH', 0) > 32768, 413);
        return self::decorate($next($request), $request);
    }

    public static function decorate($response, Request $request)
    {
        $mapFrames = $request->routeIs('home') ? "frame-src 'self' https://www.google.com; " : '';
        $response->headers->set('Content-Security-Policy', "default-src 'self'; {$mapFrames}script-src 'self'; style-src 'self'; img-src 'self' data: https://www.bulihbalinusapenida.org; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; base-uri 'self'");
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        if ($response->getStatusCode() >= 400 || $request->is('*/plan-a-visit', '*/inquiries*') || ! app()->isProduction()) {
            $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
