<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// ============================================================================
// 1. RUTE PUBLIK & AUTENTIKASI
// ============================================================================
$routes->get('/', 'HomeController::index');
$routes->get('lomba/detail/(:num)', 'HomeController::detailLomba/$1');

$routes->get('login', 'AuthController::login');
$routes->post('login', 'AuthController::verifikasiLogin');

$routes->get('register', 'AuthController::register');
$routes->post('register', 'AuthController::prosesRegister');

$routes->get('reset-password', 'AuthController::resetPassword');
$routes->post('reset-password', 'AuthController::prosesResetPassword');
$routes->get('forgot-password', 'AuthController::resetPassword');
$routes->post('forgot-password', 'AuthController::prosesResetPassword');
$routes->post('ubah-password', 'AuthController::ubahPasswordLogin');

$routes->get('logout', 'AuthController::logout');

// ============================================================================
// 2. RUTE SUPER ADMIN (ROLE: SuperAdmin)
//    Kelola Admin + Dosen Peninjau + Dosen Pembimbing + Kelompok + Proposal + Lomba
// ============================================================================
$routes->group('superadmin', ['filter' => 'role:SuperAdmin'], static function ($routes) {
    $routes->get('dashboard', 'SuperAdminController::dashboard');

    // Kelola Admin (role = Admin — eksklusif SuperAdmin)
    $routes->get('kelola-admin', 'SuperAdminController::kelolaAdmin');
    $routes->post('admin/tambah', 'SuperAdminController::tambahAdmin');
    $routes->post('admin/edit/(:num)', 'SuperAdminController::editAdmin/$1');
    $routes->get('admin/toggle-status/(:num)', 'SuperAdminController::toggleStatusAdmin/$1');
    $routes->post('admin/toggle-status/(:num)', 'SuperAdminController::toggleStatusAdmin/$1');
    $routes->get('admin/hapus/(:num)', 'SuperAdminController::hapusAdmin/$1');
    $routes->post('admin/hapus/(:num)', 'SuperAdminController::hapusAdmin/$1');

    // Kelola Dosen Pembimbing (role = Pembimbing)
    $routes->get('kelola-pembimbing', 'SuperAdminController::kelolaPembimbing');
    $routes->post('pembimbing/tambah', 'SuperAdminController::tambahPembimbing');
    $routes->post('pembimbing/edit/(:num)', 'SuperAdminController::editPembimbing/$1');
    $routes->get('pembimbing/toggle-status/(:num)', 'SuperAdminController::toggleStatusPembimbing/$1');
    $routes->post('pembimbing/toggle-status/(:num)', 'SuperAdminController::toggleStatusPembimbing/$1');
    $routes->get('pembimbing/hapus/(:num)', 'SuperAdminController::hapusPembimbing/$1');
    $routes->post('pembimbing/hapus/(:num)', 'SuperAdminController::hapusPembimbing/$1');

    // Kelola Dosen Peninjau (role = Dosen)
    $routes->get('dosen', 'AdminController::dosen');
    $routes->post('dosen/tambah', 'AdminController::tambahDosen');
    $routes->post('dosen/edit/(:num)', 'AdminController::editDosen/$1');
    $routes->get('dosen/toggle-status/(:num)', 'AdminController::toggleStatusDosen/$1');
    $routes->get('dosen/detail/(:num)', 'AdminController::detailDosen/$1');
    $routes->get('dosen/hapus/(:num)', 'AdminController::hapusDosen/$1');

    // Kelola Kelompok PKM
    $routes->get('kelompok', 'AdminController::kelompok');
    $routes->post('kelompok/update/(:num)', 'AdminController::updateKelompok/$1');
    $routes->get('kelompok/hapus/(:num)', 'AdminController::hapusKelompok/$1');
    $routes->get('kelompok/hapus-anggota/(:num)/(:num)', 'AdminController::hapusAnggotaKelompok/$1/$2');
    $routes->post('kelompok/reset-password-mahasiswa', 'AdminController::resetPasswordMahasiswa');

    // Kelola Proposal PKM (3 Tab)
    $routes->get('proposal', 'AdminController::proposal');
    $routes->post('proposal/plotting', 'AdminController::plottingDosenPeninjau');
    $routes->post('proposal/bulk-plotting', 'AdminController::bulkPlottingDosen');
    $routes->post('proposal/kelayakan', 'AdminController::updateStatusProposal');
    $routes->post('proposal/tetapkan-kelayakan', 'AdminController::updateStatusProposal');

    // Kelola Informasi Lomba
    $routes->get('lomba', 'AdminController::lomba');
    $routes->post('lomba/tambah', 'AdminController::tambahLomba');
    $routes->post('lomba/edit/(:num)', 'AdminController::editLomba/$1');
    $routes->get('lomba/hapus/(:num)', 'AdminController::hapusLomba/$1');
});

