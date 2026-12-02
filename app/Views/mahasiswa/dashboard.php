<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php
  $daftarAnggota = $daftar_anggota ?? [];
  $jumlahAnggota = count($daftarAnggota);
  $statusProp    = $proposal['status_proposal'] ?? 'Belum Ada';
  $statusSurat   = $proposal['status_surat_revisi'] ?? 'Belum Ada';
  $hasPembimbing = $has_kelompok && ! empty($kelompok['nama_pembimbing']);

  // Hitung persentase siklus PKM tim
  $progressPct = 0;
  if ($has_kelompok) $progressPct = 20;
  if ($has_proposal) $progressPct = 40;
  if ($statusProp === 'Sedang Ditinjau') $progressPct = 55;
  if ($statusProp === 'Perlu Revisi') $progressPct = 70;
  if ($statusSurat === 'Disetujui & Ber-TTD') $progressPct = 85;
  if (in_array($statusProp, ['Revisi Final Diunggah', 'Layak', 'Tidak Layak'], true)) $progressPct = 100;

  // Hitung kesiapan tiap aspek (0-100%)
  $pctTim        = $has_kelompok ? 100 : 0;
  $pctSlot       = min(100, (int) round(($jumlahAnggota / 5) * 100));
  $pctPembimbing = $hasPembimbing ? 100 : 0;
  $pctProposal   = $has_proposal ? 100 : 0;
  $pctPeninjauan = match ($statusProp) {
      'Sedang Ditinjau' => 60,
      'Perlu Revisi', 'Revisi Final Diunggah', 'Layak', 'Tidak Layak' => 100,
      default => 0,
  };
  $pctFinal = ($statusSurat === 'Disetujui & Ber-TTD' ? 50 : 0)
            + (in_array($statusProp, ['Revisi Final Diunggah', 'Layak', 'Tidak Layak'], true) ? 50 : 0);

  // Hitung sebaran program studi anggota tim
  $prodiCounts = [];
  foreach ($daftarAnggota as $ang) {
      $prodiName = trim((string) ($ang['program_studi'] ?? 'Belum Diisi'));
      if ($prodiName === '') $prodiName = 'Belum Diisi';
      $prodiCounts[$prodiName] = ($prodiCounts[$prodiName] ?? 0) + 1;
  }

  $milestoneSteps = [
      ['label' => '1. Kelompok Tim',     'done' => $has_kelompok, 'color' => '#0D2448'],
      ['label' => '2. Proposal Awal',    'done' => $has_proposal, 'color' => '#2563EB'],
      ['label' => '3. Peninjauan Dosen', 'done' => in_array($statusProp, ['Sedang Ditinjau', 'Perlu Revisi', 'Revisi Final Diunggah', 'Layak', 'Tidak Layak'], true), 'color' => '#F4B41A'],
      ['label' => '4. TTD Pembimbing',   'done' => $statusSurat === 'Disetujui & Ber-TTD', 'color' => '#0D9488'],
      ['label' => '5. Final DKKA',       'done' => in_array($statusProp, ['Revisi Final Diunggah', 'Layak', 'Tidak Layak'], true), 'color' => '#16A34A'],
  ];
?>

