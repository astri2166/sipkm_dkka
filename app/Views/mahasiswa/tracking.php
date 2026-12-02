<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php
  $statusProp  = $status_proposal ?? 'Belum Diunggah';
  $statusSurat = $status_surat_revisi ?? 'Belum Ada';

  // Stepper 1: Progres Proposal (1..5)
  $propStepOrder = [
      'Diunggah'              => 1,
      'Sedang Ditinjau'       => 2,
      'Perlu Revisi'          => 3,
      'Revisi Final Diunggah' => 4,
      'Layak'                 => 5,
      'Tidak Layak'           => 5,
  ];
  $curPropIdx = $propStepOrder[$statusProp] ?? 0;

  // Stepper 2: Progres Surat Revisi (1..4)
  $suratStepOrder = [
      'Belum Ada'               => 1,
      'Tersedia'                => 2,
      'Menunggu TTD Pembimbing' => 3,
      'Disetujui & Ber-TTD'     => 4,
  ];
  $curSuratIdx = $suratStepOrder[$statusSurat] ?? 1;

  // Hitung persentase masing-masing jalur untuk grafik Chart.js
  $propPct = match ($statusProp) {
      'Diunggah'              => 20,
      'Sedang Ditinjau'       => 45,
      'Perlu Revisi'          => 65,
      'Revisi Final Diunggah' => 85,
      'Layak', 'Tidak Layak'  => 100,
      default                 => 0,
  };

  $suratPct = match ($statusSurat) {
      'Tersedia'                => 40,
      'Menunggu TTD Pembimbing' => 75,
      'Disetujui & Ber-TTD'     => 100,
      default                   => 0,
  };

  $overallPct = (int) round(($propPct * 0.6) + ($suratPct * 0.4));

  // Pesan panduan langkah berikutnya agar tracking terasa informatif
  $nextGuidance = match (true) {
      $statusProp === 'Diunggah'
          => 'Proposal awal sudah diterima sistem. Menunggu Admin DKKA melakukan plotting kepada Dosen Peninjau.',
      $statusProp === 'Sedang Ditinjau'
          => 'Proposal sedang dievaluasi oleh Dosen Peninjau (' . ($tracking['nama_peninjau'] ?? 'Tim Peninjau') . ').',
      $statusProp === 'Perlu Revisi' && $statusSurat === 'Tersedia'
          => 'Catatan revisi Card 1 & Card 2 sudah tersedia. Perbaiki file Google Drive lalu ajukan TTD ke Dosen Pembimbing.',
      $statusSurat === 'Menunggu TTD Pembimbing'
          => 'Pengajuan TTD Surat Revisi sedang ditinjau oleh Dosen Pembimbing (' . ($tracking['nama_pembimbing'] ?? '-') . ').',
      $statusSurat === 'Disetujui & Ber-TTD' && $statusProp !== 'Revisi Final Diunggah' && ! in_array($statusProp, ['Layak', 'Tidak Layak'], true)
          => 'Surat Revisi telah ditandatangani! Unduh PDF Surat Revisi lalu kirimkan link Folder Google Drive Revisi Final ke Admin.',
      $statusProp === 'Revisi Final Diunggah'
          => 'Berkas Revisi Final telah dikirim ke Admin DKKA dan menunggu penetapan kelayakan akhir.',
      $statusProp === 'Layak'
          => 'Selamat! Proposal PKM tim Anda dinyatakan LAYAK oleh DKKA Universitas Budi Luhur.',
      $statusProp === 'Tidak Layak'
          => 'Proposal dinyatakan Tidak Layak pada periode ini. Silakan konsultasikan dengan Dosen Pembimbing.',
      default
          => 'Pantau progres proposal dan surat revisi tim Anda secara real-time di halaman ini.',
  };

  $hasCardNotes = ! empty($tracking['catatan_administrasi']) || ! empty($tracking['catatan_substansi']);
?>

<?php if (! $has_kelompok || ! $has_proposal): ?>
  <div class="clean-card p-5 text-center">
    <i class="bi bi-activity fs-1 text-primary opacity-50"></i>
    <h5 class="fw-bold mt-3">Tracking Belum Tersedia</h5>
    <p class="text-muted small mb-4">Pastikan kelompok telah terbentuk dan proposal awal sudah diunggah oleh Ketua.</p>
    <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-navy rounded-pill px-4">Buka Menu Proposal</a>
  </div>

