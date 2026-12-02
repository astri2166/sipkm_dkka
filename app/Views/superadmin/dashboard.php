<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<!-- Navy Greeting Banner -->
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-semibold mb-2">Panel Eksekutif Super Admin</span>
    <h4 class="fw-bold mb-1">Selamat bertugas, <?= esc($userName ?? 'Super Admin') ?>!</h4>
    <p class="small mb-0">Pantau statistik ekosistem PKM, status proposal, dan kapasitas pembimbing Universitas Budi Luhur.</p>
  </div>
  <div class="d-flex flex-wrap gap-2">
    <a href="<?= base_url('superadmin/kelola-admin') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
      <i class="bi bi-shield-check me-1"></i> Kelola Admin
    </a>
    <a href="<?= base_url('superadmin/kelola-pembimbing') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
      <i class="bi bi-person-workspace me-1"></i> Pembimbing
    </a>
    <a href="<?= base_url('superadmin/proposal') ?>" class="btn btn-gold btn-sm rounded-pill px-3">
      <i class="bi bi-file-earmark-text me-1"></i> Proposal PKM
    </a>
  </div>
</div>

<!-- 6 KPI Stat Cards (Pastel Icon Boxes) -->
<div class="row g-3 mb-4">
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= base_url('superadmin/kelola-admin') ?>" class="text-decoration-none text-dark">
      <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-shield-lock"></i></div>
        <div>
          <div class="fs-4 fw-bold lh-1"><?= esc($count_total_admin ?? 0) ?></div>
          <small class="text-muted">Admin</small>
        </div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= base_url('superadmin/dosen') ?>" class="text-decoration-none text-dark">
      <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-teal"><i class="bi bi-person-badge"></i></div>
        <div>
          <div class="fs-4 fw-bold lh-1"><?= esc($count_dosen ?? 0) ?></div>
          <small class="text-muted">Peninjau</small>
        </div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= base_url('superadmin/kelola-pembimbing') ?>" class="text-decoration-none text-dark">
      <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-person-workspace"></i></div>
        <div>
          <div class="fs-4 fw-bold lh-1"><?= esc($count_pembimbing ?? 0) ?></div>
          <small class="text-muted">Pembimbing</small>
        </div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= base_url('superadmin/kelompok') ?>" class="text-decoration-none text-dark">
      <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-green"><i class="bi bi-people"></i></div>
        <div>
          <div class="fs-4 fw-bold lh-1"><?= esc($count_kelompok ?? 0) ?></div>
          <small class="text-muted">Kelompok</small>
        </div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= base_url('superadmin/proposal') ?>" class="text-decoration-none text-dark">
      <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-navy"><i class="bi bi-file-earmark-text"></i></div>
        <div>
          <div class="fs-4 fw-bold lh-1"><?= esc($count_proposal ?? 0) ?></div>
          <small class="text-muted">Proposal</small>
        </div>
      </div>
    </a>
  </div>
  <div class="col-6 col-md-4 col-xl-2">
    <a href="<?= base_url('superadmin/lomba') ?>" class="text-decoration-none text-dark">
      <div class="kpi-card">
        <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-trophy"></i></div>
        <div>
          <div class="fs-4 fw-bold lh-1"><?= esc($count_lomba ?? 0) ?></div>
          <small class="text-muted">Lomba</small>
        </div>
      </div>
    </a>
  </div>
</div>

<!-- Row Grafik Interaktif (Donut Status Proposal + Bar Ekosistem Sistem) -->
<div class="row g-4 mb-4">
  <div class="col-lg-5">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Grafik Status Proposal PKM</h6>
        <a href="<?= base_url('superadmin/proposal') ?>" class="small text-decoration-none fw-semibold">Kelola &rarr;</a>
      </div>
      <div class="row align-items-center g-3">
        <div class="col-sm-6">
          <div class="chart-donut-wrap">
            <canvas id="saProposalDonut"></canvas>
            <div class="chart-donut-center">
              <div class="fs-3 fw-bold lh-1 text-dark"><?= esc($count_proposal ?? 0) ?></div>
              <small class="text-muted">Proposal</small>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <?php
            $stMap = $status_counts ?? [];
            $legendItems = [
                ['label' => 'Diunggah',      'val' => $stMap['Diunggah'] ?? 0,              'color' => '#F4B41A'],
                ['label' => 'Ditinjau',      'val' => $stMap['Sedang Ditinjau'] ?? 0,       'color' => '#3B82F6'],
                ['label' => 'Perlu Revisi',  'val' => $stMap['Perlu Revisi'] ?? 0,          'color' => '#F59E0B'],
                ['label' => 'Revisi Final',  'val' => $stMap['Revisi Final Diunggah'] ?? 0, 'color' => '#0D9488'],
                ['label' => 'Layak',         'val' => $stMap['Layak'] ?? 0,                 'color' => '#16A34A'],
                ['label' => 'Tidak Layak',   'val' => $stMap['Tidak Layak'] ?? 0,           'color' => '#DC2626'],
            ];
          ?>
          <div class="d-flex flex-column gap-2 small">
            <?php foreach ($legendItems as $li): ?>
              <div class="d-flex justify-content-between align-items-center">
                <span class="d-inline-flex align-items-center gap-2 text-muted">
                  <span class="rounded-circle d-inline-block" style="width:9px;height:9px;background:<?= esc($li['color']) ?>;"></span>
                  <?= esc($li['label']) ?>
                </span>
                <strong class="text-dark"><?= esc($li['val']) ?></strong>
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
        <h6 class="fw-bold mb-0">Grafik Ringkasan Ekosistem SIPKM-DKKA</h6>
        <span class="badge-pastel badge-pastel-blue">Real-Time Database</span>
      </div>
      <div class="chart-wrap">
        <canvas id="saEkosistemBar"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Row Tabel Ringkasan Bawah -->
