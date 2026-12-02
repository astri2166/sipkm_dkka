<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<!-- Greeting Banner -->
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <h4 class="fw-bold text-dark mb-1">Halo, <?= esc($userName ?? 'Admin DKKA') ?>!</h4>
    <p class="text-muted small mb-0">
      Terdapat <strong><?= esc($stats['need_plotting'] ?? 0) ?></strong> proposal menunggu plotting &amp;
      <strong><?= esc($stats['revisi_final_masuk'] ?? 0) ?></strong> revisi final menunggu penetapan kelayakan.
    </p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('admin/proposal?tab=awal') ?>" class="btn btn-navy btn-sm px-3">
      <i class="bi bi-diagram-3 me-1"></i> Kelola Proposal
    </a>
    <a href="<?= base_url('admin/lomba') ?>" class="btn btn-gold btn-sm px-3">
      <i class="bi bi-plus-circle me-1"></i> Posting Lomba
    </a>
  </div>
</div>

<!-- Baris KPI Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-primary bg-opacity-10 text-primary"><i class="bi bi-file-earmark-text"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($stats['total_proposal'] ?? 0) ?></div>
        <small class="text-muted">Total Proposal</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-warning bg-opacity-15 text-warning"><i class="bi bi-clock-history"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($stats['need_plotting'] ?? 0) ?></div>
        <small class="text-muted">Perlu Plotting</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-info bg-opacity-10 text-info"><i class="bi bi-people"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($stats['total_kelompok'] ?? 0) ?></div>
        <small class="text-muted">Kelompok PKM</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-patch-check"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($stats['proposal_layak'] ?? 0) ?></div>
        <small class="text-muted">Proposal Layak</small>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Antrean Proposal -->
  <div class="col-lg-7">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Proposal Terbaru</h6>
        <a href="<?= base_url('admin/proposal') ?>" class="small text-decoration-none fw-semibold">Buka 3 Tab Proposal &rarr;</a>
      </div>
      <?php if (! empty($daftar_proposal_plotting)): ?>
        <div class="table-responsive">
          <table class="table clean-table mb-0">
            <thead>
              <tr>
                <th>Kelompok &amp; Judul</th>
                <th>Skema</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (array_slice($daftar_proposal_plotting, 0, 6) as $p): ?>
                <?php
                  $badgeCls = match ($p['status_proposal']) {
                      'Layak'                 => 'badge-pastel-green',
                      'Tidak Layak'           => 'badge-pastel-red',
                      'Perlu Revisi'          => 'badge-pastel-yellow',
                      default                 => 'badge-pastel-blue',
                  };
                ?>
                <tr>
                  <td>
                    <div class="fw-semibold text-dark text-truncate" style="max-width: 280px;"><?= esc($p['judul_proposal']) ?></div>
                    <small class="text-muted"><?= esc($p['nama_kelompok']) ?></small>
                  </td>
                  <td><span class="badge-pastel badge-pastel-slate"><?= esc($p['jenis_pkm']) ?></span></td>
                  <td><span class="badge-pastel <?= $badgeCls ?>"><?= esc($p['status_proposal']) ?></span></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <div class="text-center py-4 text-muted small">Belum ada usulan proposal masuk.</div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Sebaran 10 Bidang PKM -->
  <div class="col-lg-5">
    <div class="clean-card p-4 h-100">
      <h6 class="fw-bold mb-3">Sebaran Skema PKM</h6>
      <div class="d-flex flex-column gap-2">
        <?php foreach (($sebaran_10_bidang ?? []) as $bid): ?>
          <div>
            <div class="d-flex justify-content-between small mb-1">
              <span class="fw-semibold text-dark"><?= esc($bid['kode']) ?> <span class="text-muted fw-normal">• <?= esc($bid['nama']) ?></span></span>
              <span class="fw-bold"><?= esc($bid['total']) ?></span>
            </div>
            <div class="progress" style="height: 6px; background: #F1F5F9;">
              <div class="progress-bar rounded-pill" style="width: <?= esc($bid['persentase']) ?>%; background-color: <?= esc($bid['color']) ?>;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
