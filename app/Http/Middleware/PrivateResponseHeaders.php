<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PrivateResponseHeaders
{
    /** Hanya sumber yang memang dipakai aplikasi. 'unsafe-eval' masih dibutuhkan Alpine.js. */
    private function contentSecurityPolicy(): string
    {
        $base = "frame-ancestors 'self'; base-uri 'self'; object-src 'none'; form-action 'self'";

        // Server pengembangan Vite memakai alamat lain; di sana cukup aturan dasar.
        if (is_file(public_path('hot'))) {
            return $base;
        }

        return $base.'; '.implode('; ', [
            "default-src 'self'",
            "script-src 'self' 'unsafe-inline' 'unsafe-eval' https://cdnjs.cloudflare.com https://cdn.jsdelivr.net https://unpkg.com",
            "style-src 'self' 'unsafe-inline' https://fonts.googleapis.com https://cdn.jsdelivr.net https://unpkg.com",
            "font-src 'self' data: https://fonts.gstatic.com",
            "img-src 'self' data: blob: https:",
            "media-src 'self' blob:",
            "connect-src 'self' blob: data:",
            "worker-src 'self' blob:",
            'frame-src https://www.google.com https://maps.google.com',
        ]);
    }

    public function handle(Request $request, Closure $next)
    {
        $response = $next($request);
        if ($request->is('wisatawan/*', 'pengelola/*', 'profile*', 'tiket/verifikasi/*', 'pembayaran/*', 'pemesanan/*', 'login', 'register*')) {
            $response->headers->set('Cache-Control', 'private, no-store');
            $response->headers->set('X-Robots-Tag', 'noindex, nofollow');
        }
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        // Cegah clickjacking dan batasi kemampuan halaman; kamera hanya untuk halaman scan sendiri.
        $response->headers->set('X-Frame-Options', 'SAMEORIGIN');
        $response->headers->set('Permissions-Policy', 'camera=(self), microphone=(), geolocation=(), payment=()');
        if (! $response->headers->has('Content-Security-Policy')) {
            $response->headers->set('Content-Security-Policy', $this->contentSecurityPolicy());
        }
        if ($request->isSecure()) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
