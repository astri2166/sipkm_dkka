<?php

namespace App\Controllers;

use App\Models\PeninjauanProposalModel;
use App\Models\UserModel;

class PembimbingController extends BaseController
{
    protected UserModel $userModel;
    protected PeninjauanProposalModel $peninjauanModel;

    public function __construct()
    {
        $this->userModel       = new UserModel();
        $this->peninjauanModel = new PeninjauanProposalModel();
    }

    /**
     * Dashboard Utama Dosen Pembimbing
     */
    public function dashboard()
    {
        $pembimbing      = $this->getCurrentUser($this->userModel);
        $idPembimbing    = (int) ($pembimbing['id_user'] ?? session()->get('id_user'));
        $quotaInfo       = $this->userModel->getSinglePembimbingQuota($idPembimbing);
        $daftarBimbingan = $this->peninjauanModel->getDaftarBimbinganByPembimbing($idPembimbing);

        $menungguTtd = count(array_filter($daftarBimbingan, fn($b) => ($b['status_surat_revisi'] ?? '') === 'Menunggu TTD Pembimbing'));
        $sudahTtd    = count(array_filter($daftarBimbingan, fn($b) => ($b['status_surat_revisi'] ?? '') === 'Disetujui & Ber-TTD'));

        return view('pembimbing/dashboard', [
            'title'            => 'Dashboard Dosen Pembimbing | SIPKM-DKKA',
            'pageHeader'       => 'Dashboard Dosen Pembimbing PKM',
            'role'             => 'Pembimbing',
            'activeMenu'       => 'dashboard',
            'userName'         => $pembimbing['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'pembimbing'       => $pembimbing,
            'kuota_maks'       => $quotaInfo['kuota_maks'],
            'jumlah_bimbingan' => $quotaInfo['jumlah_bimbingan'],
            'sisa_kuota'       => $quotaInfo['sisa_kuota'],
            'menunggu_ttd'     => $menungguTtd,
            'sudah_ttd'        => $sudahTtd,
            'daftar_bimbingan' => $daftarBimbingan,
        ]);
    }

    /**
     * Daftar Kelompok Bimbingan & Status Surat Revisi Digital
     */
    public function daftarBimbingan()
    {
        $pembimbing      = $this->getCurrentUser($this->userModel);
        $idPembimbing    = (int) ($pembimbing['id_user'] ?? session()->get('id_user'));
        $quotaInfo       = $this->userModel->getSinglePembimbingQuota($idPembimbing);
        $daftarBimbingan = $this->peninjauanModel->getDaftarBimbinganByPembimbing($idPembimbing);

        $statusFilter = trim((string) ($this->request->getGet('status') ?? ''));
        if ($statusFilter !== '') {
            $daftarBimbingan = array_values(array_filter(
                $daftarBimbingan,
                fn($b) => ($b['status_surat_revisi'] ?? 'Belum Ada') === $statusFilter
            ));
        }

        foreach ($daftarBimbingan as &$row) {
            $row['anggota'] = $this->userModel->getAnggotaByKelompok((int) $row['id_kelompok']);
        }

        return view('pembimbing/bimbingan', [
            'title'            => 'Kelompok Bimbingan & Pengesahan | SIPKM-DKKA',
            'pageHeader'       => 'Daftar Kelompok Bimbingan PKM',
            'role'             => 'Pembimbing',
            'activeMenu'       => 'bimbingan',
            'userName'         => $pembimbing['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'pembimbing'       => $pembimbing,
            'kuota_maks'       => $quotaInfo['kuota_maks'],
            'jumlah_bimbingan' => $quotaInfo['jumlah_bimbingan'],
            'sisa_kuota'       => $quotaInfo['sisa_kuota'],
            'daftar_bimbingan' => $daftarBimbingan,
            'status_filter'    => $statusFilter,
        ]);
    }

    /**
     * Detail Surat Revisi Digital, Preview Google Docs Revisi Mahasiswa, & Canvas TTD Digital
     */
    public function detailSuratRevisi(int $idPeninjauan)
    {
        $pembimbing   = $this->getCurrentUser($this->userModel);
        $idPembimbing = (int) ($pembimbing['id_user'] ?? session()->get('id_user'));
        $detail       = $this->peninjauanModel->getDetailSuratRevisiForPembimbing($idPeninjauan, $idPembimbing);

        if (! $detail) {
            return redirect()->to(base_url('pembimbing/bimbingan'))
                             ->with('error', 'Data surat revisi tidak ditemukan atau kelompok bukan bimbingan Anda.');
        }

        $anggota            = $this->userModel->getAnggotaByKelompok((int) $detail['id_kelompok']);
        $linkDiperiksa      = ! empty($detail['tautan_proposal_revisi'])
            ? $detail['tautan_proposal_revisi']
            : ($detail['tautan_google_docs'] ?? '');
        $previewDocs        = $this->convertGoogleDocsPreviewUrl($linkDiperiksa);

        return view('pembimbing/detail_surat', [
            'title'        => 'Pengesahan Surat Revisi #' . $detail['id_proposal'] . ' | SIPKM-DKKA',
            'pageHeader'   => 'Pemeriksaan Revisi & TTD Digital Pembimbing',
            'role'         => 'Pembimbing',
            'activeMenu'   => 'bimbingan',
            'userName'     => $pembimbing['nama_lengkap'] ?? session()->get('nama_lengkap'),
            'pembimbing'   => $pembimbing,
            'detail'       => $detail,
            'anggota'      => $anggota,
            'preview_docs' => $previewDocs,
        ]);
    }

    /**
     * Simpan TTD Digital (Base64 PNG dari HTML5 Canvas atau Upload File PNG) + Persetujuan
     */
    public function simpanTtdDigital(int $idPeninjauan)
    {
        $idPembimbing = (int) session()->get('id_user');
        $detail       = $this->peninjauanModel->getDetailSuratRevisiForPembimbing($idPeninjauan, $idPembimbing);

        if (! $detail) {
            return redirect()->to(base_url('pembimbing/bimbingan'))
                             ->with('error', 'Akses ditolak: Kelompok ini bukan bimbingan Anda.');
        }

        if ($detail['status_surat_revisi'] === 'Disetujui & Ber-TTD') {
            return redirect()->back()->with('error', 'Surat revisi ini sudah disahkan dan ditandatangani sebelumnya.');
        }

        if ($detail['status_surat_revisi'] !== 'Menunggu TTD Pembimbing') {
            return redirect()->back()->with('error', 'Mahasiswa belum mengajukan pengesahan TTD untuk surat revisi ini.');
        }

        $persetujuan = $this->request->getPost('persetujuan_revisi');
        if (empty($persetujuan)) {
            return redirect()->back()->with('error', 'Anda wajib mencentang pernyataan persetujuan revisi sebelum membubuhkan TTD.');
        }

        $ttdDataUri = null;
        $rawBase64  = trim((string) ($this->request->getPost('ttd_pembimbing') ?? $this->request->getPost('ttd_base64') ?? ''));

        if ($rawBase64 !== '') {
            if (! preg_match('/^data:image\/png;base64,([A-Za-z0-9+\/=]+)$/', $rawBase64, $matches)) {
                return redirect()->back()->with('error', 'Format TTD digital canvas tidak valid (wajib PNG Base64).');
            }

            $binary = base64_decode($matches[1], true);
            if ($binary === false || strlen($binary) < 64 || strlen($binary) > 2097152 || ! str_starts_with($binary, "\x89PNG\r\n\x1a\n")) {
                return redirect()->back()->with('error', 'Data gambar TTD PNG tidak valid atau melebihi batas 2MB.');
            }

            $ttdDataUri = $rawBase64;
        } else {
            $fileTtd = $this->request->getFile('ttd_file');
            if ($fileTtd && $fileTtd->getError() !== UPLOAD_ERR_NO_FILE) {
                $validation = \Config\Services::validation();
                $validation->setRules([
                    'ttd_file' => 'uploaded[ttd_file]|max_size[ttd_file,1024]|ext_in[ttd_file,png]|mime_in[ttd_file,image/png]',
                ]);

                if (! $validation->withRequest($this->request)->run()) {
                    return redirect()->back()->with('error', 'File TTD wajib berformat PNG maksimal 1MB.');
                }

                $bytes = file_get_contents($fileTtd->getTempName());
                if ($bytes === false || ! str_starts_with($bytes, "\x89PNG\r\n\x1a\n")) {
                    return redirect()->back()->with('error', 'File yang diunggah bukan file PNG yang sah.');
                }

                $ttdDataUri = 'data:image/png;base64,' . base64_encode($bytes);
            }
        }

        if ($ttdDataUri === null) {
            return redirect()->back()->with('error', 'Silakan gambar TTD digital pada canvas atau unggah gambar TTD PNG terlebih dahulu.');
        }

        $this->peninjauanModel->update($idPeninjauan, [
            'ttd_pembimbing'      => $ttdDataUri,
            'tgl_ttd_pembimbing'  => date('Y-m-d'),
            'status_surat_revisi' => 'Disetujui & Ber-TTD',
        ]);

        return redirect()->to(base_url('pembimbing/surat-revisi/detail/' . $idPeninjauan))
                         ->with('success', 'TTD Digital berhasil dibubuhkan! Surat Revisi telah disahkan dan siap diunduh PDF oleh Ketua Kelompok.');
    }
}