<!-- Navy Greeting Banner dengan Ringkasan Status Terintegrasi (Tanpa Kotak-Kotak KPI Terpisah) -->
<div class="greeting-banner mb-4">
  <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
    <div>
      <span class="badge bg-warning text-dark rounded-pill px-3 py-1 fw-semibold mb-2">
        <?= $is_ketua ? 'Ketua Kelompok PKM' : ($has_kelompok ? 'Anggota Kelompok PKM' : 'Portal Mahasiswa PKM') ?>
      </span>
      <h4 class="fw-bold mb-1">Halo, <?= esc($userName ?? 'Mahasiswa') ?>!</h4>
      <p class="small mb-0">
        <?php if ($has_kelompok && $is_ketua): ?>
          Kelompok <strong><?= esc($kelompok['nama_kelompok']) ?></strong> &bull; Pembimbing: <strong><?= esc($kelompok['nama_pembimbing'] ?? '-') ?></strong>
        <?php elseif ($has_kelompok && ! $is_ketua): ?>
          Terdaftar sebagai <strong>Anggota</strong> di kelompok <strong><?= esc($kelompok['nama_kelompok']) ?></strong>. Hubungi Admin DKKA jika ingin menghapus keanggotaan.
        <?php else: ?>
          Anda belum tergabung dalam kelompok PKM. Daftarkan kelompok Anda bersama minimal 2 teman anggota untuk menjadi Ketua.
        <?php endif; ?>
      </p>
    </div>
    <div class="d-flex flex-wrap gap-2">
      <?php if (! $has_kelompok): ?>
        <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-gold btn-sm rounded-pill px-3">
          <i class="bi bi-people me-1"></i> Daftarkan Kelompok PKM
        </a>
      <?php elseif ($is_ketua): ?>
        <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
          <i class="bi bi-people me-1"></i> Kelola Tim
        </a>
        <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-gold btn-sm rounded-pill px-3">
          <i class="bi bi-file-earmark-arrow-up me-1"></i> Pengajuan &amp; Revisi
        </a>
      <?php else: ?>
        <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-outline-light btn-sm rounded-pill px-3">
          <i class="bi bi-people me-1"></i> Informasi Kelompok
        </a>
        <a href="<?= base_url('mahasiswa/tracking') ?>" class="btn btn-gold btn-sm rounded-pill px-3">
          <i class="bi bi-activity me-1"></i> Tracking Status
        </a>
      <?php endif; ?>
    </div>
  </div>

  <!-- Strip Pill Ringkas Pengganti 4 Kotak KPI -->
  <div class="d-flex flex-wrap gap-2 mt-3 pt-3 border-top border-white border-opacity-10 small">
    <span class="badge rounded-pill bg-white bg-opacity-10 text-white fw-medium px-3 py-2">
      <i class="bi bi-person-badge me-1 text-warning"></i>
      Peran: <?= $is_ketua ? 'Ketua Kelompok' : ($has_kelompok ? 'Anggota Kelompok' : 'Mahasiswa') ?>
    </span>
    <span class="badge rounded-pill bg-white bg-opacity-10 text-white fw-medium px-3 py-2">
      <i class="bi bi-people me-1 text-info"></i>
      Anggota: <?= esc($jumlahAnggota) ?> / 5 Mahasiswa
    </span>
    <span class="badge rounded-pill bg-white bg-opacity-10 text-white fw-medium px-3 py-2">
      <i class="bi bi-file-earmark-text me-1 text-warning"></i>
      Proposal: <?= esc($statusProp) ?>
    </span>
    <span class="badge rounded-pill bg-white bg-opacity-10 text-white fw-medium px-3 py-2">
      <i class="bi bi-patch-check me-1 text-success"></i>
      Surat Revisi: <?= esc($statusSurat) ?>
    </span>
  </div>
</div>

