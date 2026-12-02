<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
  <div>
    <h5 class="fw-bold mb-1"><?= esc($tugas['judul_proposal']) ?></h5>
    <div class="d-flex flex-wrap gap-2 align-items-center small text-muted">
      <span class="badge-pastel badge-pastel-blue"><?= esc($tugas['jenis_pkm']) ?></span>
      <span><?= esc($tugas['nama_kelompok']) ?></span>
      <span>&bull;</span>
      <span>Pembimbing: <?= esc($tugas['nama_pembimbing'] ?? '-') ?></span>
    </div>
  </div>
  <a href="<?= base_url('dosen/peninjauan') ?>" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
    <i class="bi bi-arrow-left me-1"></i> Kembali
  </a>
</div>

<!-- Split-Screen 1 Tab: Kiri 60% Preview Docs | Kanan 40% Card 1 & Card 2 -->
<div class="row g-4 align-items-start">
  <!-- Kolom Kiri (~60%): Embed Preview Google Docs /preview -->
  <div class="col-lg-7">
    <div class="clean-card p-3">
      <div class="d-flex justify-content-between align-items-center pb-2 mb-3 border-bottom">
        <span class="fw-bold small text-dark">
          <i class="bi bi-file-earmark-richtext text-primary me-1"></i> Pratinjau Dokumen Proposal (Google Drive)
        </span>
        <a href="<?= esc($preview_docs['original_url'] ?? '#') ?>" target="_blank" rel="noopener" class="btn btn-sm btn-outline-navy rounded-pill px-3">
          <i class="bi bi-box-arrow-up-right me-1"></i> Buka di Tab Baru
        </a>
      </div>

      <?php if (! empty($preview_docs['embed_url'])): ?>
        <iframe
          src="<?= esc($preview_docs['embed_url']) ?>"
          class="docs-iframe-frame"
          title="Preview Dokumen Proposal PKM"
          allow="autoplay"
        ></iframe>
      <?php else: ?>
        <div class="p-5 text-center text-muted bg-light rounded-3">
          Tautan dokumen tidak dapat disematkan. Silakan klik tombol <strong>Buka di Tab Baru</strong>.
        </div>
      <?php endif; ?>
    </div>
  </div>

  <!-- Kolom Kanan (~40%): Card 1 Administrasi & Card 2 Substansi -->
  <div class="col-lg-5">
    <form
      action="<?= base_url('dosen/peninjauan/kirim-revisi/' . $tugas['id_peninjauan']) ?>"
      method="post"
      class="sipkm-form"
      data-confirm="Kirim Card 1 & Card 2 sebagai Surat Revisi Digital langsung ke Mahasiswa?"
    >
      <?= csrf_field() ?>

      <div class="clean-card hover-lift p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center mb-2">
          <h6 class="fw-bold mb-0 text-dark">
            <span class="badge-pastel badge-pastel-blue me-1">Card 1</span> Catatan Administrasi
          </h6>
          <span class="badge-pastel <?= $tugas['status_penugasan'] === 'Selesai' ? 'badge-pastel-green' : 'badge-pastel-yellow' ?>">
            <?= esc($tugas['status_penugasan']) ?>
          </span>
        </div>
        <p class="small text-muted mb-2">Kesesuaian margin, format huruf, halaman, dan lembar pengesahan.</p>
        <textarea
          name="catatan_administrasi"
          class="form-control"
          rows="5"
          placeholder="Tuliskan poin revisi administrasi secara jelas..."
          data-inline-validate="required"
          data-feedback-id="fbCatatanAdmin"
          required
        ><?= old('catatan_administrasi', $tugas['catatan_administrasi'] ?? '') ?></textarea>
        <div id="fbCatatanAdmin" class="inline-field-feedback"></div>
      </div>

      <div class="clean-card hover-lift p-4 mb-3">
        <h6 class="fw-bold mb-2 text-dark">
          <span class="badge-pastel badge-pastel-yellow me-1">Card 2</span> Catatan Substansi
        </h6>
        <p class="small text-muted mb-2">Kualitas gagasan, metode pelaksanaan, kebaruan, dan luaran PKM.</p>
        <textarea
          name="catatan_substansi"
          class="form-control"
          rows="6"
          placeholder="Tuliskan poin revisi substansi untuk mahasiswa..."
          data-inline-validate="required"
          data-feedback-id="fbCatatanSubs"
          required
        ><?= old('catatan_substansi', $tugas['catatan_substansi'] ?? '') ?></textarea>
        <div id="fbCatatanSubs" class="inline-field-feedback"></div>
      </div>

      <button type="submit" class="btn btn-gold w-100 py-2" data-loading-text="Mengirim Revisi...">
        <i class="bi bi-send-check-fill me-1"></i> Simpan &amp; Kirim Revisi ke Mahasiswa
      </button>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
