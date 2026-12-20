<?php

namespace App\Controllers;

use App\Libraries\SipkmHelper;
use App\Models\PeninjauanProposalModel;
use App\Models\ProposalPkmModel;
use App\Models\TemplatePenilaianModel;
use App\Models\UserModel;

class DosenController extends BaseController
{
    protected UserModel $userModel;
    protected ProposalPkmModel $proposalModel;
    protected PeninjauanProposalModel $peninjauanModel;
    protected TemplatePenilaianModel $templateModel;

    public function __construct()
    {
        $this->userModel       = new UserModel();
        $this->proposalModel   = new ProposalPkmModel();
        $this->peninjauanModel = new PeninjauanProposalModel();
        $this->templateModel   = new TemplatePenilaianModel();
    }

    public function dashboard()
    {
        $idPeninjau = (int) session()->get('idUser');
        $tugasList  = $this->peninjauanModel->getTugasByPeninjau($idPeninjau);

        $belum = count(array_filter($tugasList, fn ($t) => $t['statusPenugasan'] === 'Belum Ditinjau'));
        $sudah = count(array_filter($tugasList, fn ($t) => $t['statusPenugasan'] === 'Selesai'));

        return view('dosen/dashboard', [
            'title'         => 'Dasbor Dosen Peninjau | SIPKM-DKKA',
            'pageHeading'   => 'Dasbor Dosen Peninjau Proposal PKM',
            'pageSubheading'=> 'Evaluasi Administrasi, Rubrik Substansi dinamis & pembubuhan TTD Digital Peninjau',
            'totalTugas'    => count($tugasList),
            'belumTinjau'   => $belum,
            'sudahTinjau'   => $sudah,
            'tugasList'     => $tugasList,
            'rightSummary'  => [
                'title'    => 'Beban Peninjauan Anda',
                'subtitle' => 'Setiap tugas menampilkan 1 template sesuai slot plotting (Administrasi atau Substansi) beserta TTD Digital Peninjau.',
                'items'    => [
                    ['label' => 'Total Plotting', 'value' => count($tugasList) . ' Tugas'],
                    ['label' => 'Menunggu Evaluasi', 'value' => $belum . ' Tugas'],
                    ['label' => 'Selesai & Ber-TTD', 'value' => $sudah . ' Tugas'],
                ],
            ],
        ]);
    }

    public function peninjauan()
    {
        $idPeninjau  = (int) session()->get('idUser');
        $selectedPkm = strtoupper(trim((string) ($this->request->getGet('pkm') ?? '')));
        $allTugas    = $this->peninjauanModel->getTugasByPeninjau($idPeninjau, null);

        $pkmCounts = [];
        foreach ($allTugas as $t) {
            $pkmCounts[$t['jenisPKM']] = ($pkmCounts[$t['jenisPKM']] ?? 0) + 1;
        }

        $filtered = $selectedPkm !== ''
            ? array_values(array_filter($allTugas, fn ($r) => strtoupper($r['jenisPKM']) === $selectedPkm))
            : $allTugas;

        return view('dosen/peninjauan', [
            'title'       => 'Daftar Peninjauan Proposal | SIPKM-DKKA',
            'pageHeading' => 'Daftar Tugas Peninjauan Proposal PKM',
            'pageSubheading'=> 'Pilih skema PKM lalu buka Split-Screen evaluasi proposal mahasiswa',
            'tugasList'   => $filtered,
            'totalAll'    => count($allTugas),
            'pkmCounts'   => $pkmCounts,
            'pkmList'     => $this->templateModel->getAvailableJenisPkm(),
            'selectedPkm' => $selectedPkm,
        ]);
    }

    public function detailPeninjauan(int $idPeninjauan)
    {
        $idPeninjau = (int) session()->get('idUser');
        $pen        = $this->peninjauanModel->findDetailForReview($idPeninjauan);

        if (! $pen || (int) $pen['idPeninjau'] !== $idPeninjau) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Data penugasan tidak ditemukan.');
        }

        $aspekAdmin     = $this->templateModel->getAdministrasiAspek();
        $rubrikSubst    = $this->templateModel->getSubstansiRubrikByPkm((string) $pen['jenisPKM']);
        $parsedAdmin    = PeninjauanProposalModel::parseCatatanAdministrasi($pen['catatanAdministrasi']);
        $parsedSubst    = PeninjauanProposalModel::parseCatatanSubstansi($pen['catatanSubstansi']);
        $isLocked       = ($pen['statusPenugasan'] === 'Selesai' && ! empty($pen['ttdPeninjau']));

