<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<!-- Navy Greeting Banner -->
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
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
        <i class="bi bi-people me-1"></i> Kelompok PKM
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

<!-- 4 KPI Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-blue"><i class="bi bi-person-badge"></i></div>
      <div>
        <div class="fw-bold fs-6 lh-sm"><?= $is_ketua ? 'Ketua Kelompok' : ($has_kelompok ? 'Anggota Kelompok' : 'Mahasiswa') ?></div>
        <small class="text-muted">Peran Anda</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-teal"><i class="bi bi-people"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc(count($daftar_anggota ?? [])) ?></div>
        <small class="text-muted">Anggota Tim</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-amber"><i class="bi bi-file-earmark-text"></i></div>
      <div>
        <div class="fw-bold small lh-sm"><?= esc($proposal['status_proposal'] ?? 'Belum Ada') ?></div>
        <small class="text-muted">Status Proposal</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box kpi-icon-green"><i class="bi bi-patch-check"></i></div>
      <div>
        <div class="fw-bold small lh-sm"><?= esc($proposal['status_surat_revisi'] ?? 'Belum Ada') ?></div>
        <small class="text-muted">Surat Revisi</small>
      </div>
    </div>
  </div>
</div>

<!-- Visual Progres Tahapan Tim (Grafik Progres Persentase) -->
<?php
  $progressPct = 0;
  $statusProp  = $proposal['status_proposal'] ?? '';
  if ($has_kelompok) $progressPct = 20;
  if ($has_proposal) $progressPct = 40;
  if ($statusProp === 'Sedang Ditinjau') $progressPct = 55;
  if ($statusProp === 'Perlu Revisi') $progressPct = 70;
  if (($proposal['status_surat_revisi'] ?? '') === 'Disetujui & Ber-TTD') $progressPct = 85;
  if (in_array($statusProp, ['Revisi Final Diunggah', 'Layak', 'Tidak Layak'], true)) $progressPct = 100;
?>
<div class="clean-card p-4 mb-4">
  <div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="fw-bold mb-0">Progres Siklus PKM Tim</h6>
    <span class="badge-pastel badge-pastel-blue"><?= $progressPct ?>% Selesai</span>
  </div>
  <div class="progress" style="height: 10px; background: #E2E8F0;">
    <div class="progress-bar rounded-pill" style="width: <?= $progressPct ?>%; background: linear-gradient(90deg, #0D2448, #2563EB);"></div>
  </div>
  <div class="d-flex justify-content-between small text-muted mt-2">
    <span>1. Kelompok</span>
    <span>2. Proposal</span>
    <span>3. Peninjauan</span>
    <span>4. TTD Pembimbing</span>
    <span>5. Final DKKA</span>
  </div>
</div>

<div class="row g-4">
  <div class="col-lg-6">
    <div class="clean-card p-4 h-100">
      <h6 class="fw-bold mb-3">Anggota Tim PKM</h6>
      <?php if ($has_kelompok && ! empty($daftar_anggota)): ?>
        <div class="table-responsive">
          <table class="table clean-table mb-0">
            <thead>
              <tr>
                <th>NIM</th>
                <th>Nama</th>
                <th>Peran</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($daftar_anggota as $ang): ?>
                <tr>
                  <td class="font-monospace small"><?= esc($ang['nim'] ?? '-') ?></td>
                  <td>
                    <div class="fw-semibold text-dark"><?= esc($ang['nama_lengkap']) ?></div>
                    <small class="text-muted"><?= esc($ang['program_studi'] ?? '-') ?></small>
                  </td>
                  <td>
                    <span class="badge-pastel <?= $ang['role'] === 'Ketua' ? 'badge-pastel-yellow' : 'badge-pastel-blue' ?>">
                      <?= esc($ang['role']) ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      <?php else: ?>
        <p class="small text-muted mb-3">Belum terdaftar di kelompok PKM mana pun. Daftarkan kelompok sekarang agar otomatis menjadi Ketua Tim.</p>
        <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-navy btn-sm rounded-pill px-3">Daftarkan Kelompok PKM</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="clean-card p-4 h-100">
      <h6 class="fw-bold mb-3">Ringkasan Usulan Proposal</h6>
      <?php if ($has_proposal): ?>
        <div class="mb-2"><span class="badge-pastel badge-pastel-blue"><?= esc($proposal['jenis_pkm']) ?></span></div>
        <h6 class="fw-bold text-dark mb-2"><?= esc($proposal['judul_proposal']) ?></h6>
        <p class="small text-muted mb-3">
          Diunggah pada <?= esc($proposal['tgl_unggah']) ?> &bull; Peninjau: <?= esc($proposal['nama_peninjau'] ?? 'Menunggu Plotting') ?>
        </p>
        <?php if ($is_ketua): ?>
          <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-outline-navy btn-sm rounded-pill px-3">
            Kelola Proposal &amp; Revisi
          </a>
        <?php else: ?>
          <a href="<?= base_url('mahasiswa/tracking') ?>" class="btn btn-outline-navy btn-sm rounded-pill px-3">
            Pantau Tracking Status
          </a>
        <?php endif; ?>
      <?php else: ?>
        <p class="small text-muted mb-3">Tim belum mengunggah tautan Google Docs proposal awal.</p>
        <?php if ($is_ketua && $has_kelompok): ?>
          <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-gold btn-sm rounded-pill px-3">Unggah Proposal Awal</a>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
