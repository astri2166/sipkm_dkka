<?php

namespace App\Controllers;

use App\Libraries\SipkmHelper;
use App\Models\InformasiLombaModel;
use App\Models\KelompokPkmModel;
use App\Models\PeninjauanProposalModel;
use App\Models\ProposalPkmModel;
use App\Models\UserModel;

class SuperAdminController extends BaseController
{
    protected UserModel $userModel;
    protected KelompokPkmModel $kelompokModel;
    protected ProposalPkmModel $proposalModel;
    protected PeninjauanProposalModel $peninjauanModel;
    protected InformasiLombaModel $lombaModel;

    public function __construct()
    {
        $this->userModel       = new UserModel();
        $this->kelompokModel   = new KelompokPkmModel();
        $this->proposalModel   = new ProposalPkmModel();
        $this->peninjauanModel = new PeninjauanProposalModel();
        $this->lombaModel      = new InformasiLombaModel();
    }

    public function dashboard()
    {
        $statusCounts = $this->proposalModel->getStatistikByStatus();
        $pkmCounts    = $this->proposalModel->getCountsByJenisPkm();
        $totalAdmin   = $this->userModel->where('role', 'Admin')->countAllResults();
        $totalDosen   = $this->userModel->where('role', 'Dosen')->countAllResults();
        $totalPemb    = $this->userModel->where('role', 'Pembimbing')->countAllResults();
        $totalMhs     = $this->userModel->whereIn('role', ['Ketua', 'Member'])->countAllResults();
        $totalKel     = $this->kelompokModel->countAllResults();
        $lombaAktif   = count($this->lombaModel->getActiveLomba());

        return view('superadmin/dashboard', [
            'title'         => 'Dasbor Super Admin | SIPKM-DKKA',
            'pageHeading'   => 'Dasbor Super Admin DKKA',
            'pageSubheading'=> 'Kendali master akun pimpinan, staf admin, dosen peninjau, pembimbing & eksekutif PKM',
            'statusCounts'  => $statusCounts,
            'pkmCounts'     => $pkmCounts,
            'stats'         => [
                'admin'      => $totalAdmin,
                'dosen'      => $totalDosen,
                'pembimbing' => $totalPemb,
                'mahasiswa'  => $totalMhs,
                'kelompok'   => $totalKel,
                'proposal'   => array_sum($statusCounts),
                'lombaAktif' => $lombaAktif,
            ],
            'rightSummary' => [
                'title'    => 'Ringkasan Master Sistem',
                'subtitle' => 'Otoritas eksklusif Super Admin mencakup pengelolaan akun Admin DKKA serta pengawasan seluruh siklus PKM.',
                'items'    => [
                    ['label' => 'Admin DKKA', 'value' => $totalAdmin . ' Akun'],
                    ['label' => 'Dosen Peninjau', 'value' => $totalDosen . ' Dosen'],
                    ['label' => 'Dosen Pembimbing', 'value' => $totalPemb . ' Dosen'],
                    ['label' => 'Kelompok PKM', 'value' => $totalKel . ' Tim'],
                    ['label' => 'Kompetisi Aktif', 'value' => $lombaAktif . ' Lomba'],
                ],
            ],
        ]);
    }

    /**
     * Kelola Admin DKKA (Eksklusif SuperAdmin)
     */
    public function kelolaAdmin()
    {
        $daftarAdmin = $this->userModel->where('role', 'Admin')
                                       ->orderBy('idUser', 'DESC')
                                       ->findAll();

        return view('superadmin/kelola_admin', [
            'title'          => 'Kelola Admin DKKA | SIPKM-DKKA',
            'pageHeading'    => 'Kelola Akun Admin DKKA',
            'pageSubheading' => 'Registrasi dan manajemen hak akses operator Direktorat Kemahasiswaan & Karir Alumni',
            'daftarAdmin'    => $daftarAdmin,
            'rightSummary'   => [
                'title'    => 'Kebijakan Akun Admin',
                'subtitle' => 'Setiap Admin DKKA masuk menggunakan NIP 6 digit dan kata sandi kuat (min. 8 karakter, kapital, angka, simbol).',
                'items'    => [
                    ['label' => 'Total Admin', 'value' => count($daftarAdmin) . ' Akun'],
                    ['label' => 'Admin Aktif', 'value' => count(array_filter($daftarAdmin, fn ($a) => $a['statusAkun'] === 'Aktif')) . ' Akun'],
                ],
            ],
        ]);
    }

