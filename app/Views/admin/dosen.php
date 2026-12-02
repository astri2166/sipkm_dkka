<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php $prefix = $routePrefix ?? 'admin'; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Kelola Dosen Peninjau</h5>
    <p class="text-muted small mb-0">Akun penilai administrasi dan substansi proposal PKM.</p>
  </div>
  <button type="button" class="btn btn-navy px-4" data-bs-toggle="modal" data-bs-target="#modalTambahDosen">
    <i class="bi bi-plus-lg me-1"></i> Tambah Dosen Peninjau
  </button>
</div>

<div class="clean-card p-3">
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>NIP</th>
          <th>Nama &amp; Email</th>
          <th>Pending</th>
          <th>Selesai</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($daftar_dosen ?? []) as $d): ?>
          <tr>
            <td class="font-monospace small"><?= esc($d['nip'] ?? '-') ?></td>
            <td>
              <div class="fw-semibold text-dark"><?= esc($d['nama_lengkap']) ?></div>
              <small class="text-muted"><?= esc($d['email']) ?></small>
            </td>
            <td><span class="badge-pastel badge-pastel-yellow"><?= esc($d['tugas_pending'] ?? 0) ?></span></td>
            <td><span class="badge-pastel badge-pastel-green"><?= esc($d['tugas_selesai'] ?? 0) ?></span></td>
            <td>
              <span class="badge-pastel <?= $d['status_akun'] === 'Aktif' ? 'badge-pastel-green' : 'badge-pastel-red' ?>">
                <?= esc($d['status_akun']) ?>
              </span>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <a href="<?= base_url($prefix . '/dosen/detail/' . $d['id_user']) ?>" class="btn btn-sm btn-light border" title="Histori Tugas">
                  <i class="bi bi-clock-history"></i>
                </a>
                <button
                  type="button"
                  class="btn btn-sm btn-light border btn-edit-dosen"
                  data-bs-toggle="modal"
                  data-bs-target="#modalEditDosen"
                  data-id="<?= esc($d['id_user']) ?>"
                  data-nip="<?= esc($d['nip'] ?? '') ?>"
                  data-nama="<?= esc($d['nama_lengkap']) ?>"
                  data-username="<?= esc($d['username']) ?>"
                  data-email="<?= esc($d['email']) ?>"
                ><i class="bi bi-pencil"></i></button>
                <a href="<?= base_url($prefix . '/dosen/toggle-status/' . $d['id_user']) ?>" class="btn btn-sm btn-light border" title="Toggle Status">
                  <i class="bi bi-power"></i>
                </a>
                <a href="<?= base_url($prefix . '/dosen/hapus/' . $d['id_user']) ?>" class="btn btn-sm btn-outline-danger" data-confirm="Hapus akun Dosen Peninjau ini?">
                  <i class="bi bi-trash"></i>
                </a>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Tambah Dosen -->
<div class="modal fade" id="modalTambahDosen" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Tambah Dosen Peninjau</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url($prefix . '/dosen/tambah') ?>" method="post" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">NIP</label>
              <input type="text" name="nip" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Nama Lengkap &amp; Gelar</label>
              <input type="text" name="nama_lengkap" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Password</label>
              <input type="password" name="password" class="form-control" minlength="6" required>
            </div>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-navy rounded-pill px-4" data-loading-text="Menyimpan...">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Dosen -->
<div class="modal fade" id="modalEditDosen" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Edit Dosen Peninjau</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEditDosen" method="post" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">NIP</label>
              <input type="text" name="nip" id="editDosenNip" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Username</label>
              <input type="text" name="username" id="editDosenUser" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Nama Lengkap &amp; Gelar</label>
              <input type="text" name="nama_lengkap" id="editDosenNama" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" name="email" id="editDosenEmail" class="form-control" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Password Baru (opsional)</label>
              <input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tidak diubah">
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
document.querySelectorAll('.btn-edit-dosen').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.getElementById('formEditDosen').action = '<?= base_url($prefix . '/dosen/edit') ?>/' + btn.dataset.id;
    document.getElementById('editDosenNip').value   = btn.dataset.nip || '';
    document.getElementById('editDosenNama').value  = btn.dataset.nama || '';
    document.getElementById('editDosenUser').value  = btn.dataset.username || '';
    document.getElementById('editDosenEmail').value = btn.dataset.email || '';
  });
});
</script>
<?= $this->endSection() ?>
