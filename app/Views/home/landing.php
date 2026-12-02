<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'SIPKM-DKKA | Universitas Budi Luhur') ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-budiluhur.png') ?>">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/sipkm-clean.css?v=3.0') ?>" rel="stylesheet">
</head>
<body>

<!-- 1. Top Info Bar Tipis (Navy) -->
<div class="landing-topbar">
  <div class="container d-flex justify-content-between align-items-center flex-wrap gap-2">
    <div class="d-flex align-items-center gap-3">
      <span><i class="bi bi-building me-1 text-warning"></i> DKKA Universitas Budi Luhur</span>
      <span class="d-none d-md-inline"><i class="bi bi-envelope me-1 text-warning"></i> dkka@budiluhur.ac.id</span>
    </div>
    <div>
      <a href="<?= base_url('login') ?>" class="text-warning text-decoration-none fw-semibold">
        <i class="bi bi-box-arrow-in-right me-1"></i> Portal Login
      </a>
    </div>
  </div>
</div>

<!-- 2. Sticky Navbar Putih Bersih -->
<nav class="navbar navbar-expand-lg sticky-top landing-navbar py-2">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="<?= base_url('/') ?>">
      <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="Logo Universitas Budi Luhur" class="rounded-circle border p-1 bg-white" style="width: 40px; height: 40px; object-fit: contain;">
      <div>
        <div class="fw-bold text-dark lh-1" style="font-size: 16px;">SIPKM-DKKA</div>
        <small class="text-muted" style="font-size: 11px;">Universitas Budi Luhur</small>
      </div>
    </a>

    <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#landingNav">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="landingNav">
      <ul class="navbar-nav mx-auto gap-lg-3 fw-medium">
        <li class="nav-item"><a class="nav-link text-dark" href="#beranda">Beranda</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#katalog-lomba">Info Lomba</a></li>
        <li class="nav-item"><a class="nav-link text-dark" href="#alur-pkm">Alur PKM</a></li>
      </ul>
      <div class="d-flex gap-2 mt-2 mt-lg-0">
        <?php if (session()->get('logged_in')): ?>
          <a href="<?= \App\Filters\RoleFilter::dashboardUrlByRole((string) session()->get('role')) ?>" class="btn btn-gold px-4">
            <i class="bi bi-grid-1x2 me-1"></i> Dashboard Saya
          </a>
        <?php else: ?>
          <a href="<?= base_url('login') ?>" class="btn btn-outline-navy px-3">Masuk</a>
          <a href="<?= base_url('register') ?>" class="btn btn-gold px-4">Daftar Akun</a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>

