<?php

namespace App\Controllers;

use App\Models\PeninjauanProposalModel;
use App\Models\ProposalPkmModel;
use App\Models\UserModel;

class DosenController extends BaseController
{
    protected UserModel $userModel;
    protected ProposalPkmModel $proposalModel;
    protected PeninjauanProposalModel $peninjauanModel;

    public function __construct()
    {
        $this->userModel       = new UserModel();
        $this->proposalModel   = new ProposalPkmModel();
        $this->peninjauanModel = new PeninjauanProposalModel();
    }

    /**
     * Helper mengubah tautan Google Docs/Drive menjadi URL embed /preview + link asli
     */
    protected function tampilPreviewDocs(?string $url): array
    {
        return $this->convertGoogleDocsPreviewUrl($url);
    }

    /**
     * Dashboard Utama Dosen Peninjau
     */
    public function dashboard()
    {
        $dosen       = $this->getCurrentUser($this->userModel);
        $idDosen     = (int) ($dosen['id_user'] ?? session()->get('id_user'));
        $daftarTugas = $this->peninjauanModel->getTugasByDosenPeninjau($idDosen);

        $countBelum   = count(array_filter($daftarTugas, fn($t) => $t['status_penugasan'] === 'Belum Ditinjau'));
        $countSelesai = count(array_filter($daftarTugas, fn($t) => $t['status_penugasan'] === 'Selesai'));

        return view('dosen/dashboard', [
            'title'         => 'Dashboard Dosen Peninjau | SIPKM-DKKA',
            'pageHeader'    => 'Dashboard Dosen Peninjau',
            'role'          => 'Dosen',
            'activeMenu'    => 'dashboard',
            'userName'      => $dosen['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'dosen'         => $dosen,
            'daftar_tugas'  => $daftarTugas,
            'count_belum'   => $countBelum,
            'count_selesai' => $countSelesai,
            'count_total'   => count($daftarTugas),
        ]);
    }

    /**
     * Daftar Tugas Peninjauan Proposal yang Di-plotting ke Dosen
     */
    public function peninjauan()
    {
        $dosen       = $this->getCurrentUser($this->userModel);
        $idDosen     = (int) ($dosen['id_user'] ?? session()->get('id_user'));
        $daftarTugas = $this->peninjauanModel->getTugasByDosenPeninjau($idDosen);

        $statusFilter = trim((string) ($this->request->getGet('status') ?? ''));
        $skemaFilter  = trim((string) ($this->request->getGet('skema') ?? ''));
        $search       = strtolower(trim((string) ($this->request->getGet('search') ?? '')));

        if ($statusFilter !== '') {
            $daftarTugas = array_filter($daftarTugas, fn($t) => $t['status_penugasan'] === $statusFilter);
        }

        if ($skemaFilter !== '') {
            $daftarTugas = array_filter($daftarTugas, fn($t) => $t['jenis_pkm'] === $skemaFilter);
        }

        if ($search !== '') {
            $daftarTugas = array_filter($daftarTugas, function ($t) use ($search) {
                $haystack = strtolower($t['judul_proposal'] . ' ' . $t['nama_kelompok'] . ' ' . $t['nim_ketua'] . ' ' . $t['jenis_pkm']);
                return str_contains($haystack, $search);
            });
        }

        return view('dosen/peninjauan', [
            'title'         => 'Peninjauan Proposal PKM | SIPKM-DKKA',
            'pageHeader'    => 'Daftar Tugas Peninjauan Proposal',
            'role'          => 'Dosen',
            'activeMenu'    => 'peninjauan',
            'userName'      => $dosen['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'dosen'         => $dosen,
            'daftar_tugas'  => array_values($daftarTugas),
            'status_filter' => $statusFilter,
            'skema_filter'  => $skemaFilter,
            'search'        => $search,
        ]);
    }

    /**
     * Halaman Split-Screen 1-Tab (Kiri: Embed Preview Google Docs, Kanan: Card 1 & Card 2)
     */
    public function detailPeninjauan(int $idPeninjauan)
    {
        $dosen   = $this->getCurrentUser($this->userModel);
        $idDosen = (int) ($dosen['id_user'] ?? session()->get('id_user'));
        $tugas   = $this->peninjauanModel->getDetailPeninjauan($idPeninjauan);

        if (! $tugas) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Penugasan proposal tidak ditemukan.');
        }

        if ((int) $tugas['id_user'] !== $idDosen) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Akses ditolak: Proposal ini tidak di-plotting kepada Anda.');
        }

        $previewDocs = $this->tampilPreviewDocs($tugas['tautan_google_docs']);

        return view('dosen/detail_peninjauan', [
            'title'        => 'Evaluasi Proposal #' . $tugas['id_proposal'] . ' | SIPKM-DKKA',
            'pageHeader'   => 'Peninjauan Proposal PKM (Split-Screen)',
            'role'         => 'Dosen',
            'activeMenu'   => 'peninjauan',
            'userName'     => $dosen['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'dosen'        => $dosen,
            'tugas'        => $tugas,
            'preview_docs' => $previewDocs,
        ]);
    }

    /**
     * Simpan Card 1 (Administrasi) & Card 2 (Substansi) lalu langsung kirim Surat Revisi Digital ke Mahasiswa
     * (Tanpa kirim rekap Drive kembali ke Admin DKKA)
     */
    public function simpanDanKirimRevisi(int $idPeninjauan)
    {
        $idDosen = (int) session()->get('id_user');
        $tugas   = $this->peninjauanModel->find($idPeninjauan);

        if (! $tugas) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Data penugasan proposal tidak ditemukan.');
        }

        if ((int) $tugas['id_user'] !== $idDosen) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Akses ditolak: Anda tidak berwenang menilai proposal ini.');
        }

