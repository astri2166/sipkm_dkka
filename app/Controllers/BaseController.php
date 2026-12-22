<?php

namespace App\Controllers;

use App\Libraries\SipkmHelper;
use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController: helper bersama seluruh Controller SIPKM-DKKA.
 */
abstract class BaseController extends Controller
{
    /**
     * @param CLIRequest|IncomingRequest $request
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /**
     * Ambil baris user aktif dari database serta sinkronkan perubahan idKelompok/role sesi secara real-time.
     */
    protected function getCurrentUser(UserModel $userModel): ?array
    {
        $idUser = (int) session()->get('idUser');
        if ($idUser <= 0) {
            return null;
        }

        $user = $userModel->findByUserId($idUser);
        if ($user) {
            $idKelDb = $user['idKelompok'] !== null ? (int) $user['idKelompok'] : null;
            if (session()->get('role') !== $user['role'] || session()->get('idKelompok') !== $idKelDb) {
                session()->set([
                    'role'       => $user['role'],
                    'idKelompok' => $idKelDb,
                    'namaLengkap'=> $user['namaLengkap'],
                ]);
            }
        }

        return $user;
    }

    /**
     * Validasi URL resmi Google Docs / Google Drive.
     */
    protected function isValidGoogleUrl(string $url, bool $driveOnly = false): bool
    {
        if ($driveOnly) {
            return (bool) preg_match('/^https:\/\/drive\.google\.com\/.+/i', trim($url));
        }

        return (bool) preg_match('/^https:\/\/(docs|drive)\.google\.com\/.+/i', trim($url));
    }

    /**
     * Konversi tautan Google Docs / Drive ke URL /preview untuk Split-Screen iframe.
     *
     * @return array{original_url: string, embed_url: string, is_embeddable: bool}
     */
    protected function convertGoogleDocsPreviewUrl(?string $url): array
    {
        $original = trim((string) $url);
        if ($original === '' || $original === '#') {
            return ['original_url' => '#', 'embed_url' => '', 'is_embeddable' => false];
        }

        $embedUrl     = $original;
        $isEmbeddable = true;

        if (preg_match('#^https://docs\.google\.com/(document|spreadsheets|presentation)/d/([a-zA-Z0-9_-]+)#i', $original, $m)) {
            $type     = strtolower($m[1]);
            $embedUrl = "https://docs.google.com/{$type}/d/{$m[2]}/preview";
        } elseif (preg_match('#^https://drive\.google\.com/file/(?:u/\d+/)?d/([a-zA-Z0-9_-]+)#i', $original, $m)) {
            $embedUrl = "https://drive.google.com/file/d/{$m[1]}/preview";
        } elseif (preg_match('#^https://drive\.google\.com/open\?id=([a-zA-Z0-9_-]+)#i', $original, $m)) {
            $embedUrl = "https://drive.google.com/file/d/{$m[1]}/preview";
        } elseif (preg_match('#^https://drive\.google\.com/drive/(?:u/\d+/)?folders/([a-zA-Z0-9_-]+)#i', $original, $m)) {
            $embedUrl = "https://drive.google.com/embeddedfolderview?id={$m[1]}#list";
        } else {
            $isEmbeddable = false;
        }

        return [
            'original_url'  => $original,
            'embed_url'     => $embedUrl,
            'is_embeddable' => $isEmbeddable,
        ];
    }

    /**
     * Prefix route aktif berdasarkan role (`superadmin` atau `admin`).
     */
    protected function getPanelPrefix(): string
    {
        return session()->get('role') === 'SuperAdmin' ? 'superadmin' : 'admin';
    }

    /**
     * Helper bersama tambah Dosen (Peninjau atau Pembimbing) dengan NIP 6 digit & Kata Sandi 4 aturan.
     */
    protected function createDosenOrPembimbing(UserModel $userModel, string $targetRole): array
    {
        $nip         = preg_replace('/\D/', '', trim((string) $this->request->getPost('nip')));
        $namaLengkap = SipkmHelper::toTitleCaseName((string) $this->request->getPost('namaLengkap'));
        $email       = trim((string) $this->request->getPost('email'));
        $password    = (string) $this->request->getPost('password');
        $kuota       = $targetRole === 'Pembimbing'
            ? max(1, min(10, (int) ($this->request->getPost('kuotaBimbingan') ?? 2)))
            : null;

        if (! preg_match('/^\d{6}$/', $nip)) {
            return ['ok' => false, 'message' => 'NIP wajib tepat 6 digit angka.'];
        }

        // Aturan Pemisahan Peran: Dosen Pembimbing tidak bisa menjadi Dosen Peninjau dan sebaliknya
        $oppositeRole  = $targetRole === 'Pembimbing' ? 'Dosen' : 'Pembimbing';
        $oppositeLabel = $oppositeRole === 'Pembimbing' ? 'Dosen Pembimbing' : 'Dosen Peninjau';
        $targetLabel   = $targetRole === 'Pembimbing' ? 'Dosen Pembimbing' : 'Dosen Peninjau';

        $conflict = $userModel->where('role', $oppositeRole)
                              ->groupStart()
                                  ->where('nip', $nip)
                                  ->orWhere('LOWER(email)', strtolower($email))
                                  ->orWhere('LOWER(namaLengkap)', strtolower($namaLengkap))
                              ->groupEnd()
                              ->first();
        if ($conflict) {
            return [
                'ok'      => false,
                'message' => "Akun atas nama {$conflict['namaLengkap']} (NIP {$conflict['nip']}) sudah terdaftar sebagai {$oppositeLabel}. Setiap {$oppositeLabel} tidak dapat didaftarkan menjadi {$targetLabel}.",
            ];
        }

        $pwCheck = SipkmHelper::validatePasswordStrength($password);
        if (! $pwCheck['valid']) {
            return ['ok' => false, 'message' => implode(' ', $pwCheck['errors'])];
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nip'         => 'required|exact_length[6]|is_unique[user.nip]',
            'namaLengkap' => 'required|min_length[3]|max_length[60]',
            'email'       => 'required|valid_email|max_length[60]|is_unique[user.email]',
        ]);

