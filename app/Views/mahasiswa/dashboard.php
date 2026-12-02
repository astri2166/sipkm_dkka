<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <h4 class="fw-bold text-dark mb-1">Halo, <?= esc($userName ?? 'Mahasiswa') ?>!</h4>
    <p class="text-muted small mb-0">
      <?php if ($has_kelompok): ?>
        Kelompok <strong><?= esc($kelompok['nama_kelompok']) ?></strong> &bull; Pembimbing: <strong><?= esc($kelompok['nama_pembimbing'] ?? '-') ?></strong>
      <?php elseif ($is_ketua): ?>
        Anda terdaftar sebagai <strong>Ketua Kelompok</strong>. Silakan bentuk kelompok PKM baru dan pilih Dosen Pembimbing.
      <?php else: ?>
        Anda terdaftar sebagai <strong>Anggota Kelompok</strong>. Berikan NIM Anda (<strong><?= esc($mahasiswa['nim'] ?? '-') ?></strong>) kepada Ketua untuk diundang ke kelompok.
      <?php endif; ?>
    </p>
  </div>
  <div class="d-flex gap-2">
    <?php if ($is_ketua): ?>
      <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-navy btn-sm px-3">
        <i class="bi bi-people me-1"></i> <?= $has_kelompok ? 'Kelola Kelompok' : 'Bentuk Kelompok' ?>
      </a>
      <?php if ($has_kelompok): ?>
        <a href="<?= base_url('mahasiswa/proposal') ?>" class="btn btn-gold btn-sm px-3">
          <i class="bi bi-file-earmark-arrow-up me-1"></i> Pengajuan &amp; Revisi
        </a>
      <?php endif; ?>
    <?php else: ?>
      <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-navy btn-sm px-3">
        <i class="bi bi-people me-1"></i> Informasi Kelompok
      </a>
      <a href="<?= base_url('mahasiswa/tracking') ?>" class="btn btn-gold btn-sm px-3">
        <i class="bi bi-activity me-1"></i> Tracking Status
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- KPI Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-primary bg-opacity-10 text-primary"><i class="bi bi-person-badge"></i></div>
      <div>
        <div class="fw-bold fs-6 lh-sm"><?= esc(($role ?? 'Member') === 'Ketua' ? 'Ketua Tim' : 'Anggota') ?></div>
        <small class="text-muted">Peran Anda</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-info bg-opacity-10 text-info"><i class="bi bi-people"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc(count($daftar_anggota ?? [])) ?></div>
        <small class="text-muted">Anggota Tim</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-warning bg-opacity-15 text-warning"><i class="bi bi-file-earmark-text"></i></div>
      <div>
        <div class="fw-bold small lh-sm"><?= esc($proposal['status_proposal'] ?? 'Belum Ada') ?></div>
        <small class="text-muted">Status Proposal</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-patch-check"></i></div>
      <div>
        <div class="fw-bold small lh-sm"><?= esc($proposal['status_surat_revisi'] ?? 'Belum Ada') ?></div>
        <small class="text-muted">Surat Revisi</small>
      </div>
    </div>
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
        <?php if ($is_ketua): ?>
          <p class="small text-muted mb-3">Anda belum membentuk kelompok PKM. Segera bentuk tim dan pilih Dosen Pembimbing.</p>
          <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-navy btn-sm rounded-pill px-3">Bentuk Kelompok Sekarang</a>
        <?php else: ?>
          <p class="small text-muted mb-2">Menunggu undangan dari Ketua Kelompok PKM.</p>
          <div class="p-3 bg-light rounded-3 border small">
            NIM Anda: <strong class="font-monospace"><?= esc($mahasiswa['nim'] ?? '-') ?></strong> &bull; Prodi: <strong><?= esc($mahasiswa['program_studi'] ?? '-') ?></strong>
          </div>
        <?php endif; ?>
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