<!-- 3. Hero Section (2 Kolom) -->
<section class="landing-hero" id="beranda">
  <div class="container">
    <div class="row align-items-center g-5">
      <div class="col-lg-7">
        <span class="badge-pastel badge-pastel-yellow mb-3">
          <i class="bi bi-award-fill"></i> Portal Resmi Kemahasiswaan UBL
        </span>
        <h1 class="font-serif-headline fw-bold display-5 mb-3 lh-sm text-white">
          Wujudkan Inovasi, Raih Prestasi PKM &amp; Lomba
        </h1>
        <p class="lead text-white-50 mb-4" style="max-width: 560px; font-size: 16.5px;">
          Kelola kelompok PKM, peninjauan dosen 1-tab, pengesahan tanda tangan pembimbing digital, hingga informasi kompetisi kampus dalam satu portal terpadu.
        </p>
        <div class="d-flex flex-wrap gap-3">
          <a href="#katalog-lomba" class="btn btn-gold btn-lg px-4">
            <i class="bi bi-compass me-1"></i> Lihat Info Lomba
          </a>
          <a href="<?= base_url('register') ?>" class="btn btn-outline-light btn-lg px-4 rounded-3">
            <i class="bi bi-person-plus me-1"></i> Daftar Akun PKM
          </a>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="landing-hero-visual position-relative">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div class="d-flex align-items-center gap-2">
              <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="rounded-circle bg-white p-1" style="width: 36px; height: 36px;">
              <div>
                <div class="fw-bold small text-white">Siklus PKM Terintegrasi</div>
                <small class="text-white-50">Revisi 1× End-to-End</small>
              </div>
            </div>
            <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-bold">Aktif 2026</span>
          </div>

          <div class="bg-white bg-opacity-10 rounded-3 p-3 mb-2 d-flex align-items-center gap-3">
            <i class="bi bi-people-fill text-warning fs-4"></i>
            <div>
              <div class="fw-semibold small text-white">Tim &amp; Pembimbing Tervalidasi</div>
              <small class="text-white-50">Pilih pembimbing dengan kuota real-time</small>
            </div>
          </div>

          <div class="bg-white bg-opacity-10 rounded-3 p-3 mb-2 d-flex align-items-center gap-3">
            <i class="bi bi-layout-split text-warning fs-4"></i>
            <div>
              <div class="fw-semibold small text-white">Review Split-Screen 1 Tab</div>
              <small class="text-white-50">Preview Google Drive &amp; kirim kartu revisi langsung</small>
            </div>
          </div>

          <div class="bg-white bg-opacity-10 rounded-3 p-3 d-flex align-items-center gap-3">
            <i class="bi bi-pen-fill text-warning fs-4"></i>
            <div>
              <div class="fw-semibold small text-white">TTD Digital &amp; Cetak Surat Revisi</div>
              <small class="text-white-50">Pengesahan langsung tanpa tatap muka manual</small>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 4. Feature Strip Melayang (Dark Navy) -->
<div class="container">
  <div class="feature-strip p-4">
    <div class="row g-3 text-white">
      <div class="col-6 col-lg-3">
        <div class="d-flex align-items-center gap-3">
          <div class="kpi-icon-box bg-warning bg-opacity-25 text-warning"><i class="bi bi-file-earmark-check"></i></div>
          <div>
            <div class="fw-bold small">Pengajuan Terpadu</div>
            <small class="text-white-50">Proposal Google Drive</small>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="d-flex align-items-center gap-3">
          <div class="kpi-icon-box bg-warning bg-opacity-25 text-warning"><i class="bi bi-window-sidebar"></i></div>
          <div>
            <div class="fw-bold small">Review 1-Tab</div>
            <small class="text-white-50">Embed Preview Otomatis</small>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="d-flex align-items-center gap-3">
          <div class="kpi-icon-box bg-warning bg-opacity-25 text-warning"><i class="bi bi-vector-pen"></i></div>
          <div>
            <div class="fw-bold small">TTD Digital Pembimbing</div>
            <small class="text-white-50">Surat Revisi PDF Sah</small>
          </div>
        </div>
      </div>
      <div class="col-6 col-lg-3">
        <div class="d-flex align-items-center gap-3">
          <div class="kpi-icon-box bg-warning bg-opacity-25 text-warning"><i class="bi bi-trophy"></i></div>
          <div>
            <div class="fw-bold small">Portal Lomba Kampus</div>
            <small class="text-white-50">Informasi Terkurasi DKKA</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- 5. Katalog Papan Informasi Lomba -->
