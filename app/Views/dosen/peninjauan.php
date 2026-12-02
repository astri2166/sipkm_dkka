<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Peninjauan Proposal PKM</h5>
    <p class="text-muted small mb-0">Buka evaluasi 1-tab untuk membaca proposal dan mengirim Card Revisi langsung ke mahasiswa.</p>
  </div>
</div>

<div class="clean-card p-3 mb-4">
  <form method="get" action="<?= base_url('dosen/peninjauan') ?>" class="row g-2 align-items-center" data-skeleton-target="dosenPeninjauanTable" data-skeleton-box="dosenPeninjauanSkeleton">
    <div class="col-md-5">
      <input type="text" name="search" class="form-control" placeholder="Cari judul proposal, kelompok, atau NIM..." value="<?= esc($search ?? '') ?>">
    </div>
    <div class="col-md-3">
      <select name="status" class="form-select">
        <option value="">Semua Status</option>
        <option value="Belum Ditinjau" <?= ($status_filter ?? '') === 'Belum Ditinjau' ? 'selected' : '' ?>>Belum Ditinjau</option>
        <option value="Selesai" <?= ($status_filter ?? '') === 'Selesai' ? 'selected' : '' ?>>Selesai</option>
      </select>
    </div>
    <div class="col-md-2">
      <select name="skema" class="form-select">
        <option value="">Semua Skema</option>
        <?php foreach (['PKM-RE','PKM-RSH','PKM-K','PKM-PM','PKM-PI','PKM-KC','PKM-KI','PKM-VGK','PKM-GFT','PKM-AI'] as $sk): ?>
          <option value="<?= $sk ?>" <?= ($skema_filter ?? '') === $sk ? 'selected' : '' ?>><?= $sk ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="col-md-2 d-grid">
      <button type="submit" class="btn btn-navy">Terapkan</button>
    </div>
  </form>
</div>

<div id="dosenPeninjauanSkeleton" class="clean-card p-4 d-none">
  <?php for ($r = 0; $r < 4; $r++): ?>
    <div class="skeleton-shimmer skeleton-line mb-3" style="height: 22px;"></div>
  <?php endfor; ?>
</div>

<div class="clean-card p-3" id="dosenPeninjauanTable">
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>Proposal &amp; Tim</th>
          <th>Skema</th>
          <th>Tgl Tugas</th>
          <th>Status Penugasan</th>
          <th>Surat Revisi</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (! empty($daftar_tugas)): ?>
          <?php foreach ($daftar_tugas as $t): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark"><?= esc($t['judul_proposal']) ?></div>
                <small class="text-muted"><?= esc($t['nama_kelompok']) ?> &bull; Ketua: <?= esc($t['nama_ketua'] ?? '-') ?></small>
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
              <td class="text-end">
                <a href="<?= base_url('dosen/peninjauan/detail/' . $t['id_peninjauan']) ?>" class="btn btn-sm btn-navy rounded-pill px-3">
                  <i class="bi bi-layout-split me-1"></i> <?= $t['status_penugasan'] === 'Selesai' ? 'Lihat Evaluasi' : 'Tinjau Sekarang' ?>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="6" class="text-center py-4 text-muted small">Tidak ada data penugasan peninjauan.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
