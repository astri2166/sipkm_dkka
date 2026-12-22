<?php

namespace App\Controllers;

use App\Libraries\SipkmHelper;
use App\Models\BimbinganModel;
use App\Models\KelompokPkmModel;
use App\Models\PeninjauanProposalModel;
use App\Models\ProposalPkmModel;
use App\Models\TemplatePenilaianModel;
use App\Models\UserModel;

class PembimbingController extends BaseController
{
    protected UserModel $userModel;
    protected KelompokPkmModel $kelompokModel;
    protected BimbinganModel $bimbinganModel;
    protected ProposalPkmModel $proposalModel;
    protected PeninjauanProposalModel $peninjauanModel;
    protected TemplatePenilaianModel $templateModel;

    public function __construct()
    {
        $this->userModel       = new UserModel();
        $this->kelompokModel   = new KelompokPkmModel();
        $this->bimbinganModel  = new BimbinganModel();
        $this->proposalModel   = new ProposalPkmModel();
        $this->peninjauanModel = new PeninjauanProposalModel();
        $this->templateModel   = new TemplatePenilaianModel();
    }

    public function dashboard()
    {
        $user         = $this->getCurrentUser($this->userModel);
        $idPembimbing = (int) ($user['idUser'] ?? 0);
        $kuotaMaks    = (int) ($user['kuotaBimbingan'] ?? 2);
        $kelompokList = $this->kelompokModel->getByPembimbing($idPembimbing);
        $allBimbingan = $this->bimbinganModel->getByPembimbing($idPembimbing);
        $pengesahan   = $this->proposalModel->getPengesahanByPembimbing($idPembimbing);

        $bimbinganCounts = ['Menunggu Review' => 0, 'Perlu Perbaikan' => 0, 'Disetujui' => 0];
        foreach ($allBimbingan as $b) {
            if (isset($bimbinganCounts[$b['statusBimbingan']])) {
                $bimbinganCounts[$b['statusBimbingan']]++;
            }
        }

        $menungguTtd = count(array_filter($pengesahan, fn ($p) => ($p['statusPengajuanTtd'] ?? '') === 'Diajukan ke Pembimbing'));
        $sudahTtd    = count(array_filter($pengesahan, fn ($p) => ($p['statusPengajuanTtd'] ?? '') === 'Disetujui & Ber-TTD'));

        return view('pembimbing/dashboard', [
            'title'           => 'Dasbor Dosen Pembimbing | SIPKM-DKKA',
            'pageHeading'     => 'Dasbor Dosen Pembimbing PKM',
            'pageSubheading'  => 'Pantau kuota bimbingan, logbook rutin mahasiswa & pengesahan TTD Surat Revisi',
            'user'            => $user,
            'kuotaMaks'       => $kuotaMaks,
            'terpakai'        => count($kelompokList),
            'kelompokList'    => $kelompokList,
            'bimbinganCounts' => $bimbinganCounts,
            'menungguTtd'     => $menungguTtd,
            'sudahTtd'        => $sudahTtd,
            'rightSummary'    => [
                'title'    => 'Kuota & Tugas Pembimbing',
                'subtitle' => 'Periksa draft mahasiswa melalui Split-Screen sebelum menyetujui sesi atau membubuhkan TTD Digital.',
                'items'    => [
                    ['label' => 'Kuota Bimbingan', 'value' => count($kelompokList) . ' / ' . $kuotaMaks . ' Tim'],
                    ['label' => 'Sesi Menunggu Review', 'value' => $bimbinganCounts['Menunggu Review'] . ' Sesi'],
                    ['label' => 'Pengajuan TTD Masuk', 'value' => $menungguTtd . ' Surat'],
                    ['label' => 'Telah Disahkan TTD', 'value' => $sudahTtd . ' Surat'],
                ],
            ],
        ]);
    }