<section class="py-5 mt-3" id="katalog-lomba">
  <div class="container">
    <div class="row align-items-end mb-4 g-3">
      <div class="col-lg-6">
        <span class="badge-pastel badge-pastel-blue mb-2">Kompetisi Aktif</span>
        <h2 class="font-serif-headline fw-bold mb-1">Papan Informasi Lomba &amp; PKM</h2>
        <p class="text-muted mb-0">Temukan informasi kompetisi nasional maupun internal Universitas Budi Luhur.</p>
      </div>
      <div class="col-lg-6">
        <div class="sipkm-input-wrap">
          <i class="bi bi-search input-icon-left"></i>
          <input type="text" id="landingSearchInput" class="form-control rounded-pill bg-white" placeholder="Cari judul lomba atau kategori..." value="<?= esc($keyword ?? '') ?>">
        </div>
      </div>
    </div>

    <!-- Pill Filter Kategori -->
    <div class="d-flex flex-wrap gap-2 mb-4">
      <button type="button" class="pill-filter-btn active" data-kategori="">Semua</button>
      <?php foreach (($daftar_kategori ?? []) as $kat): ?>
        <button type="button" class="pill-filter-btn" data-kategori="<?= esc($kat) ?>"><?= esc($kat) ?></button>
      <?php endforeach; ?>
    </div>

    <!-- Skeleton Shimmer Cards (saat filter / loading) -->
    <div class="row g-4 d-none" id="lombaSkeletonGrid">
      <?php for ($s = 0; $s < 3; $s++): ?>
        <div class="col-md-6 col-lg-4">
          <div class="clean-card overflow-hidden">
            <div class="skeleton-shimmer skeleton-poster"></div>
            <div class="p-4">
              <div class="skeleton-shimmer skeleton-line skeleton-line-sm mb-3"></div>
              <div class="skeleton-shimmer skeleton-line mb-2"></div>
              <div class="skeleton-shimmer skeleton-line" style="width: 80%;"></div>
            </div>
          </div>
        </div>
      <?php endfor; ?>
    </div>

    <!-- Grid 3 Kolom -->
    <div class="row g-4" id="lombaGrid">
      <?php if (! empty($daftar_lomba)): ?>
        <?php foreach ($daftar_lomba as $lomba): ?>
          <?php
            $posterUrl = ! empty($lomba['poster_banner'])
                ? base_url('assets/uploads/poster/' . $lomba['poster_banner'])
                : '';
          ?>
          <div class="col-md-6 col-lg-4 lomba-grid-item" data-kategori="<?= esc($lomba['kategori_lomba']) ?>" data-title="<?= esc($lomba['judul_lomba'] . ' ' . $lomba['deskripsi_lomba']) ?>">
            <div class="clean-card lomba-card">
              <div class="lomba-poster-wrap">
                <?php if ($posterUrl !== ''): ?>
                  <img src="<?= esc($posterUrl) ?>" alt="<?= esc($lomba['judul_lomba']) ?>" loading="lazy">
                <?php else: ?>
                  <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-white p-3 text-center">
                    <i class="bi bi-trophy-fill text-warning fs-1 mb-2"></i>
                    <small class="fw-semibold opacity-75"><?= esc($lomba['kategori_lomba']) ?></small>
                  </div>
                <?php endif; ?>
              </div>

              <div class="p-4 d-flex flex-column flex-grow-1">
                <div class="mb-2">
                  <span class="badge-pastel badge-pastel-blue"><?= esc($lomba['kategori_lomba']) ?></span>
                </div>
                <h6 class="fw-bold text-dark line-clamp-2 mb-2"><?= esc($lomba['judul_lomba']) ?></h6>
                <p class="small text-muted mb-3">
                  <i class="bi bi-calendar-event me-1 text-primary"></i>
                  Tenggat: <strong><?= esc($lomba['timeline_selesai']) ?></strong>
                </p>

                <button
                  type="button"
                  class="btn btn-outline-navy btn-sm mt-auto w-100 rounded-pill btn-detail-lomba"
                  data-bs-toggle="modal"
                  data-bs-target="#modalDetailLomba"
                  data-judul="<?= esc($lomba['judul_lomba']) ?>"
                  data-kategori="<?= esc($lomba['kategori_lomba']) ?>"
                  data-mulai="<?= esc($lomba['timeline_mulai']) ?>"
                  data-selesai="<?= esc($lomba['timeline_selesai']) ?>"
                  data-deskripsi="<?= esc($lomba['deskripsi_lomba']) ?>"
                >
                  <i class="bi bi-eye me-1"></i> Lihat Detail
                </button>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div id="lombaEmptyState" class="text-center py-5 <?= ! empty($daftar_lomba) ? 'd-none' : '' ?>">
      <i class="bi bi-inbox fs-1 text-muted"></i>
      <p class="text-muted mt-2 mb-0">Tidak ada informasi lomba yang sesuai dengan pencarian.</p>
    </div>
  </div>
</section>

