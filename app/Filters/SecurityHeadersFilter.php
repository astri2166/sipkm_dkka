<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/**
 * Menambahkan HTTP Security Headers standar OWASP pada setiap respons.
 * Kompatibel penuh dengan Tailwind CDN, Chart.js, Google Drive iframe preview, dan localhost/HTTPS produksi.
 */
class SecurityHeadersFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Sembunyikan versi PHP agar tidak mudah di-fingerprint penyerang
        if (function_exists('header_remove')) {
            @header_remove('X-Powered-By');
        }
        $response->removeHeader('X-Powered-By');

        // Anti Clickjacking
        $response->setHeader('X-Frame-Options', 'SAMEORIGIN');

        // Anti MIME-Type Sniffing
        $response->setHeader('X-Content-Type-Options', 'nosniff');

        // Kontrol informasi Referer agar token reset / query sensitif tidak bocor ke situs luar
        $response->setHeader('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Batasi akses API perangkat keras browser yang tidak digunakan aplikasi
        $response->setHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=(), payment=()');

        // Proteksi XSS tambahan untuk browser lama
        $response->setHeader('X-XSS-Protection', '1; mode=block');

        // Aktifkan HSTS otomatis ketika aplikasi berjalan di atas HTTPS (produksi)
        if ($request->isSecure()) {
            $response->setHeader('Strict-Transport-Security', 'max-age=31536000; includeSubDomains');
        }

        return $response;
    }
}
