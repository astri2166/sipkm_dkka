<?php

namespace App\Controllers;

use App\Models\KelompokPkmModel;
use App\Models\PeninjauanProposalModel;
use App\Models\ProposalPkmModel;
use App\Models\UserModel;

class MahasiswaController extends BaseController
{
    protected UserModel $userModel;
    protected KelompokPkmModel $kelompokModel;
    protected ProposalPkmModel $proposalModel;
    protected PeninjauanProposalModel $peninjauanModel;

    public function __construct()
    {
        $this->userModel       = new UserModel();
        $this->kelompokModel   = new KelompokPkmModel();
        $this->proposalModel   = new ProposalPkmModel();
        $this->peninjauanModel = new PeninjauanProposalModel();
    }

    /**
     * Sinkronisasi sesi mahasiswa dengan data terbaru di tabel users
     */
    private function syncMahasiswaSession(): ?array
    {
        $mhs = $this->getCurrentUser($this->userModel);
        if ($mhs) {
            session()->set([
                'role'        => $mhs['role'],
                'id_kelompok' => $mhs['id_kelompok'] ? (int) $mhs['id_kelompok'] : null,
            ]);
        }
        return $mhs;
    }

    /**
     * Dashboard Utama Mahasiswa (Ketua & Member)
     */
    public function dashboard()
    {
        $mhs        = $this->syncMahasiswaSession();
        $idKelompok = $mhs['id_kelompok'] ?? null;

        $kelompok      = null;
        $daftarAnggota = [];
        $proposal      = null;
        $peninjauan    = null;

        if (! empty($idKelompok)) {
            $kelompok      = $this->kelompokModel->findDetailById((int) $idKelompok);
            $daftarAnggota = $this->userModel->getAnggotaByKelompok((int) $idKelompok);
            $proposal      = $this->proposalModel->getDualTrackingByKelompok((int) $idKelompok);
            if ($proposal && ! empty($proposal['id_peninjauan'])) {
                $peninjauan = $this->peninjauanModel->find((int) $proposal['id_peninjauan']);
            }
        }

        return view('mahasiswa/dashboard', [
            'title'          => 'Dashboard Mahasiswa | SIPKM-DKKA',
            'pageHeader'     => 'Dashboard Mahasiswa',
            'role'           => $mhs['role'] ?? 'Member',
            'is_ketua'       => ($mhs['role'] ?? '') === 'Ketua',
            'activeMenu'     => 'dashboard',
            'userName'       => $mhs['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'mahasiswa'      => $mhs,
            'has_kelompok'   => ! empty($kelompok),
            'has_proposal'   => ! empty($proposal),
            'kelompok'       => $kelompok,
            'daftar_anggota' => $daftarAnggota,
            'proposal'       => $proposal,
            'peninjauan'     => $peninjauan,
        ]);
    }

    /**
     * Halaman Pembentukan & Data Kelompok PKM (beserta pilihan Dosen Pembimbing & sisa kuota)
     */
    public function kelompok()
    {
        $mhs        = $this->syncMahasiswaSession();
        $idKelompok = $mhs['id_kelompok'] ?? null;

        $kelompok      = null;
        $daftarAnggota = [];
        $kodeKelompok  = '-';

        if (! empty($idKelompok)) {
            $kelompok      = $this->kelompokModel->findDetailById((int) $idKelompok);
            $daftarAnggota = $this->userModel->getAnggotaByKelompok((int) $idKelompok);
            if ($kelompok) {
                $kodeKelompok = 'PKM-UBL-' . $kelompok['tahun_periode'] . '-K' . $kelompok['id_kelompok'];
            }
        }

        $tahunAktif       = date('Y');
        $daftarPembimbing = $this->userModel->getPembimbingWithSisaKuota($tahunAktif, true);
        $daftarMahasiswa  = $this->userModel->getAllMahasiswaWithKelompok((int) $mhs['id_user']);

        return view('mahasiswa/kelompok', [
            'title'              => 'Data Kelompok PKM | SIPKM-DKKA',
            'pageHeader'         => 'Manajemen Kelompok PKM',
            'role'               => $mhs['role'] ?? 'Member',
            'is_ketua'           => ($mhs['role'] ?? '') === 'Ketua',
            'activeMenu'         => 'kelompok',
            'userName'           => $mhs['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'mahasiswa'          => $mhs,
            'has_kelompok'       => ! empty($kelompok),
            'kelompok'           => $kelompok,
            'kode_kelompok'      => $kodeKelompok,
            'daftar_anggota'     => $daftarAnggota,
            'daftar_pembimbing'  => $daftarPembimbing,
            'daftar_mahasiswa'   => $daftarMahasiswa,
            'tahun_periode'      => $tahunAktif,
        ]);
    }

    /**
     * Membentuk Kelompok Baru + Validasi Anggota Bebas + Validasi Kuota Dosen Pembimbing
     */
    public function buatKelompok()
    {
        $mhs = $this->syncMahasiswaSession();
        if (! $mhs) {
            return redirect()->to(base_url('login'));
        }

        if (! empty($mhs['id_kelompok'])) {
            return redirect()->to(base_url('mahasiswa/kelompok'))
                             ->with('error', 'Anda sudah terdaftar dalam suatu kelompok PKM dan tidak dapat mendaftarkan kelompok baru.');
        }

        $namaKelompok = trim((string) ($this->request->getPost('nama_kelompok') ?? $this->request->getPost('namaKelompok') ?? ''));
        $tahunPeriode = trim((string) ($this->request->getPost('tahun_periode') ?? $this->request->getPost('tahunPeriode') ?? date('Y')));
        $idPembimbing = (int) ($this->request->getPost('id_pembimbing') ?? $this->request->getPost('id_user') ?? 0);
        $anggotaInput = (array) ($this->request->getPost('anggota') ?? []);

        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama_kelompok' => 'required|min_length[3]|max_length[100]',
            'tahun_periode' => 'required|max_length[10]',
            'id_pembimbing' => 'required|is_natural_no_zero',
        ]);

        if (! $validation->run([
            'nama_kelompok' => $namaKelompok,
            'tahun_periode' => $tahunPeriode,
            'id_pembimbing' => $idPembimbing,
        ])) {
            return redirect()->back()->withInput()->with('error', 'Nama kelompok, tahun periode, dan Dosen Pembimbing wajib diisi.');
        }

        // 1. Validasi Kuota Dosen Pembimbing (maks. kuota_bimbingan, default 2)
        $quotaInfo = $this->userModel->getSinglePembimbingQuota($idPembimbing, $tahunPeriode);
        if (! $quotaInfo['found'] || $quotaInfo['pembimbing']['status_akun'] !== 'Aktif') {
            return redirect()->back()->withInput()->with('error', 'Dosen Pembimbing yang dipilih tidak tersedia atau nonaktif.');
        }

        if ($quotaInfo['sisa_kuota'] <= 0) {
            return redirect()->back()->withInput()
                             ->with('error', "Kuota Dosen Pembimbing sudah penuh (maks. {$quotaInfo['kuota_maks']} kelompok).");
        }

        // 2. Validasi seluruh anggota terpilih memiliki id_kelompok IS NULL
        $anggotaValid = [];
        $seenIds      = [(int) $mhs['id_user']];

        foreach ($anggotaInput as $identifier) {
            $identifier = trim((string) $identifier);
            if ($identifier === '') {
                continue;
            }

            $calon = ctype_digit($identifier) && strlen($identifier) <= 8
                ? $this->userModel->findByUserId((int) $identifier)
                : $this->userModel->findByNim($identifier);

            if (! $calon) {
                $calon = $this->userModel->findByNim($identifier);
            }

            if (! $calon || $calon['status_akun'] !== 'Aktif' || ! in_array($calon['role'], ['Member', 'Ketua'], true)) {
                return redirect()->back()->withInput()->with('error', 'Terdapat pilihan anggota yang tidak valid.');
            }

            if (in_array((int) $calon['id_user'], $seenIds, true)) {
                continue;
            }

            if (! empty($calon['id_kelompok']) || $calon['role'] === 'Ketua') {
                return redirect()->back()->withInput()
                                 ->with('error', "Mahasiswa {$calon['nama_lengkap']} sudah tergabung di kelompok lain.");
            }

            $seenIds[]      = (int) $calon['id_user'];
            $anggotaValid[] = $calon;
        }

        if (count($anggotaValid) < 2) {
            return redirect()->back()->withInput()
                             ->with('error', 'Minimal wajib memilih 2 teman anggota kelompok (Nama & NIM), sehingga total tim minimal 3 mahasiswa termasuk Ketua.');
        }

        $totalAnggota = 1 + count($anggotaValid);
        if ($totalAnggota > 5) {
            return redirect()->back()->withInput()->with('error', 'Jumlah anggota kelompok maksimal 5 mahasiswa (1 Ketua + 4 Anggota).');
        }

        // 3. Database Transaction (Atomik — siapa cepat dia dapat)
        $db = \Config\Database::connect();
        $db->transStart();

        $this->kelompokModel->insert([
            'id_user'        => $idPembimbing,
            'nama_kelompok'  => $namaKelompok,
            'tahun_periode'  => $tahunPeriode,
            'nim_ketua'      => $mhs['nim'],
            'jumlah_anggota' => $totalAnggota,
        ]);
        $newIdKelompok = (int) $this->kelompokModel->getInsertID();

        // Pembuat kelompok otomatis naik role menjadi Ketua (2)
        $db->table('users')
           ->where('id_user', (int) $mhs['id_user'])
           ->where('id_kelompok IS NULL', null, false)
           ->update([
               'id_kelompok' => $newIdKelompok,
               'role'        => 'Ketua',
           ]);

        if ($db->affectedRows() !== 1) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Akun Anda baru saja terdaftar di kelompok lain.');
        }