<!-- Alur Singkat PKM -->
<section class="py-5 bg-white border-top" id="alur-pkm">
  <div class="container">
    <div class="text-center mb-4">
      <span class="badge-pastel badge-pastel-yellow mb-2">Alur Revisi 1×</span>
      <h2 class="font-serif-headline fw-bold">Tahapan Pengelolaan PKM</h2>
    </div>
    <div class="row g-3">
      <div class="col-md-6 col-lg-3">
        <div class="clean-card p-4 h-100">
          <div class="badge-pastel badge-pastel-blue mb-3">01 • Kelompok</div>
          <h6 class="fw-bold">Bentuk Tim &amp; Proposal</h6>
          <p class="small text-muted mb-0">Pilih anggota tim bebas &amp; Dosen Pembimbing, lalu unggah link Google Drive awal.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="clean-card p-4 h-100">
          <div class="badge-pastel badge-pastel-yellow mb-3">02 • Peninjau</div>
          <h6 class="fw-bold">Evaluasi 1-Tab</h6>
          <p class="small text-muted mb-0">Admin plotting ke Dosen Peninjau yang mengisi Card Administrasi &amp; Substansi.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="clean-card p-4 h-100">
          <div class="badge-pastel badge-pastel-green mb-3">03 • Pembimbing</div>
          <h6 class="fw-bold">TTD Digital Surat Revisi</h6>
          <p class="small text-muted mb-0">Tim memperbaiki proposal dan Dosen Pembimbing mengesahkan surat revisi dengan TTD digital.</p>
        </div>
      </div>
      <div class="col-md-6 col-lg-3">
        <div class="clean-card p-4 h-100">
          <div class="badge-pastel badge-pastel-blue mb-3">04 • Final DKKA</div>
          <h6 class="fw-bold">Revisi Final &amp; Kelayakan</h6>
          <p class="small text-muted mb-0">Ketua unggah Folder Drive Revisi Final untuk ditetapkan Layak / Tidak Layak oleh Admin.</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer Ringkas -->
<footer class="landing-footer py-4">
  <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div class="d-flex align-items-center gap-2">
      <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="rounded-circle bg-white p-1" style="width: 30px; height: 30px;">
      <small><strong>SIPKM-DKKA</strong> &mdash; Direktorat Kemahasiswaan &amp; Karir Alumni Universitas Budi Luhur</small>
    </div>
    <small class="text-white-50">&copy; <?= date('Y') ?> Universitas Budi Luhur</small>
  </div>
</footer>

<!-- Modal Detail Lomba -->
<div class="modal fade" id="modalDetailLomba" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <div>
          <span class="badge-pastel badge-pastel-blue mb-1" id="modalLombaKategori">Kategori</span>
          <h5 class="modal-title fw-bold" id="modalLombaJudul">Judul Lomba</h5>
        </div>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="d-flex flex-wrap gap-3 mb-3 p-3 bg-light rounded-3 border">
          <div class="small"><i class="bi bi-calendar-check me-1 text-primary"></i> Mulai: <strong id="modalLombaMulai"></strong></div>
          <div class="small"><i class="bi bi-calendar-x me-1 text-danger"></i> Tenggat: <strong id="modalLombaSelesai"></strong></div>
        </div>
        <div class="text-dark" id="modalLombaDeskripsi" style="white-space: pre-line;"></div>
      </div>
      <div class="modal-footer border-top">
        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
        <a href="<?= base_url('login') ?>" class="btn btn-gold rounded-pill px-4">Masuk untuk Ajukan Tim</a>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/sipkm-ui.js?v=3.0') ?>"></script>
<script>
document.querySelectorAll('.btn-detail-lomba').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.getElementById('modalLombaJudul').textContent     = btn.dataset.judul || '';
    document.getElementById('modalLombaKategori').textContent  = btn.dataset.kategori || '';
    document.getElementById('modalLombaMulai').textContent     = btn.dataset.mulai || '';
    document.getElementById('modalLombaSelesai').textContent   = btn.dataset.selesai || '';
    document.getElementById('modalLombaDeskripsi').textContent = btn.dataset.deskripsi || '';
  });
});
</script>
</body>
</html>
