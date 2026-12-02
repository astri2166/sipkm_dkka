<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php $prefix = $routePrefix ?? 'admin'; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Kelola Papan Informasi Lomba</h5>
    <p class="text-muted small mb-0">Publikasikan dan kelola informasi kompetisi mahasiswa di halaman depan publik.</p>
  </div>
  <button type="button" class="btn btn-navy px-4" data-bs-toggle="modal" data-bs-target="#modalTambahLomba">
    <i class="bi bi-plus-lg me-1"></i> Tambah Info Lomba
  </button>
</div>

<div class="clean-card p-3">
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>Judul Lomba</th>
          <th>Kategori</th>
          <th>Timeline</th>
          <th>Pengunggah</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (! empty($daftar_lomba)): ?>
          <?php foreach ($daftar_lomba as $l): ?>
            <tr>
              <td>
                <div class="fw-semibold text-dark"><?= esc($l['judul_lomba']) ?></div>
                <small class="text-muted"><?= ! empty($l['poster_banner']) ? 'Poster terlampir' : 'Tanpa poster' ?></small>
              </td>
              <td><span class="badge-pastel badge-pastel-blue"><?= esc($l['kategori_lomba']) ?></span></td>
              <td class="small"><?= esc($l['timeline_mulai']) ?> s/d <?= esc($l['timeline_selesai']) ?></td>
              <td class="small"><?= esc($l['nama_admin'] ?? 'Admin DKKA') ?></td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <button
                    type="button"
                    class="btn btn-sm btn-light border btn-edit-lomba"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEditLomba"
                    data-id="<?= esc($l['id_lomba']) ?>"
                    data-judul="<?= esc($l['judul_lomba']) ?>"
                    data-kategori="<?= esc($l['kategori_lomba']) ?>"
                    data-mulai="<?= esc($l['timeline_mulai']) ?>"
                    data-selesai="<?= esc($l['timeline_selesai']) ?>"
                    data-deskripsi="<?= esc($l['deskripsi_lomba']) ?>"
                  ><i class="bi bi-pencil"></i></button>
                  <a href="<?= base_url($prefix . '/lomba/hapus/' . $l['id_lomba']) ?>" class="btn btn-sm btn-outline-danger" data-confirm="Hapus informasi lomba ini?">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada informasi lomba.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Lomba -->
<div class="modal fade" id="modalTambahLomba" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Publikasikan Lomba Baru</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url($prefix . '/lomba/tambah') ?>" method="post" enctype="multipart/form-data" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Judul Lomba</label>
              <input type="text" name="judul_lomba" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Kategori</label>
              <input type="text" name="kategori_lomba" class="form-control" placeholder="cth: PKM & Karya Ilmiah" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Tanggal Mulai</label>
              <input type="date" name="timeline_mulai" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Tenggat Pendaftaran</label>
              <input type="date" name="timeline_selesai" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Poster Banner (JPG/PNG/WEBP, maks. 2MB)</label>
              <input type="file" name="poster" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Deskripsi &amp; Ketentuan</label>
              <textarea name="deskripsi_lomba" class="form-control" rows="4" required></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-navy rounded-pill px-4" data-loading-text="Mempublikasikan...">Publikasikan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Lomba -->
<div class="modal fade" id="modalEditLomba" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Edit Informasi Lomba</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEditLomba" method="post" enctype="multipart/form-data" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-8">
              <label class="form-label small fw-semibold">Judul Lomba</label>
              <input type="text" name="judul_lomba" id="editLombaJudul" class="form-control" required>
            </div>
            <div class="col-md-4">
              <label class="form-label small fw-semibold">Kategori</label>
              <input type="text" name="kategori_lomba" id="editLombaKat" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Tanggal Mulai</label>
              <input type="date" name="timeline_mulai" id="editLombaMulai" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Tenggat Pendaftaran</label>
              <input type="date" name="timeline_selesai" id="editLombaSelesai" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Ganti Poster Banner (opsional, maks. 2MB)</label>
              <input type="file" name="poster" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Deskripsi &amp; Ketentuan</label>
              <textarea name="deskripsi_lomba" id="editLombaDesc" class="form-control" rows="4" required></textarea>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-navy rounded-pill px-4" data-loading-text="Memperbarui...">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
document.querySelectorAll('.btn-edit-lomba').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.getElementById('formEditLomba').action    = '<?= base_url($prefix . '/lomba/edit') ?>/' + btn.dataset.id;
    document.getElementById('editLombaJudul').value    = btn.dataset.judul || '';
    document.getElementById('editLombaKat').value      = btn.dataset.kategori || '';
    document.getElementById('editLombaMulai').value    = btn.dataset.mulai || '';
    document.getElementById('editLombaSelesai').value  = btn.dataset.selesai || '';
    document.getElementById('editLombaDesc').value     = btn.dataset.deskripsi || '';
  });
});
</script>
<?= $this->endSection() ?>
