<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next)
    {
        $limit = $request->is('admin/articles', 'admin/articles/*') && in_array($request->method(), ['POST', 'PUT'], true) ? 6291456 : 32768;
        abort_if((int) $request->server('CONTENT_LENGTH', 0) > $limit, 413);

        return self::decorate($next($request), $request);
    }

    public static function decorate($response, Request $request)
    {
        $mapFrames = $request->routeIs('home') ? "frame-src 'self' https://www.google.com; " : '';
        $jsonLd = $request->attributes->get('article_json_ld');
        $jsonHash = is_string($jsonLd) ? " 'sha256-".base64_encode(hash('sha256', $jsonLd, true))."'" : '';
        $response->headers->set('Content-Security-Policy', "default-src 'self'; {$mapFrames}script-src 'self'{$jsonHash}; style-src 'self'; img-src 'self' data: https://www.bulihbalinusapenida.org; connect-src 'self'; form-action 'self'; frame-ancestors 'none'; object-src 'none'; base-uri 'self'");
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        if ($response->getStatusCode() >= 400 || $request->is('admin', 'admin/*', 'analytics/events', '*/plan-a-visit', '*/inquiries*') || ! app()->isProduction()) {
            $response->headers->set('Cache-Control', 'private, no-store, max-age=0');
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }

        return $response;
    }
}