    /**
     * Level 1 -> Level 2 Drill-Down Logbook Bimbingan Mahasiswa.
     */
    public function daftarBimbingan()
    {
        $idPembimbing  = (int) session()->get('idUser');
        $kelompokList  = $this->kelompokModel->getByPembimbing($idPembimbing);
        $selectedKelId = (int) ($this->request->getGet('kelompok') ?? 0);

        $selectedKelompok = null;
        if ($selectedKelId > 0) {
            foreach ($kelompokList as $k) {
                if ((int) $k['idKelompok'] === $selectedKelId) {
                    $selectedKelompok = $k;
                    break;
                }
            }
        }

        $sesiList = $selectedKelompok
            ? $this->bimbinganModel->getByKelompok((int) $selectedKelompok['idKelompok'])
            : $this->bimbinganModel->getByPembimbing($idPembimbing);

        return view('pembimbing/bimbingan', [
            'title'            => 'Logbook Bimbingan | SIPKM-DKKA',
            'pageHeading'      => $selectedKelompok ? 'Logbook Bimbingan: ' . $selectedKelompok['namaKelompok'] : 'Daftar Kelompok & Logbook Bimbingan',
            'pageSubheading'   => 'Klik kartu kelompok untuk memfilter sesi, lalu buka Split-Screen pratinjau Google Drive',
            'kelompokList'     => $kelompokList,
            'selectedKelompok' => $selectedKelompok,
            'sesiList'         => $sesiList,
        ]);
    }

    /**
     * Full-Page Split-Screen Review 1 Sesi Bimbingan (Kiri: Iframe Docs, Kanan: Catatan & Status).
     */
    public function detailBimbinganSesi(int $idBimbingan)
    {
        $idPembimbing = (int) session()->get('idUser');
        $sesi         = $this->bimbinganModel->findDetailWithKelompok($idBimbingan);

        if (! $sesi || (int) $sesi['idPembimbing'] !== $idPembimbing) {
            return redirect()->to(base_url('pembimbing/bimbingan'))->with('error', 'Sesi bimbingan tidak ditemukan atau bukan kelompok bimbingan Anda.');
        }

        return view('pembimbing/detail_bimbingan', [
            'title'          => 'Evaluasi Bimbingan (Split-Screen) | SIPKM-DKKA',
            'pageHeading'    => 'Evaluasi Logbook Bimbingan #' . $idBimbingan,
            'pageSubheading' => $sesi['namaKelompok'] . ' · Topik: ' . $sesi['topikBimbingan'],
            'sesi'           => $sesi,
            'preview'        => $this->convertGoogleDocsPreviewUrl($sesi['tautanDraftDocs']),
            'isSplitScreen'  => true,
        ]);
    }

    public function simpanEvaluasiBimbingan(int $idBimbingan)
    {
        $idPembimbing = (int) session()->get('idUser');
        $sesi         = $this->bimbinganModel->findDetailWithKelompok($idBimbingan);

        if (! $sesi || (int) $sesi['idPembimbing'] !== $idPembimbing) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $status  = trim((string) $this->request->getPost('statusBimbingan'));
        $catatan = trim((string) $this->request->getPost('catatanPembimbing'));

        if (! in_array($status, ['Perlu Perbaikan', 'Disetujui'], true)) {
            return redirect()->back()->with('error', 'Status evaluasi hanya boleh Perlu Perbaikan atau Disetujui.');
        }
        if ($status === 'Perlu Perbaikan' && $catatan === '') {
            return redirect()->back()->with('error', 'Tuliskan catatan perbaikan bagi mahasiswa apabila status Perlu Perbaikan.');
        }

        $catatanFinal = $catatan !== '' ? $catatan : 'Progres bimbingan disetujui pembimbing.';

        $this->bimbinganModel->update($idBimbingan, [
            'progresMahasiswa'  => BimbinganModel::appendEvaluasiPembimbing($sesi, $status, $catatanFinal),
            'catatanPembimbing' => $catatanFinal,
            'statusBimbingan'   => $status,
        ]);

        // Jika disetujui (ACC) dan tim sudah memiliki Proposal Awal yang belum selesai ditinjau,
        // sinkronkan otomatis tautan proposal agar Admin & Dosen Peninjau selalu menerima file terbaru yang ACC.
        if ($status === 'Disetujui' && ! empty($sesi['tautanDraftDocs'])) {
            $proposal = $this->proposalModel->findByKelompokId((int) $sesi['idKelompok']);
            if ($proposal && in_array($proposal['statusProposal'], ['Diunggah', 'Sedang Ditinjau'], true)) {
                $this->proposalModel->skipValidation(true)->update((int) $proposal['idProposal'], [
                    'tautanGoogleDocs' => $sesi['tautanDraftDocs'],
                ]);
            }
        }

        return redirect()->to(base_url('pembimbing/bimbingan?kelompok=' . (int) $sesi['idKelompok']))
                         ->with('success', "Evaluasi sesi bimbingan \"{$sesi['topikBimbingan']}\" disimpan sebagai {$status}.");
    }

