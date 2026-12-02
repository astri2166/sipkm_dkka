<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<!-- Navy Greeting Banner -->
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-semibold mb-2">Admin DKKA</span>
    <h4 class="fw-bold mb-1">Selamat bertugas, <?= esc($userName ?? 'Admin DKKA') ?>!</h4>
    <p class="small mb-0">
      <strong><?= esc($stats['need_plotting'] ?? 0) ?></strong> proposal menunggu plotting &bull;
      <strong><?= esc($stats['revisi_final_masuk'] ?? 0) ?></strong> revisi final siap ditetapkan kelayakannya.
    </p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= base_url('admin/proposal?tab=awal') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
      <i class="bi bi-diagram-3 me-1"></i> Kelola Proposal
    </a>
    <a href="<?= base_url('admin/lomba') ?>" class="btn btn-gold btn-sm rounded-pill px-3">
      <i class="bi bi-plus-circle me-1"></i> Posting Lomba
    </a>
  </div>
</div>

<!-- 4 KPI Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-file-earmark-text"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($stats['total_proposal'] ?? 0) ?></div>
        <small class="text-muted">Total Proposal</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-clock-history"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($stats['need_plotting'] ?? 0) ?></div>
        <small class="text-muted">Perlu Plotting</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-teal"><i class="bi bi-people"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($stats['total_kelompok'] ?? 0) ?></div>
        <small class="text-muted">Kelompok PKM</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-green"><i class="bi bi-patch-check"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($stats['proposal_layak'] ?? 0) ?></div>
        <small class="text-muted">Proposal Layak</small>
      </div>
    </div>
  </div>
</div>

<!-- Row Grafik: Donut Status Proposal + Horizontal Bar Sebaran 10 Bidang -->
<div class="row g-4 mb-4">
  <div class="col-lg-5">
    <div class="clean-card p-4 h-100">
      <h6 class="fw-bold mb-3">Grafik Status Proposal PKM</h6>
      <div class="row align-items-center g-3">
        <div class="col-sm-6">
          <div class="chart-donut-wrap">
            <canvas id="adminProposalDonut"></canvas>
            <div class="chart-donut-center">
              <div class="fs-3 fw-bold lh-1 text-dark"><?= esc($stats['total_proposal'] ?? 0) ?></div>
              <small class="text-muted">Proposal</small>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <?php
            $adminLegend = [
                ['label' => 'Diunggah',     'val' => $stats['need_plotting'] ?? 0,       'color' => '#F4B41A'],
                ['label' => 'Ditinjau',     'val' => $stats['sedang_ditinjau'] ?? 0,     'color' => '#3B82F6'],
                ['label' => 'Perlu Revisi', 'val' => $stats['perlu_revisi'] ?? 0,        'color' => '#F59E0B'],
                ['label' => 'Revisi Final', 'val' => $stats['revisi_final_masuk'] ?? 0,  'color' => '#0D9488'],
                ['label' => 'Layak',        'val' => $stats['proposal_layak'] ?? 0,      'color' => '#16A34A'],
                ['label' => 'Tidak Layak',  'val' => $stats['proposal_tidak_layak'] ?? 0,'color' => '#DC2626'],
            ];
          ?>
          <div class="d-flex flex-column gap-2 small">
            <?php foreach ($adminLegend as $item): ?>
              <div class="d-flex justify-content-between align-items-center">
                <span class="d-inline-flex align-items-center gap-2 text-muted">
                  <span class="rounded-circle d-inline-block" style="width:9px;height:9px;background:<?= esc($item['color']) ?>;"></span>
                  <?= esc($item['label']) ?>
                </span>
                <strong class="text-dark"><?= esc($item['val']) ?></strong>
              </div>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-7">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Grafik Sebaran Usulan per Skema PKM</h6>
        <span class="badge-pastel badge-pastel-blue">10 Skema Belmawa</span>
      </div>
      <div class="chart-wrap">
        <canvas id="adminSkemaBar"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Antrean Proposal & Kapasitas Pembimbing -->
<div class="row g-4">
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
                      'Layak'        => 'badge-pastel-green',
                      'Tidak Layak'  => 'badge-pastel-red',
                      'Perlu Revisi' => 'badge-pastel-yellow',
                      default        => 'badge-pastel-blue',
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

  <div class="col-lg-5">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Kapasitas Dosen Pembimbing</h6>
        <a href="<?= base_url('admin/pembimbing') ?>" class="small text-decoration-none fw-semibold">Kelola &rarr;</a>
      </div>
      <div class="d-flex flex-column gap-3">
        <?php foreach (array_slice($daftar_pembimbing_kuota ?? [], 0, 5) as $pb): ?>
          <?php $pct = $pb['kuota_maks'] > 0 ? round(($pb['jumlah_bimbingan'] / $pb['kuota_maks']) * 100) : 0; ?>
          <div class="p-3 bg-light rounded-3 border">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <div class="fw-semibold text-dark small"><?= esc($pb['nama_lengkap']) ?></div>
              <span class="badge-pastel <?= $pb['sisa_kuota'] > 0 ? 'badge-pastel-green' : 'badge-pastel-red' ?>">
                <?= esc($pb['jumlah_bimbingan']) ?> / <?= esc($pb['kuota_maks']) ?>
              </span>
            </div>
            <div class="progress mt-2" style="height: 6px; background: #E2E8F0;">
              <div class="progress-bar rounded-pill" style="width: <?= $pct ?>%; background: #0D2448;"></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
  const statusVals = [
    <?= (int) ($stats['need_plotting'] ?? 0) ?>,
    <?= (int) ($stats['sedang_ditinjau'] ?? 0) ?>,
    <?= (int) ($stats['perlu_revisi'] ?? 0) ?>,
    <?= (int) ($stats['revisi_final_masuk'] ?? 0) ?>,
    <?= (int) ($stats['proposal_layak'] ?? 0) ?>,
    <?= (int) ($stats['proposal_tidak_layak'] ?? 0) ?>
  ];
  const total = statusVals.reduce((a, b) => a + b, 0);

  const donutCtx = document.getElementById('adminProposalDonut');
  if (donutCtx && typeof Chart !== 'undefined') {
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Diunggah', 'Ditinjau', 'Perlu Revisi', 'Revisi Final', 'Layak', 'Tidak Layak'],
        datasets: [{
          data: total > 0 ? statusVals : [1],
          backgroundColor: total > 0
            ? ['#F4B41A', '#3B82F6', '#F59E0B', '#0D9488', '#16A34A', '#DC2626']
            : ['#E2E8F0'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: {
          legend: { display: false },
          tooltip: { enabled: total > 0 }
        }
      }
    });
  }

  const skemaCtx = document.getElementById('adminSkemaBar');
  if (skemaCtx && typeof Chart !== 'undefined') {
    const skemaList = <?= json_encode($sebaran_10_bidang ?? []) ?>;
    new Chart(skemaCtx, {
      type: 'bar',
      data: {
        labels: skemaList.map((s) => s.kode),
        datasets: [{
          label: 'Jumlah Usulan',
          data: skemaList.map((s) => s.total),
          backgroundColor: '#13315C',
          borderRadius: 6
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { precision: 0, color: '#64748B' },
            grid: { color: '#F1F5F9' }
          },
          x: {
            ticks: { color: '#334155', font: { size: 11, weight: '600' } },
            grid: { display: false }
          }
        }
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>
