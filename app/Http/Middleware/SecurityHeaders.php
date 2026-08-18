<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Hides the PHP version. header_remove() is the only way — PHP adds
        // X-Powered-By before userland code runs unless expose_php=Off.
        header_remove('X-Powered-By');

        $headers = [
            // Clickjacking: nothing may frame the site, admin panel included.
            'X-Frame-Options' => 'DENY',
            'Content-Security-Policy' => 'frame-ancestors \'none\'',
            // Stops browsers guessing a different content type than we sent —
            // the main defence if a non-image ever lands in storage.
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'X-Permitted-Cross-Domain-Policies' => 'none',
        ];

        if ($request->secure()) {
            $headers['Strict-Transport-Security'] = 'max-age=31536000; includeSubDomains';
        }

        foreach ($headers as $key => $value) {
            $response->headers->set($key, $value, false);
        }

        return $response;
    }
}
