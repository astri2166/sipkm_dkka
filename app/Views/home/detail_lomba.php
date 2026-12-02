<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Detail Lomba | SIPKM-DKKA') ?></title>
  <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo-budiluhur.png') ?>">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <link href="<?= base_url('assets/css/sipkm-clean.css?v=3.0') ?>" rel="stylesheet">
</head>
<body class="py-5">
  <div class="container" style="max-width: 820px;">
    <a href="<?= base_url('/') ?>" class="btn btn-sm btn-outline-navy rounded-pill px-3 mb-3">
      <i class="bi bi-arrow-left me-1"></i> Kembali ke Papan Lomba
    </a>

    <div class="clean-card p-4 p-md-5">
      <span class="badge-pastel badge-pastel-blue mb-2"><?= esc($lomba['kategori_lomba']) ?></span>
      <h2 class="font-serif-headline fw-bold mb-3"><?= esc($lomba['judul_lomba']) ?></h2>

      <div class="d-flex flex-wrap gap-3 p-3 bg-light rounded-3 border mb-4 small">
        <span><i class="bi bi-calendar-check me-1 text-primary"></i> Mulai: <strong><?= esc($lomba['timeline_mulai']) ?></strong></span>
        <span><i class="bi bi-calendar-x me-1 text-danger"></i> Tenggat: <strong><?= esc($lomba['timeline_selesai']) ?></strong></span>
        <span><i class="bi bi-person me-1 text-muted"></i> Pengunggah: <strong><?= esc($lomba['nama_admin'] ?? 'Admin DKKA') ?></strong></span>
      </div>

      <?php if (! empty($lomba['poster_banner'])): ?>
        <img src="<?= base_url('assets/uploads/poster/' . $lomba['poster_banner']) ?>" alt="<?= esc($lomba['judul_lomba']) ?>" class="img-fluid rounded-3 mb-4 border">
      <?php endif; ?>

      <div class="text-dark" style="white-space: pre-line;"><?= esc($lomba['deskripsi_lomba']) ?></div>

      <div class="mt-4 pt-3 border-top">
        <a href="<?= base_url('login') ?>" class="btn btn-gold rounded-pill px-4">Masuk untuk Ajukan Tim</a>
      </div>
    </div>
  </div>
</body>
</html>