    // =========================================================================
    // PENGESAHAN TTD DIGITAL SURAT PENGAJUAN PEMBIMBING (1 KALI PER PROPOSAL)
    // =========================================================================
    public function daftarPengesahanTtd()
    {
        $idPembimbing = (int) session()->get('idUser');
        $selectedPkm  = strtoupper(trim((string) ($this->request->getGet('pkm') ?? '')));
        $allItems     = $this->proposalModel->getPengesahanByPembimbing($idPembimbing, null);

        $pkmCounts = [];
        foreach ($allItems as $item) {
            $pkmCounts[$item['jenisPKM']] = ($pkmCounts[$item['jenisPKM']] ?? 0) + 1;
        }

        $filtered = $selectedPkm !== ''
            ? array_values(array_filter($allItems, fn ($r) => strtoupper($r['jenisPKM']) === $selectedPkm))
            : $allItems;

        return view('pembimbing/pengesahan', [
            'title'         => 'Pengesahan TTD Surat Pengajuan | SIPKM-DKKA',
            'pageHeading'   => 'Pengesahan TTD Digital Surat Pengajuan Pembimbing',
            'pageSubheading'=> 'Periksa rincian revisi & tautan Google Drive lampiran bukti revisi mahasiswa sebelum membubuhkan TTD Digital',
            'items'         => $filtered,
            'totalAll'      => count($allItems),
            'pkmCounts'     => $pkmCounts,
            'pkmList'       => $this->templateModel->getAvailableJenisPkm(),
            'selectedPkm'   => $selectedPkm,
        ]);
    }

    public function detailSuratRevisi(int $idProposal)
    {
        $idPembimbing = (int) session()->get('idUser');
        $prop         = $this->proposalModel->findFullById($idProposal);

        if (! $prop || (int) $prop['idPembimbing'] !== $idPembimbing) {
            return redirect()->to(base_url('pembimbing/pengesahan'))->with('error', 'Data pengajuan TTD proposal tidak ditemukan.');
        }

        $driveUrl = ! empty($prop['tautanDriveLampiran']) ? $prop['tautanDriveLampiran'] : ($prop['tautanGoogleDocs'] ?? '');

        return view('pembimbing/detail_surat', [
            'title'         => 'Pengesahan TTD Pembimbing (Split-Screen) | SIPKM-DKKA',
            'pageHeading'   => 'Pratinjau Surat Pengajuan & Pengesahan TTD Pembimbing',
            'pageSubheading'=> $prop['namaKelompok'] . ' · ' . $prop['jenisPKM'],
            'prop'          => $prop,
            'anggota'       => $this->userModel->getAnggotaByKelompok((int) $prop['idKelompok']),
            'preview'       => $this->convertGoogleDocsPreviewUrl($driveUrl),
            'parsedAdmin'   => PeninjauanProposalModel::parseCatatanAdministrasi($prop['catatanAdministrasi'] ?? null),
            'parsedSubst'   => PeninjauanProposalModel::parseCatatanSubstansi($prop['catatanSubstansi'] ?? null),
            'isSplitScreen' => true,
        ]);
    }

