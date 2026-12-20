<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================================================
// 1. RUTE PUBLIK, BAHASA & AUTENTIKASI
// ============================================================================
$routes->get('/', 'HomeController::index');
$routes->get('lomba/detail/(:num)', 'HomeController::detailLomba/$1');
$routes->get('lang/(:segment)', 'HomeController::setLanguage/$1');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::verifikasiLogin');

$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::prosesRegister');
$routes->get('api/parse-nim', 'AuthController::parseNimApi');

// Lupa Kata Sandi 3 Langkah (HMAC-SHA256 Signed Token Stateless, 15 Menit)
$routes->get('forgot-password', 'AuthController::forgotPassword');
$routes->get('reset-password', 'AuthController::forgotPassword');
$routes->post('forgot-password/cek-akun', 'AuthController::cekAkunReset');
$routes->get('forgot-password/batal', 'AuthController::batalReset');
$routes->post('forgot-password/kirim', 'AuthController::sendResetToken');
$routes->get('reset-password/verify', 'AuthController::verifyResetToken');
$routes->post('reset-password/verify', 'AuthController::completePasswordReset');
$routes->post('ubah-password', 'AuthController::ubahPasswordLogin');

$routes->get('logout', 'AuthController::logout');

// API Autocomplete Mahasiswa Bebas (hanya pengguna terautentikasi)
$routes->get('api/mahasiswa-bebas', 'MahasiswaController::searchFreeStudentsApi', ['filter' => 'role:Ketua,Member,Admin,SuperAdmin']);

