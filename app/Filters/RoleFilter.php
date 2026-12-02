<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    /**
     * Normalisasi label role ke nilai ENUM database (6 Role)
     */
    public static function normalizeRole(?string $role): string
    {
        return match (trim((string) $role)) {
            'Super Admin', 'SuperAdmin' => 'SuperAdmin',
            'Admin', 'Admin DKKA'       => 'Admin',
            'Dosen Peninjau', 'Dosen'   => 'Dosen',
            'Dosen Pembimbing', 'Pembimbing' => 'Pembimbing',
            'Ketua Kelompok', 'Ketua'    => 'Ketua',
            'Anggota Kelompok', 'Anggota', 'Member' => 'Member',
            default => trim((string) $role),
        };
    }

    /**
     * Mendapatkan URL dashboard sesuai role sah pengguna
     */
    public static function dashboardUrlByRole(string $role): string
    {
        return match (self::normalizeRole($role)) {
            'SuperAdmin'      => base_url('superadmin/dashboard'),
            'Admin'           => base_url('admin/dashboard'),
            'Dosen'           => base_url('dosen/dashboard'),
            'Pembimbing'      => base_url('pembimbing/dashboard'),
            'Ketua', 'Member' => base_url('mahasiswa/dashboard'),
            default           => base_url('login'),
        };
    }

    /**
     * Proteksi RBAC ketat berbasis session()->get('role') dan status login
     *
     * @param array|null $arguments Daftar role yang diizinkan
     * @return \CodeIgniter\HTTP\RedirectResponse|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $session = session();

        $isLoggedIn = (bool) ($session->get('logged_in') ?? $session->get('isLoggedIn'));
        if (! $isLoggedIn) {
            $session->setFlashdata('error', 'Silakan masuk (login) terlebih dahulu untuk mengakses halaman ini.');
            return redirect()->to(base_url('login'));
        }

        if (! empty($arguments)) {
            $userRole     = self::normalizeRole($session->get('role'));
            $allowedRoles = array_map([self::class, 'normalizeRole'], $arguments);

            if (! in_array($userRole, $allowedRoles, true)) {
                if ($userRole === 'Admin' && in_array('SuperAdmin', $allowedRoles, true)) {
                    $session->setFlashdata('error', 'Akses ditolak: Halaman ini khusus Super Admin.');
                    return redirect()->to(base_url('admin/dashboard'));
                }

                if ($userRole === 'SuperAdmin' && in_array('Admin', $allowedRoles, true)) {
                    $session->setFlashdata('error', 'Akses ditolak: Super Admin tidak mengakses menu operasional Admin DKKA.');
                    return redirect()->to(base_url('superadmin/dashboard'));
                }

                $session->setFlashdata('error', 'Akses ditolak: Anda tidak memiliki wewenang untuk membuka halaman tersebut.');
                return redirect()->to(self::dashboardUrlByRole($userRole));
            }
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Tidak ada aksi setelah request
    }
}