<!-- Row Grafik Utama: Doughnut Siklus PKM + Grafik Batang Kesiapan Tim -->
<div class="row g-4 mb-4">
  <div class="col-lg-5">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h6 class="fw-bold mb-0">Grafik Progres Siklus PKM</h6>
          <small class="text-muted">Capaian tahapan tim Anda saat ini</small>
        </div>
        <span class="badge-pastel badge-pastel-blue"><?= $progressPct ?>%</span>
      </div>

      <div class="row align-items-center g-3">
        <div class="col-sm-6">
          <div class="chart-donut-wrap">
            <canvas id="mhsSiklusDonut"></canvas>
            <div class="chart-donut-center">
              <div class="fs-2 fw-bold lh-1 text-dark"><?= $progressPct ?>%</div>
              <small class="text-muted">Selesai</small>
            </div>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="d-flex flex-column gap-2 small">
            <?php foreach ($milestoneSteps as $ms): ?>
              <div class="d-flex align-items-center justify-content-between gap-2">
                <span class="d-inline-flex align-items-center gap-2 <?= $ms['done'] ? 'fw-semibold text-dark' : 'text-muted' ?>">
                  <span class="rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width:18px;height:18px;font-size:10px;background:<?= $ms['done'] ? $ms['color'] : '#E2E8F0' ?>;color:<?= $ms['done'] ? '#FFFFFF' : '#64748B' ?>;">
                    <i class="bi <?= $ms['done'] ? 'bi-check-lg' : 'bi-dot' ?>"></i>
                  </span>
                  <?= esc($ms['label']) ?>
                </span>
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
        <div>
          <h6 class="fw-bold mb-0">Grafik Kesiapan &amp; Tahapan Kelompok</h6>
          <small class="text-muted">Persentase kelengkapan syarat dari pembentukan tim hingga final DKKA</small>
        </div>
        <span class="badge-pastel badge-pastel-green">Real-Time</span>
      </div>
      <div class="chart-wrap">
        <canvas id="mhsKesiapanBar"></canvas>
      </div>
    </div>
  </div>
</div>