// ============================================================================
// 2. RUTE SUPER ADMIN (ROLE: SuperAdmin)
//    Kelola Admin (eksklusif) + Dosen Peninjau + Dosen Pembimbing + Kelompok + Template + Proposal + Lomba + Laporan
// ============================================================================
$routes->group('superadmin', ['filter' => 'role:SuperAdmin'], static function ($routes) {
    $routes->get('dashboard', 'SuperAdminController::dashboard');

    // Kelola Admin DKKA (eksklusif SuperAdmin)
    $routes->get('kelola-admin', 'SuperAdminController::kelolaAdmin');
    $routes->post('admin/tambah', 'SuperAdminController::tambahAdmin');
    $routes->post('admin/edit/(:num)', 'SuperAdminController::editAdmin/$1');
    $routes->post('admin/toggle-status/(:num)', 'SuperAdminController::toggleStatusAdmin/$1');
    $routes->get('admin/toggle-status/(:num)', 'SuperAdminController::toggleStatusAdmin/$1');
    $routes->post('admin/hapus/(:num)', 'SuperAdminController::hapusAdmin/$1');
    $routes->get('admin/hapus/(:num)', 'SuperAdminController::hapusAdmin/$1');

    // Kelola Dosen Pembimbing
    $routes->get('kelola-pembimbing', 'SuperAdminController::kelolaPembimbing');
    $routes->post('pembimbing/tambah', 'SuperAdminController::tambahPembimbing');
    $routes->post('pembimbing/edit/(:num)', 'SuperAdminController::editPembimbing/$1');
    $routes->post('pembimbing/tambah-kuota/(:num)', 'SuperAdminController::tambahKuotaPembimbing/$1');
    $routes->post('pembimbing/toggle-status/(:num)', 'SuperAdminController::toggleStatusPembimbing/$1');
    $routes->get('pembimbing/toggle-status/(:num)', 'SuperAdminController::toggleStatusPembimbing/$1');
    $routes->post('pembimbing/hapus/(:num)', 'SuperAdminController::hapusPembimbing/$1');
    $routes->get('pembimbing/hapus/(:num)', 'SuperAdminController::hapusPembimbing/$1');

    // Kelola Dosen Peninjau
    $routes->get('dosen', 'AdminController::dosen');
    $routes->post('dosen/tambah', 'AdminController::tambahDosen');
    $routes->post('dosen/edit/(:num)', 'AdminController::editDosen/$1');
    $routes->post('dosen/toggle-status/(:num)', 'AdminController::toggleStatusDosen/$1');
    $routes->get('dosen/toggle-status/(:num)', 'AdminController::toggleStatusDosen/$1');
    $routes->get('dosen/detail/(:num)', 'AdminController::detailDosen/$1');
    $routes->post('dosen/hapus/(:num)', 'AdminController::hapusDosen/$1');
    $routes->get('dosen/hapus/(:num)', 'AdminController::hapusDosen/$1');

    // Kelola Kelompok PKM
    $routes->get('kelompok', 'AdminController::kelompok');
    $routes->post('kelompok/update/(:num)', 'AdminController::updateKelompok/$1');
    $routes->post('kelompok/jadikan-ketua/(:num)/(:num)', 'AdminController::jadikanKetua/$1/$2');
    $routes->post('kelompok/tambah-anggota/(:num)', 'AdminController::tambahAnggotaKelompok/$1');
    $routes->post('kelompok/hapus-anggota/(:num)/(:num)', 'AdminController::hapusAnggotaKelompok/$1/$2');
    $routes->get('kelompok/hapus-anggota/(:num)/(:num)', 'AdminController::hapusAnggotaKelompok/$1/$2');
    $routes->post('kelompok/hapus/(:num)', 'AdminController::hapusKelompok/$1');
    $routes->get('kelompok/hapus/(:num)', 'AdminController::hapusKelompok/$1');

    // Kelola Template Penilaian (Administrasi & Substansi 100%)
    $routes->get('template', 'AdminController::templatePenilaian');
    $routes->post('template/simpan-administrasi', 'AdminController::simpanTemplateAdministrasi');
    $routes->post('template/simpan-substansi', 'AdminController::simpanTemplateSubstansi');

    // Kelola Proposal PKM (2 Tab: Proposal Awal & Plotting per Kartu Jenis PKM, Revisi Final & Kelayakan)
    $routes->get('proposal', 'AdminController::proposal');
    $routes->post('proposal/plotting', 'AdminController::plottingDosenPeninjau');
    $routes->post('proposal/bulk-plotting', 'AdminController::bulkPlottingDosen');
    $routes->post('proposal/kelayakan', 'AdminController::updateStatusProposal');
    $routes->post('proposal/tambah-skema', 'AdminController::tambahSkemaPkm');
    $routes->get('proposal/surat-revisi/(:num)', 'AdminController::lihatSuratRevisi/$1');

    // Kelola Informasi Lomba
    $routes->get('lomba', 'AdminController::lomba');
    $routes->post('lomba/tambah', 'AdminController::tambahLomba');
    $routes->post('lomba/edit/(:num)', 'AdminController::editLomba/$1');
    $routes->post('lomba/hapus/(:num)', 'AdminController::hapusLomba/$1');
    $routes->get('lomba/hapus/(:num)', 'AdminController::hapusLomba/$1');

    // Laporan Rekapitulasi & Cetak PDF
    $routes->get('laporan', 'AdminController::laporan');
    $routes->get('laporan/cetak', 'AdminController::cetakLaporanPdf');
});