        $catatanAdmin = trim((string) ($this->request->getPost('catatan_administrasi') ?? $this->request->getPost('catatanAdministrasi') ?? ''));
        $catatanSubs  = trim((string) ($this->request->getPost('catatan_substansi') ?? $this->request->getPost('catatanSubstansi') ?? ''));

        $validation = \Config\Services::validation();
        $validation->setRules([
            'catatan_administrasi' => 'required|min_length[5]',
            'catatan_substansi'    => 'required|min_length[5]',
        ]);

        if (! $validation->run([
            'catatan_administrasi' => $catatanAdmin,
            'catatan_substansi'    => $catatanSubs,
        ])) {
            return redirect()->back()->withInput()->with('error', 'Catatan Card 1 (Administrasi) dan Card 2 (Substansi) wajib diisi minimal 5 karakter.');
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $updatePeninjauan = [
            'catatan_administrasi' => $catatanAdmin,
            'catatan_substansi'    => $catatanSubs,
            'status_penugasan'     => 'Selesai',
            'tgl_selesai_tinjau'   => date('Y-m-d'),
        ];

        // Bentuk Surat Revisi Digital jika belum diajukan/disahkan pembimbing
        if (in_array($tugas['status_surat_revisi'], ['Belum Ada', 'Tersedia'], true)) {
            $updatePeninjauan['status_surat_revisi'] = 'Tersedia';
        }

        $this->peninjauanModel->update($idPeninjauan, $updatePeninjauan);

        $proposal = $this->proposalModel->find($tugas['id_proposal']);
        if ($proposal && in_array($proposal['status_proposal'], ['Diunggah', 'Sedang Ditinjau', 'Perlu Revisi'], true)) {
            $this->proposalModel->update($proposal['id_proposal'], [
                'status_proposal' => 'Perlu Revisi',
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan hasil peninjauan.');
        }

        return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan))
                         ->with('success', 'Card 1 & Card 2 berhasil dikirim ke Mahasiswa. Surat Revisi Digital kini berstatus Tersedia dan status proposal menjadi Perlu Revisi.');
    }
}
