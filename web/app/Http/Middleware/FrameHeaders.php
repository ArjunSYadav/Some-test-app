<?php

namespace App\Http\Middleware;

use Closure;

class FrameHeaders
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);

        // Allow Shopify admin to embed this app
        $response->headers->set('X-Frame-Options', 'ALLOWALL');

        return $response;
    }
}
