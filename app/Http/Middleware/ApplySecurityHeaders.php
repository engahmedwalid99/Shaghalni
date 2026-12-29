<?php

namespace App\Http\Middleware;

use App\Services\SecurityHeadersService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class ApplySecurityHeaders
{
    public function __construct(
        private readonly SecurityHeadersService $headers,
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(Str::random(18));
        $request->attributes->set('csp_nonce', $nonce);
        View::share('cspNonce', $nonce);

        $response = $next($request);

        $this->headers->apply($request, $response, $nonce);

        return $response;
    }
}
