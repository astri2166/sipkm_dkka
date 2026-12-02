<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="greeting-banner mb-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
  <div>
    <h4 class="fw-bold text-dark mb-1">Halo, <?= esc($userName ?? 'Dosen Pembimbing') ?>!</h4>
    <p class="text-muted small mb-0">
      Anda membimbing <strong><?= esc($jumlah_bimbingan ?? 0) ?> / <?= esc($kuota_maks ?? 2) ?></strong> kelompok PKM dan terdapat
      <strong><?= esc($menunggu_ttd ?? 0) ?></strong> pengajuan TTD surat revisi.
    </p>
  </div>
  <a href="<?= base_url('pembimbing/bimbingan') ?>" class="btn btn-navy btn-sm px-4">
    <i class="bi bi-vector-pen me-1"></i> Kelola Bimbingan &amp; TTD
  </a>
</div>

<div class="row g-3 mb-4">
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-primary bg-opacity-10 text-primary"><i class="bi bi-people"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($jumlah_bimbingan ?? 0) ?></div>
        <small class="text-muted">Kelompok Bimbingan</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-info bg-opacity-10 text-info"><i class="bi bi-pie-chart"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($sisa_kuota ?? 0) ?> / <?= esc($kuota_maks ?? 2) ?></div>
        <small class="text-muted">Sisa Kuota</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-warning bg-opacity-15 text-warning"><i class="bi bi-pen"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($menunggu_ttd ?? 0) ?></div>
        <small class="text-muted">Menunggu TTD</small>
      </div>
    </div>
  </div>
  <div class="col-6 col-xl-3">
    <div class="kpi-card">
      <div class="kpi-icon-box bg-success bg-opacity-10 text-success"><i class="bi bi-patch-check"></i></div>
      <div>
        <div class="fs-3 fw-bold lh-1"><?= esc($sudah_ttd ?? 0) ?></div>
        <small class="text-muted">Sudah Ber-TTD</small>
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
