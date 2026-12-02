<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-semibold mb-2">Dosen Peninjau PKM</span>
    <h4 class="fw-bold mb-1">Halo, <?= esc($userName ?? 'Dosen Peninjau') ?>!</h4>
    <p class="small mb-0">Terdapat <strong><?= esc($count_belum ?? 0) ?></strong> proposal menunggu evaluasi Anda.</p>
  </div>
  <a href="<?= base_url('dosen/peninjauan') ?>" class="btn btn-gold btn-sm rounded-pill px-4">
    <i class="bi bi-clipboard2-check me-1"></i> Mulai Meninjau
  </a>
</div>

<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-folder2"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_total ?? 0) ?></div>
        <small class="text-muted">Total Penugasan</small>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-hourglass-split"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_belum ?? 0) ?></div>
        <small class="text-muted">Belum Ditinjau</small>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-green"><i class="bi bi-check2-circle"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_selesai ?? 0) ?></div>
        <small class="text-muted">Revisi Terkirim</small>
      </div>
    </div>
  </div>
</div>

<!-- Row Grafik Progres Peninjauan -->
<div class="row g-4 mb-4">
  <div class="col-lg-5">
    <div class="clean-card p-4 h-100">
      <h6 class="fw-bold mb-3">Grafik Progres Peninjauan</h6>
      <div class="row align-items-center g-3">
        <div class="col-sm-6">
          <div class="chart-donut-wrap">
            <canvas id="dosenProgressDonut"></canvas>
            <div class="chart-donut-center">
              <div class="fs-3 fw-bold lh-1 text-dark"><?= esc($count_total ?? 0) ?></div>
              <small class="text-muted">Tugas</small>
            </div>
          </div>
        </div>
        <div class="col-sm-6 small">
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted"><span class="rounded-circle d-inline-block me-1" style="width:9px;height:9px;background:#F4B41A;"></span>Belum Ditinjau</span>
            <strong><?= esc($count_belum ?? 0) ?></strong>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-muted"><span class="rounded-circle d-inline-block me-1" style="width:9px;height:9px;background:#16A34A;"></span>Selesai</span>
            <strong><?= esc($count_selesai ?? 0) ?></strong>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="clean-card p-4 h-100">
      <h6 class="fw-bold mb-3">Sebaran Skema Tugas Peninjauan</h6>
      <div class="chart-wrap">
        <canvas id="dosenSkemaBar"></canvas>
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

<?= $this->section('scripts') ?>
<script>
(() => {
  const belum   = <?= (int) ($count_belum ?? 0) ?>;
  const selesai = <?= (int) ($count_selesai ?? 0) ?>;
  const total   = belum + selesai;

  const donutCtx = document.getElementById('dosenProgressDonut');
  if (donutCtx && typeof Chart !== 'undefined') {
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Belum Ditinjau', 'Selesai'],
        datasets: [{
          data: total > 0 ? [belum, selesai] : [1],
          backgroundColor: total > 0 ? ['#F4B41A', '#16A34A'] : ['#E2E8F0'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: { legend: { display: false }, tooltip: { enabled: total > 0 } }
      }
    });
  }

  const barCtx = document.getElementById('dosenSkemaBar');
  if (barCtx && typeof Chart !== 'undefined') {
    const tugas = <?= json_encode($daftar_tugas ?? []) ?>;
    const skemaCounts = {};
    tugas.forEach((t) => {
      const k = t.jenis_pkm || 'Lainnya';
      skemaCounts[k] = (skemaCounts[k] || 0) + 1;
    });
    const labels = Object.keys(skemaCounts).length ? Object.keys(skemaCounts) : ['Belum Ada Tugas'];
    const values = Object.keys(skemaCounts).length ? Object.values(skemaCounts) : [0];

    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels,
        datasets: [{ label: 'Proposal', data: values, backgroundColor: '#0D2448', borderRadius: 8, barThickness: 32 }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: { beginAtZero: true, ticks: { precision: 0 }, grid: { color: '#F1F5F9' } },
          x: { grid: { display: false } }
        }
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>
