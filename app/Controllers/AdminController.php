<?php

namespace App\Controllers;

use App\Database\Seeds\SipkmSeeder;
use App\Libraries\SipkmHelper;
use App\Models\InformasiLombaModel;
use App\Models\KelompokPkmModel;
use App\Models\PeninjauanProposalModel;
use App\Models\ProposalPkmModel;
use App\Models\TemplatePenilaianModel;
use App\Models\UserModel;

class AdminController extends BaseController
{
    protected UserModel $userModel;
    protected KelompokPkmModel $kelompokModel;
    protected ProposalPkmModel $proposalModel;
    protected PeninjauanProposalModel $peninjauanModel;
    protected InformasiLombaModel $lombaModel;
    protected TemplatePenilaianModel $templateModel;

    public function __construct()
    {
        $this->userModel       = new UserModel();
        $this->kelompokModel   = new KelompokPkmModel();
        $this->proposalModel   = new ProposalPkmModel();
        $this->peninjauanModel = new PeninjauanProposalModel();
        $this->lombaModel      = new InformasiLombaModel();
        $this->templateModel   = new TemplatePenilaianModel();
    }

    public function dashboard()
    {
        $statusCounts = $this->proposalModel->getStatistikByStatus();
        $pkmCounts    = $this->proposalModel->getCountsByJenisPkm();
        $totalDosen   = $this->userModel->where('role', 'Dosen')->countAllResults();
        $totalPemb    = $this->userModel->where('role', 'Pembimbing')->countAllResults();
        $totalKel     = $this->kelompokModel->countAllResults();
        $totalMhs     = $this->userModel->whereIn('role', ['Ketua', 'Member'])->countAllResults();
        $perluPlot    = $this->proposalModel->where('statusProposal', 'Diunggah')->countAllResults();
        $siapLayak    = $this->proposalModel->where('statusProposal', 'Revisi Final Terkirim')->countAllResults();

        return view('admin/dashboard', [
            'title'         => 'Dasbor Admin DKKA | SIPKM-DKKA',
            'pageHeading'   => 'Dasbor Operasional Admin DKKA',
            'pageSubheading'=> 'Monitoring pengajuan proposal, plotting peninjau, revisi final & papan lomba',
            'statusCounts'  => $statusCounts,
            'pkmCounts'     => $pkmCounts,
            'stats'         => [
                'dosen'      => $totalDosen,
                'pembimbing' => $totalPemb,
                'kelompok'   => $totalKel,
                'mahasiswa'  => $totalMhs,
                'perluPlot'  => $perluPlot,
                'siapLayak'  => $siapLayak,
                'totalProp'  => array_sum($statusCounts),
                'lombaAktif' => count($this->lombaModel->getActiveLomba()),
            ],
            'rightSummary' => [
                'title'    => 'Antrean Tugas Admin DKKA',
                'subtitle' => 'Pantau proposal yang belum di-plotting ke Dosen Peninjau dan verifikasi Revisi Final mahasiswa.',
                'items'    => [
                    ['label' => 'Belum Di-Plotting', 'value' => $perluPlot . ' Proposal'],
                    ['label' => 'Revisi Final Masuk', 'value' => $siapLayak . ' Berkas'],
                    ['label' => 'Layak Didanai', 'value' => ($statusCounts['Layak'] ?? 0) . ' Proposal'],
                    ['label' => 'Kelompok Terdaftar', 'value' => $totalKel . ' Tim'],
                ],
            ],
        ]);
    }

    // =========================================================================
    // 1. KELOLA DOSEN PENINJAU (Role: Dosen)
    // =========================================================================
    public function dosen()
    {
        $prefix = $this->getPanelPrefix();
        $list   = $this->userModel->getPeninjauWithStatistik(false);

        return view('admin/dosen', [
            'title'          => 'Kelola Dosen Peninjau | SIPKM-DKKA',
            'pageHeading'    => 'Kelola Akun Dosen Peninjau',
            'pageSubheading' => 'Manajemen akun peninjau internal DKKA berbasis NIP 6 digit',
            'daftarDosen'    => $list,
            'panelPrefix'    => $prefix,
            'rightSummary'   => [
                'title'    => 'Statistik Dosen Peninjau',
                'subtitle' => 'Setiap peninjau mengevaluasi aspek Administrasi, Substansi, dan membubuhkan TTD digital.',
                'items'    => [
                    ['label' => 'Total Peninjau', 'value' => count($list) . ' Dosen'],
                    ['label' => 'Peninjau Aktif', 'value' => count(array_filter($list, fn ($d) => $d['statusAkun'] === 'Aktif')) . ' Dosen'],
                ],
            ],
        ]);
    }

