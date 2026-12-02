<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Kelompok Bimbingan &amp; Pengesahan Surat Revisi</h5>
    <p class="text-muted small mb-0">Kuota bimbingan terpakai: <strong><?= esc($jumlah_bimbingan ?? 0) ?> / <?= esc($kuota_maks ?? 2) ?></strong> kelompok.</p>
  </div>
  <form method="get" action="<?= base_url('pembimbing/bimbingan') ?>" class="d-flex gap-2">
    <select name="status" class="form-select form-select-sm" style="width: 220px;">
      <option value="">Semua Status Surat Revisi</option>
      <?php foreach (['Belum Ada', 'Tersedia', 'Menunggu TTD Pembimbing', 'Disetujui & Ber-TTD'] as $st): ?>
        <option value="<?= $st ?>" <?= ($status_filter ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-navy btn-sm px-3">Filter</button>
  </form>
</div>

<div class="clean-card p-3">
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>Kelompok PKM</th>
          <th>Proposal</th>
          <th>Status Proposal</th>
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
                <div class="fw-bold text-dark"><?= esc($b['nama_kelompok']) ?></div>
                <small class="text-muted">Ketua: <?= esc($b['nama_ketua'] ?? '-') ?> &bull; <?= count($b['anggota'] ?? []) ?> anggota</small>
              </td>
              <td>
                <?php if (! empty($b['judul_proposal'])): ?>
                  <div class="fw-semibold text-dark small text-truncate" style="max-width: 260px;"><?= esc($b['judul_proposal']) ?></div>
                  <small class="text-muted"><?= esc($b['jenis_pkm']) ?></small>
                <?php else: ?>
                  <small class="text-muted">Belum diajukan</small>
                <?php endif; ?>
              </td>
              <td>
                <span class="badge-pastel badge-pastel-blue"><?= esc($b['status_proposal'] ?? 'Belum Ada') ?></span>
              </td>
              <td>
                <span class="badge-pastel <?= $clsSurat ?>"><?= esc($stSurat) ?></span>
              </td>
              <td class="text-end">
                <?php if (! empty($b['id_peninjauan']) && in_array($stSurat, ['Tersedia', 'Menunggu TTD Pembimbing', 'Disetujui & Ber-TTD'], true)): ?>
                  <a href="<?= base_url('pembimbing/surat-revisi/detail/' . $b['id_peninjauan']) ?>" class="btn btn-sm <?= $stSurat === 'Menunggu TTD Pembimbing' ? 'btn-gold' : 'btn-outline-navy' ?> rounded-pill px-3">
                    <i class="bi bi-pen me-1"></i> <?= $stSurat === 'Menunggu TTD Pembimbing' ? 'Periksa & Bubuhkan TTD' : 'Detail Surat Revisi' ?>
                  </a>
                <?php else: ?>
                  <span class="small text-muted">Menunggu review Peninjau</span>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada data kelompok bimbingan.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
