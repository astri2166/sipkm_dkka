<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Pemeriksaan Hasil Revisi &amp; Pengesahan Surat</h5>
    <p class="text-muted small mb-0"><?= esc($detail['nama_kelompok']) ?> &bull; <?= esc($detail['jenis_pkm']) ?></p>
  </div>
  <a href="<?= base_url('pembimbing/bimbingan') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<div class="row g-4">
  <!-- Kolom Kiri: Pratinjau Surat Revisi & Dokumen Mahasiswa -->
  <div class="col-lg-6">
    <div class="clean-card p-4 mb-4">
      <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
        <h6 class="fw-bold mb-0">Pratinjau Surat Revisi Digital</h6>
        <?php
          $stSurat  = $detail['status_surat_revisi'] ?? 'Belum Ada';
          $clsSurat = $stSurat === 'Disetujui & Ber-TTD' ? 'badge-pastel-green' : ($stSurat === 'Menunggu TTD Pembimbing' ? 'badge-pastel-yellow' : 'badge-pastel-blue');
        ?>
        <span class="badge-pastel <?= $clsSurat ?>"><?= esc($stSurat) ?></span>
      </div>

      <div class="mb-3">
        <small class="text-muted d-block">Judul Proposal</small>
        <div class="fw-semibold text-dark"><?= esc($detail['judul_proposal']) ?></div>
      </div>

      <div class="mb-3">
        <small class="text-muted d-block">Dosen Peninjau</small>
        <div class="small fw-semibold"><?= esc($detail['nama_peninjau'] ?? '-') ?></div>
      </div>

      <div class="mb-3">
        <?= view('partials/hasil_peninjauan_cards', [
            'prefixId'        => 'pbDetail',
            'tabMode'         => true,
            'jenisPkm'        => $detail['jenis_pkm'] ?? 'PKM-RE',
            'catatanAdminRaw' => $detail['catatan_administrasi'] ?? '',
            'catatanSubsRaw'  => $detail['catatan_substansi'] ?? '',
        ]) ?>
      </div>

      <?php
        $linkRevisiMhs = trim((string) ($detail['tautan_proposal_revisi'] ?? ''));
        $linkAwalMhs   = trim((string) ($detail['tautan_google_docs'] ?? ''));
      ?>
      <div class="d-flex flex-wrap gap-2">
        <?php if ($linkRevisiMhs !== ''): ?>
          <a href="<?= esc($linkRevisiMhs) ?>" target="_blank" rel="noopener" class="btn btn-navy btn-sm rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Google Drive Hasil Revisi
          </a>
          <a href="<?= esc($linkAwalMhs) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
            <i class="bi bi-clock-history me-1"></i> Proposal Awal
          </a>
        <?php else: ?>
          <a href="<?= esc($linkAwalMhs) ?>" target="_blank" rel="noopener" class="btn btn-outline-navy btn-sm rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Google Drive Proposal
          </a>
        <?php endif; ?>
      </div>
    </div>

    <?php if (! empty($preview_docs['embed_url'])): ?>
      <div class="clean-card p-3">
        <div class="small fw-bold mb-2">
          <?= $linkRevisiMhs !== '' ? 'Pratinjau Dokumen Hasil Revisi Mahasiswa (Google Drive)' : 'Pratinjau Dokumen Proposal Awal (Belum ada unggahan revisi terpisah)' ?>
        </div>
        <iframe src="<?= esc($preview_docs['embed_url']) ?>" class="w-100 rounded-3 border" style="height: 360px;" title="Preview Google Drive Mahasiswa"></iframe>
      </div>
    <?php endif; ?>
  </div>

  <!-- Kolom Kanan: Panel TTD Digital (HTML5 Canvas / Upload PNG) -->
  <div class="col-lg-6">
    <div class="clean-card p-4">
      <h6 class="fw-bold mb-1"><i class="bi bi-vector-pen text-primary me-1"></i> Panel Pengesahan TTD Digital</h6>
      <p class="small text-muted mb-3">Periksa perbaikan proposal di Google Drive sebelum membubuhkan tanda tangan digital.</p>

      <?php if ($stSurat === 'Disetujui & Ber-TTD'): ?>
        <div class="p-4 bg-light rounded-3 border text-center">
          <span class="badge-pastel badge-pastel-green mb-3"><i class="bi bi-patch-check-fill"></i> Disahkan pada <?= esc($detail['tgl_ttd_pembimbing']) ?></span>
          <?php if (! empty($detail['ttd_pembimbing'])): ?>
            <div class="bg-white p-3 rounded-3 border d-inline-block">
              <img src="<?= esc($detail['ttd_pembimbing']) ?>" alt="TTD Pembimbing" style="max-height: 120px; max-width: 260px;">
            </div>
          <?php endif; ?>
          <p class="small text-muted mt-3 mb-0">Surat revisi ber-TTD telah dikirim ke Mahasiswa untuk diunduh sebagai PDF.</p>
        </div>

      <?php elseif ($stSurat === 'Menunggu TTD Pembimbing'): ?>
        <form action="<?= base_url('pembimbing/surat-revisi/ttd/' . $detail['id_peninjauan']) ?>" method="post" enctype="multipart/form-data" class="sipkm-form" id="formTtdDigital">
          <?= csrf_field() ?>
          <input type="hidden" name="ttd_pembimbing" id="ttdPembimbingInput" value="">

          <div class="mb-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <label class="form-label small fw-semibold mb-0">Opsi 1: Tanda Tangan Langsung di Canvas</label>
              <button type="button" id="clearSignatureBtn" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-eraser me-1"></i> Hapus / Ulangi
              </button>
            </div>
            <div class="signature-pad-wrap">
              <canvas id="signatureCanvas"></canvas>
            </div>
            <small class="text-muted">Gunakan mouse atau layar sentuh untuk menggambar tanda tangan.</small>
          </div>

          <div class="mb-3">
            <label for="ttdFileInput" class="form-label small fw-semibold">Opsi 2 (Alternatif): Unggah Gambar PNG TTD (maks. 1MB)</label>
            <input type="file" name="ttd_file" id="ttdFileInput" class="form-control" accept="image/png">
          </div>

          <div class="form-check p-3 bg-light rounded-3 border mb-4">
            <input class="form-check-input ms-0 me-2" type="checkbox" name="persetujuan_revisi" id="chkPersetujuan" value="1" required>
            <label class="form-check-label small fw-medium" for="chkPersetujuan">
              Saya telah memeriksa revisi dan menyetujui surat revisi ini.
            </label>
          </div>

          <button type="submit" class="btn btn-gold w-100 py-2" data-loading-text="Menyimpan TTD...">
            <i class="bi bi-patch-check-fill me-1"></i> Sahkan &amp; Kirim ke Mahasiswa
          </button>
        </form>

      <?php else: ?>
        <div class="alert alert-light border small text-muted mb-0">
          Menunggu Ketua Kelompok mengajukan pengesahan TTD setelah selesai merevisi proposal di Google Drive.
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