<?php else: ?>
  <!-- HERO STATUS BANNER -->
  <div class="greeting-banner mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
      <div style="max-width: 720px;">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
          <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-semibold">
            <?= esc($tracking['jenis_pkm']) ?>
          </span>
          <span class="badge rounded-pill bg-white bg-opacity-10 text-white fw-medium px-3 py-1">
            <?= esc($tracking['nama_kelompok'] ?? '-') ?> &bull; Periode <?= esc($tracking['tahun_periode'] ?? date('Y')) ?>
          </span>
        </div>
        <h5 class="fw-bold text-white mb-2 lh-base"><?= esc($tracking['judul_proposal']) ?></h5>
        <p class="small mb-0">
          Pembimbing: <strong><?= esc($tracking['nama_pembimbing'] ?? '-') ?></strong>
          &nbsp;&bull;&nbsp;
          Peninjau: <strong><?= esc($tracking['nama_peninjau'] ?? 'Menunggu Plotting') ?></strong>
        </p>
      </div>

      <div class="d-flex flex-wrap gap-2">
        <?php if (! empty($tracking['tautan_google_docs'])): ?>
          <a href="<?= esc($tracking['tautan_google_docs']) ?>" target="_blank" rel="noopener" class="btn btn-outline-light btn-sm rounded-pill px-3">
            <i class="bi bi-google me-1"></i> Buka Google Drive
          </a>
        <?php endif; ?>
        <?php if ($is_ketua): ?>
          <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-gold btn-sm rounded-pill px-3">
            <i class="bi bi-pencil-square me-1"></i> Aksi Proposal &amp; Revisi
          </a>
        <?php endif; ?>
        <?php if ($statusSurat === 'Disetujui & Ber-TTD'): ?>
          <a href="<?= base_url('mahasiswa/proposal/cetak-surat-revisi') ?>" target="_blank" class="btn btn-success btn-sm rounded-pill px-3">
            <i class="bi bi-file-earmark-pdf me-1"></i> PDF Surat Ber-TTD
          </a>
        <?php endif; ?>
      </div>
    </div>

    <!-- Ringkasan Status & Tanggal -->
    <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top border-white border-opacity-10 small">
      <span class="badge rounded-pill bg-white bg-opacity-10 text-white fw-medium px-3 py-2">
        <i class="bi bi-diagram-3 me-1 text-info"></i> Jalur 1 Proposal: <strong><?= esc($statusProp) ?></strong>
      </span>
      <span class="badge rounded-pill bg-white bg-opacity-10 text-white fw-medium px-3 py-2">
        <i class="bi bi-patch-check me-1 text-warning"></i> Jalur 2 Surat Revisi: <strong><?= esc($statusSurat) ?></strong>
      </span>
      <span class="badge rounded-pill bg-white bg-opacity-10 text-white fw-medium px-3 py-2">
        <i class="bi bi-calendar-event me-1 text-success"></i> Diunggah: <?= esc($tracking['tgl_unggah'] ?? '-') ?>
      </span>
    </div>
  </div>

  <!-- ROW VISUAL UTAMA: GRAFIK DUAL-TRACK + DUAL STEPPER -->
  <div class="row g-4 mb-4">
    <!-- Kolom Kiri: Grafik Capaian Keseluruhan & Perbandingan 2 Jalur -->
    <div class="col-lg-5">
      <div class="clean-card p-4 h-100 d-flex flex-column justify-content-between">
        <div>
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h6 class="fw-bold mb-0">Grafik Progres Dual-Track</h6>
              <small class="text-muted">Ringkasan visual penyelesaian PKM</small>
            </div>
            <span class="badge-pastel badge-pastel-blue"><?= $overallPct ?>% Total</span>
          </div>

          <div class="row align-items-center g-3 mb-3">
            <div class="col-sm-5">
              <div class="chart-donut-wrap" style="width: 150px; height: 150px;">
                <canvas id="trackingOverallDonut"></canvas>
                <div class="chart-donut-center">
                  <div class="fs-3 fw-bold lh-1 text-dark"><?= $overallPct ?>%</div>
                  <small class="text-muted" style="font-size: 11px;">Capaian</small>
                </div>
              </div>
            </div>
            <div class="col-sm-7 small">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted d-inline-flex align-items-center gap-2">
                  <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#0D2448;"></span>
                  Jalur Proposal
                </span>
                <strong class="text-dark"><?= $propPct ?>%</strong>
              </div>
              <div class="d-flex justify-content-between align-items-center mb-2">
                <span class="text-muted d-inline-flex align-items-center gap-2">
                  <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#F4B41A;"></span>
                  Jalur Surat Revisi
                </span>
                <strong class="text-dark"><?= $suratPct ?>%</strong>
              </div>
              <div class="d-flex justify-content-between align-items-center">
                <span class="text-muted d-inline-flex align-items-center gap-2">
                  <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:#E2E8F0;"></span>
                  Sisa Tahapan
                </span>
                <strong class="text-muted"><?= max(0, 100 - $overallPct) ?>%</strong>
              </div>
            </div>
          </div>
        </div>

        <div style="height: 118px; position: relative;">
          <canvas id="trackingJalurBar"></canvas>
        </div>
      </div>
    </div>

    <!-- Kolom Kanan: Dual Stepper Terintegrasi + Panduan Langkah Berikutnya -->
    <div class="col-lg-7">
      <div class="clean-card p-4 h-100 d-flex flex-column justify-content-between gap-3">
        <div>
          <!-- Jalur 1 -->
          <div class="d-flex justify-content-between align-items-center mb-2">
            <h6 class="fw-bold mb-0">Jalur 1: Progres Proposal</h6>
            <span class="badge-pastel badge-pastel-blue"><span class="pulse-dot"></span> <?= esc($statusProp) ?></span>
          </div>
          <div class="sipkm-stepper mb-3">
            <?php
              $propSteps = [
                  1 => 'Diunggah',
                  2 => 'Ditinjau',
                  3 => 'Perlu Revisi',
                  4 => 'Revisi Final',
                  5 => ($statusProp === 'Tidak Layak' ? 'Tidak Layak' : 'Layak'),
              ];
            ?>
            <?php foreach ($propSteps as $idx => $label): ?>
              <?php
                $cls = '';
                if ($idx < $curPropIdx || ($idx === 5 && $statusProp === 'Layak')) {
                    $cls = 'done';
                } elseif ($idx === 5 && $statusProp === 'Tidak Layak') {
                    $cls = 'failed';
                } elseif ($idx === $curPropIdx) {
                    $cls = 'active';
                }
              ?>
              <div class="sipkm-step <?= $cls ?>">
                <div class="sipkm-step-dot"><?= $cls === 'done' ? '<i class="bi bi-check-lg"></i>' : $idx ?></div>
                <div class="sipkm-step-label"><?= esc($label) ?></div>
              </div>
            <?php endforeach; ?>
          </div>

          <hr class="my-2 opacity-10">

          <!-- Jalur 2 -->
          <div class="d-flex justify-content-between align-items-center mb-2 mt-2">
            <h6 class="fw-bold mb-0">Jalur 2: Pengesahan Surat Revisi</h6>
            <span class="badge-pastel <?= $statusSurat === 'Disetujui & Ber-TTD' ? 'badge-pastel-green' : 'badge-pastel-yellow' ?>">
              <?php if ($statusSurat !== 'Disetujui & Ber-TTD'): ?><span class="pulse-dot"></span><?php endif; ?> <?= esc($statusSurat) ?>
            </span>
          </div>
          <div class="sipkm-stepper">
            <?php
              $suratSteps = [
                  1 => 'Belum Ada',
                  2 => 'Tersedia',
                  3 => 'Menunggu TTD',
                  4 => 'Ber-TTD',
              ];
            ?>
            <?php foreach ($suratSteps as $idx => $label): ?>
              <?php
                $cls = ($idx < $curSuratIdx || ($idx === 4 && $statusSurat === 'Disetujui & Ber-TTD'))
                    ? 'done'
                    : ($idx === $curSuratIdx ? 'active' : '');
              ?>
              <div class="sipkm-step <?= $cls ?>">
                <div class="sipkm-step-dot"><?= $cls === 'done' ? '<i class="bi bi-check-lg"></i>' : $idx ?></div>
                <div class="sipkm-step-label"><?= esc($label) ?></div>
              </div>
            <?php endforeach; ?>
          </div>
        </div>

        <!-- Panduan Aksi Berikutnya -->
        <div class="p-3 rounded-3 bg-primary bg-opacity-10 border border-primary border-opacity-15 small d-flex align-items-start gap-2">
          <i class="bi bi-compass-fill text-primary fs-5 lh-1 mt-1"></i>
          <div>
            <div class="fw-bold text-dark">Status &amp; Langkah Saat Ini</div>
            <div class="text-muted"><?= esc($nextGuidance) ?></div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- ROW BAWAH: LINIMASA BERKAS & CATATAN EVALUASI -->
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="clean-card p-4 h-100">
        <h6 class="fw-bold mb-3">Linimasa Berkas &amp; Tim PKM</h6>

        <div class="d-flex flex-column gap-3 small mb-4">
          <div class="d-flex align-items-start gap-3">
            <div class="kpi-icon-box kpi-icon-blue" style="width:38px;height:38px;font-size:16px;">
              <i class="bi bi-cloud-check"></i>
            </div>
            <div class="min-w-0 flex-grow-1">
              <div class="fw-semibold text-dark">Proposal Awal (Google Drive)</div>
              <div class="text-muted">Diunggah <?= esc($tracking['tgl_unggah'] ?? '-') ?></div>
              <?php if (! empty($tracking['tautan_google_docs'])): ?>
                <a href="<?= esc($tracking['tautan_google_docs']) ?>" target="_blank" rel="noopener" class="text-decoration-none fw-semibold d-inline-block mt-1">
                  Buka File Drive &rarr;
                </a>
              <?php endif; ?>
            </div>
          </div>

          <div class="d-flex align-items-start gap-3">
            <div class="kpi-icon-box kpi-icon-amber" style="width:38px;height:38px;font-size:16px;">
              <i class="bi bi-clipboard2-pulse"></i>
            </div>
            <div class="min-w-0 flex-grow-1">
              <div class="fw-semibold text-dark">Evaluasi Dosen Peninjau</div>
              <div class="text-muted">
                <?= ! empty($tracking['nama_peninjau'])
                    ? esc($tracking['nama_peninjau']) . (! empty($tracking['tgl_selesai_tinjau']) ? ' • Selesai ' . esc($tracking['tgl_selesai_tinjau']) : ' • Sedang ditinjau')
                    : 'Menunggu plotting oleh Admin DKKA' ?>
              </div>
            </div>
          </div>

          <div class="d-flex align-items-start gap-3">
            <div class="kpi-icon-box kpi-icon-teal" style="width:38px;height:38px;font-size:16px;">
              <i class="bi bi-vector-pen"></i>
            </div>
            <div class="min-w-0 flex-grow-1">
              <div class="fw-semibold text-dark">Pengesahan Pembimbing</div>
              <div class="text-muted">
                <?= esc($tracking['nama_pembimbing'] ?? '-') ?>
                <?= ! empty($tracking['tgl_ttd_pembimbing']) ? ' • Disahkan ' . esc($tracking['tgl_ttd_pembimbing']) : '' ?>
              </div>
            </div>
          </div>

          <?php if (! empty($tracking['tautan_revisi_final'])): ?>
            <div class="d-flex align-items-start gap-3">
              <div class="kpi-icon-box kpi-icon-green" style="width:38px;height:38px;font-size:16px;">
                <i class="bi bi-folder-check"></i>
              </div>
              <div class="min-w-0 flex-grow-1">
                <div class="fw-semibold text-dark">Folder Drive Revisi Final</div>
                <div class="text-muted">Dikirim <?= esc($tracking['tgl_unggah_revisi'] ?? '-') ?></div>
                <a href="<?= esc($tracking['tautan_revisi_final']) ?>" target="_blank" rel="noopener" class="text-decoration-none fw-semibold d-inline-block mt-1">
                  Buka Folder Final &rarr;
                </a>
              </div>
            </div>
          <?php endif; ?>
        </div>

        <?php if (! empty($daftar_anggota)): ?>
          <div class="pt-3 border-top">
            <div class="small fw-semibold text-muted mb-2">Anggota Tim (<?= count($daftar_anggota) ?> Mahasiswa)</div>
            <div class="d-flex flex-wrap gap-2">
              <?php foreach ($daftar_anggota as $ang): ?>
                <span class="badge-pastel <?= $ang['role'] === 'Ketua' ? 'badge-pastel-yellow' : 'badge-pastel-slate' ?>">
                  <?= esc($ang['nama_lengkap']) ?> (<?= esc($ang['role']) ?>)
                </span>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="clean-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h6 class="fw-bold mb-0">Catatan Evaluasi Dosen Peninjau</h6>
            <small class="text-muted">Hasil review Card 1 (Administrasi) &amp; Card 2 (Substansi)</small>
          </div>
          <span class="badge-pastel <?= $hasCardNotes ? 'badge-pastel-green' : 'badge-pastel-slate' ?>">
            <?= $hasCardNotes ? 'Catatan Tersedia' : 'Menunggu Review' ?>
          </span>
        </div>

        <div class="p-3 bg-light rounded-3 border border-start border-4 border-primary mb-3">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="fw-bold small text-primary">Card 1 — Catatan Administrasi</span>
            <span class="badge-pastel badge-pastel-blue">Format &amp; Syarat</span>
          </div>
          <div class="small text-dark" style="white-space: pre-line;"><?= esc($tracking['catatan_administrasi'] ?? 'Belum ada catatan administrasi. Catatan akan muncul setelah Dosen Peninjau mengirimkan hasil evaluasi.') ?></div>
        </div>

        <div class="p-3 bg-light rounded-3 border border-start border-4 border-warning">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <span class="fw-bold small text-warning-emphasis">Card 2 — Catatan Substansi</span>
            <span class="badge-pastel badge-pastel-yellow">Gagasan &amp; Metode</span>
          </div>
          <div class="small text-dark" style="white-space: pre-line;"><?= esc($tracking['catatan_substansi'] ?? 'Belum ada catatan substansi. Catatan akan muncul setelah Dosen Peninjau mengirimkan hasil evaluasi.') ?></div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?php if ($has_kelompok && $has_proposal): ?>
