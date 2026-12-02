<?php

namespace App\Controllers;

use App\Models\InformasiLombaModel;
use App\Models\KelompokPkmModel;
use App\Models\ProposalPkmModel;
use App\Models\UserModel;

class SuperAdminController extends BaseController
{
    protected UserModel $userModel;
    protected KelompokPkmModel $kelompokModel;
    protected ProposalPkmModel $proposalModel;
    protected InformasiLombaModel $lombaModel;

    public function __construct()
    {
        $this->userModel     = new UserModel();
        $this->kelompokModel = new KelompokPkmModel();
        $this->proposalModel = new ProposalPkmModel();
        $this->lombaModel    = new InformasiLombaModel();
    }

    /**
     * Dashboard Utama Super Admin
     */
    public function dashboard()
    {
        $superAdmin       = $this->getCurrentUser($this->userModel);
        $daftarAdmin      = $this->userModel->getByRole(['SuperAdmin', 'Admin']);
        $daftarPembimbing = $this->userModel->getPembimbingWithSisaKuota('', false);

        $countAdminAktif    = count(array_filter($daftarAdmin, fn($u) => $u['status_akun'] === 'Aktif'));
        $countAdminNonaktif = count($daftarAdmin) - $countAdminAktif;

        $statusCounts = [
            'Diunggah'              => $this->proposalModel->where('status_proposal', 'Diunggah')->countAllResults(),
            'Sedang Ditinjau'       => $this->proposalModel->where('status_proposal', 'Sedang Ditinjau')->countAllResults(),
            'Perlu Revisi'          => $this->proposalModel->where('status_proposal', 'Perlu Revisi')->countAllResults(),
            'Revisi Final Diunggah' => $this->proposalModel->where('status_proposal', 'Revisi Final Diunggah')->countAllResults(),
            'Layak'                 => $this->proposalModel->where('status_proposal', 'Layak')->countAllResults(),
            'Tidak Layak'           => $this->proposalModel->where('status_proposal', 'Tidak Layak')->countAllResults(),
        ];

        $countDosen      = $this->userModel->where('role', 'Dosen')->countAllResults();
        $countMahasiswa  = $this->userModel->whereIn('role', ['Ketua', 'Member'])->countAllResults();
        $countKelompok   = $this->kelompokModel->countAllResults();
        $countProposal   = $this->proposalModel->countAllResults();
        $countLomba      = $this->lombaModel->countAllResults();

        return view('superadmin/dashboard', [
            'title'                => 'Dashboard Super Admin | SIPKM-DKKA',
            'pageHeader'           => 'Dashboard Super Administrator',
            'role'                 => 'SuperAdmin',
            'activeMenu'           => 'dashboard',
            'userName'             => $superAdmin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'superAdmin'           => $superAdmin,
            'daftar_admin'         => $daftarAdmin,
            'daftar_pembimbing'    => $daftarPembimbing,
            'count_total_admin'    => count($daftarAdmin),
            'count_aktif_admin'    => $countAdminAktif,
            'count_nonaktif_admin' => $countAdminNonaktif,
            'count_dosen'          => $countDosen,
            'count_pembimbing'     => count($daftarPembimbing),
            'count_mahasiswa'      => $countMahasiswa,
            'count_kelompok'       => $countKelompok,
            'count_proposal'       => $countProposal,
            'count_lomba'          => $countLomba,
            'status_counts'        => $statusCounts,
        ]);
    }

    // ========================================================================
    // 1. KELOLA ADMIN (CRUD role = 'Admin')
    // ========================================================================

    public function kelolaAdmin()
    {
        $superAdmin  = $this->getCurrentUser($this->userModel);
        $daftarAdmin = $this->userModel->getByRole(['SuperAdmin', 'Admin']);

        return view('superadmin/kelola_admin', [
            'title'        => 'Kelola Akun Admin | SIPKM-DKKA',
            'pageHeader'   => 'Manajemen Akun Administrator DKKA',
            'role'         => 'SuperAdmin',
            'activeMenu'   => 'admin',
            'userName'     => $superAdmin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'daftar_admin' => $daftarAdmin,
        ]);
    }

