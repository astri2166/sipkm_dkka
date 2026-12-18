<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

/**
 * Filter Rate Limiting (Anti Brute-Force Login, Spam Registrasi & Reset Password).
 * Hanya membatasi request POST agar pemuatan halaman GET tetap lancar.
 */
class ThrottleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (strtolower($request->getMethod()) !== 'post') {
            return null;
        }

        $throttler = Services::throttler();
        $ip        = $request->getIPAddress();
        $path      = trim($request->getUri()->getPath(), '/');
        $bucketKey = 'throttle_' . md5($ip . '|' . $path);

        // Maksimal 5 percobaan POST per 60 detik per IP pada endpoint sensitif
        if ($throttler->check($bucketKey, 5, MINUTE) === false) {
            log_message('warning', '[SECURITY][THROTTLE] Rate limit terlampaui dari IP {ip} pada endpoint /{path}', [
                'ip'   => $ip,
                'path' => $path,
            ]);

            return redirect()->back()
                             ->withInput()
                             ->with('error', 'Terlalu banyak percobaan dalam waktu singkat. Demi keamanan akun, tunggu 1 menit lalu coba kembali.');
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