    public function tambahAdmin()
    {
        $nip         = preg_replace('/\D/', '', trim((string) $this->request->getPost('nip')));
        $namaLengkap = SipkmHelper::toTitleCaseName((string) $this->request->getPost('namaLengkap'));
        $email       = trim((string) $this->request->getPost('email'));
        $password    = (string) $this->request->getPost('password');

        if (! preg_match('/^\d{6}$/', $nip)) {
            return redirect()->back()->withInput()->with('error', 'NIP Admin wajib tepat 6 digit angka.');
        }

        $pwCheck = SipkmHelper::validatePasswordStrength($password);
        if (! $pwCheck['valid']) {
            return redirect()->back()->withInput()->with('error', implode(' ', $pwCheck['errors']));
        }

        $rules = [
            'nip'         => 'required|exact_length[6]|is_unique[user.nip]',
            'namaLengkap' => 'required|min_length[3]|max_length[60]',
            'email'       => 'required|valid_email|max_length[60]|is_unique[user.email]',
        ];
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $this->validator->getErrors()));
        }

        $this->userModel->insert([
            'idKelompok'     => null,
            'email'          => $email,
            'password'       => password_hash($password, PASSWORD_BCRYPT),
            'namaLengkap'    => $namaLengkap,
            'role'           => 'Admin',
            'nim'            => null,
            'nip'            => $nip,
            'programStudi'   => 'DKKA',
            'kuotaBimbingan' => null,
            'statusAkun'     => 'Aktif',
        ]);

        return redirect()->to(base_url('superadmin/kelola-admin'))
                         ->with('success', "Akun Admin {$namaLengkap} (NIP {$nip}) berhasil ditambahkan.");
    }

    public function editAdmin(int $idUser)
    {
        $admin = $this->userModel->findByUserId($idUser);
        if (! $admin || $admin['role'] !== 'Admin') {
            return redirect()->back()->with('error', 'Data Admin tidak ditemukan.');
        }

        $nip         = preg_replace('/\D/', '', trim((string) $this->request->getPost('nip')));
        $namaLengkap = SipkmHelper::toTitleCaseName((string) $this->request->getPost('namaLengkap'));
        $email       = trim((string) $this->request->getPost('email'));
        $password    = (string) $this->request->getPost('password');

        if (! preg_match('/^\d{6}$/', $nip)) {
            return redirect()->back()->with('error', 'NIP Admin wajib tepat 6 digit angka.');
        }

        if ($password !== '') {
            $pwCheck = SipkmHelper::validatePasswordStrength($password);
            if (! $pwCheck['valid']) {
                return redirect()->back()->with('error', implode(' ', $pwCheck['errors']));
            }
        }

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nip'         => "required|exact_length[6]|is_unique[user.nip,idUser,{$idUser}]",
            'namaLengkap' => 'required|min_length[3]|max_length[60]',
            'email'       => "required|valid_email|max_length[60]|is_unique[user.email,idUser,{$idUser}]",
        ]);
        if (! $validation->run(['nip' => $nip, 'namaLengkap' => $namaLengkap, 'email' => $email])) {
            return redirect()->back()->with('error', implode(' ', $validation->getErrors()));
        }

        $update = [
            'nip'         => $nip,
            'namaLengkap' => $namaLengkap,
            'email'       => $email,
        ];
        if ($password !== '') {
            $update['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        $this->userModel->skipValidation(true)->update($idUser, $update);
        return redirect()->to(base_url('superadmin/kelola-admin'))
                         ->with('success', "Data Admin {$namaLengkap} berhasil diperbarui.");
    }

    public function toggleStatusAdmin(int $idUser)
    {
        $admin = $this->userModel->findByUserId($idUser);
        if (! $admin || $admin['role'] !== 'Admin') {
            return redirect()->back()->with('error', 'Data Admin tidak ditemukan.');
        }

        $newStatus = $admin['statusAkun'] === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $this->userModel->skipValidation(true)->update($idUser, ['statusAkun' => $newStatus]);

        return redirect()->to(base_url('superadmin/kelola-admin'))
                         ->with('success', "Status akun {$admin['namaLengkap']} diubah menjadi {$newStatus}.");
    }

    public function hapusAdmin(int $idUser)
    {
        $admin = $this->userModel->findByUserId($idUser);
        if (! $admin || $admin['role'] !== 'Admin') {
            return redirect()->back()->with('error', 'Data Admin tidak ditemukan.');
        }

        $usedLomba = $this->lombaModel->where('idAdmin', $idUser)->countAllResults();
        $usedTpl   = db_connect()->table('template_penilaian')->where('idAdmin', $idUser)->countAllResults();
        if ($usedLomba > 0 || $usedTpl > 0) {
            return redirect()->back()->with('error', "Akun Admin {$admin['namaLengkap']} tidak dapat dihapus karena masih terhubung ke {$usedLomba} data lomba / {$usedTpl} template penilaian. Gunakan tombol Nonaktifkan Akun.");
        }

        $this->userModel->delete($idUser);
        return redirect()->to(base_url('superadmin/kelola-admin'))
                         ->with('success', "Akun Admin {$admin['namaLengkap']} berhasil dihapus.");
    }

    /**
     * Kelola Dosen Pembimbing (rute SuperAdmin -> view bersama)
     */
    public function kelolaPembimbing()
    {
        $list = $this->userModel->getPembimbingWithKuota(false);

        return view('admin/pembimbing', [
            'title'          => 'Kelola Dosen Pembimbing | SIPKM-DKKA',
            'pageHeading'    => 'Kelola Dosen Pembimbing',
            'pageSubheading' => 'Manajemen akun Dosen Pembimbing, NIP 6 digit, dan kuota kelompok bimbingan',
            'daftarPembimbing' => $list,
            'panelPrefix'    => 'superadmin',
            'rightSummary'   => [
                'title'    => 'Ringkasan Kuota Bimbingan',
                'subtitle' => 'Setiap penambahan kelompok mengurangi sisa kuota pembimbing secara otomatis.',
                'items'    => [
                    ['label' => 'Total Pembimbing', 'value' => count($list) . ' Dosen'],
                    ['label' => 'Pembimbing Aktif', 'value' => count(array_filter($list, fn ($p) => $p['statusAkun'] === 'Aktif')) . ' Dosen'],
                ],
            ],
        ]);
    }

    public function tambahPembimbing()
    {
        $res = $this->createDosenOrPembimbing($this->userModel, 'Pembimbing');
        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function editPembimbing(int $idUser)
    {
        $res = $this->updateDosenOrPembimbing($this->userModel, $idUser, 'Pembimbing');
        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function tambahKuotaPembimbing(int $idUser)
    {
        $user = $this->userModel->findByUserId($idUser);
        if (! $user || $user['role'] !== 'Pembimbing') {
            return redirect()->back()->with('error', 'Data Dosen Pembimbing tidak ditemukan.');
        }

        $newKuota = min(15, max(1, (int) ($user['kuotaBimbingan'] ?? 2) + 1));
        $this->userModel->skipValidation(true)->update($idUser, ['kuotaBimbingan' => $newKuota]);

        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with('success', "Kuota bimbingan {$user['namaLengkap']} ditambah menjadi {$newKuota} kelompok.");
    }

    public function toggleStatusPembimbing(int $idUser)
    {
        $user = $this->userModel->findByUserId($idUser);
        if (! $user || $user['role'] !== 'Pembimbing') {
            return redirect()->back()->with('error', 'Data Dosen Pembimbing tidak ditemukan.');
        }

        $newStatus = $user['statusAkun'] === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $this->userModel->skipValidation(true)->update($idUser, ['statusAkun' => $newStatus]);

        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with('success', "Status {$user['namaLengkap']} diubah menjadi {$newStatus}.");
    }

    public function hapusPembimbing(int $idUser)
    {
        $user = $this->userModel->findByUserId($idUser);
        if (! $user || $user['role'] !== 'Pembimbing') {
            return redirect()->back()->with('error', 'Data Dosen Pembimbing tidak ditemukan.');
        }

        $dipakai = $this->userModel->countBimbinganByPembimbing($idUser);
        if ($dipakai > 0) {
            return redirect()->back()->with('error', "Tidak dapat menghapus karena sedang membimbing {$dipakai} kelompok aktif. Pindahkan pembimbing kelompok dahulu atau nonaktifkan akun.");
        }

        $this->userModel->delete($idUser);
        return redirect()->to(base_url('superadmin/kelola-pembimbing'))
                         ->with('success', "Akun Dosen Pembimbing {$user['namaLengkap']} berhasil dihapus.");
    }
}