        // Kunci id_kelompok seluruh anggota terpilih (hanya jika belum diambil kelompok lain)
        foreach ($anggotaValid as $calon) {
            $db->table('users')
               ->where('id_user', (int) $calon['id_user'])
               ->where('id_kelompok IS NULL', null, false)
               ->update([
                   'id_kelompok' => $newIdKelompok,
                   'role'        => 'Member',
               ]);

            if ($db->affectedRows() !== 1) {
                $db->transRollback();
                return redirect()->back()->withInput()
                                 ->with('error', "Mahasiswa {$calon['nama_lengkap']} baru saja didaftarkan di kelompok lain.");
            }
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Gagal membentuk kelompok PKM. Silakan coba lagi.');
        }

        session()->set([
            'role'        => 'Ketua',
            'id_kelompok' => $newIdKelompok,
        ]);

        return redirect()->to(base_url('mahasiswa/kelompok'))
                         ->with('success', "Kelompok {$namaKelompok} berhasil dibentuk bersama Dosen Pembimbing {$quotaInfo['pembimbing']['nama_lengkap']}. Status Anda kini adalah Ketua Kelompok.");
    }

    /**
     * Menambahkan Anggota Tambahan oleh Ketua Kelompok
     */
    public function tambahAnggota()
    {
        $mhs = $this->syncMahasiswaSession();
        if (! $mhs || $mhs['role'] !== 'Ketua' || empty($mhs['id_kelompok'])) {
            return redirect()->to(base_url('mahasiswa/kelompok'))
                             ->with('error', 'Hanya Ketua Kelompok yang dapat menambahkan anggota.');
        }

        $idKelompok = (int) $mhs['id_kelompok'];
        $nim        = trim((string) $this->request->getPost('nim'));

        if ($nim === '') {
            return redirect()->back()->with('error', 'Silakan pilih mahasiswa yang akan ditambahkan.');
        }

        $calon = $this->userModel->findByNim($nim);
        if (! $calon || ! empty($calon['id_kelompok']) || $calon['role'] !== 'Member' || $calon['status_akun'] !== 'Aktif') {
            return redirect()->back()->with('error', 'Mahasiswa tidak dapat ditambahkan (sudah berkelompok atau tidak berstatus Member aktif).');
        }

        $currentAnggota = $this->userModel->getAnggotaByKelompok($idKelompok);
        if (count($currentAnggota) >= 5) {
            return redirect()->back()->with('error', 'Kelompok sudah mencapai batas maksimal 5 mahasiswa.');
        }

        $this->userModel->update((int) $calon['id_user'], ['id_kelompok' => $idKelompok]);
        $this->kelompokModel->update($idKelompok, ['jumlah_anggota' => count($currentAnggota) + 1]);

        return redirect()->to(base_url('mahasiswa/kelompok'))
                         ->with('success', "Mahasiswa {$calon['nama_lengkap']} berhasil ditambahkan ke kelompok.");
    }

    // ========================================================================
    // HALAMAN PROPOSAL (2 BAGIAN: PROPOSAL AWAL & KELOLA SURAT REVISI + FINAL DRIVE)
    // ========================================================================

    public function proposal()
    {
        $mhs        = $this->syncMahasiswaSession();
        if (! $mhs || $mhs['role'] !== 'Ketua') {
            return redirect()->to(base_url('mahasiswa/tracking'))
                             ->with('error', 'Menu Pengajuan & Revisi khusus dikelola oleh Ketua Kelompok. Anda dapat memantau status proposal di halaman Tracking Status.');
        }

        $idKelompok = $mhs['id_kelompok'] ?? null;

        $kelompok = null;
        $proposal = null;

        if (! empty($idKelompok)) {
            $kelompok = $this->kelompokModel->findDetailById((int) $idKelompok);
            $proposal = $this->proposalModel->getDualTrackingByKelompok((int) $idKelompok);
        }

        return view('mahasiswa/proposal', [
            'title'        => 'Kelola Proposal & Revisi Final | SIPKM-DKKA',
            'pageHeader'   => 'Pengajuan Proposal & Pengesahan Revisi PKM',
            'role'         => $mhs['role'] ?? 'Member',
            'is_ketua'     => ($mhs['role'] ?? '') === 'Ketua',
            'activeMenu'   => 'proposal',
            'userName'     => $mhs['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'mahasiswa'    => $mhs,
            'has_kelompok' => ! empty($kelompok),
            'has_proposal' => ! empty($proposal),
            'kelompok'     => $kelompok,
            'proposal'     => $proposal,
        ]);
    }

    /**
     * Bagian 1: Simpan / Perbarui Proposal Awal Google Docs (Khusus Ketua)
     */
    public function kirimProposal()
    {
        $mhs = $this->syncMahasiswaSession();
        if (! $mhs || $mhs['role'] !== 'Ketua' || empty($mhs['id_kelompok'])) {
            return redirect()->to(base_url('mahasiswa/proposal'))
                             ->with('error', 'Hanya Ketua Kelompok yang dapat mengajukan atau mengubah proposal.');
        }

        $idKelompok       = (int) $mhs['id_kelompok'];
        $jenisPkm         = trim((string) ($this->request->getPost('jenis_pkm') ?? $this->request->getPost('jenisPKM') ?? ''));
        $judulProposal    = trim((string) ($this->request->getPost('judul_proposal') ?? $this->request->getPost('judulProposal') ?? ''));
        $tautanGoogleDocs = trim((string) ($this->request->getPost('tautan_google_docs') ?? $this->request->getPost('tautanGoogleDocs') ?? ''));

        $validation = \Config\Services::validation();
        $validation->setRules([
            'jenis_pkm'          => 'required|max_length[50]',
            'judul_proposal'     => 'required|min_length[10]|max_length[255]',
            'tautan_google_docs' => 'required|valid_url',
        ]);

        if (! $validation->run([
            'jenis_pkm'          => $jenisPkm,
            'judul_proposal'     => $judulProposal,
            'tautan_google_docs' => $tautanGoogleDocs,
        ])) {
            return redirect()->back()->withInput()->with('error', implode(' ', $validation->getErrors()));
        }

        if (! $this->isValidGoogleUrl($tautanGoogleDocs, true)) {
            return redirect()->back()->withInput()
                             ->with('error', 'Tautan proposal wajib menggunakan link Google Drive resmi (https://drive.google.com/...), bukan Google Docs.');
        }

        $accessCheck = $this->checkGoogleDrivePublicAccess($tautanGoogleDocs);
        if ($accessCheck['status'] === 'locked') {
            return redirect()->back()->withInput()
                             ->with('error', $accessCheck['message']);
        }

        $existing = $this->proposalModel->findByKelompokId($idKelompok);
        if ($existing) {
            if ($existing['status_proposal'] !== 'Diunggah') {
                return redirect()->to(base_url('mahasiswa/proposal'))
                                 ->with('error', 'Proposal Awal sudah masuk tahap peninjauan/revisi dan tidak dapat diubah di Bagian 1. Silakan unggah berkas hasil revisi di Bagian 2.');
            }

            $updateData = [
                'judul_proposal'     => $judulProposal,
                'jenis_pkm'          => $jenisPkm,
                'tautan_google_docs' => $tautanGoogleDocs,
                'tgl_unggah'         => date('Y-m-d'),
            ];
            $this->proposalModel->skipValidation(true)->update((int) $existing['id_proposal'], $updateData);
            $msg = 'Data tautan Proposal Awal berhasil diperbarui.';
        } else {
            $this->proposalModel->insert([
                'id_kelompok'        => $idKelompok,
                'judul_proposal'     => $judulProposal,
                'jenis_pkm'          => $jenisPkm,
                'tautan_google_docs' => $tautanGoogleDocs,
                'status_proposal'    => 'Diunggah',
                'tgl_unggah'         => date('Y-m-d'),
            ]);
            $msg = 'Proposal awal berhasil diunggah dengan status Diunggah.';
        }

        return redirect()->to(base_url('mahasiswa/tracking'))->with('success', $msg);
    }

    /**
     * Bagian 2A-Pre: Simpan / Perbarui Link Google Drive Hasil Revisi (terpisah dari Proposal Awal)
     */
    public function simpanProposalRevisiTahap2()
    {
        $mhs = $this->syncMahasiswaSession();
        if (! $mhs || $mhs['role'] !== 'Ketua' || empty($mhs['id_kelompok'])) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat mengunggah berkas hasil revisi.');
        }

        $proposal = $this->proposalModel->findByKelompokId((int) $mhs['id_kelompok']);
        if (! $proposal) {
            return redirect()->back()->with('error', 'Kelompok belum memiliki proposal.');
        }

        $peninjauan = $this->peninjauanModel->findByProposalId((int) $proposal['id_proposal']);
        if (! $peninjauan || ! in_array($peninjauan['status_surat_revisi'], ['Tersedia', 'Menunggu TTD Pembimbing'], true)) {
            return redirect()->back()->with('error', 'Unggah hasil revisi hanya tersedia setelah Dosen Peninjau mengirim catatan revisi dan sebelum TTD Pembimbing disahkan.');
        }

        $tautanRevisi = trim((string) ($this->request->getPost('tautan_proposal_revisi') ?? ''));
        if ($tautanRevisi === '' || ! filter_var($tautanRevisi, FILTER_VALIDATE_URL) || ! $this->isValidGoogleUrl($tautanRevisi, true)) {
            return redirect()->back()->withInput()
                             ->with('error', 'Tautan proposal hasil revisi wajib menggunakan link Google Drive resmi (https://drive.google.com/...).');
        }

        $accessCheck = $this->checkGoogleDrivePublicAccess($tautanRevisi);
        if ($accessCheck['status'] === 'locked') {
            return redirect()->back()->withInput()->with('error', $accessCheck['message']);
        }

        $this->proposalModel->skipValidation(true)->update((int) $proposal['id_proposal'], [
            'tautan_proposal_revisi' => $tautanRevisi,
        ]);

        return redirect()->to(base_url('mahasiswa/proposal'))
                         ->with('success', 'Tautan Google Drive Proposal Hasil Revisi berhasil disimpan di Bagian 2.');
    }

    /**
     * Bagian 2A: Simpan Link Google Drive Hasil Revisi & Ajukan Pengesahan TTD ke Dosen Pembimbing (Khusus Ketua)
     */
    public function ajukanTtdPembimbing()
    {
        $mhs = $this->syncMahasiswaSession();
        if (! $mhs || $mhs['role'] !== 'Ketua' || empty($mhs['id_kelompok'])) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat mengajukan TTD ke Dosen Pembimbing.');
        }

        $proposal = $this->proposalModel->findByKelompokId((int) $mhs['id_kelompok']);
        if (! $proposal) {
            return redirect()->back()->with('error', 'Kelompok belum memiliki proposal.');
        }

        $peninjauan = $this->peninjauanModel->findByProposalId((int) $proposal['id_proposal']);
        if (! $peninjauan || $peninjauan['status_surat_revisi'] !== 'Tersedia') {
            return redirect()->back()->with('error', 'Surat Revisi Digital hanya dapat diajukan ke Pembimbing apabila Dosen Peninjau sudah mengirim hasil review (status: Tersedia).');
        }

        $tautanRevisi = trim((string) ($this->request->getPost('tautan_proposal_revisi') ?? $proposal['tautan_proposal_revisi'] ?? ''));
        if ($tautanRevisi === '' || ! filter_var($tautanRevisi, FILTER_VALIDATE_URL) || ! $this->isValidGoogleUrl($tautanRevisi, true)) {
            return redirect()->back()->withInput()
                             ->with('error', 'Wajib memasukkan tautan Google Drive Proposal Hasil Revisi yang valid (https://drive.google.com/...) di Bagian 2 sebelum mengajukan TTD.');
        }

        $accessCheck = $this->checkGoogleDrivePublicAccess($tautanRevisi);
        if ($accessCheck['status'] === 'locked') {
            return redirect()->back()->withInput()->with('error', $accessCheck['message']);
        }

        $this->proposalModel->skipValidation(true)->update((int) $proposal['id_proposal'], [
            'tautan_proposal_revisi' => $tautanRevisi,
        ]);

        $this->peninjauanModel->update((int) $peninjauan['id_peninjauan'], [
            'status_surat_revisi' => 'Menunggu TTD Pembimbing',
        ]);

        return redirect()->to(base_url('mahasiswa/proposal'))
                         ->with('success', 'Link Google Drive Hasil Revisi tersimpan dan pengajuan pengesahan TTD berhasil dikirim ke Dosen Pembimbing.');
    }

    /**
     * Bagian 2B: Cetak / Download PDF Surat Revisi Resmi DKKA Ber-TTD Pembimbing
     */
    public function cetakPdfSuratRevisi()
    {
        $mhs = $this->syncMahasiswaSession();
        if (! $mhs || empty($mhs['id_kelompok'])) {
            return redirect()->to(base_url('mahasiswa/proposal'))->with('error', 'Anda belum tergabung dalam kelompok.');
        }

        $tracking = $this->proposalModel->getDualTrackingByKelompok((int) $mhs['id_kelompok']);
        if (! $tracking || ($tracking['status_surat_revisi'] ?? '') !== 'Disetujui & Ber-TTD') {
            return redirect()->to(base_url('mahasiswa/proposal'))
                             ->with('error', 'Surat Revisi hanya dapat diunduh setelah disahkan & ditandatangani oleh Dosen Pembimbing.');
        }

        $anggota = $this->userModel->getAnggotaByKelompok((int) $mhs['id_kelompok']);
        $html    = view('pdf/surat_revisi', [
            'tracking' => $tracking,
            'anggota'  => $anggota,
        ]);

        // Gunakan Dompdf jika library tersedia di vendor/, fallback ke tampilan Print-Ready PDF jika belum di-require
        if (class_exists(\Dompdf\Dompdf::class)) {
            $dompdf = new \Dompdf\Dompdf(['isRemoteEnabled' => false, 'isHtml5ParserEnabled' => true]);
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'portrait');
            $dompdf->render();

            $filename = 'Surat_Revisi_PKM_' . preg_replace('/[^A-Za-z0-9_-]/', '_', $tracking['nama_kelompok']) . '.pdf';

            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
                ->setBody($dompdf->output());
        }

        return $this->response
            ->setHeader('Content-Type', 'text/html; charset=UTF-8')
            ->setBody($html);
    }

    /**
     * Bagian 2C: Kirim Link Folder Google Drive Revisi Final ke Admin DKKA (Khusus Ketua)
     */
    public function kirimRevisiFinalDrive()
    {
        $mhs = $this->syncMahasiswaSession();
        if (! $mhs || $mhs['role'] !== 'Ketua' || empty($mhs['id_kelompok'])) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat mengumpulkan tautan Revisi Final.');
        }

        $proposal = $this->proposalModel->findByKelompokId((int) $mhs['id_kelompok']);
        if (! $proposal) {
            return redirect()->back()->with('error', 'Proposal tidak ditemukan.');
        }

        $peninjauan = $this->peninjauanModel->findByProposalId((int) $proposal['id_proposal']);
        if (! $peninjauan || $peninjauan['status_surat_revisi'] !== 'Disetujui & Ber-TTD') {
            return redirect()->back()->with('error', 'Link Folder Drive Revisi Final baru dapat dikumpulkan setelah Surat Revisi ber-TTD Pembimbing.');
        }

        if (in_array($proposal['status_proposal'], ['Layak', 'Tidak Layak'], true)) {
            return redirect()->back()->with('error', 'Proposal sudah ditetapkan kelayakan akhirnya dan tidak dapat diubah lagi.');
        }

        $tautanFinal = trim((string) ($this->request->getPost('tautan_revisi_final') ?? ''));
        $validation  = \Config\Services::validation();
        $validation->setRules([
            'tautan_revisi_final' => 'required|valid_url',
        ]);

        if (! $validation->run(['tautan_revisi_final' => $tautanFinal])) {
            return redirect()->back()->withInput()->with('error', 'Mohon masukkan tautan URL Folder Google Drive yang valid.');
        }

        if (! $this->isValidGoogleUrl($tautanFinal, true)) {
            return redirect()->back()->withInput()
                             ->with('error', 'Tautan Revisi Final wajib berupa tautan Google Drive resmi (https://drive.google.com/...).');
        }

        $accessCheck = $this->checkGoogleDrivePublicAccess($tautanFinal);
        if ($accessCheck['status'] === 'locked') {
            return redirect()->back()->withInput()
                             ->with('error', $accessCheck['message']);
        }

        $this->proposalModel->update((int) $proposal['id_proposal'], [
            'tautan_revisi_final' => $tautanFinal,
            'tgl_unggah_revisi'   => date('Y-m-d'),
            'status_proposal'     => 'Revisi Final Diunggah',
        ]);

        return redirect()->to(base_url('mahasiswa/tracking'))
                         ->with('success', 'Link Folder Google Drive Revisi Final berhasil dikirim ke Admin DKKA! Status proposal kini: Revisi Final Diunggah.');
    }

    /**
     * Endpoint AJAX untuk memeriksa apakah tautan Google Drive sudah dibuka akses lihatnya (Viewer).
     */
    public function cekAksesDrive()
    {
        $url = trim((string) ($this->request->getPost('url') ?? ''));

        if ($url === '' || ! filter_var($url, FILTER_VALIDATE_URL) || ! $this->isValidGoogleUrl($url, true)) {
            return $this->response->setJSON([
                'ok'        => false,
                'status'    => 'invalid',
                'message'   => 'Masukkan tautan Google Drive yang valid (diawali https://drive.google.com/...).',
                'csrf_hash' => csrf_hash(),
            ]);
        }

        $result = $this->checkGoogleDrivePublicAccess($url);

        return $this->response->setJSON([
            'ok'        => $result['status'] === 'open',
            'status'    => $result['status'],
            'message'   => $result['message'],
            'csrf_hash' => csrf_hash(),
        ]);
    }

    /**
     * Mengecek secara aman apakah tautan Google Drive dapat diakses tanpa login (Viewer).
     *
     * @return array{status: string, message: string}
     */
    private function checkGoogleDrivePublicAccess(string $url): array
    {
        if (! function_exists('curl_init')) {
            return [
                'status'  => 'warning',
                'message' => 'Pengecekan otomatis tidak tersedia. Pastikan manual akses Drive disetel ke "Siapa saja yang memiliki link -> Pelihat (Viewer)".',
            ];
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT        => 5,
            CURLOPT_CONNECTTIMEOUT => 4,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 (compatible; SIPKM-DKKA/1.0)',
        ]);

        $body        = (string) curl_exec($ch);
        $curlErr     = curl_error($ch);
        $httpCode    = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $redirectUrl = (string) curl_getinfo($ch, CURLINFO_REDIRECT_URL);
        curl_close($ch);

        if ($curlErr !== '' || $httpCode === 0) {
            return [
                'status'  => 'warning',
                'message' => 'Tidak dapat menghubungi Google Drive saat ini. Pastikan tautan sudah disetel ke "Siapa saja yang memiliki link -> Pelihat (Viewer)".',
            ];
        }

        if (
            in_array($httpCode, [301, 302, 303, 307, 308, 401, 403], true)
            && (str_contains($redirectUrl, 'accounts.google.com') || $httpCode === 401 || $httpCode === 403)
        ) {
            return [
                'status'  => 'locked',
                'message' => 'Tautan Google Drive terdeteksi TERKUNCI (Dibatasi). Ubah setelan Bagikan (Share) menjadi "Siapa saja yang memiliki link -> Pelihat (Viewer)" agar Dosen dan Admin bisa melihat file.',
            ];
        }

        if ($httpCode >= 200 && $httpCode < 300) {
            $lowerBody = strtolower($body);
            if (str_contains($lowerBody, 'you need access') || str_contains($lowerBody, 'anda memerlukan akses')) {
                return [
                    'status'  => 'locked',
                    'message' => 'Tautan Google Drive terdeteksi TERKUNCI (You need access). Ubah setelan Bagikan menjadi "Siapa saja yang memiliki link -> Pelihat (Viewer)".',
                ];
            }

            return [
                'status'  => 'open',
                'message' => 'Akses Google Drive TERBUKA (Pelihat/Viewer aktif) dan siap dibuka oleh Dosen & Admin.',
            ];
        }

        if ($httpCode === 404) {
            return [
                'status'  => 'warning',
                'message' => 'Tautan mengembalikan status 404 (tidak ditemukan). Periksa kembali link Google Drive Anda.',
            ];
        }

        return [
            'status'  => 'warning',
            'message' => "Status pengecekan HTTP {$httpCode}. Pastikan akses Google Drive disetel ke 'Siapa saja yang memiliki link -> Pelihat (Viewer)'.",
        ];
    }

    /**
     * Halaman Dual Tracking Status (Jalur 1: Status Proposal & Jalur 2: Pengesahan Surat Revisi)
     */
    public function lihatTrackingProposal()
    {
        $mhs        = $this->syncMahasiswaSession();
        $idKelompok = $mhs['id_kelompok'] ?? null;

        $kelompok = null;
        $tracking = null;
        $anggota  = [];

        if (! empty($idKelompok)) {
            $kelompok = $this->kelompokModel->findDetailById((int) $idKelompok);
            $tracking = $this->proposalModel->getDualTrackingByKelompok((int) $idKelompok);
            $anggota  = $this->userModel->getAnggotaByKelompok((int) $idKelompok);
        }

        return view('mahasiswa/tracking', [
            'title'          => 'Dual Tracking Status Proposal | SIPKM-DKKA',
            'pageHeader'     => 'Tracking Status Proposal & Pengesahan Surat Revisi',
            'role'           => $mhs['role'] ?? 'Member',
            'is_ketua'       => ($mhs['role'] ?? '') === 'Ketua',
            'activeMenu'     => 'tracking',
            'userName'       => $mhs['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'mahasiswa'      => $mhs,
            'has_kelompok'   => ! empty($kelompok),
            'has_proposal'   => ! empty($tracking),
            'kelompok'       => $kelompok,
            'tracking'       => $tracking,
            'daftar_anggota' => $anggota,
            'status_proposal'      => $tracking['status_proposal'] ?? 'Belum Diunggah',
            'status_surat_revisi'  => $tracking['status_surat_revisi'] ?? 'Belum Ada',
        ]);
    }

    /**
     * Builder HTML Print-Ready & Dompdf-Ready untuk Surat Revisi Digital Resmi DKKA
     */
    private function buildSuratRevisiHtml(array $tracking, array $anggota): string
    {
        $namaKelompok    = esc($tracking['nama_kelompok'] ?? '-');
        $periode         = esc($tracking['tahun_periode'] ?? date('Y'));
        $judulProposal   = esc($tracking['judul_proposal'] ?? '-');
        $jenisPkm        = esc($tracking['jenis_pkm'] ?? '-');
        $namaKetua       = esc($tracking['nama_ketua'] ?? '-');
        $nimKetua        = esc($tracking['nim_ketua'] ?? '-');
        $namaPeninjau    = esc($tracking['nama_peninjau'] ?? '-');
        $nipPeninjau     = esc($tracking['nip_peninjau'] ?? '-');
        $namaPembimbing  = esc($tracking['nama_pembimbing'] ?? '-');
        $nipPembimbing   = esc($tracking['nip_pembimbing'] ?? '-');
        $catatanAdmin    = nl2br(esc($tracking['catatan_administrasi'] ?? '-'));
        $catatanSubs     = nl2br(esc($tracking['catatan_substansi'] ?? '-'));
        $tglSelesai      = esc($tracking['tgl_selesai_tinjau'] ?? '-');
        $tglTtd          = esc($tracking['tgl_ttd_pembimbing'] ?? '-');
        $ttdSrc          = esc($tracking['ttd_pembimbing'] ?? '');

        $anggotaRows = '';
        $no          = 1;
        foreach ($anggota as $ang) {
            $anggotaRows .= '<tr>'
                . '<td style="border:1px solid #cbd5e1;padding:6px;text-align:center;">' . $no++ . '</td>'
                . '<td style="border:1px solid #cbd5e1;padding:6px;">' . esc($ang['nim'] ?? '-') . '</td>'
                . '<td style="border:1px solid #cbd5e1;padding:6px;">' . esc($ang['nama_lengkap'] ?? '-') . '</td>'
                . '<td style="border:1px solid #cbd5e1;padding:6px;">' . esc($ang['program_studi'] ?? '-') . '</td>'
                . '<td style="border:1px solid #cbd5e1;padding:6px;text-align:center;">' . esc($ang['role'] ?? 'Member') . '</td>'
                . '</tr>';
        }

        $ttdImgHtml = $ttdSrc !== ''
            ? '<img src="' . $ttdSrc . '" alt="TTD Digital Pembimbing" style="max-height:95px;max-width:220px;display:block;margin:8px auto;">'
            : '<div style="height:80px;"></div>';

        return '<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Surat Revisi Digital PKM - ' . $namaKelompok . '</title>
<style>
  @page { size: A4; margin: 18mm; }
  body { font-family: "Times New Roman", Times, serif; font-size: 12pt; color: #1e293b; line-height: 1.45; margin: 0; padding: 24px; }
  .header { text-align: center; border-bottom: 3px double #112842; padding-bottom: 10px; margin-bottom: 18px; }
  .header h2 { margin: 0; font-size: 14pt; color: #112842; text-transform: uppercase; }
  .header h3 { margin: 2px 0; font-size: 12pt; color: #112842; }
  .header p { margin: 2px 0; font-size: 10pt; color: #475569; }
  .title-box { text-align: center; margin-bottom: 16px; }
  .title-box h4 { margin: 0; text-decoration: underline; font-size: 12.5pt; }
  table.meta { width: 100%; border-collapse: collapse; margin-bottom: 14px; font-size: 11pt; }
  table.meta td { padding: 4px 6px; vertical-align: top; }
  .card-box { border: 1px solid #94a3b8; border-radius: 6px; padding: 12px; margin-bottom: 14px; background: #f8fafc; }
  .card-title { font-weight: bold; color: #112842; margin-bottom: 6px; border-bottom: 1px solid #cbd5e1; padding-bottom: 4px; }
  .ttd-wrap { width: 100%; margin-top: 24px; text-align: right; }
  .ttd-box { display: inline-block; width: 280px; text-align: center; }
  .no-print { margin-bottom: 16px; padding: 10px 14px; background: #eff6ff; border: 1px solid #bfdbfe; border-radius: 6px; font-family: sans-serif; font-size: 13px; }
  @media print { .no-print { display: none; } body { padding: 0; } }
</style>
</head>
<body>
  <div class="no-print">
    <strong>Dokumen Siap Cetak / Simpan PDF:</strong> Klik tombol <em>Cetak / Simpan PDF</em> lalu pilih tujuan <strong>Save as PDF</strong>.
    <button onclick="window.print()" style="margin-left:10px;padding:6px 14px;background:#112842;color:#fff;border:none;border-radius:4px;cursor:pointer;">Cetak / Simpan PDF</button>
  </div>

  <div class="header">
    <h2>Universitas Budi Luhur</h2>
    <h3>Direktorat Kemahasiswaan dan Karir Alumni (DKKA)</h3>
    <p>Jl. Ciledug Raya, Petukangan Utara, Jakarta Selatan 12260 — Sistem Informasi Pengelolaan PKM (SIPKM-DKKA)</p>
  </div>

  <div class="title-box">
    <h4>SURAT PENGESAHAN HASIL REVISI PROPOSAL PKM</h4>
    <div style="font-size:10.5pt;">Periode Akademik ' . $periode . '</div>
  </div>

  <table class="meta">
    <tr><td style="width:180px;"><strong>Nama Kelompok</strong></td><td>: ' . $namaKelompok . '</td></tr>
    <tr><td><strong>Skema / Bidang PKM</strong></td><td>: ' . $jenisPkm . '</td></tr>
    <tr><td><strong>Judul Proposal</strong></td><td>: ' . $judulProposal . '</td></tr>
    <tr><td><strong>Ketua Kelompok</strong></td><td>: ' . $namaKetua . ' (NIM: ' . $nimKetua . ')</td></tr>
    <tr><td><strong>Dosen Peninjau</strong></td><td>: ' . $namaPeninjau . ' (NIP: ' . $nipPeninjau . ') &mdash; Tgl Tinjau: ' . $tglSelesai . '</td></tr>
    <tr><td><strong>Dosen Pembimbing</strong></td><td>: ' . $namaPembimbing . ' (NIP: ' . $nipPembimbing . ')</td></tr>
  </table>

  <table style="width:100%;border-collapse:collapse;margin-bottom:14px;font-size:10.5pt;">
    <thead>
      <tr style="background:#e2e8f0;">
        <th style="border:1px solid #cbd5e1;padding:6px;width:40px;">No</th>
        <th style="border:1px solid #cbd5e1;padding:6px;">NIM</th>
        <th style="border:1px solid #cbd5e1;padding:6px;">Nama Mahasiswa</th>
        <th style="border:1px solid #cbd5e1;padding:6px;">Program Studi</th>
        <th style="border:1px solid #cbd5e1;padding:6px;">Peran</th>
      </tr>
    </thead>
    <tbody>' . $anggotaRows . '</tbody>
  </table>

  <div class="card-box">
    <div class="card-title">Card 1 — Catatan Evaluasi Administrasi</div>
    <div>' . $catatanAdmin . '</div>
  </div>

  <div class="card-box">
    <div class="card-title">Card 2 — Catatan Evaluasi Substansi</div>
    <div>' . $catatanSubs . '</div>
  </div>

  <p style="font-size:11pt;">
    Berdasarkan pemeriksaan dokumen Google Drive hasil perbaikan tim mahasiswa terhadap catatan evaluasi di atas, proposal ini dinyatakan <strong>telah direvisi dan disetujui</strong> untuk dikumpulkan sebagai berkas Revisi Final ke DKKA Universitas Budi Luhur.
  </p>

  <div class="ttd-wrap">
    <div class="ttd-box">
      <div>Jakarta, ' . $tglTtd . '</div>
      <div><strong>Dosen Pembimbing PKM,</strong></div>
      ' . $ttdImgHtml . '
      <div style="font-weight:bold;text-decoration:underline;">' . $namaPembimbing . '</div>
      <div style="font-size:10.5pt;">NIP. ' . $nipPembimbing . '</div>
    </div>
  </div>
</body>
</html>';
    }
}
