<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Header keamanan untuk semua respons (docs/AGENTS.md bagian 11).
     *
     * Panel admin memakai Livewire/Alpine sehingga CSP-nya sengaja hanya
     * membatasi frame. Halaman publik memakai nonce per request untuk script
     * inline kecil (penanda JS dan fokus error form).
     */
    public function handle(Request $request, Closure $next): Response
    {
        $nonce = base64_encode(random_bytes(16));
        $request->attributes->set('csp_nonce', $nonce);

        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->remove('X-Powered-By');

        if (! headers_sent()) {
            header_remove('X-Powered-By');
        }

        $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy($request, $nonce));

        if ($request->isSecure()) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains',
            );
        }

        return $response;
    }

    private function contentSecurityPolicy(Request $request, string $nonce): string
    {
        if ($request->is('admin') || $request->is('admin/*')) {
            return "frame-ancestors 'self'";
        }

        $directives = [
            "default-src 'self'",
            "base-uri 'self'",
            "object-src 'none'",
            "frame-ancestors 'self'",
            "form-action 'self'",
            "img-src 'self' data:",
            "font-src 'self'",
            "style-src 'self' 'unsafe-inline'",
            "script-src 'self' 'nonce-".$nonce."'",
            "connect-src 'self'",
            "manifest-src 'self'",
        ];

        // Vite dev server memakai port dan websocket sendiri saat `npm run dev`.
        if (app()->environment('local')) {
            $directives = array_map(
                fn (string $directive): string => str_starts_with($directive, 'script-src')
                    ? $directive.' http://localhost:5174 http://127.0.0.1:5174'
                    : (str_starts_with($directive, 'connect-src')
                        ? $directive.' ws://localhost:5174 ws://127.0.0.1:5174'
                        : $directive),
                $directives,
            );
        }

        if ($request->isSecure()) {
            $directives[] = 'upgrade-insecure-requests';
        }

        return implode('; ', $directives);
    }
}