<!-- Row Kedua: Grafik Sebaran Prodi + Daftar Anggota & Ringkasan Proposal -->
<div class="row g-4">
  <div class="col-lg-6">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
          <h6 class="fw-bold mb-0">Komposisi &amp; Sebaran Prodi Tim</h6>
          <small class="text-muted">Visualisasi keanggotaan lintas program studi</small>
        </div>
        <span class="badge-pastel badge-pastel-blue"><?= esc($jumlahAnggota) ?> Anggota</span>
      </div>

      <?php if ($has_kelompok && ! empty($daftarAnggota)): ?>
        <div class="row align-items-center g-3 mb-3 pb-3 border-bottom">
          <div class="col-sm-5">
            <div class="chart-donut-wrap" style="width:145px;height:145px;">
              <canvas id="mhsProdiDonut"></canvas>
              <div class="chart-donut-center">
                <div class="fs-4 fw-bold lh-1 text-dark"><?= count($prodiCounts) ?></div>
                <small class="text-muted" style="font-size:11px;">Prodi</small>
              </div>
            </div>
          </div>
          <div class="col-sm-7">
            <div class="d-flex flex-column gap-2 small">
              <?php
                $prodiColors = ['#0D2448', '#2563EB', '#F4B41A', '#0D9488', '#16A34A'];
                $ci = 0;
              ?>
              <?php foreach ($prodiCounts as $pName => $pCount): ?>
                <?php $dotColor = $prodiColors[$ci % count($prodiColors)]; $ci++; ?>
                <div class="d-flex justify-content-between align-items-center">
                  <span class="d-inline-flex align-items-center gap-2 text-dark">
                    <span class="rounded-circle d-inline-block" style="width:10px;height:10px;background:<?= $dotColor ?>;"></span>
                    <?= esc($pName) ?>
                  </span>
                  <span class="badge-pastel badge-pastel-slate"><?= $pCount ?> org</span>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <div class="d-flex flex-column gap-2">
          <?php foreach ($daftarAnggota as $ang): ?>
            <?php
              $words = preg_split('/\s+/', trim((string) $ang['nama_lengkap']));
              $initials = strtoupper(substr($words[0] ?? 'M', 0, 1) . substr($words[1] ?? '', 0, 1));
            ?>
            <div class="d-flex align-items-center justify-content-between p-2 rounded-3 bg-light bg-opacity-75">
              <div class="d-flex align-items-center gap-3 min-w-0">
                <div class="rounded-circle d-flex align-items-center justify-content-center fw-bold text-white flex-shrink-0"
                     style="width:36px;height:36px;font-size:12px;background:<?= $ang['role'] === 'Ketua' ? '#0D2448' : '#2563EB' ?>;">
                  <?= esc($initials) ?>
                </div>
                <div class="min-w-0">
                  <div class="fw-semibold text-dark small text-truncate"><?= esc($ang['nama_lengkap']) ?></div>
                  <div class="text-muted" style="font-size:12px;">
                    <span class="font-monospace"><?= esc($ang['nim'] ?? '-') ?></span> &bull; <?= esc($ang['program_studi'] ?? '-') ?>
                  </div>
                </div>
              </div>
              <span class="badge-pastel <?= $ang['role'] === 'Ketua' ? 'badge-pastel-yellow' : 'badge-pastel-blue' ?> flex-shrink-0">
                <?= esc($ang['role']) ?>
              </span>
            </div>
          <?php endforeach; ?>
        </div>
      <?php else: ?>
        <div class="text-center py-4">
          <div class="chart-donut-wrap mb-3" style="width:140px;height:140px;">
            <canvas id="mhsProdiDonut"></canvas>
            <div class="chart-donut-center">
              <div class="fs-4 fw-bold lh-1 text-muted">0</div>
              <small class="text-muted" style="font-size:11px;">Anggota</small>
            </div>
          </div>
          <p class="small text-muted mb-3">Belum terdaftar di kelompok PKM mana pun. Daftarkan kelompok sekarang agar otomatis menjadi Ketua Tim.</p>
          <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-navy btn-sm rounded-pill px-4">Daftarkan Kelompok PKM</a>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="clean-card p-4 h-100 d-flex flex-column justify-content-between">
      <div>
        <div class="d-flex justify-content-between align-items-center mb-3">
          <div>
            <h6 class="fw-bold mb-0">Ringkasan Usulan &amp; Status Proposal</h6>
            <small class="text-muted">Detail pengajuan dan tindak lanjut tim</small>
          </div>
          <span class="badge-pastel <?= $has_proposal ? 'badge-pastel-green' : 'badge-pastel-yellow' ?>">
            <?= esc($statusProp) ?>
          </span>
        </div>

        <?php if ($has_proposal): ?>
          <div class="p-3 rounded-3 bg-light mb-3">
            <div class="mb-2"><span class="badge-pastel badge-pastel-blue"><?= esc($proposal['jenis_pkm']) ?></span></div>
            <h6 class="fw-bold text-dark mb-2"><?= esc($proposal['judul_proposal']) ?></h6>
            <p class="small text-muted mb-0">
              Diunggah pada <?= esc($proposal['tgl_unggah']) ?> &bull; Peninjau: <strong><?= esc($proposal['nama_peninjau'] ?? 'Menunggu Plotting') ?></strong>
            </p>
          </div>
          <div class="d-flex flex-wrap gap-2">
            <?php if ($is_ketua): ?>
              <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-navy btn-sm rounded-pill px-3">
                Kelola Proposal &amp; Revisi
              </a>
            <?php endif; ?>
            <a href="<?= base_url('mahasiswa/tracking') ?>" class="btn btn-outline-navy btn-sm rounded-pill px-3">
              Pantau Tracking Status
            </a>
          </div>
        <?php else: ?>
          <div class="p-4 rounded-3 bg-light text-center mb-3">
            <i class="bi bi-file-earmark-bar-graph fs-1 text-primary opacity-50 d-block mb-2"></i>
            <h6 class="fw-bold text-dark mb-1">Proposal Awal Belum Diunggah</h6>
            <p class="small text-muted mb-3">
              <?= $has_kelompok
                  ? 'Tim Anda sudah terbentuk (' . esc($jumlahAnggota) . ' anggota). Langkah selanjutnya adalah mengunggah tautan Google Drive proposal awal dengan akses Viewer.'
                  : 'Bentuk kelompok PKM terlebih dahulu untuk membuka akses pengajuan proposal.' ?>
            </p>
            <?php if ($is_ketua && $has_kelompok): ?>
              <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-gold btn-sm rounded-pill px-4">
                <i class="bi bi-cloud-arrow-up me-1"></i> Unggah Proposal Awal
              </a>
            <?php elseif (! $has_kelompok): ?>
              <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-navy btn-sm rounded-pill px-4">
                <i class="bi bi-people me-1"></i> Daftar Kelompok Dulu
              </a>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted">
        <span><i class="bi bi-calendar3 me-1"></i> Periode PKM <?= esc($kelompok['tahun_periode'] ?? date('Y')) ?></span>
        <a href="<?= base_url('mahasiswa/tracking') ?>" class="text-decoration-none fw-semibold">Lihat Timeline Lengkap &rarr;</a>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
  if (typeof Chart === 'undefined') return;

  const progressPct = <?= (int) $progressPct ?>;
  const remainingPct = Math.max(0, 100 - progressPct);

  // 1. Doughnut Grafik Progres Siklus PKM
  const siklusCtx = document.getElementById('mhsSiklusDonut');
  if (siklusCtx) {
    new Chart(siklusCtx, {
      type: 'doughnut',
      data: {
        labels: ['Progres Selesai (%)', 'Tahap Tersisa (%)'],
        datasets: [{
          data: [progressPct, remainingPct],
          backgroundColor: progressPct > 0 ? ['#0D2448', '#E2E8F0'] : ['#E2E8F0', '#F1F5F9'],
          borderWidth: 0,
          hoverOffset: 4
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '75%',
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

  // 2. Bar Chart Kesiapan & Tahapan Kelompok
  const kesiapanCtx = document.getElementById('mhsKesiapanBar');
  if (kesiapanCtx) {
    const labels = [
      'Pembentukan Tim',
      'Slot Anggota (<?= (int) $jumlahAnggota ?>/5)',
      'Dosen Pembimbing',
      'Proposal Awal',
      'Peninjauan Dosen',
      'TTD & Final DKKA'
    ];
    const values = [
      <?= (int) $pctTim ?>,
      <?= (int) $pctSlot ?>,
      <?= (int) $pctPembimbing ?>,
      <?= (int) $pctProposal ?>,
      <?= (int) $pctPeninjauan ?>,
      <?= (int) $pctFinal ?>
    ];

    new Chart(kesiapanCtx, {
      type: 'bar',
      data: {
        labels: labels,
        datasets: [{
          label: 'Kesiapan (%)',
          data: values,
          backgroundColor: [
            '#0D2448',
            '#2563EB',
            '#0D9488',
            '#F4B41A',
            '#F59E0B',
            '#16A34A'
          ],
          borderRadius: 10,
          barThickness: 28
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: { display: false },
          tooltip: {
            callbacks: {
              label: (ctx) => ` Kesiapan: ${ctx.parsed.y}%`
            }
          }
        },
        scales: {
          y: {
            beginAtZero: true,
            max: 100,
            ticks: {
              stepSize: 25,
              color: '#64748B',
              callback: (v) => v + '%'
            },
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

  // 3. Doughnut Sebaran Program Studi Anggota
  const prodiCtx = document.getElementById('mhsProdiDonut');
  if (prodiCtx) {
    const prodiLabels = <?= json_encode(array_keys($prodiCounts)) ?>;
    const prodiValues = <?= json_encode(array_values($prodiCounts)) ?>;
    const hasProdi = prodiValues.length > 0;

    new Chart(prodiCtx, {
      type: 'doughnut',
      data: {
        labels: hasProdi ? prodiLabels : ['Belum Ada Anggota'],
        datasets: [{
          data: hasProdi ? prodiValues : [1],
          backgroundColor: hasProdi
            ? ['#0D2448', '#2563EB', '#F4B41A', '#0D9488', '#16A34A']
            : ['#E2E8F0'],
          borderWidth: 2,
          borderColor: '#FFFFFF'
        }]
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: {
          legend: { display: false },
          tooltip: { enabled: hasProdi }
        }
      }
    });
  }
})();
</script>
<?= $this->endSection() ?>
