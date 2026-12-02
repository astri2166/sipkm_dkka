<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php
  $statusProp  = $status_proposal ?? 'Belum Diunggah';
  $statusSurat = $status_surat_revisi ?? 'Belum Ada';

  // Stepper 1: Progres Proposal
  $propStepOrder = ['Diunggah' => 1, 'Sedang Ditinjau' => 2, 'Perlu Revisi' => 3, 'Revisi Final Diunggah' => 4, 'Layak' => 5, 'Tidak Layak' => 5];
  $curPropIdx    = $propStepOrder[$statusProp] ?? 0;

  // Stepper 2: Progres Surat Revisi
  $suratStepOrder = ['Belum Ada' => 1, 'Tersedia' => 2, 'Menunggu TTD Pembimbing' => 3, 'Disetujui & Ber-TTD' => 4];
  $curSuratIdx    = $suratStepOrder[$statusSurat] ?? 1;
?>

<?php if (! $has_kelompok || ! $has_proposal): ?>
  <div class="clean-card p-5 text-center">
    <i class="bi bi-activity fs-1 text-muted"></i>
    <h5 class="fw-bold mt-3">Tracking Belum Tersedia</h5>
    <p class="text-muted small mb-4">Pastikan kelompok telah terbentuk dan proposal awal sudah diunggah oleh Ketua.</p>
    <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-navy rounded-pill px-4">Buka Menu Proposal</a>
  </div>

<?php else: ?>
  <!-- DUAL STEPPER BERDAMPINGAN -->
  <div class="row g-4 mb-4">
    <!-- Stepper 1: Progres Proposal -->
    <div class="col-lg-6">
      <div class="clean-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
          <h6 class="fw-bold mb-0">Jalur 1: Progres Proposal</h6>
          <span class="badge-pastel badge-pastel-blue"><span class="pulse-dot"></span> <?= esc($statusProp) ?></span>
        </div>

        <div class="sipkm-stepper">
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
      </div>
    </div>

    <!-- Stepper 2: Progres Surat Revisi -->
    <div class="col-lg-6">
      <div class="clean-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3">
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
    </div>
  </div>

  <!-- Detail Proposal & Catatan Evaluasi -->
  <div class="row g-4">
    <div class="col-lg-5">
      <div class="clean-card p-4 h-100">
        <h6 class="fw-bold mb-3">Informasi Berkas &amp; Pembimbing</h6>
        <div class="mb-3">
          <small class="text-muted d-block">Judul Proposal</small>
          <div class="fw-semibold text-dark"><?= esc($tracking['judul_proposal']) ?></div>
        </div>
        <div class="mb-2 d-flex justify-content-between small">
          <span class="text-muted">Skema:</span>
          <strong><?= esc($tracking['jenis_pkm']) ?></strong>
        </div>
        <div class="mb-2 d-flex justify-content-between small">
          <span class="text-muted">Dosen Pembimbing:</span>
          <strong><?= esc($tracking['nama_pembimbing'] ?? '-') ?></strong>
        </div>
        <div class="mb-3 d-flex justify-content-between small">
          <span class="text-muted">Dosen Peninjau:</span>
          <strong><?= esc($tracking['nama_peninjau'] ?? 'Menunggu Plotting') ?></strong>
        </div>
        <div class="d-grid gap-2">
          <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-navy btn-sm rounded-pill">Buka Aksi Proposal &amp; Revisi</a>
          <?php if ($statusSurat === 'Disetujui & Ber-TTD'): ?>
            <a href="<?= base_url('mahasiswa/proposal/cetak-surat-revisi') ?>" target="_blank" class="btn btn-outline-success btn-sm rounded-pill">
              <i class="bi bi-file-earmark-pdf me-1"></i> Download PDF Surat Revisi Ber-TTD
            </a>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="col-lg-7">
      <div class="clean-card p-4 h-100">
        <h6 class="fw-bold mb-3">Catatan Evaluasi Dosen Peninjau</h6>
        <div class="p-3 bg-light rounded-3 border mb-3">
          <div class="fw-bold small text-primary mb-1">Card 1 — Catatan Administrasi</div>
          <div class="small text-dark" style="white-space: pre-line;"><?= esc($tracking['catatan_administrasi'] ?? 'Belum ada catatan administrasi.') ?></div>
        </div>
        <div class="p-3 bg-light rounded-3 border">
          <div class="fw-bold small text-warning-emphasis mb-1">Card 2 — Catatan Substansi</div>
          <div class="small text-dark" style="white-space: pre-line;"><?= esc($tracking['catatan_substansi'] ?? 'Belum ada catatan substansi.') ?></div>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