<div class="row g-4">
  <div class="col-lg-6">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Akun Administrator</h6>
        <a href="<?= base_url('superadmin/kelola-admin') ?>" class="small text-decoration-none fw-semibold">Lihat Semua &rarr;</a>
      </div>
      <div class="table-responsive">
        <table class="table clean-table mb-0">
          <thead>
            <tr>
              <th>Nama</th>
              <th>Jabatan</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_slice($daftar_admin ?? [], 0, 5) as $adm): ?>
              <tr>
                <td>
                  <div class="fw-semibold text-dark"><?= esc($adm['nama_lengkap']) ?></div>
                  <small class="text-muted"><?= esc($adm['username']) ?></small>
                </td>
                <td><span class="badge-pastel badge-pastel-blue"><?= esc($adm['jabatan'] ?? $adm['role']) ?></span></td>
                <td>
                  <span class="badge-pastel <?= $adm['status_akun'] === 'Aktif' ? 'badge-pastel-green' : 'badge-pastel-red' ?>">
                    <?= esc($adm['status_akun']) ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Kapasitas Kuota Dosen Pembimbing</h6>
        <a href="<?= base_url('superadmin/kelola-pembimbing') ?>" class="small text-decoration-none fw-semibold">Kelola &rarr;</a>
      </div>
      <div class="d-flex flex-column gap-3">
        <?php foreach (array_slice($daftar_pembimbing ?? [], 0, 5) as $pb): ?>
          <?php $pct = $pb['kuota_maks'] > 0 ? round(($pb['jumlah_bimbingan'] / $pb['kuota_maks']) * 100) : 0; ?>
          <div class="p-3 bg-light rounded-3 border">
            <div class="d-flex justify-content-between align-items-center mb-1">
              <div>
                <div class="fw-semibold text-dark small"><?= esc($pb['nama_lengkap']) ?></div>
                <small class="text-muted">NIP: <?= esc($pb['nip']) ?></small>
              </div>
              <span class="badge-pastel <?= $pb['sisa_kuota'] > 0 ? 'badge-pastel-green' : 'badge-pastel-red' ?>">
                <?= esc($pb['jumlah_bimbingan']) ?> / <?= esc($pb['kuota_maks']) ?> &bull; <?= $pb['sisa_kuota'] > 0 ? 'Sisa ' . $pb['sisa_kuota'] : 'Penuh' ?>
              </span>
            </div>
            <div class="progress mt-2" style="height: 6px; background: #E2E8F0;">
              <div class="progress-bar rounded-pill" style="width: <?= $pct ?>%; background: <?= $pb['sisa_kuota'] > 0 ? '#0D2448' : '#DC2626' ?>;"></div>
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
  const statusData = <?= json_encode(array_values([
      $status_counts['Diunggah'] ?? 0,
      $status_counts['Sedang Ditinjau'] ?? 0,
      $status_counts['Perlu Revisi'] ?? 0,
      $status_counts['Revisi Final Diunggah'] ?? 0,
      $status_counts['Layak'] ?? 0,
      $status_counts['Tidak Layak'] ?? 0,
  ])) ?>;
  const totalProposal = statusData.reduce((a, b) => a + b, 0);

  const donutCtx = document.getElementById('saProposalDonut');
  if (donutCtx && typeof Chart !== 'undefined') {
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Diunggah', 'Ditinjau', 'Perlu Revisi', 'Revisi Final', 'Layak', 'Tidak Layak'],
        datasets: [{
          data: totalProposal > 0 ? statusData : [1],
          backgroundColor: totalProposal > 0
            ? ['#F4B41A', '#3B82F6', '#F59E0B', '#0D9488', '#16A34A', '#DC2626']
            : ['#E2E8F0'],
          borderWidth: 0,
          hoverOffset: totalProposal > 0 ? 5 : 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: {
          legend: { display: false },
          tooltip: { enabled: totalProposal > 0 }
        }
      }
    });
  }

  const barCtx = document.getElementById('saEkosistemBar');
  if (barCtx && typeof Chart !== 'undefined') {
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: ['Admin', 'Peninjau', 'Pembimbing', 'Kelompok', 'Mahasiswa', 'Info Lomba'],
        datasets: [{
          label: 'Jumlah Data',
          data: [
            <?= (int) ($count_total_admin ?? 0) ?>,
            <?= (int) ($count_dosen ?? 0) ?>,
            <?= (int) ($count_pembimbing ?? 0) ?>,
            <?= (int) ($count_kelompok ?? 0) ?>,
            <?= (int) ($count_mahasiswa ?? 0) ?>,
            <?= (int) ($count_lomba ?? 0) ?>
          ],
          backgroundColor: ['#0D2448', '#0D9488', '#F4B41A', '#16A34A', '#2563EB', '#13315C'],
          borderRadius: 8,
          barThickness: 32
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false }
        },
        scales: {
          y: {
            beginAtZero: true,
            ticks: { precision: 0, color: '#64748B' },
            grid: { color: '#F1F5F9' }
          },
          x: {
            ticks: { color: '#334155', font: { weight: '600' } },
            grid: { display: false }
          }
        }
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>