        if (! $validation->run(['nip' => $nip, 'namaLengkap' => $namaLengkap, 'email' => $email])) {
            return ['ok' => false, 'message' => implode(' ', $validation->getErrors())];
        }

        $ok = $userModel->insert([
            'idKelompok'     => null,
            'email'          => $email,
            'password'       => password_hash($password, PASSWORD_BCRYPT),
            'namaLengkap'    => $namaLengkap,
            'role'           => $targetRole,
            'nim'            => null,
            'nip'            => $nip,
            'programStudi'   => null,
            'kuotaBimbingan' => $kuota,
            'statusAkun'     => 'Aktif',
        ]);

        if (! $ok) {
            return ['ok' => false, 'message' => 'Gagal menyimpan akun ke database.'];
        }

        $label = $targetRole === 'Pembimbing' ? 'Dosen Pembimbing' : 'Dosen Peninjau';
        return ['ok' => true, 'message' => "{$label} {$namaLengkap} (NIP {$nip}) berhasil ditambahkan."];
    }

    /**
     * Helper bersama edit Dosen (Peninjau atau Pembimbing).
     */
    protected function updateDosenOrPembimbing(UserModel $userModel, int $idUser, string $targetRole): array
    {
        $existing = $userModel->findByUserId($idUser);
        if (! $existing || $existing['role'] !== $targetRole) {
            return ['ok' => false, 'message' => 'Data akun tidak ditemukan.'];
        }

        $nip         = preg_replace('/\D/', '', trim((string) $this->request->getPost('nip')));
        $namaLengkap = SipkmHelper::toTitleCaseName((string) $this->request->getPost('namaLengkap'));
        $email       = trim((string) $this->request->getPost('email'));
        $kuota       = $targetRole === 'Pembimbing'
            ? max(1, min(10, (int) ($this->request->getPost('kuotaBimbingan') ?? $existing['kuotaBimbingan'] ?? 2)))
            : null;

        if (! preg_match('/^\d{6}$/', $nip)) {
            return ['ok' => false, 'message' => 'NIP wajib tepat 6 digit angka.'];
        }

        // Aturan Pemisahan Peran saat edit: tidak boleh sama dengan akun peran seberangnya
        $oppositeRole  = $targetRole === 'Pembimbing' ? 'Dosen' : 'Pembimbing';
        $oppositeLabel = $oppositeRole === 'Pembimbing' ? 'Dosen Pembimbing' : 'Dosen Peninjau';
        $targetLabel   = $targetRole === 'Pembimbing' ? 'Dosen Pembimbing' : 'Dosen Peninjau';

        $conflict = $userModel->where('role', $oppositeRole)
                              ->where('idUser !=', $idUser)
                              ->groupStart()
                                  ->where('nip', $nip)
                                  ->orWhere('LOWER(email)', strtolower($email))
                                  ->orWhere('LOWER(namaLengkap)', strtolower($namaLengkap))
                              ->groupEnd()
                              ->first();
        if ($conflict) {
            return [
                'ok'      => false,
                'message' => "Akun atas nama {$conflict['namaLengkap']} (NIP {$conflict['nip']}) sudah terdaftar sebagai {$oppositeLabel}. Setiap {$oppositeLabel} tidak dapat menjadi {$targetLabel}.",
            ];
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nip'         => "required|exact_length[6]|is_unique[user.nip,idUser,{$idUser}]",
            'namaLengkap' => 'required|min_length[3]|max_length[60]',
            'email'       => "required|valid_email|max_length[60]|is_unique[user.email,idUser,{$idUser}]",
        ]);

        if (! $validation->run(['nip' => $nip, 'namaLengkap' => $namaLengkap, 'email' => $email])) {
            return ['ok' => false, 'message' => implode(' ', $validation->getErrors())];
        }

        if ($targetRole === 'Pembimbing') {
            $aktifDibimbing = $userModel->countBimbinganByPembimbing($idUser);
            if ($kuota < $aktifDibimbing) {
                return ['ok' => false, 'message' => "Kuota tidak boleh kurang dari jumlah kelompok aktif saat ini ({$aktifDibimbing} kelompok)."];
            }
        }

        $updateData = [
            'email'          => $email,
            'namaLengkap'    => $namaLengkap,
            'nip'            => $nip,
            'kuotaBimbingan' => $kuota,
        ];

        if (! $userModel->skipValidation(true)->update($idUser, $updateData)) {
            return ['ok' => false, 'message' => 'Gagal memperbarui data akun.'];
        }

        return ['ok' => true, 'message' => "Data {$namaLengkap} berhasil diperbarui."];
    }
}