    public function tambahDosen()
    {
        $res = $this->createDosenOrPembimbing($this->userModel, 'Dosen');
        return redirect()->to(base_url($this->getPanelPrefix() . '/dosen'))
                         ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function editDosen(int $idUser)
    {
        $res = $this->updateDosenOrPembimbing($this->userModel, $idUser, 'Dosen');
        return redirect()->to(base_url($this->getPanelPrefix() . '/dosen'))
                         ->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function toggleStatusDosen(int $idUser)
    {
        $user = $this->userModel->findByUserId($idUser);
        if (! $user || $user['role'] !== 'Dosen') {
            return redirect()->back()->with('error', 'Data Dosen Peninjau tidak ditemukan.');
        }
        $newStatus = $user['statusAkun'] === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $this->userModel->skipValidation(true)->update($idUser, ['statusAkun' => $newStatus]);

        return redirect()->to(base_url($this->getPanelPrefix() . '/dosen'))
                         ->with('success', "Status {$user['namaLengkap']} diubah menjadi {$newStatus}.");
    }

    public function detailDosen(int $idUser)
    {
        $dosen = $this->userModel->findByUserId($idUser);
        if (! $dosen || $dosen['role'] !== 'Dosen') {
            return redirect()->back()->with('error', 'Data Dosen Peninjau tidak ditemukan.');
        }

        return view('admin/detail_dosen', [
            'title'          => 'Rincian Penugasan Dosen Peninjau | SIPKM-DKKA',
            'pageHeading'    => 'Rincian Beban Peninjauan: ' . $dosen['namaLengkap'],
            'pageSubheading' => 'NIP: ' . $dosen['nip'] . ' · ' . $dosen['email'],
            'dosen'          => $dosen,
            'daftarTugas'    => $this->peninjauanModel->getTugasByPeninjau($idUser),
            'panelPrefix'    => $this->getPanelPrefix(),
        ]);
    }

    public function hapusDosen(int $idUser)
    {
        $user = $this->userModel->findByUserId($idUser);
        if (! $user || $user['role'] !== 'Dosen') {
            return redirect()->back()->with('error', 'Data Dosen Peninjau tidak ditemukan.');
        }

        $dipakai = $this->peninjauanModel->where('idPeninjau', $idUser)->countAllResults();
        if ($dipakai > 0) {
            return redirect()->back()->with('error', "Dosen {$user['namaLengkap']} sudah memiliki {$dipakai} riwayat penugasan peninjauan. Nonaktifkan akun saja jika tidak lagi aktif.");
        }

        $this->userModel->delete($idUser);
        return redirect()->to(base_url($this->getPanelPrefix() . '/dosen'))
                         ->with('success', "Akun Dosen Peninjau {$user['namaLengkap']} berhasil dihapus.");
    }

    // =========================================================================
    // 2. KELOLA DOSEN PEMBIMBING (Role: Pembimbing)
    // =========================================================================
    public function pembimbing()
    {
        $list = $this->userModel->getPembimbingWithKuota(false);

        return view('admin/pembimbing', [
            'title'            => 'Kelola Dosen Pembimbing | SIPKM-DKKA',
            'pageHeading'      => 'Kelola Akun Dosen Pembimbing',
            'pageSubheading'   => 'Manajemen pembimbing lapangan beserta kuota maksimal kelompok PKM',
            'daftarPembimbing' => $list,
            'panelPrefix'      => 'admin',
            'rightSummary'     => [
                'title'    => 'Ringkasan Kuota Bimbingan',
                'subtitle' => 'Gunakan tombol +1 Kuota untuk menambah kapasitas bimbingan dosen dengan cepat.',
                'items'    => [
                    ['label' => 'Total Pembimbing', 'value' => count($list) . ' Dosen'],
                    ['label' => 'Total Kelompok', 'value' => $this->kelompokModel->countAllResults() . ' Tim'],
                ],
            ],
        ]);
    }

    public function tambahPembimbing()
    {
        $res = $this->createDosenOrPembimbing($this->userModel, 'Pembimbing');
        return redirect()->to(base_url('admin/pembimbing'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function editPembimbing(int $idUser)
    {
        $res = $this->updateDosenOrPembimbing($this->userModel, $idUser, 'Pembimbing');
        return redirect()->to(base_url('admin/pembimbing'))->with($res['ok'] ? 'success' : 'error', $res['message']);
    }

    public function tambahKuotaPembimbing(int $idUser)
    {
        $user = $this->userModel->findByUserId($idUser);
        if (! $user || $user['role'] !== 'Pembimbing') {
            return redirect()->back()->with('error', 'Data Dosen Pembimbing tidak ditemukan.');
        }

        $newKuota = min(15, max(1, (int) ($user['kuotaBimbingan'] ?? 2) + 1));
        $this->userModel->skipValidation(true)->update($idUser, ['kuotaBimbingan' => $newKuota]);

        return redirect()->to(base_url('admin/pembimbing'))
                         ->with('success', "Kuota {$user['namaLengkap']} ditingkatkan menjadi {$newKuota} kelompok.");
    }

    public function toggleStatusPembimbing(int $idUser)
    {
        $user = $this->userModel->findByUserId($idUser);
        if (! $user || $user['role'] !== 'Pembimbing') {
            return redirect()->back()->with('error', 'Data Dosen Pembimbing tidak ditemukan.');
        }
        $newStatus = $user['statusAkun'] === 'Aktif' ? 'Nonaktif' : 'Aktif';
        $this->userModel->skipValidation(true)->update($idUser, ['statusAkun' => $newStatus]);

        return redirect()->to(base_url('admin/pembimbing'))
                         ->with('success', "Status akun {$user['namaLengkap']} diubah menjadi {$newStatus}.");
    }

    public function hapusPembimbing(int $idUser)
    {
        $user = $this->userModel->findByUserId($idUser);
        if (! $user || $user['role'] !== 'Pembimbing') {
            return redirect()->back()->with('error', 'Data Dosen Pembimbing tidak ditemukan.');
        }

        $dipakai = $this->userModel->countBimbinganByPembimbing($idUser);
        if ($dipakai > 0) {
            return redirect()->back()->with('error', "Tidak dapat dihapus karena masih membimbing {$dipakai} kelompok aktif.");
        }

        $this->userModel->delete($idUser);
        return redirect()->to(base_url('admin/pembimbing'))
                         ->with('success', "Akun Dosen Pembimbing {$user['namaLengkap']} berhasil dihapus.");
    }

    // =========================================================================
    // 3. KELOLA KELOMPOK PKM
    // =========================================================================
    public function kelompok()
    {
        $prefix    = $this->getPanelPrefix();
        $kelompok  = $this->kelompokModel->getKelompokWithDetails();
        $pembList  = $this->userModel->getPembimbingWithKuota(true);
        $freeMhs   = $this->userModel->getFreeStudents();

        foreach ($kelompok as &$k) {
            $k['anggotaList'] = $this->userModel->getAnggotaByKelompok((int) $k['idKelompok']);
        }

        return view('admin/kelompok', [
            'title'            => 'Kelola Kelompok PKM | SIPKM-DKKA',
            'pageHeading'      => 'Kelola Kelompok & Komposisi Anggota PKM',
            'pageSubheading'   => 'Ubah pembimbing, alihkan peran Ketua, tambah/keluarkan anggota, atau bubarkan kelompok',
            'daftarKelompok'   => $kelompok,
            'daftarPembimbing' => $pembList,
            'mahasiswaBebas'   => $freeMhs,
            'panelPrefix'      => $prefix,
            'rightSummary'     => [
                'title'    => 'Ringkasan Keanggotaan',
                'subtitle' => 'Setiap tim wajib terdiri dari 3–5 mahasiswa lintas minimal 2 prodi dan minimal 2 angkatan berbeda.',
                'items'    => [
                    ['label' => 'Kelompok Aktif', 'value' => count($kelompok) . ' Tim'],
                    ['label' => 'Mahasiswa Belum Berkelompok', 'value' => count($freeMhs) . ' Orang'],
                ],
            ],
        ]);
    }

    public function updateKelompok(int $idKelompok)
    {
        $kel = $this->kelompokModel->find($idKelompok);
        if (! $kel) {
            return redirect()->back()->with('error', 'Kelompok tidak ditemukan.');
        }

        $namaKelompok = trim((string) $this->request->getPost('namaKelompok'));
        $tahunPeriode = preg_replace('/\D/', '', trim((string) $this->request->getPost('tahunPeriode')));
        $idPembimbing = (int) $this->request->getPost('idPembimbing');

        if ($namaKelompok === '' || strlen($tahunPeriode) !== 4 || $idPembimbing <= 0) {
            return redirect()->back()->with('error', 'Lengkapi Nama Kelompok, Tahun Periode (4 digit), dan Dosen Pembimbing.');
        }

        if ($idPembimbing !== (int) $kel['idPembimbing']) {
            $pemb = $this->userModel->findByUserId($idPembimbing);
            if (! $pemb || $pemb['role'] !== 'Pembimbing') {
                return redirect()->back()->with('error', 'Dosen Pembimbing tidak valid.');
            }
            $used  = $this->userModel->countBimbinganByPembimbing($idPembimbing);
            $kuota = (int) ($pemb['kuotaBimbingan'] ?? 2);
            if ($used >= $kuota) {
                return redirect()->back()->with('error', "Kuota bimbingan {$pemb['namaLengkap']} sudah penuh ({$used}/{$kuota}).");
            }
        }

        $this->kelompokModel->update($idKelompok, [
            'namaKelompok' => $namaKelompok,
            'tahunPeriode' => $tahunPeriode,
            'idPembimbing' => $idPembimbing,
        ]);

        return redirect()->to(base_url($this->getPanelPrefix() . '/kelompok'))
                         ->with('success', "Data kelompok {$namaKelompok} berhasil diperbarui.");
    }

    public function jadikanKetua(int $idKelompok, int $idUser)
    {
        $target = $this->userModel->findByUserId($idUser);
        if (! $target || (int) $target['idKelompok'] !== $idKelompok) {
            return redirect()->back()->with('error', 'Mahasiswa tidak ditemukan dalam kelompok ini.');
        }

        $db = db_connect();
        $db->transBegin();
        $db->table('user')->where('idKelompok', $idKelompok)->where('role', 'Ketua')->update(['role' => 'Member']);
        $db->table('user')->where('idUser', $idUser)->update(['role' => 'Ketua']);
        $db->transCommit();

        return redirect()->to(base_url($this->getPanelPrefix() . '/kelompok'))
                         ->with('success', "{$target['namaLengkap']} kini ditetapkan sebagai Ketua Kelompok.");
    }

    public function tambahAnggotaKelompok(int $idKelompok)
    {
        $kel = $this->kelompokModel->find($idKelompok);
        if (! $kel) {
            return redirect()->back()->with('error', 'Kelompok tidak ditemukan.');
        }

        $nimOrId = trim((string) $this->request->getPost('member_identity'));
        $mhs     = null;
        if (preg_match('/\b(\d{10})\b/', $nimOrId, $m)) {
            $mhs = $this->userModel->findByNim($m[1]);
        } elseif (ctype_digit($nimOrId) && (int) $nimOrId > 0) {
            $mhs = $this->userModel->findByUserId((int) $nimOrId);
        } elseif ($nimOrId !== '') {
            $mhs = $this->userModel->whereIn('role', ['Member', 'Ketua'])
                                   ->where('statusAkun', 'Aktif')
                                   ->where('namaLengkap', $nimOrId)
                                   ->first();
        }

        if (! $mhs || ! in_array($mhs['role'], ['Member', 'Ketua'], true)) {
            return redirect()->back()->with('error', 'Mahasiswa tidak ditemukan atau belum memiliki akun.');
        }
        if ($mhs['idKelompok'] !== null) {
            return redirect()->back()->with('error', "{$mhs['namaLengkap']} sudah terdaftar di kelompok lain.");
        }

        $currentMembers = $this->userModel->getAnggotaByKelompok($idKelompok);
        if (count($currentMembers) >= 5) {
            return redirect()->back()->with('error', 'Jumlah anggota kelompok sudah mencapai batas maksimal (5 orang).');
        }

        $candidateList = array_merge($currentMembers, [$mhs]);
        if (count($candidateList) >= 3) {
            $check = SipkmHelper::validateKomposisiKelompok($candidateList);
            if (! $check['valid']) {
                return redirect()->back()->with('error', implode(' ', $check['errors']));
            }
        }

        $this->userModel->skipValidation(true)->update((int) $mhs['idUser'], [
            'idKelompok' => $idKelompok,
            'role'       => 'Member',
        ]);

        return redirect()->to(base_url($this->getPanelPrefix() . '/kelompok'))
                         ->with('success', "{$mhs['namaLengkap']} berhasil ditambahkan ke kelompok.");
    }

    public function hapusAnggotaKelompok(int $idKelompok, int $idUser)
    {
        $mhs = $this->userModel->findByUserId($idUser);
        if (! $mhs || (int) $mhs['idKelompok'] !== $idKelompok) {
            return redirect()->back()->with('error', 'Mahasiswa tidak terdaftar pada kelompok ini.');
        }
        if ($mhs['role'] === 'Ketua') {
            return redirect()->back()->with('error', 'Ketua Kelompok tidak dapat langsung dihapus. Alihkan peran Ketua ke anggota lain terlebih dahulu.');
        }

        $this->userModel->skipValidation(true)->update($idUser, [
            'idKelompok' => null,
            'role'       => 'Member',
        ]);

        return redirect()->to(base_url($this->getPanelPrefix() . '/kelompok'))
                         ->with('success', "{$mhs['namaLengkap']} telah dikeluarkan dari keanggotaan kelompok.");
    }

    public function hapusKelompok(int $idKelompok)
    {
        $kel = $this->kelompokModel->find($idKelompok);
        if (! $kel) {
            return redirect()->back()->with('error', 'Kelompok tidak ditemukan.');
        }

        $db = db_connect();
        $db->transBegin();
        $db->table('user')->where('idKelompok', $idKelompok)->update(['idKelompok' => null, 'role' => 'Member']);
        $this->kelompokModel->delete($idKelompok);
        $db->transCommit();

        return redirect()->to(base_url($this->getPanelPrefix() . '/kelompok'))
                         ->with('success', "Kelompok {$kel['namaKelompok']} dibubarkan dan seluruh anggota kini bebas mendaftar kembali.");
    }

    // =========================================================================
    // 4. KELOLA TEMPLATE PENILAIAN (ADMINISTRASI & SUBSTANSI 100%)
    // =========================================================================
    public function templatePenilaian()
    {
        $prefix       = $this->getPanelPrefix();
        $adminRecord  = $this->templateModel->getAdministrasiRecord();
        $adminAspek   = $this->templateModel->getAdministrasiAspek();
        $substansiMap = $this->templateModel->getAllSubstansiMap();
        $pkmList      = $this->templateModel->getAvailableJenisPkm();
        $selectedPkm  = strtoupper(trim((string) ($this->request->getGet('pkm') ?? $pkmList[0] ?? 'PKM-RE')));
        $selectedTab  = (string) ($this->request->getGet('tab') ?? 'administrasi');

        return view('admin/template_penilaian', [
            'title'          => 'Kelola Template Penilaian | SIPKM-DKKA',
            'pageHeading'    => 'Kelola Template Penilaian PKM',
            'pageSubheading' => 'Pengelolaan terpisah Formulir Administrasi (tanpa bobot) dan Rubrik Substansi per Jenis PKM (Total Bobot = 100%)',
            'adminRecord'    => $adminRecord,
            'adminAspek'     => $adminAspek,
            'substansiMap'   => $substansiMap,
            'pkmList'        => $pkmList,
            'selectedPkm'    => $selectedPkm,
            'selectedTab'    => $selectedTab,
            'panelPrefix'    => $prefix,
            'rightSummary'   => [
                'title'    => 'Aturan Validasi Template',
                'subtitle' => 'Template tersimpan ke JSON dan otomatis digunakan Dosen Peninjau saat evaluasi.',
                'items'    => [
                    ['label' => 'Aspek Administrasi', 'value' => count($adminAspek) . ' Butir'],
                    ['label' => 'Skema Substansi', 'value' => count($substansiMap) . ' Skema'],
                    ['label' => 'Syarat Bobot Substansi', 'value' => 'Tepat 100%'],
                ],
            ],
        ]);
    }

    public function simpanTemplateAdministrasi()
    {
        $tahun = preg_replace('/\D/', '', trim((string) ($this->request->getPost('tahunBerlaku') ?? date('Y'))));
        if (strlen($tahun) !== 4) {
            $tahun = date('Y');
        }

        $aspekInputs = (array) $this->request->getPost('aspek');
        $cleanList   = [];
        $no          = 1;
        foreach ($aspekInputs as $txt) {
            $t = trim((string) $txt);
            if ($t === '') {
                return redirect()->back()->with('error', 'Setiap aspek Administrasi wajib diisi dan tidak boleh kosong.');
            }
            $cleanList[] = ['no' => $no++, 'aspek' => $t];
        }

        if (empty($cleanList)) {
            return redirect()->back()->with('error', 'Minimal harus terdapat 1 aspek Administrasi.');
        }

        $json     = json_encode($cleanList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $existing = $this->templateModel->getAdministrasiRecord();
        $idAdmin  = (int) session()->get('idUser');

        if ($existing) {
            $this->templateModel->update((int) $existing['idTemplate'], [
                'idAdmin'      => $idAdmin,
                'isiTemplate'  => $json,
                'tahunBerlaku' => $tahun,
            ]);
        } else {
            $this->templateModel->insert([
                'idAdmin'       => $idAdmin,
                'jenisTemplate' => 'Administrasi',
                'jenisPKM'      => null,
                'isiTemplate'   => $json,
                'tahunBerlaku'  => $tahun,
            ]);
        }

        return redirect()->to(base_url($this->getPanelPrefix() . '/template?tab=administrasi'))
                         ->with('success', 'Template Penilaian Administrasi (' . count($cleanList) . ' aspek) berhasil diperbarui.');
    }

    public function simpanTemplateSubstansi()
    {
        $jenisPKM = strtoupper(trim((string) ($this->request->getPost('jenisPKM') ?? '')));
        if ($jenisPKM === '') {
            return redirect()->back()->with('error', 'Kode Jenis PKM wajib diisi (misalnya PKM-RE atau PKM-BARU).');
        }

        $tahun = preg_replace('/\D/', '', trim((string) ($this->request->getPost('tahunBerlaku') ?? date('Y'))));
        if (strlen($tahun) !== 4) {
            $tahun = date('Y');
        }

        $kriteriaInputs = (array) $this->request->getPost('kriteria');
        $bobotInputs    = (array) $this->request->getPost('bobot');

        $cleanList  = [];
        $totalBobot = 0;

        foreach ($kriteriaInputs as $idx => $krit) {
            $k = trim((string) $krit);
            $b = (int) ($bobotInputs[$idx] ?? 0);
            if ($k === '' || $b <= 0) {
                return redirect()->back()->with('error', 'Setiap kriteria Substansi wajib memiliki teks dan bobot minimal 1%.');
            }
            $totalBobot += $b;
            $cleanList[] = ['kriteria' => $k, 'bobot' => $b];
        }

        if (empty($cleanList)) {
            return redirect()->back()->with('error', 'Minimal harus terdapat 1 kriteria Substansi.');
        }

        if ($totalBobot !== 100) {
            return redirect()->back()->with('error', "Total bobot Substansi untuk {$jenisPKM} wajib tepat 100% (Saat ini: {$totalBobot}%).");
        }

        $json     = json_encode($cleanList, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $existing = $this->templateModel->where('jenisTemplate', 'Substansi')->where('jenisPKM', $jenisPKM)->first();
        $idAdmin  = (int) session()->get('idUser');

        if ($existing) {
            $this->templateModel->update((int) $existing['idTemplate'], [
                'idAdmin'      => $idAdmin,
                'isiTemplate'  => $json,
                'tahunBerlaku' => $tahun,
            ]);
        } else {
            $this->templateModel->insert([
                'idAdmin'       => $idAdmin,
                'jenisTemplate' => 'Substansi',
                'jenisPKM'      => $jenisPKM,
                'isiTemplate'   => $json,
                'tahunBerlaku'  => $tahun,
            ]);
        }

        return redirect()->to(base_url($this->getPanelPrefix() . '/template?tab=substansi&pkm=' . urlencode($jenisPKM)))
                         ->with('success', "Template Substansi {$jenisPKM} (Total Bobot = 100%) berhasil disimpan.");
    }

    // =========================================================================
    // 5. KELOLA PROPOSAL PKM (2 TAB: PER KARTU JENIS PKM + KELAYAKAN)
    // =========================================================================
    public function proposal()
    {
        $prefix      = $this->getPanelPrefix();
        $activeTab   = (string) ($this->request->getGet('tab') ?? 'tab1');
        $selectedPkm = strtoupper(trim((string) ($this->request->getGet('pkm') ?? '')));
        $pkmList     = $this->templateModel->getAvailableJenisPkm();

        $tab1All = $this->proposalModel->getTab1ProposalAwal(null);
        $tab2All = $this->proposalModel->getTab2RevisiFinal(null);

        $tab1Filtered = $selectedPkm !== ''
            ? array_values(array_filter($tab1All, fn ($r) => strtoupper($r['jenisPKM']) === $selectedPkm))
            : $tab1All;
        $tab2Filtered = $selectedPkm !== ''
            ? array_values(array_filter($tab2All, fn ($r) => strtoupper($r['jenisPKM']) === $selectedPkm))
            : $tab2All;

        $countsTab1    = [];
        $plottingStats = [];
        foreach ($tab1All as $r) {
            $k = strtoupper((string) $r['jenisPKM']);
            $countsTab1[$k] = ($countsTab1[$k] ?? 0) + 1;
            if (! isset($plottingStats[$k])) {
                $plottingStats[$k] = ['belum' => 0, 'sudah' => 0];
            }
            if (! empty($r['idPeninjauAdm']) && ! empty($r['idPeninjauSub'])) {
                $plottingStats[$k]['sudah']++;
            } else {
                $plottingStats[$k]['belum']++;
            }
        }
        $countsTab2 = [];
        foreach ($tab2All as $r) {
            $countsTab2[$r['jenisPKM']] = ($countsTab2[$r['jenisPKM']] ?? 0) + 1;
        }

        return view('admin/kelola_proposal', [
            'title'         => 'Kelola Proposal PKM | SIPKM-DKKA',
            'pageHeading'   => 'Kelola Proposal PKM (2 Tahap)',
            'pageSubheading'=> 'Tab 1: Plotting Dosen Peninjau per Kartu Jenis PKM · Tab 2: Revisi Final & Penetapan Kelayakan',
            'activeTab'     => $activeTab,
            'selectedPkm'   => $selectedPkm,
            'pkmList'       => $pkmList,
            'countsTab1'    => $countsTab1,
            'plottingStats' => $plottingStats,
            'countsTab2'    => $countsTab2,
            'tab1List'      => $tab1Filtered,
            'tab2List'      => $tab2Filtered,
            'tab1Count'     => count($tab1All),
            'tab2Count'     => count($tab2All),
            'daftarPeninjau'=> $this->userModel->getByRole('Dosen', true),
            'panelPrefix'   => $prefix,
            'rightSummary'  => [
                'title'    => 'Ringkasan Manajemen Proposal',
                'subtitle' => 'Setiap kartu Jenis PKM dapat langsung dilengkapi template rubriknya pada menu Template Penilaian.',
                'items'    => [
                    ['label' => 'Proposal Awal (Tab 1)', 'value' => count($tab1All) . ' Berkas'],
                    ['label' => 'Revisi Final (Tab 2)', 'value' => count($tab2All) . ' Berkas'],
                ],
            ],
        ]);
    }

    public function plottingDosenPeninjau()
    {
        $idProposal    = (int) $this->request->getPost('idProposal');
        $idPeninjau    = (int) $this->request->getPost('idPeninjau');
        $jenisTinjauan = trim((string) ($this->request->getPost('jenisTinjauan') ?? ''));
        $selectedPkm   = strtoupper(trim((string) ($this->request->getPost('selectedPkm') ?? '')));

        if (! in_array($jenisTinjauan, ['Administrasi', 'Substansi'], true)) {
            return redirect()->back()->with('error', 'Jenis plotting wajib dipilih (Administrasi atau Substansi).');
        }

        $proposal = $this->proposalModel->find($idProposal);
        $peninjau = $this->userModel->findByUserId($idPeninjau);

        if (! $proposal || ! $peninjau || $peninjau['role'] !== 'Dosen' || $peninjau['statusAkun'] !== 'Aktif') {
            return redirect()->back()->with('error', 'Proposal atau Dosen Peninjau tidak valid / nonaktif.');
        }

        // Validasi: 1 dosen tidak boleh merangkap Administrasi & Substansi pada proposal yang sama
        $otherJenis = $jenisTinjauan === 'Administrasi' ? 'Substansi' : 'Administrasi';
        $otherSlot  = $this->peninjauanModel->findByProposalAndJenis($idProposal, $otherJenis);
        if ($otherSlot && (int) $otherSlot['idPeninjau'] === $idPeninjau) {
            return redirect()->back()->with(
                'error',
                "Dosen {$peninjau['namaLengkap']} sudah menjadi Peninjau {$otherJenis} pada proposal ini. 1 dosen tidak dapat merangkap Administrasi dan Substansi pada proposal yang sama."
            );
        }

        $existing = $this->peninjauanModel->findByProposalAndJenis($idProposal, $jenisTinjauan);
        if ($existing) {
            if ($existing['statusPenugasan'] === 'Selesai') {
                return redirect()->back()->with('error', "Peninjauan {$jenisTinjauan} sudah selesai & disahkan sehingga Dosen Peninjau tidak dapat diganti.");
            }
            $this->peninjauanModel->update((int) $existing['idPeninjauan'], [
                'idPeninjau'   => $idPeninjau,
                'tglPenugasan' => date('Y-m-d'),
            ]);
        } else {
            $this->peninjauanModel->insert([
                'idProposal'      => $idProposal,
                'idPeninjau'      => $idPeninjau,
                'jenisTinjauan'   => $jenisTinjauan,
                'statusPenugasan' => 'Belum Ditinjau',
                'tglPenugasan'    => date('Y-m-d'),
            ]);
        }

        if ($proposal['statusProposal'] === 'Diunggah') {
            $this->proposalModel->skipValidation(true)->update($idProposal, ['statusProposal' => 'Sedang Ditinjau']);
        }

        $redirectUrl = base_url($this->getPanelPrefix() . '/proposal?tab=tab1' . ($selectedPkm !== '' ? '&pkm=' . urlencode($selectedPkm) : ''));

        return redirect()->to($redirectUrl)
                         ->with('success', "Slot Peninjau {$jenisTinjauan} berhasil di-plotting ke: {$peninjau['namaLengkap']}.");
    }

    public function bulkPlottingDosen()
    {
        $ids           = (array) $this->request->getPost('proposal_ids');
        $idPeninjau    = (int) $this->request->getPost('idPeninjau');
        $jenisTinjauan = trim((string) ($this->request->getPost('jenisTinjauan') ?? 'Administrasi'));
        $selectedPkm   = strtoupper(trim((string) ($this->request->getPost('selectedPkm') ?? '')));

        if (! in_array($jenisTinjauan, ['Administrasi', 'Substansi'], true)) {
            return redirect()->back()->with('error', 'Pilih slot jenis tinjauan (Administrasi atau Substansi).');
        }

        $peninjau = $this->userModel->findByUserId($idPeninjau);
        if (! $peninjau || $peninjau['role'] !== 'Dosen') {
            return redirect()->back()->with('error', 'Pilih Dosen Peninjau aktif terlebih dahulu.');
        }

        $otherJenis = $jenisTinjauan === 'Administrasi' ? 'Substansi' : 'Administrasi';
        $count      = 0;
        $skipped    = 0;

        foreach ($ids as $idProp) {
            $idProp   = (int) $idProp;
            $proposal = $this->proposalModel->find($idProp);
            if (! $proposal) {
                continue;
            }
            $otherSlot = $this->peninjauanModel->findByProposalAndJenis($idProp, $otherJenis);
            if ($otherSlot && (int) $otherSlot['idPeninjau'] === $idPeninjau) {
                $skipped++;
                continue;
            }
            $existing = $this->peninjauanModel->findByProposalAndJenis($idProp, $jenisTinjauan);
            if ($existing && $existing['statusPenugasan'] === 'Selesai') {
                $skipped++;
                continue;
            }
            if ($existing) {
                $this->peninjauanModel->update((int) $existing['idPeninjauan'], [
                    'idPeninjau'   => $idPeninjau,
                    'tglPenugasan' => date('Y-m-d'),
                ]);
            } else {
                $this->peninjauanModel->insert([
                    'idProposal'      => $idProp,
                    'idPeninjau'      => $idPeninjau,
                    'jenisTinjauan'   => $jenisTinjauan,
                    'statusPenugasan' => 'Belum Ditinjau',
                    'tglPenugasan'    => date('Y-m-d'),
                ]);
            }
            if ($proposal['statusProposal'] === 'Diunggah') {
                $this->proposalModel->skipValidation(true)->update($idProp, ['statusProposal' => 'Sedang Ditinjau']);
            }
            $count++;
        }

        $redirectUrl = base_url($this->getPanelPrefix() . '/proposal?tab=tab1' . ($selectedPkm !== '' ? '&pkm=' . urlencode($selectedPkm) : ''));
        $msg = "{$count} proposal berhasil di-plotting ({$jenisTinjauan}) ke {$peninjau['namaLengkap']}.";
        if ($skipped > 0) {
            $msg .= " ({$skipped} dilewati karena sudah selesai atau merangkap slot {$otherJenis}.)";
        }

        return redirect()->to($redirectUrl)->with('success', $msg);
    }

    public function updateStatusProposal()
    {
        $idProposal     = (int) $this->request->getPost('idProposal');
        $statusKelayakan = trim((string) $this->request->getPost('statusProposal'));

        if (! in_array($statusKelayakan, ['Layak', 'Tidak Layak'], true)) {
            return redirect()->back()->with('error', 'Status kelayakan hanya boleh Layak atau Tidak Layak.');
        }

        $proposal = $this->proposalModel->find($idProposal);
        if (! $proposal) {
            return redirect()->back()->with('error', 'Proposal tidak ditemukan.');
        }

        $this->proposalModel->skipValidation(true)->update($idProposal, [
            'statusProposal' => $statusKelayakan,
        ]);

        return redirect()->to(base_url($this->getPanelPrefix() . '/proposal?tab=tab2'))
                         ->with('success', "Status kelayakan proposal ditetapkan menjadi: {$statusKelayakan}. Pengumuman otomatis tampil di sisi Mahasiswa.");
    }

    /**
     * Pratinjau / Cetak Surat Hasil Peninjauan Gabungan (2 TTD Dosen Peninjau) untuk Admin & Super Admin.
     */
    public function lihatSuratRevisi(int $idProposal)
    {
        $proposal = $this->proposalModel->findFullById($idProposal);
        if (! $proposal) {
            return redirect()->back()->with('error', 'Proposal tidak ditemukan.');
        }

        $pair = $this->peninjauanModel->getPairByProposalId($idProposal);
        $adm  = $pair['Administrasi'];
        $sub  = $pair['Substansi'];

        if (empty($adm['ttdPeninjau']) && empty($sub['ttdPeninjau'])) {
            return redirect()->back()->with('error', 'Surat Hasil Peninjauan belum tersedia karena belum ada Dosen Peninjau yang menyelesaikan evaluasi.');
        }

        return view('pdf/surat_revisi', [
            'title'       => 'Surat Hasil Peninjauan Proposal PKM — ' . ($proposal['namaKelompok'] ?? ''),
            'proposal'    => $proposal,
            'penAdm'      => $adm,
            'penSub'      => $sub,
            'anggota'     => $this->userModel->getAnggotaByKelompok((int) $proposal['idKelompok']),
            'parsedAdmin' => PeninjauanProposalModel::parseCatatanAdministrasi($adm['catatanAdministrasi'] ?? null),
            'parsedSubst' => PeninjauanProposalModel::parseCatatanSubstansi($sub['catatanSubstansi'] ?? null),
        ]);
    }

    /**
     * Pop-Up Tambah Card Skema PKM Baru dari Kelola Proposal (otomatis terdaftar di Template Substansi & Mahasiswa).
     */
    public function tambahSkemaPkm()
    {
        $prefix      = $this->getPanelPrefix();
        $rawJenis    = strtoupper(trim((string) $this->request->getPost('jenisPKM')));
        $jenisPkm    = preg_replace('/[^A-Z0-9\-]/', '', $rawJenis);
        $tahun       = preg_replace('/\D/', '', (string) ($this->request->getPost('tahunBerlaku') ?? date('Y')));
        $tahun       = strlen($tahun) === 4 ? $tahun : date('Y');
        $activeTab   = (string) ($this->request->getPost('activeTab') ?? 'tab1');
        $activeTab   = $activeTab === 'tab2' ? 'tab2' : 'tab1';
        $redirectTo  = trim((string) ($this->request->getPost('redirectTo') ?? 'proposal'));

        if ($jenisPkm === '' || strlen($jenisPkm) < 3 || strlen($jenisPkm) > 20) {
            return redirect()->back()->with('error', 'Kode Skema PKM wajib diisi (3–20 karakter huruf/angka/tanda hubung, cth. PKM-V).');
        }

        $targetUrl = $redirectTo === 'template'
            ? base_url($prefix . '/template?tab=substansi&pkm=' . urlencode($jenisPkm))
            : base_url($prefix . '/proposal?tab=' . $activeTab . '&pkm=' . urlencode($jenisPkm));

        $existing = $this->templateModel->getActiveSubstansi($jenisPkm);
        if ($existing) {
            return redirect()->to($targetUrl)
                             ->with('error', "Skema {$jenisPkm} sudah terdaftar sebelumnya.");
        }

        $defaultRubrik = [
            ['kriteria' => 'Kreativitas & Orisinalitas Gagasan', 'bobot' => 35],
            ['kriteria' => 'Kesesuaian Metode & Kelayakan Pelaksanaan', 'bobot' => 35],
            ['kriteria' => 'Potensi Dampak & Kebermanfaatan', 'bobot' => 30],
        ];

        $this->templateModel->insert([
            'idAdmin'       => (int) session()->get('idUser'),
            'jenisTemplate' => 'Substansi',
            'jenisPKM'      => $jenisPkm,
            'isiTemplate'   => json_encode($defaultRubrik, JSON_UNESCAPED_UNICODE),
            'tahunBerlaku'  => $tahun,
        ]);

        return redirect()->to($targetUrl)
                         ->with('success', "Skema {$jenisPkm} berhasil ditambahkan dan langsung aktif di Template Substansi, Plotting Proposal, & Pengajuan Mahasiswa.");
    }

    // =========================================================================
    // 6. KELOLA INFORMASI LOMBA (TERMASUK TAUTAN EKSTERNAL & QR CODE)
    // =========================================================================
    public function lomba()
    {
        $prefix  = $this->getPanelPrefix();
        $keyword = trim((string) ($this->request->getGet('search') ?? ''));
        $list    = $this->lombaModel->getAllForAdmin($keyword);

        return view('admin/lomba', [
            'title'          => 'Kelola Informasi Lomba | SIPKM-DKKA',
            'pageHeading'    => 'Kelola Papan Informasi Lomba',
            'pageSubheading' => 'Lomba yang melewati tanggal selesai otomatis disembunyikan dari Papan Lomba Publik',
            'daftarLomba'    => $list,
            'keyword'        => $keyword,
            'panelPrefix'    => $prefix,
            'rightSummary'   => [
                'title'    => 'Status Papan Lomba',
                'subtitle' => 'Tautan pendaftaran eksternal otomatis menghasilkan QR Code pada Drawer detail.',
                'items'    => [
                    ['label' => 'Total Lomba Terdaftar', 'value' => count($list) . ' Event'],
                    ['label' => 'Lomba Aktif Publik', 'value' => count($this->lombaModel->getActiveLomba()) . ' Event'],
                ],
            ],
        ]);
    }

    public function tambahLomba()
    {
        $judul       = trim((string) $this->request->getPost('judulLomba'));
        $kategori    = trim((string) $this->request->getPost('kategoriLomba'));
        $ringkasan   = trim((string) $this->request->getPost('ringkasan'));
        $syarat      = trim((string) $this->request->getPost('syarat'));
        $tautan      = trim((string) $this->request->getPost('tautanPendaftaran'));
        $mulai       = trim((string) $this->request->getPost('timelineMulai'));
        $selesai     = trim((string) $this->request->getPost('timelineSelesai'));

        if ($judul === '' || $kategori === '' || $ringkasan === '' || $mulai === '' || $selesai === '') {
            return redirect()->back()->withInput()->with('error', 'Judul, kategori, deskripsi, dan timeline wajib diisi.');
        }

        if ($selesai < $mulai) {
            return redirect()->back()->withInput()->with('error', 'Tanggal selesai tidak boleh lebih awal daripada tanggal mulai.');
        }

        if ($tautan !== '' && ! filter_var($tautan, FILTER_VALIDATE_URL)) {
            return redirect()->back()->withInput()->with('error', 'Format tautan pendaftaran resmi harus URL valid (diawali https://).');
        }

        $deskripsiGabung = $ringkasan;
        if ($syarat !== '') {
            $deskripsiGabung .= "\n\nSyarat:\n" . $syarat;
        }

        $posterPath = $this->handlePosterUpload('posterBanner');

        $this->lombaModel->insert([
            'idAdmin'           => (int) session()->get('idUser'),
            'judulLomba'        => $judul,
            'kategoriLomba'     => $kategori,
            'deskripsiLomba'    => $deskripsiGabung,
            'tautanPendaftaran' => $tautan !== '' ? $tautan : null,
            'timelineMulai'     => $mulai,
            'timelineSelesai'   => $selesai,
            'posterBanner'      => $posterPath,
        ]);

        return redirect()->to(base_url($this->getPanelPrefix() . '/lomba'))
                         ->with('success', "Informasi lomba \"{$judul}\" berhasil dipublikasikan.");
    }

    public function editLomba(int $idLomba)
    {
        $existing = $this->lombaModel->find($idLomba);
        if (! $existing) {
            return redirect()->back()->with('error', 'Data lomba tidak ditemukan.');
        }

        $judul       = trim((string) $this->request->getPost('judulLomba'));
        $kategori    = trim((string) $this->request->getPost('kategoriLomba'));
        $ringkasan   = trim((string) $this->request->getPost('ringkasan'));
        $syarat      = trim((string) $this->request->getPost('syarat'));
        $tautan      = trim((string) $this->request->getPost('tautanPendaftaran'));
        $mulai       = trim((string) $this->request->getPost('timelineMulai'));
        $selesai     = trim((string) $this->request->getPost('timelineSelesai'));

        if ($judul === '' || $kategori === '' || $ringkasan === '' || $mulai === '' || $selesai === '') {
            return redirect()->back()->with('error', 'Seluruh kolom wajib tidak boleh kosong.');
        }

        if ($selesai < $mulai) {
            return redirect()->back()->with('error', 'Tanggal selesai tidak boleh lebih awal dari tanggal mulai.');
        }

        if ($tautan !== '' && ! filter_var($tautan, FILTER_VALIDATE_URL)) {
            return redirect()->back()->with('error', 'Format tautan pendaftaran resmi tidak valid.');
        }

        $deskripsiGabung = $ringkasan;
        if ($syarat !== '') {
            $deskripsiGabung .= "\n\nSyarat:\n" . $syarat;
        }

        $posterPath = $this->handlePosterUpload('posterBanner') ?? $existing['posterBanner'];

        $this->lombaModel->update($idLomba, [
            'judulLomba'        => $judul,
            'kategoriLomba'     => $kategori,
            'deskripsiLomba'    => $deskripsiGabung,
            'tautanPendaftaran' => $tautan !== '' ? $tautan : null,
            'timelineMulai'     => $mulai,
            'timelineSelesai'   => $selesai,
            'posterBanner'      => $posterPath,
        ]);

        return redirect()->to(base_url($this->getPanelPrefix() . '/lomba'))
                         ->with('success', "Informasi lomba \"{$judul}\" berhasil diperbarui.");
    }

    public function hapusLomba(int $idLomba)
    {
        $existing = $this->lombaModel->find($idLomba);
        if (! $existing) {
            return redirect()->back()->with('error', 'Data lomba tidak ditemukan.');
        }

        $this->lombaModel->delete($idLomba);
        return redirect()->to(base_url($this->getPanelPrefix() . '/lomba'))
                         ->with('success', "Informasi lomba \"{$existing['judulLomba']}\" berhasil dihapus.");
    }

    private function handlePosterUpload(string $fieldName): ?string
    {
        $file = $this->request->getFile($fieldName);
        if (! $file || ! $file->isValid() || $file->hasMoved()) {
            return null;
        }

        $ext = strtolower($file->getExtension());
        if (! in_array($ext, ['jpg', 'jpeg', 'png', 'webp'], true) || $file->getSizeByUnit('kb') > 3072) {
            return null;
        }

        $dir = FCPATH . 'assets/uploads/poster/';
        if (! is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }

        $newName = $file->getRandomName();
        $file->move($dir, $newName);

        return 'assets/uploads/poster/' . $newName;
    }

    // =========================================================================
    // 7. LAPORAN REKAPITULASI & CETAK PDF DKKA
    // =========================================================================
    public function laporan()
    {
        $prefix = $this->getPanelPrefix();
        $tahun  = trim((string) ($this->request->getGet('tahun') ?? ''));
        $status = trim((string) ($this->request->getGet('status') ?? ''));
        $pkm    = strtoupper(trim((string) ($this->request->getGet('pkm') ?? '')));

        $rows = $this->proposalModel->getAllWithRelations($tahun, $status, $pkm);

        return view('admin/laporan', [
            'title'          => 'Laporan Rekapitulasi DKKA | SIPKM-DKKA',
            'pageHeading'    => 'Laporan Rekapitulasi Proposal & Kelayakan PKM',
            'pageSubheading' => 'Filter berdasarkan periode, skema PKM, atau status kelayakan lalu cetak laporan resmi DKKA',
            'daftarLaporan'  => $rows,
            'pkmList'        => $this->templateModel->getAvailableJenisPkm(),
            'filterTahun'    => $tahun,
            'filterStatus'   => $status,
            'filterPkm'      => $pkm,
            'panelPrefix'    => $prefix,
        ]);
    }

    public function cetakLaporanPdf()
    {
        $tahun  = trim((string) ($this->request->getGet('tahun') ?? ''));
        $status = trim((string) ($this->request->getGet('status') ?? ''));
        $pkm    = strtoupper(trim((string) ($this->request->getGet('pkm') ?? '')));

        $rows = $this->proposalModel->getAllWithRelations($tahun, $status, $pkm);

        if (empty($rows)) {
            $query = http_build_query(['tahun' => $tahun, 'pkm' => $pkm, 'status' => $status]);
            return redirect()->to(base_url($this->getPanelPrefix() . '/laporan?' . $query))
                             ->with('error', 'Data laporan tidak ditemukan untuk kombinasi filter yang dipilih.');
        }

        return view('pdf/laporan_rekap', [
            'title'         => 'Cetak Laporan Rekapitulasi PKM DKKA',
            'daftarLaporan' => $rows,
            'filterTahun'   => $tahun,
            'filterStatus'  => $status,
            'filterPkm'     => $pkm,
            'dicetakOleh'   => (string) session()->get('namaLengkap'),
        ]);
    }
}