// ============================================================================
// 3. RUTE ADMIN DKKA (ROLE: Admin)
//    Dilarang mengakses Kelola Admin
// ============================================================================
$routes->group('admin', ['filter' => 'role:Admin'], static function ($routes) {
    $routes->get('dashboard', 'AdminController::dashboard');

    // Kelola Dosen Peninjau (role = Dosen)
    $routes->get('dosen', 'AdminController::dosen');
    $routes->post('dosen/tambah', 'AdminController::tambahDosen');
    $routes->post('dosen/edit/(:num)', 'AdminController::editDosen/$1');
    $routes->get('dosen/toggle-status/(:num)', 'AdminController::toggleStatusDosen/$1');
    $routes->get('dosen/detail/(:num)', 'AdminController::detailDosen/$1');
    $routes->get('dosen/hapus/(:num)', 'AdminController::hapusDosen/$1');

    // Kelola Dosen Pembimbing (role = Pembimbing)
    $routes->get('pembimbing', 'AdminController::pembimbing');
    $routes->post('pembimbing/tambah', 'AdminController::tambahPembimbing');
    $routes->post('pembimbing/edit/(:num)', 'AdminController::editPembimbing/$1');
    $routes->get('pembimbing/toggle-status/(:num)', 'AdminController::toggleStatusPembimbing/$1');
    $routes->get('pembimbing/hapus/(:num)', 'AdminController::hapusPembimbing/$1');

    // Kelola Kelompok PKM
    $routes->get('kelompok', 'AdminController::kelompok');
    $routes->post('kelompok/update/(:num)', 'AdminController::updateKelompok/$1');
    $routes->get('kelompok/hapus/(:num)', 'AdminController::hapusKelompok/$1');
    $routes->get('kelompok/hapus-anggota/(:num)/(:num)', 'AdminController::hapusAnggotaKelompok/$1/$2');
    $routes->post('kelompok/reset-password-mahasiswa', 'AdminController::resetPasswordMahasiswa');

    // Kelola Proposal PKM (3 Tab: Proposal Awal & Plotting, Revisi Final, Penetapan Kelayakan)
    $routes->get('proposal', 'AdminController::proposal');
    $routes->post('proposal/plotting', 'AdminController::plottingDosenPeninjau');
    $routes->post('proposal/bulk-plotting', 'AdminController::bulkPlottingDosen');
    $routes->post('proposal/kelayakan', 'AdminController::updateStatusProposal');
    $routes->post('proposal/tetapkan-kelayakan', 'AdminController::updateStatusProposal');

    // Kelola Informasi Lomba
    $routes->get('lomba', 'AdminController::lomba');
    $routes->post('lomba/tambah', 'AdminController::tambahLomba');
    $routes->post('lomba/edit/(:num)', 'AdminController::editLomba/$1');
    $routes->get('lomba/hapus/(:num)', 'AdminController::hapusLomba/$1');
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
    $routes->post('peninjauan/kirim-revisi/(:num)', 'DosenController::simpanDanKirimRevisi/$1');
    $routes->post('peninjauan/simpan-catatan/(:num)', 'DosenController::simpanDanKirimRevisi/$1');
});

// ============================================================================
// 5. RUTE DOSEN PEMBIMBING (ROLE: Pembimbing)
// ============================================================================
$routes->group('pembimbing', ['filter' => 'role:Pembimbing'], static function ($routes) {
    $routes->get('dashboard', 'PembimbingController::dashboard');
    $routes->get('bimbingan', 'PembimbingController::daftarBimbingan');
    $routes->get('surat-revisi/detail/(:num)', 'PembimbingController::detailSuratRevisi/$1');
    $routes->post('surat-revisi/ttd/(:num)', 'PembimbingController::simpanTtdDigital/$1');
});

// ============================================================================
// 6. RUTE MAHASISWA (ROLE: Ketua, Member)
// ============================================================================
$routes->group('mahasiswa', ['filter' => 'role:Ketua,Member'], static function ($routes) {
    $routes->get('dashboard', 'MahasiswaController::dashboard');
    $routes->get('kelompok', 'MahasiswaController::kelompok');
    $routes->post('kelompok/buat', 'MahasiswaController::buatKelompok');
    $routes->post('kelompok/tambah-anggota', 'MahasiswaController::tambahAnggota');
    $routes->get('proposal', 'MahasiswaController::proposal');
    $routes->post('proposal/simpan', 'MahasiswaController::kirimProposal');
    $routes->post('proposal/cek-akses-drive', 'MahasiswaController::cekAksesDrive');
    $routes->post('proposal/simpan-revisi-tahap2', 'MahasiswaController::simpanProposalRevisiTahap2');
    $routes->post('proposal/ajukan-ttd', 'MahasiswaController::ajukanTtdPembimbing');
    $routes->get('proposal/cetak-surat-revisi', 'MahasiswaController::cetakPdfSuratRevisi');
    $routes->post('proposal/kirim-revisi-final', 'MahasiswaController::kirimRevisiFinalDrive');
    $routes->get('tracking', 'MahasiswaController::lihatTrackingProposal');
});
