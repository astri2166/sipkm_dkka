<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <h4 class="fw-bold text-dark mb-1">Halo, <?= esc($userName ?? 'Dosen Peninjau') ?>!</h4>
    <p class="text-muted small mb-0">Terdapat <strong><?= esc($count_belum ?? 0) ?></strong> proposal menunggu tinjauan Anda.</p>
  </div>
  <a href="<?= base_url('dosen/peninjauan') ?>" class="btn btn-navy btn-sm px-4">
    <i class="bi bi-clipboard2-check me-1"></i> Mulai Meninjau
  </a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-primary bg-opacity-10 text-primary"><i class="bi bi-folder2"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_total ?? 0) ?></div>
        <small class="text-muted">Total Penugasan</small>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-warning bg-opacity-15 text-warning"><i class="bi bi-hourglass-split"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_belum ?? 0) ?></div>
        <small class="text-muted">Belum Ditinjau</small>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_selesai ?? 0) ?></div>
        <small class="text-muted">Revisi Terkirim</small>
      </div>
    </div>
  </div>
</div>

<div class="clean-card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">Daftar Penugasan Proposal</h6>
    <a href="<?= base_url('dosen/peninjauan') ?>" class="small text-decoration-none fw-semibold">Lihat Semua &rarr;</a>
  </div>
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>Kelompok &amp; Judul</th>
          <th>Skema</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (! empty($daftar_tugas)): ?>
          <?php foreach (array_slice($daftar_tugas, 0, 5) as $t): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark"><?= esc($t['judul_proposal']) ?></div>
                <small class="text-muted"><?= esc($t['nama_kelompok']) ?></small>
              </td>
              <td><span class="badge-pastel badge-pastel-blue"><?= esc($t['jenis_pkm']) ?></span></td>
              <td>
                <span class="badge-pastel <?= $t['status_penugasan'] === 'Selesai' ? 'badge-pastel-green' : 'badge-pastel-yellow' ?>">
                  <?= esc($t['status_penugasan']) ?>
                </span>
              </td>
              <td class="text-end">
                <a href="<?= base_url('dosen/peninjauan/detail/' . $t['id_peninjauan']) ?>" class="btn btn-sm btn-navy rounded-pill px-3">
                  <?= $t['status_penugasan'] === 'Selesai' ? 'Lihat' : 'Evaluasi 1-Tab' ?>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="4" class="text-center py-4 text-muted small">Belum ada proposal yang di-plotting kepada Anda.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