// ============================================================================
// 3. RUTE ADMIN DKKA (ROLE: Admin) — Dilarang mengakses Kelola Admin
// ============================================================================
$routes->group('admin', ['filter' => 'role:Admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');

    // Kelola Dosen Peninjau
    $routes->get('dosen', 'AdminController::dosen');
    $routes->post('dosen/tambah', 'AdminController::tambahDosen');
    $routes->post('dosen/edit/(:num)', 'AdminController::editDosen/$1');
    $routes->post('dosen/toggle-status/(:num)', 'AdminController::toggleStatusDosen/$1');
    $routes->get('dosen/toggle-status/(:num)', 'AdminController::toggleStatusDosen/$1');
    $routes->get('dosen/detail/(:num)', 'AdminController::detailDosen/$1');
    $routes->post('dosen/hapus/(:num)', 'AdminController::hapusDosen/$1');
    $routes->get('dosen/hapus/(:num)', 'AdminController::hapusDosen/$1');

    // Kelola Dosen Pembimbing
    $routes->get('pembimbing', 'AdminController::pembimbing');
    $routes->post('pembimbing/tambah', 'AdminController::tambahPembimbing');
    $routes->post('pembimbing/edit/(:num)', 'AdminController::editPembimbing/$1');
    $routes->post('pembimbing/tambah-kuota/(:num)', 'AdminController::tambahKuotaPembimbing/$1');
    $routes->post('pembimbing/toggle-status/(:num)', 'AdminController::toggleStatusPembimbing/$1');
    $routes->get('pembimbing/toggle-status/(:num)', 'AdminController::toggleStatusPembimbing/$1');
    $routes->post('pembimbing/hapus/(:num)', 'AdminController::hapusPembimbing/$1');
    $routes->get('pembimbing/hapus/(:num)', 'AdminController::hapusPembimbing/$1');

    // Kelola Kelompok PKM
    $routes->get('kelompok', 'AdminController::kelompok');
    $routes->post('kelompok/update/(:num)', 'AdminController::updateKelompok/$1');
    $routes->post('kelompok/jadikan-ketua/(:num)/(:num)', 'AdminController::jadikanKetua/$1/$2');
    $routes->post('kelompok/tambah-anggota/(:num)', 'AdminController::tambahAnggotaKelompok/$1');
    $routes->post('kelompok/hapus-anggota/(:num)/(:num)', 'AdminController::hapusAnggotaKelompok/$1/$2');
    $routes->get('kelompok/hapus-anggota/(:num)/(:num)', 'AdminController::hapusAnggotaKelompok/$1/$2');
    $routes->post('kelompok/hapus/(:num)', 'AdminController::hapusKelompok/$1');
    $routes->get('kelompok/hapus/(:num)', 'AdminController::hapusKelompok/$1');

    // Kelola Template Penilaian (Administrasi & Substansi 100%)
    $routes->get('template', 'AdminController::templatePenilaian');
    $routes->post('template/simpan-administrasi', 'AdminController::simpanTemplateAdministrasi');
    $routes->post('template/simpan-substansi', 'AdminController::simpanTemplateSubstansi');

    // Kelola Proposal PKM (2 Tab)
    $routes->get('proposal', 'AdminController::proposal');
    $routes->post('proposal/plotting', 'AdminController::plottingDosenPeninjau');
    $routes->post('proposal/bulk-plotting', 'AdminController::bulkPlottingDosen');
    $routes->post('proposal/kelayakan', 'AdminController::updateStatusProposal');
    $routes->post('proposal/tambah-skema', 'AdminController::tambahSkemaPkm');
    $routes->get('proposal/surat-revisi/(:num)', 'AdminController::lihatSuratRevisi/$1');

    // Kelola Informasi Lomba
    $routes->get('lomba', 'AdminController::lomba');
    $routes->post('lomba/tambah', 'AdminController::tambahLomba');
    $routes->post('lomba/edit/(:num)', 'AdminController::editLomba/$1');
    $routes->post('lomba/hapus/(:num)', 'AdminController::hapusLomba/$1');
    $routes->get('lomba/hapus/(:num)', 'AdminController::hapusLomba/$1');

    // Laporan Rekapitulasi & Cetak PDF
    $routes->get('laporan', 'AdminController::laporan');
    $routes->get('laporan/cetak', 'AdminController::cetakLaporanPdf');
});

// ============================================================================
// 4. RUTE DOSEN PENINJAU (ROLE: Dosen)
// ============================================================================
$routes->group('dosen', ['filter' => 'role:Dosen'], static function ($routes) {
    $routes->get('dashboard', 'DosenController::dashboard');
    $routes->get('peninjauan', 'DosenController::peninjauan');
    $routes->get('peninjauan/detail/(:num)', 'DosenController::detailPeninjauan/$1');
    $routes->post('peninjauan/simpan-administrasi/(:num)', 'DosenController::simpanAdministrasi/$1');
    $routes->post('peninjauan/simpan-substansi/(:num)', 'DosenController::simpanSubstansi/$1');
    $routes->post('peninjauan/kirim-ke-mahasiswa/(:num)', 'DosenController::kirimKeMahasiswa/$1');
    $routes->get('peninjauan/cetak-surat/(:num)', 'DosenController::cetakPdfSuratRevisi/$1');
});

