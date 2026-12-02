<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="<?= csrf_hash() ?>">
  <title><?= esc($title ?? 'SIPKM-DKKA | Universitas Budi Luhur') ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-budiluhur.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/sipkm-clean.css?v=3.1') ?>" rel="stylesheet">
  <?= $this->renderSection('styles') ?>
</head>
<body>
<?php
  $activeRole = $role ?? session()->get('role') ?? 'Member';
  $activeMenu = $activeMenu ?? 'dashboard';
  $curPropTab = $active_tab ?? ($_GET['tab'] ?? 'awal');
  $displayName = $userName ?? session()->get('nama_lengkap') ?? 'Pengguna';

  $roleLabelMap = [
      'SuperAdmin' => 'Super Admin',
      'Admin'      => 'Admin DKKA',
      'Dosen'      => 'Dosen Peninjau',
      'Pembimbing' => 'Dosen Pembimbing',
      'Ketua'      => 'Ketua Kelompok',
      'Member'     => ! empty(session()->get('id_kelompok')) ? 'Anggota Kelompok' : 'Mahasiswa',
  ];
  $roleDisplay = $roleLabelMap[$activeRole] ?? $activeRole;
?>

<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<div class="sipkm-app-shell">
  <!-- Sidebar (Lebar 250px) -->
  <aside class="sipkm-sidebar p-3">
    <div>
      <!-- Logo & Brand -->
      <a href="<?= base_url('/') ?>" class="d-flex align-items-center gap-2 pb-3 mb-3 border-bottom border-white border-opacity-10 text-decoration-none">
        <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="Logo Budi Luhur" class="rounded-circle bg-white p-1" style="width: 38px; height: 38px; object-fit: contain;">
        <div>
          <div class="fw-bold text-white lh-1">SIPKM-DKKA</div>
          <small class="text-white-50" style="font-size: 11px;">Universitas Budi Luhur</small>
        </div>
      </a>

      <!-- Menu Sesuai Role -->
      <ul class="nav flex-column mt-2">
        <?php if ($activeRole === 'SuperAdmin'): ?>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('superadmin/dashboard') ?>">
              <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'admin' ? 'active' : '' ?>" href="<?= base_url('superadmin/kelola-admin') ?>">
              <i class="bi bi-shield-check"></i> Kelola Admin
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'dosen' ? 'active' : '' ?>" href="<?= base_url('superadmin/dosen') ?>">
              <i class="bi bi-person-badge"></i> Dosen Peninjau
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'pembimbing' ? 'active' : '' ?>" href="<?= base_url('superadmin/kelola-pembimbing') ?>">
              <i class="bi bi-person-workspace"></i> Dosen Pembimbing
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'kelompok' ? 'active' : '' ?>" href="<?= base_url('superadmin/kelompok') ?>">
              <i class="bi bi-people"></i> Kelompok PKM
            </a>
          </li>
          <li class="nav-item">
            <?php $saPropOpen = ($activeMenu === 'proposal'); ?>
            <a
              class="nav-link justify-content-between <?= $saPropOpen ? 'parent-open' : 'collapsed' ?>"
              data-bs-toggle="collapse"
              href="#submenuProposalSa"
              role="button"
              aria-expanded="<?= $saPropOpen ? 'true' : 'false' ?>"
              aria-controls="submenuProposalSa"
            >
              <span class="d-flex align-items-center gap-2"><i class="bi bi-file-earmark-text"></i> Proposal PKM</span>
              <i class="bi bi-chevron-down small sidebar-chevron"></i>
            </a>
            <div class="collapse <?= $saPropOpen ? 'show' : '' ?>" id="submenuProposalSa">
              <ul class="nav flex-column sipkm-submenu">
                <li class="nav-item">
                  <a class="nav-link <?= ($saPropOpen && $curPropTab === 'awal') ? 'active' : '' ?>" href="<?= base_url('superadmin/proposal?tab=awal') ?>">
                    1. Proposal Awal &amp; Plotting
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?= ($saPropOpen && $curPropTab === 'revisi') ? 'active' : '' ?>" href="<?= base_url('superadmin/proposal?tab=revisi') ?>">
                    2. Pengumpulan Revisi Final
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?= ($saPropOpen && $curPropTab === 'kelayakan') ? 'active' : '' ?>" href="<?= base_url('superadmin/proposal?tab=kelayakan') ?>">
                    3. Penetapan Kelayakan
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'lomba' ? 'active' : '' ?>" href="<?= base_url('superadmin/lomba') ?>">
              <i class="bi bi-trophy"></i> Informasi Lomba
            </a>
          </li>

        <?php elseif ($activeRole === 'Admin'): ?>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('admin/dashboard') ?>">
              <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'dosen' ? 'active' : '' ?>" href="<?= base_url('admin/dosen') ?>">
              <i class="bi bi-person-badge"></i> Dosen Peninjau
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'pembimbing' ? 'active' : '' ?>" href="<?= base_url('admin/pembimbing') ?>">
              <i class="bi bi-person-workspace"></i> Dosen Pembimbing
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'kelompok' ? 'active' : '' ?>" href="<?= base_url('admin/kelompok') ?>">
              <i class="bi bi-people"></i> Kelompok PKM
            </a>
          </li>
          <li class="nav-item">
            <?php $admPropOpen = ($activeMenu === 'proposal'); ?>
            <a
              class="nav-link justify-content-between <?= $admPropOpen ? 'parent-open' : 'collapsed' ?>"
              data-bs-toggle="collapse"
              href="#submenuProposalAdmin"
              role="button"
              aria-expanded="<?= $admPropOpen ? 'true' : 'false' ?>"
              aria-controls="submenuProposalAdmin"
            >
              <span class="d-flex align-items-center gap-2"><i class="bi bi-file-earmark-text"></i> Proposal PKM</span>
              <i class="bi bi-chevron-down small sidebar-chevron"></i>
            </a>
            <div class="collapse <?= $admPropOpen ? 'show' : '' ?>" id="submenuProposalAdmin">
              <ul class="nav flex-column sipkm-submenu">
                <li class="nav-item">
                  <a class="nav-link <?= ($admPropOpen && $curPropTab === 'awal') ? 'active' : '' ?>" href="<?= base_url('admin/proposal?tab=awal') ?>">
                    1. Proposal Awal &amp; Plotting
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?= ($admPropOpen && $curPropTab === 'revisi') ? 'active' : '' ?>" href="<?= base_url('admin/proposal?tab=revisi') ?>">
                    2. Pengumpulan Revisi Final
                  </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link <?= ($admPropOpen && $curPropTab === 'kelayakan') ? 'active' : '' ?>" href="<?= base_url('admin/proposal?tab=kelayakan') ?>">
                    3. Penetapan Kelayakan
                  </a>
                </li>
              </ul>
            </div>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'lomba' ? 'active' : '' ?>" href="<?= base_url('admin/lomba') ?>">
              <i class="bi bi-trophy"></i> Informasi Lomba
            </a>
          </li>

        <?php elseif ($activeRole === 'Dosen'): ?>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('dosen/dashboard') ?>">
              <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'peninjauan' ? 'active' : '' ?>" href="<?= base_url('dosen/peninjauan') ?>">
              <i class="bi bi-clipboard2-check"></i> Peninjauan Proposal
            </a>
          </li>

        <?php elseif ($activeRole === 'Pembimbing'): ?>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('pembimbing/dashboard') ?>">
              <i class="bi bi-grid-1x2"></i> Dashboard
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'bimbingan' ? 'active' : '' ?>" href="<?= base_url('pembimbing/bimbingan') ?>">
              <i class="bi bi-vector-pen"></i> Bimbingan &amp; TTD
            </a>
          </li>

        <?php elseif ($activeRole === 'Ketua'): ?>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/dashboard') ?>">
              <i class="bi bi-grid-1x2"></i> Dashboard Ketua
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'kelompok' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/kelompok') ?>">
              <i class="bi bi-people"></i> Kelola Kelompok PKM
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'proposal' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/proposal') ?>">
              <i class="bi bi-file-earmark-arrow-up"></i> Pengajuan &amp; Revisi
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'tracking' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/tracking') ?>">
              <i class="bi bi-activity"></i> Tracking Status
            </a>
          </li>

        <?php else: /* Member (Mahasiswa Belum Berkelompok atau Anggota Kelompok) */ ?>
          <?php $hasKelompokSession = ! empty(session()->get('id_kelompok')); ?>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'dashboard' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/dashboard') ?>">
              <i class="bi bi-grid-1x2"></i> <?= $hasKelompokSession ? 'Dashboard Anggota' : 'Dashboard Mahasiswa' ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'kelompok' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/kelompok') ?>">
              <i class="bi bi-people"></i> <?= $hasKelompokSession ? 'Informasi Kelompok' : 'Daftar Kelompok PKM' ?>
            </a>
          </li>
          <li class="nav-item">
            <a class="nav-link <?= $activeMenu === 'tracking' ? 'active' : '' ?>" href="<?= base_url('mahasiswa/tracking') ?>">
              <i class="bi bi-activity"></i> Tracking Status
            </a>
          </li>
        <?php endif; ?>
      </ul>
    </div>

    <!-- Bottom Links -->
    <div class="pt-3 border-top border-white border-opacity-10">
      <a class="nav-link text-white-50" href="<?= base_url('/') ?>">
        <i class="bi bi-globe2"></i> Papan Lomba Publik
      </a>
      <a class="nav-link text-danger" href="<?= base_url('logout') ?>">
        <i class="bi bi-box-arrow-left"></i> Keluar
      </a>
    </div>
  </aside>

  <!-- Main Content Area -->
  <div class="sipkm-main-area">
    <!-- Topbar Minimalis -->
    <header class="sipkm-topbar">
      <div class="d-flex align-items-center gap-3">
        <button type="button" class="btn btn-light border d-lg-none" id="sidebarToggleBtn" aria-label="Buka menu">
          <i class="bi bi-list fs-5"></i>
        </button>
        <h6 class="fw-bold mb-0 text-dark"><?= esc($pageHeader ?? 'Dashboard') ?></h6>
      </div>

      <div class="d-flex align-items-center gap-2">
        <div class="d-flex align-items-center gap-2 px-3 py-1 rounded-pill border bg-light">
          <i class="bi bi-person-circle text-primary"></i>
          <span class="small fw-semibold text-dark d-none d-sm-inline"><?= esc($displayName) ?></span>
          <span class="badge-pastel badge-pastel-blue"><?= esc($roleDisplay) ?></span>
        </div>
        <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill" data-bs-toggle="modal" data-bs-target="#modalUbahPassword" title="Ganti Password">
          <i class="bi bi-key"></i>
        </button>
      </div>
    </header>

    <!-- Page Body -->
    <main class="sipkm-content">
      <?php if (session()->getFlashdata('success')): ?>
        <div data-flash-toast="<?= esc(session()->getFlashdata('success')) ?>" data-flash-type="success"></div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div data-flash-toast="<?= esc(session()->getFlashdata('error')) ?>" data-flash-type="danger"></div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4" role="alert">
          <ul class="mb-0 ps-3 small">
            <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <?= $this->renderSection('content') ?>
    </main>
  </div>
</div>

<!-- Modal Ubah Password Login -->
<div class="modal fade" id="modalUbahPassword" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold"><i class="bi bi-shield-lock me-2 text-primary"></i>Ubah Password Akun</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('ubah-password') ?>" method="post" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password Lama</label>
            <input type="password" name="password_lama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Password Baru (min. 6 karakter)</label>
            <input type="password" name="password_baru" class="form-control" minlength="6" required>
          </div>
          <div class="mb-0">
            <label class="form-label small fw-semibold">Konfirmasi Password Baru</label>
            <input type="password" name="konfirmasi_password" class="form-control" minlength="6" required>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-navy rounded-pill px-4" data-loading-text="Menyimpan...">Simpan Password</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<script src="<?= base_url('assets/js/sipkm-ui.js?v=3.0') ?>"></script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