    public function simpanTtdDigital(int $idProposal)
    {
        $idPembimbing = (int) session()->get('idUser');
        $prop         = $this->proposalModel->findFullById($idProposal);

        if (! $prop || (int) $prop['idPembimbing'] !== $idPembimbing) {
            return redirect()->back()->with('error', 'Akses pengesahan ditolak.');
        }

        if (($prop['statusPengajuanTtd'] ?? '') !== 'Diajukan ke Pembimbing') {
            return redirect()->back()->with('error', 'TTD hanya dapat dibubuhkan saat status pengajuan adalah Diajukan ke Pembimbing (menunggu pengajuan ulang bila sebelumnya ditolak).');
        }

        $signatureData = trim((string) $this->request->getPost('ttd_canvas'));
        $savedPath     = SipkmHelper::saveCanvasSignature($signatureData, 'ttd_pemb_' . $idProposal);
        if (! $savedPath) {
            return redirect()->back()->with('error', 'Wajib menandatangani area Canvas TTD Digital sebelum menyetujui pengesahan.');
        }

        $this->proposalModel->skipValidation(true)->update($idProposal, [
            'ttdPembimbing'              => $savedPath,
            'tglTtdPembimbing'           => date('Y-m-d'),
            'statusPengajuanTtd'         => 'Disetujui & Ber-TTD',
            'catatanPenolakanPembimbing' => null,
        ]);

        return redirect()->to(base_url('pembimbing/surat-revisi/detail/' . $idProposal))
                         ->with('success', 'Tanda Tangan Digital Pembimbing berhasil disahkan. Status surat kini: Disetujui & Ber-TTD.');
    }

    public function tolakTtdDigital(int $idProposal)
    {
        $idPembimbing = (int) session()->get('idUser');
        $prop         = $this->proposalModel->findFullById($idProposal);

        if (! $prop || (int) $prop['idPembimbing'] !== $idPembimbing) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }

        $catatanTolak = trim((string) $this->request->getPost('catatanPenolakanPembimbing'));
        if ($catatanTolak === '') {
            return redirect()->back()->with('error', 'Tuliskan alasan/catatan penolakan agar Ketua Kelompok tahu poin yang harus diperbaiki.');
        }

        $this->proposalModel->skipValidation(true)->update($idProposal, [
            'statusPengajuanTtd'         => 'Ditolak Pembimbing',
            'catatanPenolakanPembimbing' => $catatanTolak,
            'ttdPembimbing'              => null,
            'tglTtdPembimbing'           => null,
        ]);

        return redirect()->to(base_url('pembimbing/surat-revisi/detail/' . $idProposal))
                         ->with('warning', 'Pengajuan TTD ditolak dan dikembalikan kepada Ketua Kelompok untuk diperbaiki.');
    }

    public function cetakPdfSuratRevisi(int $idProposal)
    {
        $idPembimbing = (int) session()->get('idUser');
        $prop         = $this->proposalModel->findFullById($idProposal);

        if (! $prop || (int) $prop['idPembimbing'] !== $idPembimbing) {
            return redirect()->to(base_url('pembimbing/pengesahan'))->with('error', 'Surat Pengajuan TTD tidak ditemukan.');
        }

        return view('pdf/surat_pengajuan_ttd', [
            'title'    => 'Surat Pengajuan TTD Pembimbing — ' . ($prop['namaKelompok'] ?? ''),
            'proposal' => $prop,
            'anggota'  => $this->userModel->getAnggotaByKelompok((int) $prop['idKelompok']),
        ]);
    }
}
