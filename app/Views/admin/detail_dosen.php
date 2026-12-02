<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php $prefix = $routePrefix ?? 'admin'; ?>
<div class="d-flex justify-content-between align-items-center mb-4">
  <div>
    <h5 class="fw-bold mb-1"><?= esc($dosen['nama_lengkap']) ?></h5>
    <p class="text-muted small mb-0">NIP: <?= esc($dosen['nip'] ?? '-') ?> • <?= esc($dosen['email']) ?></p>
  </div>
  <a href="<?= base_url($prefix . '/dosen') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="clean-card p-3">
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>Kelompok &amp; Judul Proposal</th>
          <th>Skema</th>
          <th>Tgl Tugas</th>
          <th>Status Penugasan</th>
          <th>Status Surat Revisi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (! empty($tugas_peninjauan)): ?>
          <?php foreach ($tugas_peninjauan as $t): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark"><?= esc($t['judul_proposal']) ?></div>
                <small class="text-muted"><?= esc($t['nama_kelompok']) ?> (Ketua: <?= esc($t['nim_ketua']) ?>)</small>
              </td>
              <td><span class="badge-pastel badge-pastel-blue"><?= esc($t['jenis_pkm']) ?></span></td>
              <td class="small"><?= esc($t['tgl_penugasan']) ?></td>
              <td>
                <span class="badge-pastel <?= $t['status_penugasan'] === 'Selesai' ? 'badge-pastel-green' : 'badge-pastel-yellow' ?>">
                  <?= esc($t['status_penugasan']) ?>
                </span>
              </td>
              <td>
                <span class="badge-pastel badge-pastel-slate"><?= esc($t['status_surat_revisi']) ?></span>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada riwayat penugasan untuk dosen ini.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
