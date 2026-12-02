<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController menyediakan helper bersama untuk seluruh Controller SIPKM-DKKA.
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
     * Mengambil data pengguna aktif dari sesi login yang sedang berjalan.
     */
    protected function getCurrentUser(UserModel $userModel): ?array
    {
        $idUser = (int) session()->get('id_user');
        if ($idUser <= 0) {
            return null;
        }

        return $userModel->findByUserId($idUser);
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
     * Mengubah tautan Google Docs/Drive menjadi URL embed /preview untuk iframe 1-tab.
     *
     * @return array{original_url: string, embed_url: string, is_embeddable: bool}
     */
    protected function convertGoogleDocsPreviewUrl(?string $url): array
    {
        $original = trim((string) $url);
        if ($original === '' || $original === '#') {
            return [
                'original_url'  => '#',
                'embed_url'     => '',
                'is_embeddable' => false,
            ];
        }

        $embedUrl     = $original;
        $isEmbeddable = true;

        // 1. Google Docs / Slides / Sheets: /document/d/{id}/edit... -> /document/d/{id}/preview
        if (preg_match('#^https://docs\.google\.com/(document|spreadsheets|presentation)/d/([a-zA-Z0-9_-]+)#i', $original, $m)) {
            $type     = strtolower($m[1]);
            $docId    = $m[2];
            $embedUrl = "https://docs.google.com/{$type}/d/{$docId}/preview";
        }
        // 2. Google Drive File: /file/d/{id}/view... atau /file/u/0/d/{id}/view -> /file/d/{id}/preview
        elseif (preg_match('#^https://drive\.google\.com/file/(?:u/\d+/)?d/([a-zA-Z0-9_-]+)#i', $original, $m)) {
            $embedUrl = "https://drive.google.com/file/d/{$m[1]}/preview";
        }
        // 3. Google Drive Open link: ?id={id} -> /file/d/{id}/preview
        elseif (preg_match('#^https://drive\.google\.com/open\?id=([a-zA-Z0-9_-]+)#i', $original, $m)) {
            $embedUrl = "https://drive.google.com/file/d/{$m[1]}/preview";
        }
        // 4. Google Drive Folder: gunakan embeddedfolderview
        elseif (preg_match('#^https://drive\.google\.com/drive/(?:u/\d+/)?folders/([a-zA-Z0-9_-]+)#i', $original, $m)) {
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
     * Helper bersama CRUD Akun Dosen Pembimbing (digunakan oleh SuperAdminController & AdminController)
     */
    protected function createPembimbingAccount(UserModel $userModel): array
    {
        $nip           = trim((string) ($this->request->getPost('nip') ?? $this->request->getPost('nipDosen') ?? ''));
        $namaLengkap   = trim((string) ($this->request->getPost('nama_lengkap') ?? $this->request->getPost('namaPembimbing') ?? ''));
        $username      = trim((string) ($this->request->getPost('username') ?? $nip));
        $email         = trim((string) $this->request->getPost('email'));
        $password      = (string) $this->request->getPost('password');
        $kuotaInput    = (int) ($this->request->getPost('kuota_bimbingan') ?? 2);
        $kuota         = max(1, min(10, $kuotaInput));

        $rules = [
            'nip'             => 'required|min_length[5]|max_length[30]|is_unique[users.nip]',
            'nama_lengkap'    => 'required|min_length[3]|max_length[100]',
            'username'        => 'required|min_length[4]|max_length[50]|is_unique[users.username]',
            'email'           => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password'        => 'required|min_length[6]',
            'kuota_bimbingan' => 'permit_empty|integer|greater_than_equal_to[1]|less_than_equal_to[10]',
        ];

        $dataToValidate = [
            'nip'             => $nip,
            'nama_lengkap'    => $namaLengkap,
            'username'        => $username,
            'email'           => $email,
            'password'        => $password,
            'kuota_bimbingan' => $kuota,
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        if (! $validation->run($dataToValidate)) {
            return ['ok' => false, 'message' => implode(' ', $validation->getErrors())];
        }

        $inserted = $userModel->insert([
            'id_kelompok'     => null,
            'username'        => $username,
            'email'           => $email,
            'password'        => password_hash($password, PASSWORD_BCRYPT),
            'nama_lengkap'    => $namaLengkap,
            'role'            => 'Pembimbing',
            'nim'             => null,
            'nip'             => $nip,
            'program_studi'   => null,
            'jabatan'         => 'Dosen Pembimbing PKM',
            'kuota_bimbingan' => $kuota,
            'status_akun'     => 'Aktif',
        ]);

        if (! $inserted) {
            return ['ok' => false, 'message' => 'Gagal menyimpan akun Dosen Pembimbing ke database.'];
        }

        return ['ok' => true, 'message' => "Dosen Pembimbing {$namaLengkap} berhasil ditambahkan (kuota: {$kuota} kelompok)."];
    }

    protected function updatePembimbingAccount(UserModel $userModel, int $idPembimbing): array
    {
        $existing = $userModel->findByUserId($idPembimbing);
        if (! $existing || $existing['role'] !== 'Pembimbing') {
            return ['ok' => false, 'message' => 'Data Dosen Pembimbing tidak ditemukan.'];
        }

        $nip         = trim((string) ($this->request->getPost('nip') ?? $this->request->getPost('nipDosen') ?? ''));
        $namaLengkap = trim((string) ($this->request->getPost('nama_lengkap') ?? $this->request->getPost('namaPembimbing') ?? ''));
        $username    = trim((string) ($this->request->getPost('username') ?? $existing['username']));
        $email       = trim((string) $this->request->getPost('email'));
        $kuota       = max(1, min(10, (int) ($this->request->getPost('kuota_bimbingan') ?? $existing['kuota_bimbingan'] ?? 2)));
        $password    = (string) $this->request->getPost('password');

        $rules = [
            'nip'             => "required|min_length[5]|max_length[30]|is_unique[users.nip,id_user,{$idPembimbing}]",
            'nama_lengkap'    => 'required|min_length[3]|max_length[100]',
            'username'        => "required|min_length[4]|max_length[50]|is_unique[users.username,id_user,{$idPembimbing}]",
            'email'           => "required|valid_email|max_length[100]|is_unique[users.email,id_user,{$idPembimbing}]",
            'kuota_bimbingan' => 'required|integer|greater_than_equal_to[1]|less_than_equal_to[10]',
        ];

        $dataToValidate = [
            'nip'             => $nip,
            'nama_lengkap'    => $namaLengkap,
            'username'        => $username,
            'email'           => $email,
            'kuota_bimbingan' => $kuota,
        ];

        if ($password !== '') {
            $rules['password']          = 'min_length[6]';
            $dataToValidate['password'] = $password;
        }

        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        if (! $validation->run($dataToValidate)) {
            return ['ok' => false, 'message' => implode(' ', $validation->getErrors())];
        }

        $quotaInfo = $userModel->getSinglePembimbingQuota($idPembimbing);
        if ($kuota < $quotaInfo['jumlah_bimbingan']) {
            return ['ok' => false, 'message' => "Kuota tidak boleh kurang dari jumlah kelompok yang sedang dibimbing ({$quotaInfo['jumlah_bimbingan']} kelompok)."];
        }

        $updateData = [
            'username'        => $username,
            'email'           => $email,
            'nama_lengkap'    => $namaLengkap,
            'nip'             => $nip,
            'kuota_bimbingan' => $kuota,
        ];

        if ($password !== '') {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if (! $userModel->skipValidation(true)->update($idPembimbing, $updateData)) {
            return ['ok' => false, 'message' => 'Gagal memperbarui data Dosen Pembimbing: ' . implode(' ', $userModel->errors())];
        }

        return ['ok' => true, 'message' => "Data Dosen Pembimbing {$namaLengkap} berhasil diperbarui."];
    }

    protected function togglePembimbingStatus(UserModel $userModel, int $idPembimbing): array
    {
        $existing = $userModel->findByUserId($idPembimbing);
        if (! $existing || $existing['role'] !== 'Pembimbing') {
            return ['ok' => false, 'message' => 'Data Dosen Pembimbing tidak ditemukan.'];
        }

        $newStatus = ($existing['status_akun'] === 'Aktif') ? 'Nonaktif' : 'Aktif';
        $userModel->update($idPembimbing, ['status_akun' => $newStatus]);

        return ['ok' => true, 'message' => "Status akun {$existing['nama_lengkap']} diubah menjadi {$newStatus}."];
    }

    protected function deletePembimbingAccount(UserModel $userModel, int $idPembimbing): array
    {
        $existing = $userModel->findByUserId($idPembimbing);
        if (! $existing || $existing['role'] !== 'Pembimbing') {
            return ['ok' => false, 'message' => 'Data Dosen Pembimbing tidak ditemukan.'];
        }

        $quotaInfo = $userModel->getSinglePembimbingQuota($idPembimbing);
        if ($quotaInfo['jumlah_bimbingan'] > 0) {
            return ['ok' => false, 'message' => "Tidak dapat menghapus Dosen Pembimbing karena masih membimbing {$quotaInfo['jumlah_bimbingan']} kelompok PKM aktif. Alihkan kelompok terlebih dahulu atau nonaktifkan akun."];
        }

        $userModel->delete($idPembimbing);

        return ['ok' => true, 'message' => "Akun Dosen Pembimbing {$existing['nama_lengkap']} berhasil dihapus."];
    }
}
