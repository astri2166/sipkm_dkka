<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Daftar Akun Mahasiswa | SIPKM-DKKA Universitas Budi Luhur</title>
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
  <!-- Sisi Kiri: Brand Navy -->
  <div class="auth-side-brand d-none d-lg-flex">
    <div>
      <a href="<?= base_url('/') ?>" class="d-inline-flex align-items-center gap-2 text-decoration-none text-white mb-5">
        <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="rounded-circle bg-white p-1" style="width: 42px; height: 42px;">
        <div>
          <div class="fw-bold lh-1">SIPKM-DKKA</div>
          <small class="text-white-50">Universitas Budi Luhur</small>
        </div>
      </a>

      <h2 class="font-serif-headline fw-bold display-6 mb-4 text-white">
        Bergabung &amp; Bentuk Tim PKM Terbaikmu.
      </h2>

      <div class="d-flex flex-column gap-3 text-white-50">
        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-check-circle-fill text-warning fs-5"></i>
          <span>Pendaftaran cepat tanpa formulir bertele-tele</span>
        </div>
        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-check-circle-fill text-warning fs-5"></i>
          <span>Akun aktif langsung siap bergabung atau membentuk kelompok</span>
        </div>
        <div class="d-flex align-items-center gap-3">
          <i class="bi bi-check-circle-fill text-warning fs-5"></i>
          <span>Pembuat kelompok otomatis menjadi Ketua Tim PKM</span>
        </div>
      </div>
    </div>

    <small class="text-white-50">&copy; <?= date('Y') ?> DKKA Universitas Budi Luhur</small>
  </div>

  <!-- Sisi Kanan: Register Form 2 Kolom Rapi -->
  <div class="auth-side-form">
    <div class="auth-card auth-card-wide">
      <div class="text-center mb-3 d-lg-none">
        <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="rounded-circle border p-1 bg-white mb-2" style="width: 44px; height: 44px;">
      </div>

      <h4 class="fw-bold text-dark mb-1">Registrasi Akun Mahasiswa</h4>
      <p class="text-muted small mb-3">Pilih peran Anda di tim PKM dan lengkapi data akademik.</p>
      <div class="p-2 px-3 bg-light border rounded-3 small text-muted mb-3">
        <i class="bi bi-info-circle text-primary me-1"></i>
        Akun <strong>Dosen Pembimbing</strong> &amp; <strong>Dosen Peninjau</strong> didaftarkan oleh Admin / Super Admin.
      </div>

      <?php if (session()->getFlashdata('error')): ?>
        <div data-flash-toast="<?= esc(session()->getFlashdata('error')) ?>" data-flash-type="danger"></div>
      <?php endif; ?>
      <?php if (session()->getFlashdata('errors')): ?>
        <div class="alert alert-danger border-0 rounded-3 small py-2 mb-3">
          <ul class="mb-0 ps-3">
            <?php foreach ((array) session()->getFlashdata('errors') as $err): ?>
              <li><?= esc($err) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="<?= base_url('register') ?>" method="post" class="sipkm-form" novalidate>
        <?= csrf_field() ?>

        <div class="row g-3">
          <!-- Pilihan Peran: Ketua Kelompok atau Anggota Kelompok -->
          <div class="col-12">
            <label class="form-label fw-semibold small text-dark">Daftar Sebagai <span class="text-danger">*</span></label>
            <div class="row g-2">
              <div class="col-6">
                <input type="radio" class="btn-check" name="role" id="roleKetua" value="Ketua" <?= old('role', 'Ketua') === 'Ketua' ? 'checked' : '' ?> required>
                <label class="btn btn-outline-navy w-100 text-start p-3 rounded-3 h-100" for="roleKetua">
                  <div class="fw-bold small"><i class="bi bi-person-badge me-1"></i> Ketua Kelompok</div>
                  <div class="opacity-75 mt-1" style="font-size: 11.5px; line-height: 1.3;">Membentuk kelompok, pilih pembimbing &amp; ajukan proposal</div>
                </label>
              </div>
              <div class="col-6">
                <input type="radio" class="btn-check" name="role" id="roleMember" value="Member" <?= old('role') === 'Member' ? 'checked' : '' ?> required>
                <label class="btn btn-outline-navy w-100 text-start p-3 rounded-3 h-100" for="roleMember">
                  <div class="fw-bold small"><i class="bi bi-people me-1"></i> Anggota Kelompok</div>
                  <div class="opacity-75 mt-1" style="font-size: 11.5px; line-height: 1.3;">Bergabung ke kelompok Ketua &amp; pantau status proposal</div>
                </label>
              </div>
            </div>
          </div>
          <!-- Baris 1: NIM | Program Studi -->
          <div class="col-md-6">
            <label for="regNim" class="form-label fw-semibold small text-dark">NIM</label>
            <div class="sipkm-input-wrap">
              <i class="bi bi-person-vcard input-icon-left"></i>
              <input type="text" id="regNim" name="nim" class="form-control" placeholder="Contoh: 2412501001" value="<?= old('nim') ?>" data-inline-validate="required|nim" data-feedback-id="fbRegNim" autofocus required>
            </div>
            <div id="fbRegNim" class="inline-field-feedback"></div>
          </div>

          <div class="col-md-6">
            <label for="regProdi" class="form-label fw-semibold small text-dark">Program Studi</label>
            <div class="sipkm-input-wrap">
              <i class="bi bi-mortarboard input-icon-left"></i>
              <?php
                $daftarProdi = [
                    'Teknik Informatika',
                    'Sistem Komputer',
                    'Sistem Informasi',
                    'Ilmu Komunikasi',
                    'Design Komunikasi Visual',
                    'Hubungan Internasional',
                    'Kriminologi',
                    'Manajemen',
                    'Akuntansi',
                    'International Program',
                    'Manajemen Bencana',
                    'Arsitektur',
                    'Teknik Elektro',
                    'Pariwisata',
                    'Sekretari',
                ];
              ?>
              <select id="regProdi" name="program_studi" class="form-select" data-inline-validate="required" data-msg-required="Silakan pilih Program Studi Anda." data-feedback-id="fbRegProdi" required>
                <option value="">-- Pilih Program Studi --</option>
                <?php foreach ($daftarProdi as $prodi): ?>
                  <option value="<?= esc($prodi) ?>" <?= old('program_studi') === $prodi ? 'selected' : '' ?>>
                    <?= esc($prodi) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>
            <div id="fbRegProdi" class="inline-field-feedback"></div>
          </div>

          <!-- Baris 2: Nama Lengkap -->
          <div class="col-12">
            <label for="regNama" class="form-label fw-semibold small text-dark">Nama Lengkap Mahasiswa</label>
            <div class="sipkm-input-wrap">
              <i class="bi bi-person input-icon-left"></i>
              <input type="text" id="regNama" name="nama_lengkap" class="form-control" placeholder="Sesuai KTM Universitas Budi Luhur" value="<?= old('nama_lengkap') ?>" data-inline-validate="required" data-feedback-id="fbRegNama" required>
            </div>
            <div id="fbRegNama" class="inline-field-feedback"></div>
          </div>

          <!-- Baris 3: Username | Email -->
          <div class="col-md-6">
            <label for="regUsername" class="form-label fw-semibold small text-dark">Username</label>
            <div class="sipkm-input-wrap">
              <i class="bi bi-at input-icon-left"></i>
              <input type="text" id="regUsername" name="username" class="form-control" placeholder="Min. 3 karakter" value="<?= old('username') ?>" data-inline-validate="required" data-feedback-id="fbRegUser" required>
            </div>
            <div id="fbRegUser" class="inline-field-feedback"></div>
          </div>

          <div class="col-md-6">
            <label for="regEmail" class="form-label fw-semibold small text-dark">Email Aktif</label>
            <div class="sipkm-input-wrap">
              <i class="bi bi-envelope input-icon-left"></i>
              <input type="email" id="regEmail" name="email" class="form-control" placeholder="nim@student.budiluhur.ac.id" value="<?= old('email') ?>" data-inline-validate="required|email" data-feedback-id="fbRegEmail" required>
            </div>
            <div id="fbRegEmail" class="inline-field-feedback"></div>
          </div>

          <!-- Baris 4: Password + Indikator Kekuatan -->
          <div class="col-12">
            <label for="regPassword" class="form-label fw-semibold small text-dark">Password</label>
            <div class="sipkm-input-wrap">
              <i class="bi bi-lock input-icon-left"></i>
              <input
                type="password"
                id="regPassword"
                name="password"
                class="form-control has-toggle-right"
                placeholder="Minimal 6 karakter"
                data-inline-validate="required|min6"
                data-feedback-id="fbRegPass"
                data-strength-bar="regStrengthBar"
                data-strength-label="regStrengthLabel"
                required
              >
              <button type="button" class="btn-toggle-password" data-target="regPassword" aria-label="Lihat password">
                <i class="bi bi-eye"></i>
              </button>
            </div>
            <div id="fbRegPass" class="inline-field-feedback"></div>
            <div class="progress mt-2" style="height: 5px;">
              <div id="regStrengthBar" class="progress-bar" style="width: 0%;"></div>
            </div>
            <small id="regStrengthLabel" class="text-muted" style="font-size: 11.5px;"></small>
          </div>
        </div>

        <button type="submit" class="btn btn-gold w-100 mt-4" style="height: 46px;" data-loading-text="Mendaftarkan...">
          <i class="bi bi-person-check-fill me-1"></i> Daftar Akun Mahasiswa
        </button>
      </form>

      <div class="text-center mt-4 pt-3 border-top small text-muted">
        Sudah memiliki akun?
        <a href="<?= base_url('login') ?>" class="fw-bold text-decoration-none">Masuk di sini</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/sipkm-ui.js?v=3.0') ?>"></script>
</body>
</html>
