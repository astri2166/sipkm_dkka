<?php

namespace App\Controllers;

use App\Models\InformasiLombaModel;
use App\Models\KelompokPkmModel;
use App\Models\PeninjauanProposalModel;
use App\Models\ProposalPkmModel;
use App\Models\UserModel;

class AdminController extends BaseController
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

    /**
     * Prefix rute dinamis agar Controller & View dapat dipakai Admin maupun SuperAdmin
     */
    private function getModulePrefix(): string
    {
        return session()->get('role') === 'SuperAdmin' ? 'superadmin' : 'admin';
    }

    private function getViewRole(): string
    {
        return session()->get('role') === 'SuperAdmin' ? 'SuperAdmin' : 'Admin';
    }

    /**
     * Dashboard Utama Admin DKKA
     */
    public function dashboard()
    {
        $admin = $this->getCurrentUser($this->userModel);

        $stats = [
            'total_proposal'      => $this->proposalModel->countAllResults(),
            'need_plotting'       => $this->proposalModel->where('status_proposal', 'Diunggah')->countAllResults(),
            'sedang_ditinjau'     => $this->proposalModel->where('status_proposal', 'Sedang Ditinjau')->countAllResults(),
            'perlu_revisi'        => $this->proposalModel->where('status_proposal', 'Perlu Revisi')->countAllResults(),
            'revisi_final_masuk'  => $this->proposalModel->where('status_proposal', 'Revisi Final Diunggah')->countAllResults(),
            'proposal_layak'      => $this->proposalModel->where('status_proposal', 'Layak')->countAllResults(),
            'proposal_tidak_layak'=> $this->proposalModel->where('status_proposal', 'Tidak Layak')->countAllResults(),
            'total_kelompok'      => $this->kelompokModel->countAllResults(),
            'total_mahasiswa'     => $this->userModel->whereIn('role', ['Ketua', 'Member'])->where('status_akun', 'Aktif')->countAllResults(),
            'total_dosen'         => $this->userModel->where('role', 'Dosen')->where('status_akun', 'Aktif')->countAllResults(),
            'total_pembimbing'    => $this->userModel->where('role', 'Pembimbing')->where('status_akun', 'Aktif')->countAllResults(),
            'total_lomba'         => $this->lombaModel->countAllResults(),
        ];

        $sebaranRaw = $this->proposalModel->select('jenis_pkm, COUNT(*) AS total')
                                          ->groupBy('jenis_pkm')
                                          ->findAll();
        $sebaranMap = [];
        foreach ($sebaranRaw as $row) {
            $sebaranMap[strtoupper(trim((string) $row['jenis_pkm']))] = (int) $row['total'];
        }

        $daftar10Skema = [
            'PKM-RE'  => ['nama' => 'Riset Eksakta', 'color' => '#0284c7'],
            'PKM-RSH' => ['nama' => 'Riset Sosial Humaniora', 'color' => '#2563eb'],
            'PKM-K'   => ['nama' => 'Kewirausahaan', 'color' => '#d97706'],
            'PKM-PM'  => ['nama' => 'Pengabdian kepada Masyarakat', 'color' => '#16a34a'],
            'PKM-PI'  => ['nama' => 'Penerapan IPTEK', 'color' => '#0d9488'],
            'PKM-KC'  => ['nama' => 'Karsa Cipta', 'color' => '#7c3aed'],
            'PKM-KI'  => ['nama' => 'Karya Inovatif', 'color' => '#dc2626'],
            'PKM-VGK' => ['nama' => 'Video Gagasan Konstruktif', 'color' => '#9333ea'],
            'PKM-GFT' => ['nama' => 'Gagasan Futuristik Tertulis', 'color' => '#db2777'],
            'PKM-AI'  => ['nama' => 'Artikel Ilmiah', 'color' => '#475569'],
        ];

        $totalProp       = (int) $stats['total_proposal'];
        $sebaran10Bidang = [];
        foreach ($daftar10Skema as $kode => $info) {
            $cnt = $sebaranMap[$kode] ?? 0;
            $sebaran10Bidang[] = [
                'kode'       => $kode,
                'nama'       => $info['nama'],
                'color'      => $info['color'],
                'total'      => $cnt,
                'persentase' => $totalProp > 0 ? round(($cnt / $totalProp) * 100, 1) : 0,
            ];
        }

        return view('admin/dashboard', [
            'title'                    => 'Dashboard Admin DKKA | SIPKM-DKKA',
            'pageHeader'               => 'Dashboard Admin DKKA',
            'role'                     => 'Admin',
            'activeMenu'               => 'dashboard',
            'userName'                 => $admin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'stats'                    => $stats,
            'sebaran_10_bidang'        => $sebaran10Bidang,
            'daftar_proposal_plotting' => $this->proposalModel->getProposalDashboard(10),
            'daftar_dosen'             => $this->userModel->getByRole('Dosen', true),
            'daftar_dosen_with_stats'  => $this->userModel->getDosenWithStats(),
            'daftar_pembimbing_kuota'  => $this->userModel->getPembimbingWithSisaKuota(),
            'daftar_kelompok_ringkas'  => $this->kelompokModel->getKelompokWithDetails(),
            'daftar_lomba_terbaru'     => $this->lombaModel->orderBy('id_lomba', 'DESC')->findAll(4),
        ]);
    }

    // ========================================================================
    // 1. KELOLA DOSEN PENINJAU (role = 'Dosen')
    // ========================================================================

    public function dosen()
    {
        $admin = $this->getCurrentUser($this->userModel);

        return view('admin/dosen', [
            'title'        => 'Kelola Dosen Peninjau | SIPKM-DKKA',
            'pageHeader'   => 'Manajemen Dosen Peninjau PKM',
            'role'         => $this->getViewRole(),
            'routePrefix'  => $this->getModulePrefix(),
            'activeMenu'   => 'dosen',
            'userName'     => $admin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'daftar_dosen' => $this->userModel->getDosenWithStats(),
        ]);
    }

    public function tambahDosen()
    {
        $nip         = trim((string) ($this->request->getPost('nip') ?? $this->request->getPost('nipDosen') ?? ''));
        $namaLengkap = trim((string) ($this->request->getPost('nama_lengkap') ?? $this->request->getPost('namaDosen') ?? ''));
        $username    = trim((string) ($this->request->getPost('username') ?? $nip));
        $email       = trim((string) $this->request->getPost('email'));
        $password    = (string) $this->request->getPost('password');

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nip'          => 'required|min_length[5]|max_length[30]|is_unique[users.nip]',
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => 'required|min_length[4]|max_length[50]|is_unique[users.username]',
            'email'        => 'required|valid_email|max_length[100]|is_unique[users.email]',
            'password'     => 'required|min_length[6]',
        ]);

        if (! $validation->run([
            'nip'          => $nip,
            'nama_lengkap' => $namaLengkap,
            'username'     => $username,
            'email'        => $email,
            'password'     => $password,
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $validation->getErrors()));
        }

        $this->userModel->insert([
            'id_kelompok'     => null,
            'username'        => $username,
            'email'           => $email,
            'password'        => password_hash($password, PASSWORD_BCRYPT),
            'nama_lengkap'    => $namaLengkap,
            'role'            => 'Dosen',
            'nim'             => null,
            'nip'             => $nip,
            'program_studi'   => null,
            'jabatan'         => 'Dosen Peninjau PKM',
            'kuota_bimbingan' => null,
            'status_akun'     => 'Aktif',
        ]);

        return redirect()->to(base_url($this->getModulePrefix() . '/dosen'))
                         ->with('success', "Dosen Peninjau {$namaLengkap} berhasil ditambahkan.");
    }

    public function editDosen(int $idDosen)
    {
        $dosen = $this->userModel->findByUserId($idDosen);
        if (! $dosen || $dosen['role'] !== 'Dosen') {
            return redirect()->back()->with('error', 'Data Dosen Peninjau tidak ditemukan.');
        }

        $nip         = trim((string) ($this->request->getPost('nip') ?? $this->request->getPost('nipDosen') ?? ''));
        $namaLengkap = trim((string) ($this->request->getPost('nama_lengkap') ?? $this->request->getPost('namaDosen') ?? ''));
        $username    = trim((string) ($this->request->getPost('username') ?? $dosen['username']));
        $email       = trim((string) $this->request->getPost('email'));
        $password    = (string) $this->request->getPost('password');

        $rules = [
            'nip'          => "required|min_length[5]|max_length[30]|is_unique[users.nip,id_user,{$idDosen}]",
            'nama_lengkap' => 'required|min_length[3]|max_length[100]',
            'username'     => "required|min_length[4]|max_length[50]|is_unique[users.username,id_user,{$idDosen}]",
            'email'        => "required|valid_email|max_length[100]|is_unique[users.email,id_user,{$idDosen}]",
        ];

        $dataValidate = [
            'nip'          => $nip,
            'nama_lengkap' => $namaLengkap,
            'username'     => $username,
            'email'        => $email,
        ];

        if ($password !== '') {
            $rules['password']        = 'min_length[6]';
            $dataValidate['password'] = $password;
        }

        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        if (! $validation->run($dataValidate)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $validation->getErrors()));
        }

        $updateData = [
            'username'     => $username,
            'email'        => $email,
            'nama_lengkap' => $namaLengkap,
            'nip'          => $nip,
        ];
        if ($password !== '') {
            $updateData['password'] = password_hash($password, PASSWORD_BCRYPT);
        }

        if (! $this->userModel->skipValidation(true)->update($idDosen, $updateData)) {
            return redirect()->back()->withInput()
                             ->with('error', 'Gagal memperbarui data Dosen Peninjau: ' . implode(' ', $this->userModel->errors()));
        }

        return redirect()->to(base_url($this->getModulePrefix() . '/dosen'))
                         ->with('success', "Data Dosen Peninjau {$namaLengkap} berhasil diperbarui.");
    }

    public function toggleStatusDosen(int $idDosen)
    {
        $dosen = $this->userModel->findByUserId($idDosen);
        if (! $dosen || $dosen['role'] !== 'Dosen') {
            return redirect()->back()->with('error', 'Data Dosen Peninjau tidak ditemukan.');
        }

        $newStatus = ($dosen['status_akun'] === 'Aktif') ? 'Nonaktif' : 'Aktif';
        $this->userModel->update($idDosen, ['status_akun' => $newStatus]);

        return redirect()->to(base_url($this->getModulePrefix() . '/dosen'))
                         ->with('success', "Status akun {$dosen['nama_lengkap']} diubah menjadi {$newStatus}.");
    }

    public function detailDosen(int $idDosen)
    {
        $admin = $this->getCurrentUser($this->userModel);
        $dosen = $this->userModel->findByUserId($idDosen);
        if (! $dosen || $dosen['role'] !== 'Dosen') {
            return redirect()->to(base_url($this->getModulePrefix() . '/dosen'))->with('error', 'Data Dosen Peninjau tidak ditemukan.');
        }

        $semuaTugas   = $this->peninjauanModel->getTugasByDosenPeninjau($idDosen);
        $tugasSelesai = array_values(array_filter($semuaTugas, fn($t) => $t['status_penugasan'] === 'Selesai'));

        return view('admin/detail_dosen', [
            'title'               => 'Histori Peninjau: ' . $dosen['nama_lengkap'] . ' | SIPKM-DKKA',
            'pageHeader'          => 'Detail & Histori Dosen Peninjau',
            'role'                => $this->getViewRole(),
            'routePrefix'         => $this->getModulePrefix(),
            'activeMenu'          => 'dosen',
            'userName'            => $admin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'dosen'               => $dosen,
            'tugas_peninjauan'    => $semuaTugas,
            'riwayat_selesai'     => $tugasSelesai,
        ]);
    }

    public function hapusDosen(int $idDosen)
    {
        $dosen = $this->userModel->findByUserId($idDosen);
        if (! $dosen || $dosen['role'] !== 'Dosen') {
            return redirect()->back()->with('error', 'Data Dosen Peninjau tidak ditemukan.');
        }

        $assignedCount = $this->peninjauanModel->where('id_user', $idDosen)->countAllResults();
        if ($assignedCount > 0) {
            return redirect()->back()->with('error', "Dosen ini masih tercatat dalam {$assignedCount} riwayat peninjauan. Nonaktifkan akunnya saja jika tidak bertugas.");
        }

        $this->userModel->delete($idDosen);

        return redirect()->to(base_url($this->getModulePrefix() . '/dosen'))
                         ->with('success', "Akun Dosen Peninjau {$dosen['nama_lengkap']} berhasil dihapus.");
    }

    // ========================================================================
    // 2. KELOLA DOSEN PEMBIMBING (role = 'Pembimbing')
    // ========================================================================

    public function pembimbing()
    {
        $admin = $this->getCurrentUser($this->userModel);

        return view('admin/pembimbing', [
            'title'             => 'Kelola Dosen Pembimbing | SIPKM-DKKA',
            'pageHeader'        => 'Manajemen Dosen Pembimbing PKM',
            'role'              => 'Admin',
            'activeMenu'        => 'pembimbing',
            'userName'          => $admin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'daftar_pembimbing' => $this->userModel->getPembimbingWithSisaKuota('', false),
        ]);
    }

    public function tambahPembimbing()
    {
        $result = $this->createPembimbingAccount($this->userModel);
        return redirect()->to(base_url('admin/pembimbing'))
                         ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function editPembimbing(int $idPembimbing)
    {
        $result = $this->updatePembimbingAccount($this->userModel, $idPembimbing);
        return redirect()->to(base_url('admin/pembimbing'))
                         ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function toggleStatusPembimbing(int $idPembimbing)
    {
        $result = $this->togglePembimbingStatus($this->userModel, $idPembimbing);
        return redirect()->to(base_url('admin/pembimbing'))
                         ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    public function hapusPembimbing(int $idPembimbing)
    {
        $result = $this->deletePembimbingAccount($this->userModel, $idPembimbing);
        return redirect()->to(base_url('admin/pembimbing'))
                         ->with($result['ok'] ? 'success' : 'error', $result['message']);
    }

    // ========================================================================
    // 3. KELOLA KELOMPOK PKM
    // ========================================================================

    public function kelompok()
    {
        $admin        = $this->getCurrentUser($this->userModel);
        $tahunPeriode = trim((string) ($this->request->getGet('periode') ?? ''));
        $jenisPkm     = trim((string) ($this->request->getGet('skema') ?? ''));

        $daftarKelompok = $this->kelompokModel->getKelompokWithDetails($tahunPeriode, $jenisPkm);
        foreach ($daftarKelompok as &$k) {
            $k['anggota'] = $this->userModel->getAnggotaByKelompok((int) $k['id_kelompok']);
        }

        return view('admin/kelompok', [
            'title'             => 'Kelola Kelompok PKM | SIPKM-DKKA',
            'pageHeader'        => 'Pengelolaan Kelompok PKM Mahasiswa',
            'role'              => $this->getViewRole(),
            'routePrefix'       => $this->getModulePrefix(),
            'activeMenu'        => 'kelompok',
            'userName'          => $admin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'daftar_kelompok'   => $daftarKelompok,
            'daftar_pembimbing' => $this->userModel->getPembimbingWithSisaKuota($tahunPeriode, true),
            'filter_periode'    => $tahunPeriode,
            'filter_skema'      => $jenisPkm,
        ]);
    }

    /**
     * Edit Kelompok PKM termasuk penggantian Dosen Pembimbing dengan validasi kuota
     */
    public function updateKelompok(int $idKelompok)
    {
        $kelompok = $this->kelompokModel->find($idKelompok);
        if (! $kelompok) {
            return redirect()->back()->with('error', 'Kelompok PKM tidak ditemukan.');
        }

        $namaKelompok = trim((string) $this->request->getPost('nama_kelompok'));
        $tahunPeriode = trim((string) ($this->request->getPost('tahun_periode') ?? $kelompok['tahun_periode']));
        $idPembimbing = (int) ($this->request->getPost('id_user') ?? $this->request->getPost('id_pembimbing'));

        if ($namaKelompok === '' || $tahunPeriode === '' || $idPembimbing <= 0) {
            return redirect()->back()->withInput()->with('error', 'Nama kelompok, tahun periode, dan Dosen Pembimbing wajib diisi.');
        }

        $quotaInfo = $this->userModel->getSinglePembimbingQuota($idPembimbing, $tahunPeriode, $idKelompok);
        if (! $quotaInfo['found'] || $quotaInfo['pembimbing']['status_akun'] !== 'Aktif') {
            return redirect()->back()->withInput()->with('error', 'Dosen Pembimbing tidak ditemukan atau berstatus nonaktif.');
        }

        if ($quotaInfo['sisa_kuota'] <= 0) {
            return redirect()->back()->withInput()->with('error', "Kuota Dosen Pembimbing sudah penuh (maks. {$quotaInfo['kuota_maks']} kelompok).");
        }

        $this->kelompokModel->update($idKelompok, [
            'id_user'       => $idPembimbing,
            'nama_kelompok' => $namaKelompok,
            'tahun_periode' => $tahunPeriode,
        ]);

        return redirect()->to(base_url($this->getModulePrefix() . '/kelompok'))
                         ->with('success', "Data kelompok {$namaKelompok} dan Dosen Pembimbing berhasil diperbarui.");
    }

    /**
     * Hapus Kelompok PKM sekaligus reset users.id_kelompok = NULL & role = 'Member'
     */
    public function hapusKelompok(int $idKelompok)
    {
        $kelompok = $this->kelompokModel->find($idKelompok);
        if (! $kelompok) {
            return redirect()->back()->with('error', 'Kelompok tidak ditemukan.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $this->userModel->resetKelompokUsers($idKelompok);

        $proposal = $this->proposalModel->findByKelompokId($idKelompok);
        if ($proposal) {
            $this->peninjauanModel->where('id_proposal', $proposal['id_proposal'])->delete();
            $this->proposalModel->delete($proposal['id_proposal']);
        }

        $this->kelompokModel->delete($idKelompok);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat membubarkan kelompok.');
        }

        return redirect()->to(base_url($this->getModulePrefix() . '/kelompok'))
                         ->with('success', "Kelompok {$kelompok['nama_kelompok']} berhasil dibubarkan dan seluruh anggota dikembalikan ke status bebas.");
    }

    /**
     * Hapus 1 Anggota dari Kelompok PKM (atas permintaan mahasiswa ke Admin/SuperAdmin)
     */
    public function hapusAnggotaKelompok(int $idKelompok, int $idUser)
    {
        $kelompok = $this->kelompokModel->find($idKelompok);
        $user     = $this->userModel->findByUserId($idUser);

        if (! $kelompok || ! $user || (int) $user['id_kelompok'] !== $idKelompok) {
            return redirect()->back()->with('error', 'Data anggota atau kelompok tidak valid.');
        }

        if ($user['role'] === 'Ketua') {
            return redirect()->back()->with('error', 'Ketua kelompok tidak dapat dihapus satuan. Gunakan tombol Bubarkan Kelompok jika tim dibatalkan.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $this->userModel->update($idUser, [
            'id_kelompok' => null,
            'role'        => 'Member',
        ]);

        $sisaAnggota = count($this->userModel->getAnggotaByKelompok($idKelompok));
        $this->kelompokModel->update($idKelompok, [
            'jumlah_anggota' => max(1, $sisaAnggota),
        ]);

        $db->transComplete();

        return redirect()->to(base_url($this->getModulePrefix() . '/kelompok'))
                         ->with('success', "Mahasiswa {$user['nama_lengkap']} (NIM: {$user['nim']}) berhasil dihapus dari keanggotaan kelompok {$kelompok['nama_kelompok']}.");
    }

    public function resetPasswordMahasiswa()
    {
        $idUser = (int) $this->request->getPost('id_user');
        $user   = $this->userModel->findByUserId($idUser);

        if (! $user || ! in_array($user['role'], ['Ketua', 'Member'], true)) {
            return redirect()->back()->with('error', 'Data akun mahasiswa tidak valid.');
        }

        $passwordBaru = trim((string) $this->request->getPost('password_baru'));
        if ($passwordBaru === '') {
            $passwordBaru = 'password123';
        }

        if (strlen($passwordBaru) < 6) {
            return redirect()->back()->with('error', 'Password baru minimal 6 karakter.');
        }

        $this->userModel->resetUserPassword($idUser, $passwordBaru);

        return redirect()->to(base_url($this->getModulePrefix() . '/kelompok'))
                         ->with('success', "Password mahasiswa {$user['nama_lengkap']} (NIM: {$user['nim']}) berhasil direset menjadi: \"{$passwordBaru}\"");
    }

    // ========================================================================
    // 4. KELOLA PROPOSAL PKM (3 TAB TERPISAH)
    // ========================================================================

    public function proposal()
    {
        $admin     = $this->getCurrentUser($this->userModel);
        $activeTab = trim((string) ($this->request->getGet('tab') ?? 'awal'));
        if (! in_array($activeTab, ['awal', 'revisi', 'kelayakan'], true)) {
            $activeTab = 'awal';
        }

        return view('admin/kelola_proposal', [
            'title'                   => 'Kelola Proposal PKM (3 Tahap) | SIPKM-DKKA',
            'pageHeader'              => 'Pengelolaan Proposal PKM & Penetapan Kelayakan',
            'role'                    => $this->getViewRole(),
            'routePrefix'             => $this->getModulePrefix(),
            'activeMenu'              => 'proposal',
            'userName'                => $admin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'active_tab'              => $activeTab,
            'tab_proposal_awal'       => $this->proposalModel->getTab1ProposalAwal(),
            'tab_revisi_final'        => $this->proposalModel->getTab2RevisiFinal(),
            'tab_penetapan_kelayakan' => $this->proposalModel->getTab3PenetapanKelayakan(),
            'daftar_dosen'            => $this->userModel->getByRole('Dosen', true),
        ]);
    }

    /**
     * Tab 1: Plotting Dosen Peninjau (role = 'Dosen') ke Proposal Awal
     */
    public function plottingDosenPeninjau()
    {
        $idProposal = (int) ($this->request->getPost('id_proposal') ?? $this->request->getPost('idProposal'));
        $idDosen    = (int) ($this->request->getPost('id_user') ?? $this->request->getPost('idDosen'));

        if ($idProposal <= 0 || $idDosen <= 0) {
            return redirect()->back()->with('error', 'Mohon pilih proposal dan Dosen Peninjau dengan lengkap.');
        }

        $dosen    = $this->userModel->findByUserId($idDosen);
        $proposal = $this->proposalModel->find($idProposal);

        if (! $dosen || $dosen['role'] !== 'Dosen' || $dosen['status_akun'] !== 'Aktif' || ! $proposal) {
            return redirect()->back()->with('error', 'Data proposal atau Dosen Peninjau tidak valid.');
        }

        $peninjauan = $this->peninjauanModel->findByProposalId($idProposal);
        if ($peninjauan) {
            $this->peninjauanModel->update($peninjauan['id_peninjauan'], [
                'id_user'             => $idDosen,
                'status_penugasan'    => 'Belum Ditinjau',
                'status_surat_revisi' => 'Belum Ada',
                'tgl_penugasan'       => date('Y-m-d'),
                'tgl_selesai_tinjau'  => null,
            ]);
        } else {
            $this->peninjauanModel->insert([
                'id_proposal'         => $idProposal,
                'id_user'             => $idDosen,
                'status_penugasan'    => 'Belum Ditinjau',
                'status_surat_revisi' => 'Belum Ada',
                'tgl_penugasan'       => date('Y-m-d'),
            ]);
        }

        if ($proposal['status_proposal'] === 'Diunggah') {
            $this->proposalModel->update($idProposal, ['status_proposal' => 'Sedang Ditinjau']);
        }

        $redirectTo = trim((string) $this->request->getPost('redirect_to'));
        $targetUrl  = $redirectTo !== '' ? $redirectTo : base_url($this->getModulePrefix() . '/proposal?tab=awal');

        return redirect()->to($targetUrl)
                         ->with('success', "Proposal #{$idProposal} berhasil di-plotting ke Dosen Peninjau {$dosen['nama_lengkap']}.");
    }

    /**
     * Tab 1: Plotting Massal ke Satu Dosen Peninjau
     */
    public function bulkPlottingDosen()
    {
        $idDosen     = (int) ($this->request->getPost('id_user') ?? $this->request->getPost('idDosen'));
        $selectedRaw = $this->request->getPost('selectedProposals');
        $proposals   = is_array($selectedRaw) ? $selectedRaw : explode(',', (string) $selectedRaw);
        $proposals   = array_values(array_filter(array_map('intval', $proposals)));

        if ($idDosen <= 0 || empty($proposals)) {
            return redirect()->back()->with('error', 'Pilih minimal satu proposal dan tentukan Dosen Peninjau.');
        }

        $dosen = $this->userModel->findByUserId($idDosen);
        if (! $dosen || $dosen['role'] !== 'Dosen' || $dosen['status_akun'] !== 'Aktif') {
            return redirect()->back()->with('error', 'Dosen Peninjau tidak valid atau nonaktif.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        foreach ($proposals as $idProp) {
            $prop = $this->proposalModel->find($idProp);
            if (! $prop) {
                continue;
            }

            $peninjauan = $this->peninjauanModel->findByProposalId($idProp);
            if ($peninjauan) {
                $this->peninjauanModel->update($peninjauan['id_peninjauan'], [
                    'id_user'             => $idDosen,
                    'status_penugasan'    => 'Belum Ditinjau',
                    'status_surat_revisi' => 'Belum Ada',
                    'tgl_penugasan'       => date('Y-m-d'),
                    'tgl_selesai_tinjau'  => null,
                ]);
            } else {
                $this->peninjauanModel->insert([
                    'id_proposal'         => $idProp,
                    'id_user'             => $idDosen,
                    'status_penugasan'    => 'Belum Ditinjau',
                    'status_surat_revisi' => 'Belum Ada',
                    'tgl_penugasan'       => date('Y-m-d'),
                ]);
            }

            if ($prop['status_proposal'] === 'Diunggah') {
                $this->proposalModel->update($idProp, ['status_proposal' => 'Sedang Ditinjau']);
            }
        }

        $db->transComplete();

        return redirect()->to(base_url($this->getModulePrefix() . '/proposal?tab=awal'))
                         ->with('success', count($proposals) . " proposal berhasil di-plotting ke {$dosen['nama_lengkap']}.");
    }

    /**
     * Tab 3: Penetapan Kelayakan Akhir Proposal (Layak / Tidak Layak)
     */
    public function updateStatusProposal()
    {
        $idProposal     = (int) ($this->request->getPost('id_proposal') ?? $this->request->getPost('idProposal'));
        $statusProposal = trim((string) ($this->request->getPost('status_proposal') ?? $this->request->getPost('statusProposal')));

        if (! in_array($statusProposal, ['Layak', 'Tidak Layak'], true)) {
            return redirect()->back()->with('error', 'Status kelayakan akhir hanya boleh Layak atau Tidak Layak.');
        }

        $proposal = $this->proposalModel->find($idProposal);
        if (! $proposal) {
            return redirect()->back()->with('error', 'Data proposal tidak ditemukan.');
        }

        if (! in_array($proposal['status_proposal'], ['Revisi Final Diunggah', 'Layak', 'Tidak Layak'], true)) {
            return redirect()->back()->with('error', 'Kelayakan hanya dapat ditetapkan setelah mahasiswa mengunggah Revisi Final.');
        }

        $this->proposalModel->update($idProposal, [
            'status_proposal' => $statusProposal,
        ]);

        return redirect()->to(base_url($this->getModulePrefix() . '/proposal?tab=kelayakan'))
                         ->with('success', "Penetapan Kelayakan: Proposal #{$idProposal} resmi ditetapkan sebagai {$statusProposal}.");
    }

    // ========================================================================
    // 5. KELOLA INFORMASI LOMBA (CRUD dengan id_user = session('id_user'))
    // ========================================================================

    public function lomba()
    {
        $admin = $this->getCurrentUser($this->userModel);

        return view('admin/lomba', [
            'title'        => 'Kelola Papan Informasi Lomba | SIPKM-DKKA',
            'pageHeader'   => 'Manajemen Papan Informasi Lomba',
            'role'         => $this->getViewRole(),
            'routePrefix'  => $this->getModulePrefix(),
            'activeMenu'   => 'lomba',
            'userName'     => $admin['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'daftar_lomba' => $this->lombaModel->getActiveLomba(),
        ]);
    }

    public function tambahLomba()
    {
        $idUser = (int) session()->get('id_user');

        $rules = [
            'judul_lomba'      => 'required|min_length[5]|max_length[200]',
            'kategori_lomba'   => 'required|max_length[100]',
            'deskripsi_lomba'  => 'required',
            'timeline_mulai'   => 'required|valid_date[Y-m-d]',
            'timeline_selesai' => 'required|valid_date[Y-m-d]',
            'poster'           => 'permit_empty|max_size[poster,2048]|ext_in[poster,jpg,jpeg,png,webp]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|is_image[poster]',
        ];

        $input = [
            'judul_lomba'      => trim((string) ($this->request->getPost('judul_lomba') ?? $this->request->getPost('judulLomba'))),
            'kategori_lomba'   => trim((string) ($this->request->getPost('kategori_lomba') ?? $this->request->getPost('kategoriLomba'))),
            'deskripsi_lomba'  => trim((string) ($this->request->getPost('deskripsi_lomba') ?? $this->request->getPost('deskripsiLomba'))),
            'timeline_mulai'   => trim((string) ($this->request->getPost('timeline_mulai') ?? $this->request->getPost('timelineMulai'))),
            'timeline_selesai' => trim((string) ($this->request->getPost('timeline_selesai') ?? $this->request->getPost('timelineSelesai'))),
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        if (! $validation->run($input)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $validation->getErrors()));
        }

        $posterName = null;
        $filePoster = $this->request->getFile('poster');
        if ($filePoster && $filePoster->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $filePoster->isValid() || $filePoster->hasMoved()) {
                return redirect()->back()->withInput()->with('error', 'File poster tidak valid.');
            }
            $uploadDir = FCPATH . 'assets/uploads/poster';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $posterName = $filePoster->getRandomName();
            $filePoster->move($uploadDir, $posterName);
        }

        $this->lombaModel->insert(array_merge($input, [
            'id_user'       => $idUser,
            'poster_banner' => $posterName,
        ]));

        return redirect()->to(base_url($this->getModulePrefix() . '/lomba'))
                         ->with('success', 'Informasi lomba baru berhasil dipublikasikan.');
    }

    public function editLomba(int $idLomba)
    {
        $lomba = $this->lombaModel->find($idLomba);
        if (! $lomba) {
            return redirect()->back()->with('error', 'Informasi lomba tidak ditemukan.');
        }

        $rules = [
            'judul_lomba'      => 'required|min_length[5]|max_length[200]',
            'kategori_lomba'   => 'required|max_length[100]',
            'deskripsi_lomba'  => 'required',
            'timeline_mulai'   => 'required|valid_date[Y-m-d]',
            'timeline_selesai' => 'required|valid_date[Y-m-d]',
            'poster'           => 'permit_empty|max_size[poster,2048]|ext_in[poster,jpg,jpeg,png,webp]|mime_in[poster,image/jpg,image/jpeg,image/png,image/webp]|is_image[poster]',
        ];

        $input = [
            'judul_lomba'      => trim((string) ($this->request->getPost('judul_lomba') ?? $this->request->getPost('judulLomba'))),
            'kategori_lomba'   => trim((string) ($this->request->getPost('kategori_lomba') ?? $this->request->getPost('kategoriLomba'))),
            'deskripsi_lomba'  => trim((string) ($this->request->getPost('deskripsi_lomba') ?? $this->request->getPost('deskripsiLomba'))),
            'timeline_mulai'   => trim((string) ($this->request->getPost('timeline_mulai') ?? $this->request->getPost('timelineMulai'))),
            'timeline_selesai' => trim((string) ($this->request->getPost('timeline_selesai') ?? $this->request->getPost('timelineSelesai'))),
        ];

        $validation = \Config\Services::validation();
        $validation->setRules($rules);
        if (! $validation->run($input)) {
            return redirect()->back()->withInput()->with('error', implode(' ', $validation->getErrors()));
        }

        $posterName = $lomba['poster_banner'];
        $filePoster = $this->request->getFile('poster');
        if ($filePoster && $filePoster->getError() !== UPLOAD_ERR_NO_FILE) {
            if (! $filePoster->isValid() || $filePoster->hasMoved()) {
                return redirect()->back()->withInput()->with('error', 'File poster tidak valid.');
            }
            $uploadDir = FCPATH . 'assets/uploads/poster';
            if (! is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $newName = $filePoster->getRandomName();
            $filePoster->move($uploadDir, $newName);

            if (! empty($posterName) && is_file($uploadDir . DIRECTORY_SEPARATOR . $posterName)) {
                @unlink($uploadDir . DIRECTORY_SEPARATOR . $posterName);
            }
            $posterName = $newName;
        }

        $this->lombaModel->update($idLomba, array_merge($input, [
            'poster_banner' => $posterName,
        ]));

        return redirect()->to(base_url($this->getModulePrefix() . '/lomba'))
                         ->with('success', 'Informasi lomba berhasil diperbarui.');
    }

    public function hapusLomba(int $idLomba)
    {
        $lomba = $this->lombaModel->find($idLomba);
        if (! $lomba) {
            return redirect()->back()->with('error', 'Informasi lomba tidak ditemukan.');
        }

        if (! empty($lomba['poster_banner'])) {
            $posterPath = FCPATH . 'assets/uploads/poster/' . $lomba['poster_banner'];
            if (is_file($posterPath)) {
                @unlink($posterPath);
            }
        }

        $this->lombaModel->delete($idLomba);

        return redirect()->to(base_url($this->getModulePrefix() . '/lomba'))
                         ->with('success', "Informasi lomba {$lomba['judul_lomba']} berhasil dihapus.");
    }
}