// ============================================================================
// 5. RUTE DOSEN PEMBIMBING (ROLE: Pembimbing)
// ============================================================================
$routes->group('pembimbing', ['filter' => 'role:Pembimbing'], static function ($routes) {
    $routes->get('dashboard', 'PembimbingController::dashboard');
    $routes->get('bimbingan', 'PembimbingController::daftarBimbingan');
    $routes->get('bimbingan/sesi/(:num)', 'PembimbingController::detailBimbinganSesi/$1');
    $routes->post('bimbingan/evaluasi/(:num)', 'PembimbingController::simpanEvaluasiBimbingan/$1');

    $routes->get('pengesahan', 'PembimbingController::daftarPengesahanTtd');
    $routes->get('surat-revisi/detail/(:num)', 'PembimbingController::detailSuratRevisi/$1');
    $routes->post('surat-revisi/ttd/(:num)', 'PembimbingController::simpanTtdDigital/$1');
    $routes->post('surat-revisi/tolak/(:num)', 'PembimbingController::tolakTtdDigital/$1');
    $routes->get('surat-revisi/cetak/(:num)', 'PembimbingController::cetakPdfSuratRevisi/$1');
});

// ============================================================================
// 6. RUTE MAHASISWA (ROLE: Ketua, Member)
// ============================================================================
$routes->group('mahasiswa', ['filter' => 'role:Ketua,Member'], static function ($routes) {
    $routes->get('dashboard', 'MahasiswaController::dashboard');

    // Data Kelompok (dinamis: form registrasi saat idKelompok IS NULL, kartu info saat sudah berkelompok)
    $routes->get('kelompok', 'MahasiswaController::kelompok');
    $routes->post('kelompok/buat', 'MahasiswaController::buatKelompok');
    $routes->post('kelompok/tambah-anggota', 'MahasiswaController::tambahAnggota');

    // Catatan Bimbingan (Logbook + Tab 2 Pengajuan TTD Pembimbing & Lampiran Drive)
    $routes->get('bimbingan', 'MahasiswaController::bimbingan');
    $routes->post('bimbingan/tambah', 'MahasiswaController::tambahLogbookBimbingan');
    $routes->post('bimbingan/perbaikan/(:num)', 'MahasiswaController::kirimPerbaikanBimbingan/$1');
    $routes->post('bimbingan/ajukan-pra-final', 'MahasiswaController::ajukanDraftPraFinal');
    $routes->post('bimbingan/ajukan-ttd', 'MahasiswaController::ajukanSuratTtdPembimbing');
    $routes->post('bimbingan/tarik-ttd', 'MahasiswaController::tarikSuratTtdPembimbing');
    $routes->post('bimbingan/simpan-lampiran-drive', 'MahasiswaController::simpanLampiranDrivePembimbing');
    $routes->get('bimbingan/cetak-surat-ttd', 'MahasiswaController::cetakSuratPengajuanTtd');

    // Proposal Awal
    $routes->get('proposal', 'MahasiswaController::proposal');
    $routes->post('proposal/simpan', 'MahasiswaController::kirimProposal');
    $routes->match(['get', 'post'], 'proposal/cek-akses-drive', 'MahasiswaController::cekAksesDrive');

    // Surat & Revisi Final (Preview resmi + Cetak PDF + Folder Drive Final + Pengumuman Kelayakan)
    $routes->get('revisi', 'MahasiswaController::revisi');
    $routes->get('proposal/cetak-surat-revisi', 'MahasiswaController::cetakPdfSuratRevisi');
    $routes->post('proposal/kirim-revisi-final', 'MahasiswaController::kirimRevisiFinalDrive');

    // Pelacakan 2 Jalur
    $routes->get('tracking', 'MahasiswaController::lihatTrackingProposal');
});