        return view('dosen/detail_peninjauan', [
            'title'          => 'Evaluasi Proposal ' . ($pen['jenisTinjauan'] ?? '') . ' | SIPKM-DKKA',
            'pageHeading'    => 'Evaluasi ' . ($pen['jenisTinjauan'] ?? 'Proposal') . ' (' . $pen['jenisPKM'] . ')',
            'pageSubheading' => $pen['namaKelompok'] . ' · Ketua: ' . ($pen['namaKetua'] ?? '-'),
            'pen'            => $pen,
            'jenisTinjauan'  => (string) ($pen['jenisTinjauan'] ?? 'Administrasi'),
            'preview'        => $this->convertGoogleDocsPreviewUrl($pen['tautanGoogleDocs']),
            'aspekAdmin'     => $aspekAdmin,
            'rubrikSubst'    => $rubrikSubst,
            'parsedAdmin'    => $parsedAdmin,
            'parsedSubst'    => $parsedSubst,
            'isLocked'       => $isLocked,
            'isSplitScreen'  => true,
        ]);
    }

    public function simpanAdministrasi(int $idPeninjauan)
    {
        $idPeninjau = (int) session()->get('idUser');
        $pen        = $this->peninjauanModel->findDetailForReview($idPeninjauan);

        if (! $pen || (int) $pen['idPeninjau'] !== $idPeninjau) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }
        if (($pen['jenisTinjauan'] ?? '') !== 'Administrasi') {
            return redirect()->back()->with('error', 'Tugas Anda pada proposal ini adalah Peninjauan Substansi, bukan Administrasi.');
        }
        if ($pen['statusPenugasan'] === 'Selesai') {
            return redirect()->back()->with('error', 'Peninjauan sudah dikirim dan ber-TTD sehingga tidak dapat diubah lagi.');
        }

        $aspekList    = $this->templateModel->getAdministrasiAspek();
        $checks       = (array) $this->request->getPost('adm_check');
        $notes        = (array) $this->request->getPost('adm_note');
        $extra        = trim((string) $this->request->getPost('catatan_tambahan'));
        $bidangIlmu   = trim((string) $this->request->getPost('bidang_ilmu'));
        $semuaSesuai  = (bool) $this->request->getPost('semua_sesuai');

        $formatted = PeninjauanProposalModel::formatCatatanAdministrasi([
            'bidang_ilmu' => $bidangIlmu,
            'reviewer'    => (string) session()->get('namaLengkap'),
            'tanggal'     => date('d M Y'),
        ], $checks, $notes, $extra, $semuaSesuai, $aspekList);

        $this->peninjauanModel->skipValidation(true)->update($idPeninjauan, [
            'catatanAdministrasi' => $formatted,
        ]);

        return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan))
                         ->with('success', 'Card 1 (Penilaian Administrasi) berhasil disimpan sebagai draf.');
    }

    public function simpanSubstansi(int $idPeninjauan)
    {
        $idPeninjau = (int) session()->get('idUser');
        $pen        = $this->peninjauanModel->findDetailForReview($idPeninjauan);

        if (! $pen || (int) $pen['idPeninjau'] !== $idPeninjau) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }
        if (($pen['jenisTinjauan'] ?? '') !== 'Substansi') {
            return redirect()->back()->with('error', 'Tugas Anda pada proposal ini adalah Peninjauan Administrasi, bukan Substansi.');
        }
        if ($pen['statusPenugasan'] === 'Selesai') {
            return redirect()->back()->with('error', 'Peninjauan sudah dikirim dan ber-TTD.');
        }

        $rubrik   = $this->templateModel->getSubstansiRubrikByPkm((string) $pen['jenisPKM']);
        $scores   = (array) $this->request->getPost('sub_score');
        $notes    = (array) $this->request->getPost('sub_note');
        $komentar = trim((string) $this->request->getPost('komentar_substansi'));

        foreach ($rubrik as $item) {
            $k = (string) $item['key'];
            $s = isset($scores[$k]) && is_numeric($scores[$k]) ? (int) $scores[$k] : 0;
            if (! array_key_exists($s, PeninjauanProposalModel::SKOR_SUBSTANSI)) {
                return redirect()->back()->with('error', "Pilih skor resmi (1, 2, 3, 5, 6, atau 7) pada kriteria: {$item['kriteria']}.");
            }
        }

        $formatted = PeninjauanProposalModel::formatCatatanSubstansi(
            (string) $pen['jenisPKM'],
            [
                'reviewer' => (string) session()->get('namaLengkap'),
                'tanggal'  => date('d M Y'),
            ],
            $scores,
            $notes,
            $komentar,
            $rubrik
        );

        $this->peninjauanModel->skipValidation(true)->update($idPeninjauan, [
            'catatanSubstansi' => $formatted,
        ]);

        return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan))
                         ->with('success', 'Card 2 (Penilaian Substansi ' . $pen['jenisPKM'] . ') berhasil disimpan sebagai draf.');
    }

    /**
     * Finalisasi & TTD Digital Peninjau (sesuai 1 template tugas: Administrasi ATAU Substansi).
     */
    public function kirimKeMahasiswa(int $idPeninjauan)
    {
        $idPeninjau = (int) session()->get('idUser');
        $pen        = $this->peninjauanModel->findDetailForReview($idPeninjauan);

        if (! $pen || (int) $pen['idPeninjau'] !== $idPeninjau) {
            return redirect()->back()->with('error', 'Akses ditolak.');
        }
        if ($pen['statusPenugasan'] === 'Selesai') {
            return redirect()->back()->with('error', 'Hasil peninjauan untuk tugas ini sudah disahkan sebelumnya.');
        }

        $jenis = (string) ($pen['jenisTinjauan'] ?? 'Administrasi');
        if ($jenis === 'Administrasi' && trim((string) $pen['catatanAdministrasi']) === '') {
            return redirect()->back()->with('error', 'Wajib menyimpan draf Penilaian Administrasi terlebih dahulu sebelum membubuhkan TTD.');
        }
        if ($jenis === 'Substansi' && trim((string) $pen['catatanSubstansi']) === '') {
            return redirect()->back()->with('error', 'Wajib menyimpan draf Penilaian Substansi terlebih dahulu sebelum membubuhkan TTD.');
        }

        $signatureData = trim((string) $this->request->getPost('ttd_canvas'));
        $savedPath     = SipkmHelper::saveCanvasSignature($signatureData, 'ttd_peninjau_' . $idPeninjauan);

        if (! $savedPath) {
            return redirect()->back()->with('error', 'Tanda Tangan Digital Peninjau wajib dibubuhkan pada Canvas TTD sebelum mengesahkan hasil peninjauan.');
        }

        $db = db_connect();
        $db->transBegin();

        $this->peninjauanModel->skipValidation(true)->update($idPeninjauan, [
            'ttdPeninjau'      => $savedPath,
            'statusPenugasan'  => 'Selesai',
            'tglSelesaiTinjau' => date('Y-m-d'),
        ]);

        // Jika kedua peninjau (Administrasi & Substansi) sudah selesai & ber-TTD, ubah statusProposal menjadi 'Revisi'
        if ($this->peninjauanModel->isBothCompleted((int) $pen['idProposal'])) {
            if (in_array((string) $pen['statusProposal'], ['Diunggah', 'Sedang Ditinjau'], true)) {
                $this->proposalModel->skipValidation(true)->update((int) $pen['idProposal'], [
                    'statusProposal' => 'Revisi',
                ]);
            }
        }

        $db->transCommit();

        return redirect()->to(base_url('dosen/peninjauan/detail/' . $idPeninjauan))
                         ->with('success', "TTD Peninjau {$jenis} tersimpan! Hasil penilaian Anda otomatis tergabung dalam Surat Hasil Peninjauan Mahasiswa.");
    }

    public function cetakPdfSuratRevisi(int $idPeninjauan)
    {
        $idPeninjau = (int) session()->get('idUser');
        $pen        = $this->peninjauanModel->findDetailForReview($idPeninjauan);

        if (! $pen || (int) $pen['idPeninjau'] !== $idPeninjau || empty($pen['ttdPeninjau'])) {
            return redirect()->to(base_url('dosen/peninjauan'))->with('error', 'Hasil peninjauan belum ditandatangani.');
        }

        $proposal = $this->proposalModel->findFullById((int) $pen['idProposal']);
        $pair     = $this->peninjauanModel->getPairByProposalId((int) $pen['idProposal']);
        $adm      = $pair['Administrasi'];
        $sub      = $pair['Substansi'];

        return view('pdf/surat_revisi', [
            'title'       => 'Surat Hasil Peninjauan Proposal PKM — ' . ($pen['namaKelompok'] ?? ''),
            'proposal'    => $proposal,
            'penAdm'      => $adm,
            'penSub'      => $sub,
            'anggota'     => $this->userModel->getAnggotaByKelompok((int) $pen['idKelompok']),
            'parsedAdmin' => PeninjauanProposalModel::parseCatatanAdministrasi($adm['catatanAdministrasi'] ?? null),
            'parsedSubst' => PeninjauanProposalModel::parseCatatanSubstansi($sub['catatanSubstansi'] ?? null),
        ]);
    }
}
