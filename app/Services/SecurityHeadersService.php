<?php

namespace App\Services;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeadersService
{
    public function apply(Request $request, Response $response, string $nonce): void
    {
        $isProduction = app()->environment('production');
        $reverbHost = (string) config('reverb.apps.apps.0.options.host', env('REVERB_HOST', ''));
        $wsSources = '';

        if ($reverbHost !== '') {
            $wsSources = " ws://{$reverbHost}:* wss://{$reverbHost}:* ws://{$reverbHost} wss://{$reverbHost}";
        }

        $connectSrc = "'self' https: wss:{$wsSources}";

        if (! $isProduction) {
            $connectSrc .= ' http://localhost:* http://127.0.0.1:* ws://localhost:* ws://127.0.0.1:*';
        }

        $csp = implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'nonce-{$nonce}' 'unsafe-eval'".(! $isProduction ? ' http://localhost:* http://127.0.0.1:*' : ''),
            "style-src 'self' 'unsafe-inline'".(! $isProduction ? ' http://localhost:* http://127.0.0.1:*' : ''),
            "img-src 'self' data: blob: https:",
            "font-src 'self' data:",
            "connect-src {$connectSrc}",
            "frame-ancestors 'none'",
            "base-uri 'self'",
            "form-action 'self' https:",
            "object-src 'none'",
        ]);

        $response->headers->set('Content-Security-Policy', $csp);
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=(), payment=(self)');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');

        if ($isProduction || $request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }
    }
}