    public function tambahAdmin()
    {
        $rules = [
            'nip'          => 'required|min_length[5]|max_length[30]|is_unique[users.nip]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'jabatan'      => 'required|max_length[50]',
            'username'     => 'required|min_length[4]|max_length[50]|is_unique[users.username]',
            'email'        => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password'     => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $jabatan  = trim((string) $this->request->getPost('jabatan'));
        $roleBaru = (stripos($jabatan, 'super') !== false) ? 'SuperAdmin' : 'Admin';

        $this->userModel->insert([
            'id_kelompok'     => null,
            'username'        => trim((string) $this->request->getPost('username')),
            'email'           => trim((string) $this->request->getPost('email')),
            'password'        => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'nama_lengkap'    => trim((string) $this->request->getPost('nama_lengkap')),
            'role'            => $roleBaru,
            'nim'             => null,
            'nip'             => trim((string) $this->request->getPost('nip')),
            'program_studi'   => null,
            'jabatan'         => $jabatan,
            'kuota_bimbingan' => null,
            'status_akun'     => 'Aktif',
        ]);

        return redirect()->to(base_url('superadmin/kelola-admin'))
                         ->with('success', 'Akun Administrator berhasil ditambahkan.');
    }

    public function editAdmin(int $idAdmin)
    {
        $user = $this->userModel->findByUserId($idAdmin);
        if (! $user || ! in_array($user['role'], ['Admin', 'SuperAdmin'], true)) {
            return redirect()->back()->with('error', 'Data administrator tidak ditemukan.');
        }

        $rules = [
            'nip'          => "required|min_length[5]|max_length[30]|is_unique[users.nip,id_user,{$idAdmin}]",
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'jabatan'      => 'required|max_length[50]',
            'username'     => "required|min_length[4]|max_length[50]|is_unique[users.username,id_user,{$idAdmin}]",
            'email'        => "required|valid_email|max_length[100]|is_unique[users.email,id_user,{$idAdmin}]",
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $jabatan  = trim((string) $this->request->getPost('jabatan'));
        $roleBaru = (stripos($jabatan, 'super') !== false) ? 'SuperAdmin' : 'Admin';

        $updateData = [
            'username'     => trim((string) $this->request->getPost('username')),
            'email'        => trim((string) $this->request->getPost('email')),
            'nama_lengkap' => trim((string) $this->request->getPost('nama_lengkap')),
            'nip'          => trim((string) $this->request->getPost('nip')),
            'jabatan'      => $jabatan,
            'role'         => $roleBaru,
        ];

        $passwordBaru = (string) $this->request->getPost('password');
        if ($passwordBaru !== '') {
            if (strlen($passwordBaru) < 6) {
                return redirect()->back()->withInput()->with('error', 'Password baru minimal 6 karakter.');
            }
            $updateData['password'] = password_hash($passwordBaru, PASSWORD_BCRYPT);
        }

        if (! $this->userModel->skipValidation(true)->update($idAdmin, $updateData)) {
            return redirect()->back()->withInput()
                             ->with('error', 'Gagal memperbarui data Administrator: ' . implode(' ', $this->userModel->errors()));
        }

        return redirect()->to(base_url('superadmin/kelola-admin'))
                         ->with('success', 'Data Administrator berhasil diperbarui.');
    }

    public function toggleStatusAdmin(int $idAdmin)
    {
        if ($idAdmin === (int) session()->get('id_user')) {
            return redirect()->back()->with('error', 'Tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user = $this->userModel->findByUserId($idAdmin);
        if (! $user || ! in_array($user['role'], ['Admin', 'SuperAdmin'], true)) {
            return redirect()->back()->with('error', 'Data administrator tidak ditemukan.');
        }

        $newStatus = ($user['status_akun'] === 'Aktif') ? 'Nonaktif' : 'Aktif';
        $this->userModel->update($idAdmin, ['status_akun' => $newStatus]);

        return redirect()->to(base_url('superadmin/kelola-admin'))
                         ->with('success', "Status akun {$user['username']} diubah menjadi {$newStatus}.");
    }

    public function hapusAdmin(int $idAdmin)
    {
        if ($idAdmin === (int) session()->get('id_user')) {
            return redirect()->back()->with('error', 'Tidak dapat menghapus akun Anda sendiri.');
        }

        $user = $this->userModel->findByUserId($idAdmin);
        if (! $user || ! in_array($user['role'], ['Admin', 'SuperAdmin'], true)) {
            return redirect()->back()->with('error', 'Data administrator tidak ditemukan.');
        }

        $lombaCount = \Config\Database::connect()->table('informasi_lomba')
            ->where('id_user', $idAdmin)
            ->countAllResults();

        if ($lombaCount > 0) {
            return redirect()->back()->with('error', "Akun admin ini masih tercatat mengunggah {$lombaCount} informasi lomba. Nonaktifkan status akunnya sebagai gantinya.");
        }

        $this->userModel->delete($idAdmin);

        return redirect()->to(base_url('superadmin/kelola-admin'))
                         ->with('success', "Akun Administrator {$user['nama_lengkap']} berhasil dihapus.");
    }

    // ========================================================================
    // 2. KELOLA DOSEN PEMBIMBING (CRUD role = 'Pembimbing')
    // ========================================================================

    public function kelolaPembimbing()
    {
        $superAdmin       = $this->getCurrentUser($this->userModel);
        $daftarPembimbing = $this->userModel->getPembimbingWithSisaKuota('', false);

        return view('superadmin/kelola_pembimbing', [
            'title'             => 'Kelola Dosen Pembimbing | SIPKM-DKKA',
            'pageHeader'        => 'Manajemen Akun Dosen Pembimbing PKM',
            'role'              => 'SuperAdmin',
            'activeMenu'        => 'pembimbing',
            'userName'          => $superAdmin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'daftar_pembimbing' => $daftarPembimbing,
        ]);
    }

    public function tambahPembimbing()
    {
        $result = $this->createPembimbingAccount($this->userModel);
        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function editPembimbing(int $idPembimbing)
    {
        $result = $this->updatePembimbingAccount($this->userModel, $idPembimbing);
        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function toggleStatusPembimbing(int $idPembimbing)
    {
        $result = $this->togglePembimbingStatus($this->userModel, $idPembimbing);
        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function hapusPembimbing(int $idPembimbing)
    {
        $result = $this->deletePembimbingAccount($this->userModel, $idPembimbing);
        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }
}
