<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Masuk Portal | SIPKM-DKKA Universitas Budi Luhur</title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-budiluhur.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/sipkm-clean.css?v=3.0') ?>" rel="stylesheet">
</head>
<body>

<div class="auth-wrapper">
  <!-- Sisi Kiri: Brand Navy (Disembunyikan di HP) -->
  <div class="auth-side-brand d-none d-lg-flex">
    <div>
      <a href="<?= base_url('/') ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none text-white mb-5">
        <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="rounded-circle bg-white p-1" style="width: 42px; height: 42px; object-fit: contain;">
        <div>
          <div class="fw-bold lh-1">SIPKM-DKKA</div>
          <small class="text-white-50">Universitas Budi Luhur</small>
        </div>
      </a>

      <h2 class="font-serif-headline fw-bold display-6 mb-4 text-white">
        Satu Portal Terpadu untuk Prestasi PKM Kampus.
      </h2>

      <div class="d-flex flex-column gap-3 text-white-50">
        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-check-circle-fill text-warning fs-5"></i>
          <span>Kelola kelompok &amp; bimbingan dosen secara transparan</span>
        </div>
        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-check-circle-fill text-warning fs-5"></i>
          <span>Peninjauan proposal &amp; surat revisi TTD digital terstruktur</span>
        </div>
        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-check-circle-fill text-warning fs-5"></i>
          <span>Pantau status kelayakan tim secara real-time</span>
        </div>
      </div>
    </div>

    <small class="text-white-50">&copy; <?= date('Y') ?> DKKA Universitas Budi Luhur</small>
  </div>

  <!-- Sisi Kanan: Clean Centered Form -->
  <div class="auth-side-form">
    <div class="auth-card">
      <div class="text-center mb-4 d-lg-none">
        <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="rounded-circle border p-1 bg-white mb-2" style="width: 48px; height: 48px;">
        <div class="fw-bold text-dark">SIPKM-DKKA Universitas Budi Luhur</div>
      </div>

      <h4 class="fw-bold text-dark mb-1">Masuk ke Sistem</h4>
      <p class="text-muted small mb-4">Gunakan username atau email terdaftar untuk melanjutkan.</p>

      <?php if (session()->getFlashdata('success')): ?>
        <div data-flash-toast="<?= esc(session()->getFlashdata('success')) ?>" data-flash-type="success"></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('error')): ?>
        <div data-flash-toast="<?= esc(session()->getFlashdata('error')) ?>" data-flash-type="danger"></div>
      <?php endif; ?>

      <form action="<?= base_url('login') ?>" method="post" class="sipkm-form" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="loginUsername" class="form-label fw-semibold small text-dark">Username / Email</label>
          <div class="sipkm-input-wrap">
            <i class="bi bi-person input-icon-left"></i>
            <input
              type="text"
              id="loginUsername"
              name="username"
              class="form-control"
              placeholder="Contoh: ketua1 atau email@budiluhur.ac.id"
              value="<?= old('username') ?>"
              data-inline-validate="required"
              data-feedback-id="fbLoginUser"
              autofocus
              required
            >
          </div>
          <div id="fbLoginUser" class="inline-field-feedback"></div>
        </div>

        <div class="mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="loginPassword" class="form-label fw-semibold small text-dark mb-0">Password</label>
            <a href="<?= base_url('reset-password') ?>" class="small text-decoration-none fw-semibold">Lupa password?</a>
          </div>
          <div class="sipkm-input-wrap">
            <i class="bi bi-lock input-icon-left"></i>
            <input
              type="password"
              id="loginPassword"
              name="password"
              class="form-control has-toggle-right"
              placeholder="Masukkan password Anda"
              data-inline-validate="required|min6"
              data-feedback-id="fbLoginPass"
              required
            >
            <button type="button" class="btn-toggle-password" data-target="loginPassword" aria-label="Lihat password">
              <i class="bi bi-eye"></i>
            </button>
          </div>
          <div id="fbLoginPass" class="inline-field-feedback"></div>
        </div>

        <button type="submit" class="btn btn-navy w-100 py-2 mt-2" style="height: 46px;" data-loading-text="Memproses...">
          <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Portal
        </button>
      </form>

      <div class="text-center mt-4 pt-3 border-top small text-muted">
        Mahasiswa belum punya akun?
        <a href="<?= base_url('register') ?>" class="fw-bold text-decoration-none">Daftar Akun Baru</a>
      </div>
      <div class="text-center mt-2">
        <a href="<?= base_url('/') ?>" class="small text-muted text-decoration-none"><i class="bi bi-arrow-left me-1"></i> Kembali ke Papan Lomba</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/sipkm-ui.js?v=3.0') ?>"></script>
</body>
</html>
