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

        $previewDocs   = $this->tampilPreviewDocs($tugas['tautan_google_docs']);
        $daftarAnggota = $this->userModel->getAnggotaByKelompok((int) $tugas['id_kelompok']);
        $adminForm     = PeninjauanProposalModel::parseCatatanAdministrasi($tugas['catatan_administrasi'] ?? '');
        $jenisPkm      = (string) ($tugas['jenis_pkm'] ?? 'PKM-RE');
        $rubrikSubs    = PeninjauanProposalModel::getSubstansiRubrikBySkema($jenisPkm);
        $subsForm      = PeninjauanProposalModel::parseCatatanSubstansi($tugas['catatan_substansi'] ?? '', $jenisPkm);

        return view('dosen/detail_peninjauan', [
            'title'              => 'Evaluasi Proposal #' . $tugas['id_proposal'] . ' | SIPKM-DKKA',
            'pageHeader'         => 'Peninjauan Proposal PKM (Split-Screen)',
            'role'               => 'Dosen',
            'activeMenu'         => 'peninjauan',
            'userName'           => $dosen['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'dosen'              => $dosen,
            'tugas'              => $tugas,
            'preview_docs'       => $previewDocs,
            'daftar_anggota'     => $daftarAnggota,
            'aspek_administrasi' => PeninjauanProposalModel::ASPEK_ADMINISTRASI,
            'admin_form'         => $adminForm,
            'rubrik_substansi'   => $rubrikSubs,
            'skor_substansi'     => PeninjauanProposalModel::SKOR_SUBSTANSI,
            'substansi_form'     => $subsForm,
        ]);
    }

    /**
     * Validasi kepemilikan penugasan oleh Dosen Peninjau yang sedang login.
     */
    private function findOwnedPeninjauan(int $idPeninjauan): ?array
    {
        $idDosen = (int) session()->get('id_user');
        $tugas   = $this->peninjauanModel->find($idPeninjauan);

        if (! $tugas || (int) $tugas['id_user'] !== $idDosen) {
            return null;
        }

        return $tugas;
    }

    /**
     * Bangun teks penilaian administrasi (Card 1) dari input formulir 29 aspek.
     *
     * @return array{ok: bool, value: string, error: string}
     */
    private function buildCatatanAdministrasiFromRequest(array $dosen): array
    {
        $bidangIlmu   = trim((string) $this->request->getPost('bidang_ilmu'));
        $adminChecks  = (array) ($this->request->getPost('admin_check') ?? []);
        $adminNotes   = (array) ($this->request->getPost('admin_note') ?? []);
        $semuaSesuai  = (string) ($this->request->getPost('admin_semua_sesuai') ?? '') === '1';
        $catatanExtra = trim((string) ($this->request->getPost('catatan_tambahan') ?? ''));
        $legacyAdmin  = trim((string) ($this->request->getPost('catatan_administrasi') ?? $this->request->getPost('catatanAdministrasi') ?? ''));

        $checkedCount = 0;
        foreach ($adminChecks as $val) {
            if ($val) {
                $checkedCount++;
            }
        }

        if ($checkedCount === 0 && ! $semuaSesuai && strlen($catatanExtra) < 5 && strlen($legacyAdmin) < 5) {
            return [
                'ok'    => false,
                'value' => '',
                'error' => 'Pada Card 1 (Administrasi), centang minimal 1 aspek kesalahan, atau centang "Semua 29 Aspek Sesuai", atau isi Catatan Tambahan minimal 5 karakter.',
            ];
        }

        if ($checkedCount > 0 || $semuaSesuai || $catatanExtra !== '') {
            $value = PeninjauanProposalModel::formatCatatanAdministrasi(
                [
                    'bidang_ilmu' => $bidangIlmu,
                    'reviewer'    => $dosen['nama_lengkap'] ?? session()->get('nama_lengkap') ?? 'Reviewer',
                    'tanggal'     => date('d M Y'),
                ],
                $adminChecks,
                $adminNotes,
                $catatanExtra,
                $semuaSesuai && $checkedCount === 0
            );
        } else {
            $value = $legacyAdmin;
        }

        return ['ok' => true, 'value' => $value, 'error' => ''];
    }

    /**
     * Bangun teks penilaian substansi (Card 2) dari rubrik dinamis sesuai skema PKM.
     *
     * @return array{ok: bool, value: string, error: string}
     */
    private function buildCatatanSubstansiFromRequest(array $dosen, string $jenisPkm): array
    {
        $rubrik       = PeninjauanProposalModel::getSubstansiRubrikBySkema($jenisPkm);
        $subsScores   = (array) ($this->request->getPost('subs_skor') ?? []);
        $subsNotes    = (array) ($this->request->getPost('subs_note') ?? []);
        $subsKomentar = trim((string) ($this->request->getPost('subs_komentar') ?? ''));
        $legacySubs   = trim((string) ($this->request->getPost('catatan_substansi') ?? $this->request->getPost('catatanSubstansi') ?? ''));

        if (! empty($subsScores)) {
            $validSkorKeys = array_keys(PeninjauanProposalModel::SKOR_SUBSTANSI);
            foreach ($rubrik as $item) {
                $k    = $item['key'];
                $skor = (int) ($subsScores[$k] ?? 0);
                if (! in_array($skor, $validSkorKeys, true)) {
                    return [
                        'ok'    => false,
                        'value' => '',
                        'error' => "Mohon pilih Skor (1, 2, 3, 5, 6, atau 7) untuk kriteria substansi: {$item['kriteria']}.",
                    ];
                }
            }

            if (strlen($subsKomentar) < 5) {
                return [
                    'ok'    => false,
                    'value' => '',
                    'error' => 'Komentar Substansi pada Card 2 wajib diisi minimal 5 karakter.',
                ];
            }

            $value = PeninjauanProposalModel::formatCatatanSubstansi(
                $jenisPkm,
                [
                    'reviewer' => $dosen['nama_lengkap'] ?? session()->get('nama_lengkap') ?? 'Reviewer',
                    'tanggal'  => date('d M Y'),
                ],
                $subsScores,
                $subsNotes,
                $subsKomentar
            );

            return ['ok' => true, 'value' => $value, 'error' => ''];
        }

        $validation = \Config\Services::validation();
        $validation->setRules(['catatan_substansi' => 'required|min_length[5]']);
        if (! $validation->run(['catatan_substansi' => $legacySubs])) {
            return [
                'ok'    => false,
                'value' => '',
                'error' => 'Skor & Komentar Card 2 (Substansi) wajib diisi lengkap.',
            ];
        }

        return ['ok' => true, 'value' => $legacySubs, 'error' => ''];
    }

    /**
     * Simpan sementara Card 1 (Administrasi) saja tanpa mengirim ke Mahasiswa.
     */
    public function simpanAdministrasi(int $idPeninjauan)
    {
        $tugas = $this->findOwnedPeninjauan($idPeninjauan);
        if (! $tugas) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Data penugasan proposal tidak ditemukan atau bukan kewenangan Anda.');
        }

        $dosen = $this->getCurrentUser($this->userModel) ?? [];
        $res   = $this->buildCatatanAdministrasiFromRequest($dosen);
        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['error']);
        }

        $this->peninjauanModel->update($idPeninjauan, [
            'catatan_administrasi' => $res['value'],
        ]);

        return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan . '#card-substansi'))
                         ->with('success', 'Penilaian Administrasi (Card 1) berhasil disimpan.');
    }

    /**
     * Simpan sementara Card 2 (Substansi) saja tanpa mengirim ke Mahasiswa.
     */
    public function simpanSubstansi(int $idPeninjauan)
    {
        $tugas = $this->findOwnedPeninjauan($idPeninjauan);
        if (! $tugas) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Data penugasan proposal tidak ditemukan atau bukan kewenangan Anda.');
        }

        $dosen    = $this->getCurrentUser($this->userModel) ?? [];
        $proposal = $this->proposalModel->find($tugas['id_proposal']);
        $jenisPkm = (string) ($proposal['jenis_pkm'] ?? 'PKM-RE');

        $res = $this->buildCatatanSubstansiFromRequest($dosen, $jenisPkm);
        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['error']);
        }

        $this->peninjauanModel->update($idPeninjauan, [
            'catatan_substansi' => $res['value'],
        ]);

        return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan . '#card-kirim'))
                         ->with('success', 'Penilaian Substansi (Card 2) berhasil disimpan.');
    }

    /**
     * Finalisasi & Kirim hasil review Card 1 + Card 2 yang sudah disimpan ke Mahasiswa.
     */
    public function kirimKeMahasiswa(int $idPeninjauan)
    {
        $tugas = $this->findOwnedPeninjauan($idPeninjauan);
        if (! $tugas) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Data penugasan proposal tidak ditemukan atau bukan kewenangan Anda.');
        }

        if (trim((string) ($tugas['catatan_administrasi'] ?? '')) === '') {
            return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan . '#card-administrasi'))
                             ->with('error', 'Penilaian Administrasi (Card 1) belum disimpan. Silakan klik Simpan Administrasi terlebih dahulu.');
        }

        if (trim((string) ($tugas['catatan_substansi'] ?? '')) === '') {
            return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan . '#card-substansi'))
                             ->with('error', 'Penilaian Substansi (Card 2) belum disimpan. Silakan klik Simpan Substansi terlebih dahulu.');
        }

        $proposal = $this->proposalModel->find($tugas['id_proposal']);
        $db       = \Config\Database::connect();
        $db->transStart();

        $updatePeninjauan = [
            'status_penugasan'   => 'Selesai',
            'tgl_selesai_tinjau' => date('Y-m-d'),
        ];

        if (in_array($tugas['status_surat_revisi'], ['Belum Ada', 'Tersedia'], true)) {
            $updatePeninjauan['status_surat_revisi'] = 'Tersedia';
        }

        $this->peninjauanModel->update($idPeninjauan, $updatePeninjauan);

        if ($proposal && in_array($proposal['status_proposal'], ['Diunggah', 'Sedang Ditinjau', 'Perlu Revisi'], true)) {
            $this->proposalModel->update($proposal['id_proposal'], [
                'status_proposal' => 'Perlu Revisi',
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('error', 'Gagal mengirim hasil review ke mahasiswa.');
        }

        return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan))
                         ->with('success', 'Yakin & Terkirim! Card 1 (Administrasi) dan Card 2 (Substansi) berhasil dikirim ke Mahasiswa. Surat Revisi Digital kini Tersedia.');
    }

    /**
     * Endpoint gabungan (legacy fallback) simpan Card 1 & Card 2 lalu kirim langsung.
     */
    public function simpanDanKirimRevisi(int $idPeninjauan)
    {
        $tugas = $this->findOwnedPeninjauan($idPeninjauan);
        if (! $tugas) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Data penugasan proposal tidak ditemukan atau Anda tidak berwenang.');
        }

        $dosen    = $this->getCurrentUser($this->userModel) ?? [];
        $proposal = $this->proposalModel->find($tugas['id_proposal']);
        $jenisPkm = (string) ($proposal['jenis_pkm'] ?? 'PKM-RE');

        $resAdmin = $this->buildCatatanAdministrasiFromRequest($dosen);
        if (! $resAdmin['ok']) {
            return redirect()->back()->withInput()->with('error', $resAdmin['error']);
        }

        $resSubs = $this->buildCatatanSubstansiFromRequest($dosen, $jenisPkm);
        if (! $resSubs['ok']) {
            return redirect()->back()->withInput()->with('error', $resSubs['error']);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $updatePeninjauan = [
            'catatan_administrasi' => $resAdmin['value'],
            'catatan_substansi'    => $resSubs['value'],
            'status_penugasan'     => 'Selesai',
            'tgl_selesai_tinjau'   => date('Y-m-d'),
        ];

        if (in_array($tugas['status_surat_revisi'], ['Belum Ada', 'Tersedia'], true)) {
            $updatePeninjauan['status_surat_revisi'] = 'Tersedia';
        }

        $this->peninjauanModel->update($idPeninjauan, $updatePeninjauan);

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