<script>
(() => {
  if (typeof Chart === 'undefined') return;

  const overallPct = <?= (int) $overallPct ?>;
  const propPct    = <?= (int) $propPct ?>;
  const suratPct   = <?= (int) $suratPct ?>;

  // 1. Doughnut Capaian Keseluruhan Dual-Track
  const donutCtx = document.getElementById('trackingOverallDonut');
  if (donutCtx) {
    new Chart(donutCtx, {
      type: 'doughnut',
      data: {
        labels: ['Progres Selesai (%)', 'Tahap Tersisa (%)'],
        datasets: [{
          data: [overallPct, Math.max(0, 100 - overallPct)],
          backgroundColor: overallPct > 0 ? ['#0D2448', '#E2E8F0'] : ['#E2E8F0', '#F1F5F9'],
          borderWidth: 0
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '74%',
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: (ctx) => `${ctx.label}: ${ctx.parsed}%`
            }
          }
        }
      }
    });
  }

  // 2. Horizontal Bar Chart Perbandingan Jalur 1 vs Jalur 2
  const barCtx = document.getElementById('trackingJalurBar');
  if (barCtx) {
    new Chart(barCtx, {
      type: 'bar',
      data: {
        labels: ['Jalur 1: Proposal', 'Jalur 2: Surat Revisi'],
        datasets: [{
          label: 'Progres (%)',
          data: [propPct, suratPct],
          backgroundColor: ['#0D2448', '#F4B41A'],
          borderRadius: 8,
          barThickness: 20
        }]
      },
      options: {
        indexAxis: 'y',
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: (ctx) => ` Capaian: ${ctx.parsed.x}%`
            }
          }
        },
        scales: {
          x: {
            beginAtZero: true,
            max: 100,
            ticks: {
              stepSize: 25,
              color: '#64748B',
              callback: (v) => v + '%'
            },
            grid: { color: '#F1F5F9' }
          },
          y: {
            ticks: { color: '#334155', font: { size: 11, weight: '600' } },
            grid: { display: false }
          }
        }
      }
    });
  }
})();
</script>
<?php endif; ?>
<?= $this->endSection() ?>
