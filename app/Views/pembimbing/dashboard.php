<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-semibold mb-2">Dosen Pembimbing PKM</span>
    <h4 class="fw-bold mb-1">Halo, <?= esc($userName ?? 'Dosen Pembimbing') ?>!</h4>
    <p class="small mb-0">
      Membimbing <strong><?= esc($jumlah_bimbingan ?? 0) ?> / <?= esc($kuota_maks ?? 2) ?></strong> kelompok PKM &bull;
      <strong><?= esc($menunggu_ttd ?? 0) ?></strong> pengajuan TTD surat revisi.
    </p>
  </div>
  <a href="<?= base_url('pembimbing/bimbingan') ?>" class="btn btn-gold btn-sm rounded-pill px-4">
    <i class="bi bi-vector-pen me-1"></i> Kelola Bimbingan &amp; TTD
  </a>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-people"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($jumlah_bimbingan ?? 0) ?></div>
        <small class="text-muted">Kelompok Bimbingan</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-teal"><i class="bi bi-pie-chart"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($sisa_kuota ?? 0) ?> / <?= esc($kuota_maks ?? 2) ?></div>
        <small class="text-muted">Sisa Kuota</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-pen"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($menunggu_ttd ?? 0) ?></div>
        <small class="text-muted">Menunggu TTD</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-green"><i class="bi bi-patch-check"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($sudah_ttd ?? 0) ?></div>
        <small class="text-muted">Sudah Ber-TTD</small>
      </div>
    </div>
  </div>
</div>

<!-- Row Grafik Kuota & Status Surat Revisi -->
<div class="row g-4 mb-4">
  <div class="col-lg-6">
    <div class="clean-card p-4 h-100">
      <h6 class="fw-bold mb-3">Grafik Kapasitas Kuota Bimbingan</h6>
      <div class="row align-items-center g-3">
        <div class="col-sm-6">
          <div class="chart-donut-wrap">
            <canvas id="pbKuotaDonut"></canvas>
            <div class="chart-donut-center">
              <div class="fs-4 fw-bold lh-1 text-dark"><?= esc($jumlah_bimbingan ?? 0) ?> / <?= esc($kuota_maks ?? 2) ?></div>
              <small class="text-muted">Terpakai</small>
            </div>
          </div>
        </div>
        <div class="col-sm-6 small">
          <div class="d-flex justify-content-between mb-2">
            <span class="text-muted"><span class="rounded-circle d-inline-block me-1" style="width:9px;height:9px;background:#0D2448;"></span>Kelompok Aktif</span>
            <strong><?= esc($jumlah_bimbingan ?? 0) ?></strong>
          </div>
          <div class="d-flex justify-content-between">
            <span class="text-muted"><span class="rounded-circle d-inline-block me-1" style="width:9px;height:9px;background:#E2E8F0;"></span>Sisa Kuota</span>
            <strong><?= esc($sisa_kuota ?? 0) ?></strong>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="clean-card p-4 h-100">
      <h6 class="fw-bold mb-3">Grafik Status Surat Revisi Tim</h6>
      <div class="chart-wrap">
        <canvas id="pbSuratBar"></canvas>
      </div>
    </div>
  </div>
</div>

<div class="clean-card p-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h6 class="fw-bold mb-0">Daftar Kelompok Bimbingan</h6>
    <a href="<?= base_url('pembimbing/bimbingan') ?>" class="small text-decoration-none fw-semibold">Lihat Semua &rarr;</a>
  </div>
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>Kelompok &amp; Ketua</th>
          <th>Proposal</th>
          <th>Status Surat Revisi</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (! empty($daftar_bimbingan)): ?>
          <?php foreach ($daftar_bimbingan as $b): ?>
            <?php
              $stSurat = $b['status_surat_revisi'] ?? 'Belum Ada';
              $clsSurat = match ($stSurat) {
                  'Disetujui & Ber-TTD'     => 'badge-pastel-green',
                  'Menunggu TTD Pembimbing' => 'badge-pastel-yellow',
                  'Tersedia'                => 'badge-pastel-blue',
                  default                   => 'badge-pastel-slate',
              };
            ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark"><?= esc($b['nama_kelompok']) ?></div>
                <small class="text-muted">Ketua: <?= esc($b['nama_ketua'] ?? '-') ?> (<?= esc($b['nim_ketua']) ?>)</small>
              </td>
              <td>
                <?php if (! empty($b['judul_proposal'])): ?>
                  <div class="small fw-semibold text-dark text-truncate" style="max-width: 280px;"><?= esc($b['judul_proposal']) ?></div>
                  <small class="text-muted"><?= esc($b['jenis_pkm']) ?></small>
                <?php else: ?>
                  <span class="small text-muted">Belum mengunggah proposal</span>
                <?php endif; ?>
              </td>
              <td><span class="badge-pastel <?= $clsSurat ?>"><?= esc($stSurat) ?></span></td>
              <td class="text-end">
                <?php if (! empty($b['id_peninjauan']) && in_array($stSurat, ['Tersedia', 'Menunggu TTD Pembimbing', 'Disetujui & Ber-TTD'], true)): ?>
                  <a href="<?= base_url('pembimbing/surat-revisi/detail/' . $b['id_peninjauan']) ?>" class="btn btn-sm <?= $stSurat === 'Menunggu TTD Pembimbing' ? 'btn-gold' : 'btn-outline-navy' ?> rounded-pill px-3">
                    <?= $stSurat === 'Menunggu TTD Pembimbing' ? 'Periksa & TTD' : 'Lihat Surat' ?>
                  </a>
                <?php else: ?>
                  <span class="small text-muted">-</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="4" class="text-center py-4 text-muted small">Belum ada kelompok yang memilih Anda sebagai pembimbing.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
  const terpakai = <?= (int) ($jumlah_bimbingan ?? 0) ?>;
  const sisa     = <?= (int) ($sisa_kuota ?? 0) ?>;

  const kuotaCtx = document.getElementById('pbKuotaDonut');
  if (kuotaCtx && typeof Chart !== 'undefined') {
    new Chart(kuotaCtx, {
      type: 'doughnut',
      data: {
        labels: ['Terpakai', 'Sisa Kuota'],
        datasets: [{
          data: (terpakai + sisa) > 0 ? [terpakai, sisa] : [1],
          backgroundColor: ['#0D2448', '#E2E8F0'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '72%',
        plugins: { legend: { display: false } }
      }
    });
  }

  const barCtx = document.getElementById('pbSuratBar');
  if (barCtx && typeof Chart !== 'undefined') {
    const bimbingan = <?= json_encode($daftar_bimbingan ?? []) ?>;
    const map = { 'Belum Ada': 0, 'Tersedia': 0, 'Menunggu TTD Pembimbing': 0, 'Disetujui & Ber-TTD': 0 };
    bimbingan.forEach((b) => {
      const s = b.status_surat_revisi || 'Belum Ada';
      map[s] = (map[s] || 0) + 1;
    });

    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: ['Belum Ada', 'Tersedia', 'Menunggu TTD', 'Ber-TTD'],
        datasets: [{
          data: [map['Belum Ada'], map['Tersedia'], map['Menunggu TTD Pembimbing'], map['Disetujui & Ber-TTD']],
          backgroundColor: ['#94A3B8', '#3B82F6', '#F4B41A', '#16A34A'],
          borderRadius: 8,
          barThickness: 32
        }]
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
