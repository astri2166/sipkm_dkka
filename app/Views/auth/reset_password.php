<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Reset Password | SIPKM-DKKA Universitas Budi Luhur</title>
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
  <div class="auth-side-brand d-none d-lg-flex">
    <div>
      <a href="<?= base_url('/') ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none text-white mb-5">
        <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="rounded-circle bg-white p-1" style="width: 42px; height: 42px;">
        <div>
          <div class="fw-bold lh-1">SIPKM-DKKA</div>
          <small class="text-white-50">Universitas Budi Luhur</small>
        </div>
      </a>
      <h2 class="font-serif-headline fw-bold display-6 mb-3 text-white">Pemulihan Akses Akun.</h2>
      <p class="text-white-50">Berlaku untuk seluruh peran (Mahasiswa, Pembimbing, Dosen Peninjau, Admin, &amp; Super Admin).</p>
    </div>
    <small class="text-white-50">&copy; <?= date('Y') ?> DKKA Universitas Budi Luhur</small>
  </div>

  <div class="auth-side-form">
    <div class="auth-card">
      <h4 class="fw-bold text-dark mb-1">Reset Password</h4>
      <p class="text-muted small mb-4">Masukkan Username, Email, NIM, atau NIP akun Anda.</p>

      <?php if (session()->getFlashdata('error')): ?>
        <div data-flash-toast="<?= esc(session()->getFlashdata('error')) ?>" data-flash-type="danger"></div>
      <?php endif; ?>

      <form action="<?= base_url('reset-password') ?>" method="post" class="sipkm-form" novalidate>
        <?= csrf_field() ?>

        <div class="mb-3">
          <label for="resetIdentity" class="form-label fw-semibold small text-dark">Username / Email / NIM / NIP</label>
          <div class="sipkm-input-wrap">
            <i class="bi bi-person-badge input-icon-left"></i>
            <input type="text" id="resetIdentity" name="identity" class="form-control" placeholder="Identitas akun Anda" value="<?= old('identity') ?>" data-inline-validate="required" data-feedback-id="fbResetId" autofocus required>
          </div>
          <div id="fbResetId" class="inline-field-feedback"></div>
        </div>

        <div class="mb-3">
          <label for="resetPassNew" class="form-label fw-semibold small text-dark">Password Baru</label>
          <div class="sipkm-input-wrap">
            <i class="bi bi-lock input-icon-left"></i>
            <input type="password" id="resetPassNew" name="password_baru" class="form-control has-toggle-right" placeholder="Minimal 6 karakter" data-inline-validate="required|min6" data-feedback-id="fbResetPass" required>
            <button type="button" class="btn-toggle-password" data-target="resetPassNew"><i class="bi bi-eye"></i></button>
          </div>
          <div id="fbResetPass" class="inline-field-feedback"></div>
        </div>

        <div class="mb-3">
          <label for="resetPassConf" class="form-label fw-semibold small text-dark">Konfirmasi Password Baru</label>
          <div class="sipkm-input-wrap">
            <i class="bi bi-lock-fill input-icon-left"></i>
            <input type="password" id="resetPassConf" name="konfirmasi_password" class="form-control has-toggle-right" placeholder="Ulangi password baru" data-inline-validate="required|match" data-match-target="resetPassNew" data-feedback-id="fbResetConf" required>
            <button type="button" class="btn-toggle-password" data-target="resetPassConf"><i class="bi bi-eye"></i></button>
          </div>
          <div id="fbResetConf" class="inline-field-feedback"></div>
        </div>

        <button type="submit" class="btn btn-navy w-100 mt-2" style="height: 46px;" data-loading-text="Memperbarui...">
          <i class="bi bi-arrow-repeat me-1"></i> Reset Password
        </button>
      </form>

      <div class="text-center mt-4 pt-3 border-top small">
        <a href="<?= base_url('login') ?>" class="text-decoration-none fw-semibold"><i class="bi bi-arrow-left me-1"></i> Kembali ke Login</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/sipkm-ui.js?v=3.0') ?>"></script>
</body>
</html>
