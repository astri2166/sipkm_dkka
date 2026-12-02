<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <h4 class="fw-bold text-dark mb-1">Halo, <?= esc($userName ?? 'Super Admin') ?>!</h4>
    <p class="text-muted mb-0 small">Kelola akun Administrator DKKA dan Dosen Pembimbing PKM Universitas Budi Luhur.</p>
  </div>
  <div class="d-flex gap-2">
    <a href="<?= base_url('superadmin/kelola-admin') ?>" class="btn btn-navy btn-sm px-3">
      <i class="bi bi-shield-check me-1"></i> Kelola Admin
    </a>
    <a href="<?= base_url('superadmin/kelola-pembimbing') ?>" class="btn btn-gold btn-sm px-3">
      <i class="bi bi-person-workspace me-1"></i> Kelola Pembimbing
    </a>
  </div>
</div>

<!-- KPI Stat Cards -->
<div class="row g-3 mb-4">
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-primary bg-opacity-10 text-primary">
        <i class="bi bi-shield-lock"></i>
      </div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_total_admin ?? 0) ?></div>
        <small class="text-muted">Total Akun Admin</small>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-success bg-opacity-10 text-success">
        <i class="bi bi-person-check"></i>
      </div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_aktif_admin ?? 0) ?></div>
        <small class="text-muted">Admin Aktif</small>
      </div>
    </div>
  </div>
  <div class="col-md-4">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-warning bg-opacity-15 text-warning">
        <i class="bi bi-person-workspace"></i>
      </div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($count_pembimbing ?? 0) ?></div>
        <small class="text-muted">Dosen Pembimbing</small>
      </div>
    </div>
  </div>
</div>

<div class="row g-4">
  <!-- Ringkasan Admin -->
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

  <!-- Ringkasan Pembimbing -->
  <div class="col-lg-6">
    <div class="clean-card p-4 h-100">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Kuota Dosen Pembimbing</h6>
        <a href="<?= base_url('superadmin/kelola-pembimbing') ?>" class="small text-decoration-none fw-semibold">Kelola &rarr;</a>
      </div>
      <div class="table-responsive">
        <table class="table clean-table mb-0">
          <thead>
            <tr>
              <th>Nama Pembimbing</th>
              <th>Terpakai</th>
              <th>Sisa Kuota</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach (array_slice($daftar_pembimbing ?? [], 0, 5) as $pb): ?>
              <tr>
                <td>
                  <div class="fw-semibold text-dark"><?= esc($pb['nama_lengkap']) ?></div>
                  <small class="text-muted">NIP: <?= esc($pb['nip']) ?></small>
                </td>
                <td><?= esc($pb['jumlah_bimbingan']) ?> / <?= esc($pb['kuota_maks']) ?></td>
                <td>
                  <span class="badge-pastel <?= $pb['sisa_kuota'] > 0 ? 'badge-pastel-green' : 'badge-pastel-red' ?>">
                    <?= $pb['sisa_kuota'] > 0 ? 'Sisa ' . $pb['sisa_kuota'] : 'Penuh' ?>
                  </span>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
