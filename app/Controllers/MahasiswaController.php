<?php

namespace App\Controllers;

use App\Libraries\SipkmHelper;
use App\Models\BimbinganModel;
use App\Models\KelompokPkmModel;
use App\Models\PeninjauanProposalModel;
use App\Models\ProposalPkmModel;
use App\Models\TemplatePenilaianModel;
use App\Models\UserModel;

class MahasiswaController extends BaseController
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

    /**
     * API Autocomplete Mahasiswa Bebas (idKelompok IS NULL).
     */
    public function searchFreeStudentsApi()
    {
        $q        = trim((string) ($this->request->getGet('q') ?? ''));
        $students = $this->userModel->getFreeStudents($q);

        $out = [];
        foreach ($students as $s) {
            $parsed = SipkmHelper::parseNimUbl((string) $s['nim']);
            $out[]  = [
                'idUser'       => (int) $s['idUser'],
                'nim'          => (string) $s['nim'],
                'namaLengkap'  => (string) $s['namaLengkap'],
                'programStudi' => (string) ($s['programStudi'] ?: ($parsed['programStudi'] ?? '-')),
                'angkatan'     => (string) ($parsed['angkatan'] ?? ('20' . substr((string) $s['nim'], 0, 2))),
            ];
        }

        return $this->response->setJSON(['students' => $out]);
    }

    /**
     * Helper data lengkap konteks kelompok & empty state onboarding.
     */
    private function loadContext(): array
    {
        $user       = $this->getCurrentUser($this->userModel);
        $idKelompok = ($user && $user['idKelompok'] !== null) ? (int) $user['idKelompok'] : null;

        if (! $user || $idKelompok === null) {
            return [
                'user'              => $user,
                'idKelompok'        => null,
                'isKetua'           => false,
                'isEmptyOnboarding' => true,
                'kelompok'          => null,
                'anggota'           => [],
                'bimbingan'         => [],
                'bimbinganStats'    => ['Menunggu Review' => 0, 'Perlu Perbaikan' => 0, 'Disetujui' => 0, 'total' => 0],
                'proposal'          => null,
                'peninjauan'        => null,
            ];
        }

        $kelompok       = $this->kelompokModel->findDetailById($idKelompok);
        $anggota        = $this->userModel->getAnggotaByKelompok($idKelompok);
        $bimbingan      = $this->bimbinganModel->getByKelompok($idKelompok);
        $bimbinganStats = $this->bimbinganModel->getStatistikKelompok($idKelompok);
        $proposal       = $this->proposalModel->findByKelompokId($idKelompok);
        $peninjauan     = $proposal ? $this->peninjauanModel->findDetailForReview((int) ($this->peninjauanModel->findByProposalId((int) $proposal['idProposal'])['idPeninjauan'] ?? 0)) : null;

        return [
            'user'              => $user,
            'idKelompok'        => $idKelompok,
            'isKetua'           => ($user['role'] === 'Ketua'),
            'isEmptyOnboarding' => false,
            'kelompok'          => $kelompok,
            'anggota'           => $anggota,
            'bimbingan'         => $bimbingan,
            'bimbinganStats'    => $bimbinganStats,
            'proposal'          => $proposal,
            'peninjauan'        => $peninjauan,
        ];
    }

    /**
     * Dasbor Mahasiswa (Menampilkan Empty State Onboarding bila idKelompok IS NULL).
     */
    public function dashboard()
    {
        $ctx = $this->loadContext();

        if ($ctx['isEmptyOnboarding']) {
            return view('mahasiswa/empty_onboarding', [
                'title'             => 'Dasbor Mahasiswa | SIPKM-DKKA',
                'pageHeading'       => 'Dasbor Mahasiswa PKM',
                'pageSubheading'    => 'Mulai perjalanan PKM Anda dengan mendaftarkan kelompok tim lintas program studi',
                'isEmptyOnboarding' => true,
                'user'              => $ctx['user'],
                'featureTitle'      => 'Selamat Datang di Portal PKM Universitas Budi Luhur!',
            ]);
        }

        $prodiMap = [];
        foreach ($ctx['anggota'] as $a) {
            $p            = $a['programStudi'] ?: 'Lainnya';
            $prodiMap[$p] = ($prodiMap[$p] ?? 0) + 1;
        }

        return view('mahasiswa/dashboard', [
            'title'          => 'Dasbor Tim PKM | SIPKM-DKKA',
            'pageHeading'    => 'Dasbor Tim: ' . ($ctx['kelompok']['namaKelompok'] ?? 'Kelompok PKM'),
            'pageSubheading' => ($ctx['isKetua'] ? 'Ketua Kelompok (Akses Penuh)' : 'Anggota Tim (Mode Pantau / Read-Only)') . ' · Periode ' . ($ctx['kelompok']['tahunPeriode'] ?? date('Y')),
            'ctx'            => $ctx,
            'prodiMap'       => $prodiMap,
        ]);
    }

    /**
     * Menu Data Kelompok (Dinamis: Form Pendaftaran saat idKelompok IS NULL, Kartu Info Tim saat sudah berkelompok).
     */
    public function kelompok()
    {
        $ctx = $this->loadContext();

        if ($ctx['isEmptyOnboarding']) {
            return view('mahasiswa/kelompok_form', [
                'title'             => 'Pendaftaran Kelompok PKM | SIPKM-DKKA',
                'pageHeading'       => 'Daftarkan Kelompok PKM Baru',
                'pageSubheading'    => 'Lengkapi Ketua (1 orang), 2–4 Anggota lintas min. 2 Program Studi, maks. 2 per Angkatan',
                'isEmptyOnboarding' => true,
                'user'              => $ctx['user'],
                'daftarPembimbing'  => $this->userModel->getPembimbingWithKuota(true),
                'freeStudents'      => $this->userModel->getFreeStudents(),
                'allStudents'       => $this->userModel->getAllStudentsWithTeamStatus(),
            ]);
        }

        return view('mahasiswa/kelompok_info', [
            'title'          => 'Data Kelompok PKM | SIPKM-DKKA',
            'pageHeading'    => 'Profil & Komposisi Kelompok PKM',
            'pageSubheading' => $ctx['kelompok']['namaKelompok'] . ' · Pembimbing: ' . ($ctx['kelompok']['namaPembimbing'] ?? '-'),
            'ctx'            => $ctx,
            'freeStudents'   => $this->userModel->getFreeStudents(),
        ]);
    }

    /**
     * Proses Pembuatan Kelompok Baru (POST) — Validasi Ketat Komposisi & Pemisahan Peran Saat Submit.
     */
    public function buatKelompok()
    {
        $user = $this->getCurrentUser($this->userModel);
        if (! $user) {
            return redirect()->to(base_url('login'));
        }
        if ($user['idKelompok'] !== null) {
            return redirect()->to(base_url('mahasiswa/kelompok'))->with('error', 'Anda sudah terdaftar pada sebuah kelompok PKM.');
        }

        $namaKelompok = trim((string) $this->request->getPost('namaKelompok'));
        $tahunPeriode = preg_replace('/\D/', '', trim((string) ($this->request->getPost('tahunPeriode') ?? date('Y'))));
        $idPembimbing = (int) $this->request->getPost('idPembimbing');
        $ketuaInput   = trim((string) $this->request->getPost('ketua_nim'));
        $anggotaInput = (array) $this->request->getPost('anggota_nim');

        if ($namaKelompok === '' || strlen($tahunPeriode) !== 4 || $idPembimbing <= 0) {
            return redirect()->back()->withInput()->with('error', 'Nama Kelompok, Tahun Periode (4 digit), dan Dosen Pembimbing wajib diisi.');
        }

        // Validasi Pembimbing & Sisa Kuota
        $pembimbing = $this->userModel->findByUserId($idPembimbing);
        if (! $pembimbing || $pembimbing['role'] !== 'Pembimbing' || $pembimbing['statusAkun'] !== 'Aktif') {
            return redirect()->back()->withInput()->with('error', 'Dosen Pembimbing tidak ditemukan atau nonaktif.');
        }
        $kuotaMaks = (int) ($pembimbing['kuotaBimbingan'] ?? 2);
        $used      = $this->userModel->countBimbinganByPembimbing($idPembimbing);
        if ($used >= $kuotaMaks) {
            return redirect()->back()->withInput()->with('error', "Kuota bimbingan {$pembimbing['namaLengkap']} sudah penuh ({$used}/{$kuotaMaks}).");
        }

        // Lookup Ketua berdasarkan NIM / Nama
        $ketuaRow = $this->resolveStudentAccount($ketuaInput);
        if (! $ketuaRow) {
            return redirect()->back()->withInput()->with('error', 'Akun Ketua Kelompok ("' . esc($ketuaInput) . '") tidak ditemukan. Pastikan mahasiswa sudah mendaftar akun terlebih dahulu.');
        }
        if ($ketuaRow['idKelompok'] !== null) {
            return redirect()->back()->withInput()->with('error', "Mahasiswa {$ketuaRow['namaLengkap']} ({$ketuaRow['nim']}) sudah tergabung di kelompok lain.");
        }

        // Lookup seluruh Anggota
        $memberRows = [$ketuaRow];
        $seenIds    = [(int) $ketuaRow['idUser']];
        $includesMe = ((int) $ketuaRow['idUser'] === (int) $user['idUser']);

        foreach ($anggotaInput as $rawAng) {
            $clean = trim((string) $rawAng);
            if ($clean === '') {
                continue;
            }
            $mRow = $this->resolveStudentAccount($clean);
            if (! $mRow) {
                return redirect()->back()->withInput()->with('error', 'Akun Anggota ("' . esc($clean) . '") belum terdaftar di sistem SIPKM-DKKA.');
            }
            if ($mRow['idKelompok'] !== null) {
                return redirect()->back()->withInput()->with('error', "Mahasiswa {$mRow['namaLengkap']} ({$mRow['nim']}) sudah tergabung di kelompok lain.");
            }
            if (in_array((int) $mRow['idUser'], $seenIds, true)) {
                return redirect()->back()->withInput()->with('error', "Terdapat duplikasi nama/NIM pada {$mRow['namaLengkap']} di Ketua dan/atau Anggota.");
            }
            $seenIds[]    = (int) $mRow['idUser'];
            $memberRows[] = $mRow;
            if ((int) $mRow['idUser'] === (int) $user['idUser']) {
                $includesMe = true;
            }
        }

        if (! $includesMe) {
            return redirect()->back()->withInput()->with('error', 'Akun Anda sendiri wajib tercantum dalam susunan kelompok (sebagai Ketua atau salah satu Anggota).');
        }

        // Validasi Ketat Komposisi Tim (3-5 orang, min 2 prodi, maks 2 per angkatan)
        $comp = SipkmHelper::validateKomposisiKelompok($memberRows);
        if (! $comp['valid']) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $comp['errors']));
        }

        // Eksekusi Transaksional: Insert KELOMPOK_PKM + Pemisahan Peran (Ketua -> Ketua, Anggota -> Member)
        $db = db_connect();
        $db->transBegin();

        $this->kelompokModel->insert([
            'idPembimbing' => $idPembimbing,
            'namaKelompok' => $namaKelompok,
            'tahunPeriode' => $tahunPeriode,
        ]);
        $newKelompokId = (int) $this->kelompokModel->getInsertID();

        foreach ($memberRows as $idx => $mr) {
            $newRole = ($idx === 0) ? 'Ketua' : 'Member';
            $this->userModel->skipValidation(true)->update((int) $mr['idUser'], [
                'idKelompok' => $newKelompokId,
                'role'       => $newRole,
            ]);
        }

        if ($db->transStatus() === false) {
            $db->transRollback();
            return redirect()->back()->withInput()->with('error', 'Terjadi kesalahan saat menyimpan data kelompok.');
        }

        $db->transCommit();

        // Perbarui sesi pengguna aktif seketika
        $myNewRole = ((int) $ketuaRow['idUser'] === (int) $user['idUser']) ? 'Ketua' : 'Member';
        session()->set([
            'idKelompok' => $newKelompokId,
            'role'       => $myNewRole,
        ]);

        return redirect()->to(base_url('mahasiswa/dashboard'))
                         ->with('success', "Kelompok \"{$namaKelompok}\" berhasil didaftarkan! Peran Anda kini: " . SipkmHelper::roleDisplayLabel($myNewRole) . '.');
    }

    /**
     * Ketua menambahkan anggota susulan bila jumlah anggota masih < 5.
     */
    public function tambahAnggota()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding'] || ! $ctx['isKetua']) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat menambahkan anggota baru.');
        }

        if (count($ctx['anggota']) >= 5) {
            return redirect()->back()->with('error', 'Kelompok sudah mencapai batas maksimal 5 anggota.');
        }

        $input = trim((string) $this->request->getPost('member_nim'));
        $newMhs = $this->resolveStudentAccount($input);
        if (! $newMhs) {
            return redirect()->back()->with('error', 'Mahasiswa dengan NIM/Nama tersebut belum memiliki akun.');
        }
        if ($newMhs['idKelompok'] !== null) {
            return redirect()->back()->with('error', "{$newMhs['namaLengkap']} sudah tergabung di kelompok lain.");
        }

        $candidate = array_merge($ctx['anggota'], [$newMhs]);
        $comp      = SipkmHelper::validateKomposisiKelompok($candidate);
        if (! $comp['valid']) {
            return redirect()->back()->with('error', implode(' ', $comp['errors']));
        }

        $this->userModel->skipValidation(true)->update((int) $newMhs['idUser'], [
            'idKelompok' => $ctx['idKelompok'],
            'role'       => 'Member',
        ]);

        return redirect()->to(base_url('mahasiswa/kelompok'))
                         ->with('success', "{$newMhs['namaLengkap']} berhasil ditambahkan ke dalam tim.");
    }

    private function resolveStudentAccount(string $input): ?array
    {
        $clean = trim($input);
        if ($clean === '') {
            return null;
        }

        // Ekstrak NIM 10 digit jika input datang dalam format autocomplete "Nama (2412500401 - Prodi)"
        if (preg_match('/\b(\d{10})\b/', $clean, $m)) {
            $byNim = $this->userModel->findByNim($m[1]);
            if ($byNim && in_array($byNim['role'], ['Member', 'Ketua'], true) && $byNim['statusAkun'] === 'Aktif') {
                return $byNim;
            }
        }

        $byExactName = $this->userModel->whereIn('role', ['Member', 'Ketua'])
                                       ->where('statusAkun', 'Aktif')
                                       ->where('namaLengkap', $clean)
                                       ->first();

        return $byExactName ?: null;
    }

    // =========================================================================
    // CATATAN BIMBINGAN (TAB 1: LOGBOOK + INLINE PERBAIKAN, TAB 2: PRA-FINAL TTD)
    // =========================================================================
    public function bimbingan()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding']) {
            return view('mahasiswa/empty_onboarding', [
                'title'             => 'Catatan Bimbingan | SIPKM-DKKA',
                'pageHeading'       => 'Catatan Bimbingan & Pra-Final TTD',
                'pageSubheading'    => 'Daftarkan kelompok terlebih dahulu untuk mengisi logbook bimbingan',
                'isEmptyOnboarding' => true,
                'user'              => $ctx['user'],
                'featureTitle'      => 'Logbook Bimbingan Belum Aktif',
            ]);
        }

        $activeTab = (string) ($this->request->getGet('tab') ?? 'logbook');
        return view('mahasiswa/bimbingan', [
            'title'          => 'Catatan Bimbingan | SIPKM-DKKA',
            'pageHeading'    => 'Catatan Bimbingan & Pengajuan TTD Pembimbing',
            'pageSubheading' => 'Tab 1: Logbook bimbingan rutin · Tab 2: Pengajuan draft pra-final pengesahan TTD Pembimbing',
            'ctx'            => $ctx,
            'activeTab'      => $activeTab,
        ]);
    }

    public function tambahLogbookBimbingan()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding'] || ! $ctx['isKetua']) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat mencatat sesi bimbingan baru.');
        }

        $tgl     = trim((string) ($this->request->getPost('tglBimbingan') ?? date('Y-m-d')));
        $topik   = trim((string) $this->request->getPost('topikBimbingan'));
        $tautan  = trim((string) $this->request->getPost('tautanDraftDocs'));
        $progres = trim((string) $this->request->getPost('progresMahasiswa'));

        if ($topik === '' || $progres === '' || ! $this->isValidGoogleUrl($tautan, true)) {
            return redirect()->back()->withInput()->with('error', 'Topik, progres, dan tautan Google Drive (https://drive.google.com/...) yang valid wajib diisi.');
        }

        $driveCheck = $this->verifyGoogleDrivePublicAccess($tautan);
        if (! $driveCheck['ok']) {
            return redirect()->back()->withInput()->with('error', $driveCheck['message']);
        }

        $this->bimbinganModel->insert([
            'idKelompok'        => $ctx['idKelompok'],
            'tglBimbingan'      => $tgl,
            'topikBimbingan'    => $topik,
            'tautanDraftDocs'   => $tautan,
            'progresMahasiswa'  => BimbinganModel::buildInitialProgres($progres, $tautan, $tgl),
            'catatanPembimbing' => null,
            'statusBimbingan'   => 'Menunggu Review',
        ]);

        return redirect()->to(base_url('mahasiswa/bimbingan?tab=logbook'))
                         ->with('success', 'Sesi logbook bimbingan berhasil dikirim ke Dosen Pembimbing.');
    }

    /**
     * Inline per-session revision update saat statusBimbingan = 'Perlu Perbaikan' (tanpa baris duplikat).
     */
    public function kirimPerbaikanBimbingan(int $idBimbingan)
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding'] || ! $ctx['isKetua']) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat memperbarui sesi perbaikan bimbingan.');
        }

        $row = $this->bimbinganModel->find($idBimbingan);
        if (! $row || (int) $row['idKelompok'] !== $ctx['idKelompok']) {
            return redirect()->back()->with('error', 'Sesi bimbingan tidak ditemukan.');
        }
        if ($row['statusBimbingan'] !== 'Perlu Perbaikan') {
            return redirect()->back()->with('error', 'Hanya sesi berstatus Perlu Perbaikan yang dapat diperbarui.');
        }

        $tautan  = trim((string) $this->request->getPost('tautanDraftDocs'));
        $progres = trim((string) $this->request->getPost('progresMahasiswa'));

        if ($progres === '' || ! $this->isValidGoogleUrl($tautan, true)) {
            return redirect()->back()->with('error', 'Tautan Google Drive (https://drive.google.com/...) yang valid dan ringkasan perbaikan wajib diisi.');
        }

        $driveCheck = $this->verifyGoogleDrivePublicAccess($tautan);
        if (! $driveCheck['ok']) {
            return redirect()->back()->with('error', $driveCheck['message']);
        }

        $this->bimbinganModel->update($idBimbingan, [
            'tautanDraftDocs'  => $tautan,
            'progresMahasiswa' => BimbinganModel::appendRevisiMahasiswa($row, $progres, $tautan),
            'tglBimbingan'     => date('Y-m-d'),
            'statusBimbingan'  => 'Menunggu Review',
        ]);

        return redirect()->to(base_url('mahasiswa/bimbingan?tab=logbook'))
                         ->with('success', 'Perbaikan pada sesi bimbingan #' . $idBimbingan . ' telah dikirim ulang untuk direview.');
    }

    /**
     * Tab 2 Bimbingan: Pengajuan Draft Pra-Final ke Dosen Pembimbing untuk Pengesahan TTD.
     */
    public function ajukanDraftPraFinal()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding'] || ! $ctx['isKetua']) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat mengajukan draft pra-final.');
        }

        $peninjauan = $ctx['peninjauan'];
        if (! $peninjauan || empty($peninjauan['ttdPeninjau']) || $peninjauan['statusSuratRevisi'] === 'Belum Terbit') {
            return redirect()->back()->with('error', 'Pengajuan ke Dosen Pembimbing baru terbuka setelah Surat Revisi ditandatangani oleh Dosen Peninjau.');
        }

        if ($peninjauan['statusSuratRevisi'] === 'Disetujui & Ber-TTD') {
            return redirect()->back()->with('error', 'Surat Revisi sudah Disetujui & Ber-TTD lengkap oleh Dosen Pembimbing.');
        }

        $tautanPraFinal = trim((string) $this->request->getPost('tautanGoogleDocs'));
        if (! $this->isValidGoogleUrl($tautanPraFinal, true)) {
            return redirect()->back()->with('error', 'Masukkan tautan Google Drive (https://drive.google.com/...) draft pra-final yang valid.');
        }

        $driveCheck = $this->verifyGoogleDrivePublicAccess($tautanPraFinal);
        if (! $driveCheck['ok']) {
            return redirect()->back()->with('error', $driveCheck['message']);
        }

        // Perbarui tautan Google Drive proposal dengan draft pra-final agar Pembimbing dapat mem-preview langsung
        $this->proposalModel->skipValidation(true)->update((int) $ctx['proposal']['idProposal'], [
            'tautanGoogleDocs' => $tautanPraFinal,
        ]);

        $this->peninjauanModel->skipValidation(true)->update((int) $peninjauan['idPeninjauan'], [
            'statusSuratRevisi'          => 'Diajukan ke Pembimbing',
            'catatanPenolakanPembimbing' => null,
        ]);

        return redirect()->to(base_url('mahasiswa/bimbingan?tab=pra_final'))
                         ->with('success', 'Draft pra-final berhasil diajukan ke Dosen Pembimbing untuk pemeriksaan dan pengesahan TTD Digital.');
    }

    // =========================================================================
    // PROPOSAL AWAL
    // =========================================================================
    public function proposal()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding']) {
            return view('mahasiswa/empty_onboarding', [
                'title'             => 'Proposal Awal | SIPKM-DKKA',
                'pageHeading'       => 'Pengajuan Proposal Awal PKM',
                'pageSubheading'    => 'Daftarkan kelompok terlebih dahulu sebelum mengajukan proposal PKM',
                'isEmptyOnboarding' => true,
                'user'              => $ctx['user'],
                'featureTitle'      => 'Menu Proposal Awal Terkunci',
            ]);
        }

        $approvedBimbingan = null;
        foreach ($ctx['bimbingan'] as $bRow) {
            if (($bRow['statusBimbingan'] ?? '') === 'Disetujui') {
                $approvedBimbingan = $bRow;
                break;
            }
        }

        return view('mahasiswa/proposal', [
            'title'             => 'Proposal Awal | SIPKM-DKKA',
            'pageHeading'       => 'Pengajuan Proposal Awal PKM',
            'pageSubheading'    => 'Pastikan tautan Google Drive telah dibuka akses untuk semua orang (Siapa saja yang memiliki link → Pelihat / Viewer)',
            'ctx'               => $ctx,
            'pkmList'           => $this->templateModel->getAvailableJenisPkm(),
            'approvedBimbingan' => $approvedBimbingan,
        ]);
    }

    public function kirimProposal()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding'] || ! $ctx['isKetua']) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat mengirim atau memperbarui Proposal Awal.');
        }

        $judul      = trim((string) $this->request->getPost('judulProposal'));
        $jenis      = strtoupper(trim((string) $this->request->getPost('jenisPKM')));
        $tautan     = trim((string) $this->request->getPost('tautanGoogleDocs'));
        $pernyataan = (string) $this->request->getPost('pernyataan_proposal');
        $pkmList    = $this->templateModel->getAvailableJenisPkm();

        if ($pernyataan !== '1') {
            return redirect()->back()->withInput()->with('error', 'Harap mencentang pernyataan keaslian proposal dan keterbukaan akses Google Drive terlebih dahulu.');
        }

        if ($judul === '' || ! in_array($jenis, $pkmList, true) || ! $this->isValidGoogleUrl($tautan, true)) {
            return redirect()->back()->withInput()->with('error', 'Judul proposal, Skema PKM valid, dan tautan Google Drive (https://drive.google.com/...) wajib diisi.');
        }

        $driveCheck = $this->verifyGoogleDrivePublicAccess($tautan);
        if (! $driveCheck['ok']) {
            return redirect()->back()->withInput()->with('error', $driveCheck['message']);
        }

        $existing = $ctx['proposal'];
        if (! $existing) {
            $hasApprovedBimbingan = false;
            foreach ($ctx['bimbingan'] as $bRow) {
                if (($bRow['statusBimbingan'] ?? '') === 'Disetujui') {
                    $hasApprovedBimbingan = true;
                    break;
                }
            }
            if (! $hasApprovedBimbingan) {
                return redirect()->to(base_url('mahasiswa/proposal'))
                                 ->with('error', 'Anda wajib menyelesaikan minimal 1 sesi Logbook Bimbingan hingga berstatus Disetujui (Final) oleh Dosen Pembimbing sebelum mengirim Proposal Awal ke Admin DKKA.');
            }
        }

        if ($existing) {
            if ($existing['statusProposal'] !== 'Diunggah') {
                return redirect()->back()->with('error', 'Proposal sedang atau sudah ditinjau sehingga draft awal tidak lagi dapat diganti.');
            }
            $this->proposalModel->skipValidation(true)->update((int) $existing['idProposal'], [
                'judulProposal'    => $judul,
                'jenisPKM'         => $jenis,
                'tautanGoogleDocs' => $tautan,
                'tglUnggah'        => date('Y-m-d'),
            ]);
            return redirect()->to(base_url('mahasiswa/proposal'))->with('success', 'Proposal Awal berhasil diperbarui.');
        }

        $this->proposalModel->insert([
            'idKelompok'       => $ctx['idKelompok'],
            'judulProposal'    => $judul,
            'jenisPKM'         => $jenis,
            'tautanGoogleDocs' => $tautan,
            'statusProposal'   => 'Diunggah',
            'tglUnggah'        => date('Y-m-d'),
        ]);

        return redirect()->to(base_url('mahasiswa/proposal'))
                         ->with('success', 'Proposal Awal PKM berhasil diajukan dan siap di-plotting oleh Admin DKKA.');
    }

    /**
     * Verifikasi apakah tautan Google Drive benar-benar terbuka untuk publik / semua orang (tidak privat/terkunci).
     *
     * @return array{ok: bool, message: string}
     */
    private function verifyGoogleDrivePublicAccess(string $url): array
    {
        if (! $this->isValidGoogleUrl($url, true)) {
            return [
                'ok'      => false,
                'message' => 'Format URL harus berupa tautan Google Drive yang diawali https://drive.google.com/.',
            ];
        }

        if (! function_exists('curl_init')) {
            return ['ok' => true, 'message' => 'Format tautan Google Drive valid.'];
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_TIMEOUT        => 8,
            CURLOPT_NOBODY         => false,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_USERAGENT      => 'Mozilla/5.0 SIPKM-DKKA-Verifier',
        ]);
        $body     = (string) curl_exec($ch);
        $code     = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $finalUrl = (string) curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
        curl_close($ch);

        if ($code === 0) {
            return [
                'ok'      => true,
                'message' => 'Format tautan Google Drive valid (koneksi pengecekan luar tidak terjangkau dari jaringan lokal).',
            ];
        }

        $redirectedToLogin = str_contains($finalUrl, 'accounts.google.com');
        $titleIsLogin      = (bool) preg_match('/<title[^>]*>[^<]*(Sign-in|Masuk|You need access|Perlu akses)[^<]*<\/title>/i', $body);

        if ($redirectedToLogin || $titleIsLogin || $code === 401 || $code === 403) {
            return [
                'ok'      => false,
                'message' => 'Peringatan: Tautan Google Drive masih terkunci/Privat! Ubah izin Berbagi menjadi "Siapa saja yang memiliki link -> Pelihat (Viewer)".',
            ];
        }

        if ($code === 404) {
            return [
                'ok'      => false,
                'message' => 'File atau folder Google Drive tidak ditemukan (404). Pastikan tautan yang disalin sudah benar.',
            ];
        }

        $docTitle = '';
        if (preg_match('/<title[^>]*>(.*?)<\/title>/is', $body, $m)) {
            $clean = trim(html_entity_decode(strip_tags($m[1]), ENT_QUOTES, 'UTF-8'));
            $clean = preg_replace('/\s*-\s*Google Drive$/i', '', $clean);
            if ($clean !== '' && ! str_contains(strtolower($clean), 'google drive')) {
                $docTitle = ' (' . $clean . ')';
            }
        }

        return [
            'ok'      => true,
            'message' => '✓ Tautan Google Drive terbuka untuk publik / semua orang' . $docTitle . '.',
        ];
    }

    public function cekAksesDrive()
    {
        $url = trim((string) ($this->request->getPost('url') ?? $this->request->getGet('url') ?? ''));
        return $this->response->setJSON($this->verifyGoogleDrivePublicAccess($url));
    }

    // =========================================================================
    // SURAT & REVISI FINAL (ATURAN 3 TTD: PENINJAU WAJIB + PERINGATAN PEMBIMBING)
    // =========================================================================
    public function revisi()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding']) {
            return view('mahasiswa/empty_onboarding', [
                'title'             => 'Surat & Revisi Final | SIPKM-DKKA',
                'pageHeading'       => 'Surat Hasil Revisi & Pengumpulan Final',
                'pageSubheading'    => 'Daftarkan kelompok terlebih dahulu untuk mengakses dokumen hasil peninjauan',
                'isEmptyOnboarding' => true,
                'user'              => $ctx['user'],
                'featureTitle'      => 'Surat & Revisi Final Belum Tersedia',
            ]);
        }

        $peninjauan = $ctx['peninjauan'];
        $hasTtdPeninjau   = $peninjauan && ! empty($peninjauan['ttdPeninjau']) && $peninjauan['statusSuratRevisi'] !== 'Belum Terbit';
        $hasTtdPembimbing = $peninjauan && ! empty($peninjauan['ttdPembimbing']) && $peninjauan['statusSuratRevisi'] === 'Disetujui & Ber-TTD';

        $parsedAdmin = $peninjauan ? PeninjauanProposalModel::parseCatatanAdministrasi($peninjauan['catatanAdministrasi']) : null;
        $parsedSubst = $peninjauan ? PeninjauanProposalModel::parseCatatanSubstansi($peninjauan['catatanSubstansi']) : null;

        return view('mahasiswa/revisi', [
            'title'            => 'Surat & Revisi Final | SIPKM-DKKA',
            'pageHeading'      => 'Surat Hasil Revisi & Folder Drive Revisi Final',
            'pageSubheading'   => 'Pratinjau surat resmi, unduh PDF, dan pengiriman tautan Google Drive Revisi Final ke DKKA',
            'ctx'              => $ctx,
            'hasTtdPeninjau'   => $hasTtdPeninjau,
            'hasTtdPembimbing' => $hasTtdPembimbing,
            'parsedAdmin'      => $parsedAdmin,
            'parsedSubst'      => $parsedSubst,
        ]);
    }

    public function kirimRevisiFinalDrive()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding'] || ! $ctx['isKetua']) {
            return redirect()->back()->with('error', 'Hanya Ketua Kelompok yang dapat mengirim Folder Drive Revisi Final.');
        }

        $proposal   = $ctx['proposal'];
        $peninjauan = $ctx['peninjauan'];
        if (! $proposal || ! $peninjauan || empty($peninjauan['ttdPeninjau']) || $peninjauan['statusSuratRevisi'] === 'Belum Terbit') {
            return redirect()->back()->with('error', 'Folder Revisi Final baru dapat dikirim setelah Dosen Peninjau menandatangani dan menerbitkan Surat Revisi.');
        }

        if (in_array($proposal['statusProposal'], ['Layak', 'Tidak Layak'], true)) {
            return redirect()->back()->with('error', 'Status kelayakan akhir proposal sudah ditetapkan DKKA sehingga tautan tidak dapat diubah.');
        }

        $tautanFinal = trim((string) $this->request->getPost('tautanRevisiFinal'));
        if (! $this->isValidGoogleUrl($tautanFinal, true)) {
            return redirect()->back()->with('error', 'Masukkan tautan Folder Google Drive yang valid (diawali https://drive.google.com/...).');
        }

        $driveCheck = $this->verifyGoogleDrivePublicAccess($tautanFinal);
        if (! $driveCheck['ok']) {
            return redirect()->back()->with('error', $driveCheck['message']);
        }

        $this->proposalModel->skipValidation(true)->update((int) $proposal['idProposal'], [
            'tautanRevisiFinal' => $tautanFinal,
            'statusProposal'    => 'Revisi Final Terkirim',
            'tglUnggahRevisi'   => date('Y-m-d'),
        ]);

        $msg = 'Tautan Google Drive Revisi Final berhasil dikirim ke Admin DKKA.';
        if (empty($peninjauan['ttdPembimbing'])) {
            return redirect()->to(base_url('mahasiswa/revisi'))
                             ->with('warning', $msg . ' Peringatan: TTD Dosen Pembimbing belum disahkan — segera selesaikan pengesahan agar proposal tidak berisiko berstatus Tidak Layak.');
        }

        return redirect()->to(base_url('mahasiswa/revisi'))->with('success', $msg);
    }

    public function cetakPdfSuratRevisi()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding'] || ! $ctx['peninjauan']) {
            return redirect()->to(base_url('mahasiswa/revisi'))->with('error', 'Surat Hasil Revisi belum tersedia untuk tim Anda.');
        }

        $pen = $ctx['peninjauan'];
        if (empty($pen['ttdPeninjau']) || $pen['statusSuratRevisi'] === 'Belum Terbit') {
            return redirect()->to(base_url('mahasiswa/revisi'))->with('error', 'Surat Hasil Revisi belum ditandatangani oleh Dosen Peninjau.');
        }

        return view('pdf/surat_revisi', [
            'title'       => 'Surat Hasil Revisi Proposal PKM — ' . ($ctx['kelompok']['namaKelompok'] ?? ''),
            'peninjauan'  => $pen,
            'anggota'     => $ctx['anggota'],
            'parsedAdmin' => PeninjauanProposalModel::parseCatatanAdministrasi($pen['catatanAdministrasi']),
            'parsedSubst' => PeninjauanProposalModel::parseCatatanSubstansi($pen['catatanSubstansi']),
        ]);
    }

    // =========================================================================
    // PELACAKAN 2 JALUR
    // =========================================================================
    public function lihatTrackingProposal()
    {
        $ctx = $this->loadContext();
        if ($ctx['isEmptyOnboarding']) {
            return view('mahasiswa/empty_onboarding', [
                'title'             => 'Pelacakan 2 Jalur | SIPKM-DKKA',
                'pageHeading'       => 'Pelacakan 2 Jalur Tim PKM',
                'pageSubheading'    => 'Daftarkan kelompok untuk memantau progres bimbingan dan peninjauan DKKA',
                'isEmptyOnboarding' => true,
                'user'              => $ctx['user'],
                'featureTitle'      => 'Pelacakan 2 Jalur Menunggu Pendaftaran Tim',
            ]);
        }

        return view('mahasiswa/tracking', [
            'title'          => 'Pelacakan 2 Jalur | SIPKM-DKKA',
            'pageHeading'    => 'Pelacakan Progres 2 Jalur',
            'pageSubheading' => 'Jalur 1: Bimbingan & TTD Pembimbing · Jalur 2: Plotting, Peninjauan & Kelayakan DKKA',
            'ctx'            => $ctx,
        ]);
    }
}
