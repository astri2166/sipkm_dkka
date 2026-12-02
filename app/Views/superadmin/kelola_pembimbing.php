<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Kelola Dosen Pembimbing PKM</h5>
    <p class="text-muted small mb-0">Atur akun Dosen Pembimbing beserta batas kuota kelompok bimbingan (default 2 kelompok).</p>
  </div>
  <button type="button" class="btn btn-navy px-4" data-bs-toggle="modal" data-bs-target="#modalTambahPembimbing">
    <i class="bi bi-plus-lg me-1"></i> Tambah Pembimbing
  </button>
</div>

<div class="clean-card p-3">
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>NIP</th>
          <th>Nama &amp; Email</th>
          <th>Username</th>
          <th>Kuota Bimbingan</th>
          <th>Sisa Kuota</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($daftar_pembimbing ?? []) as $pb): ?>
          <tr>
            <td class="font-monospace small"><?= esc($pb['nip']) ?></td>
            <td>
              <div class="fw-semibold text-dark"><?= esc($pb['nama_lengkap']) ?></div>
              <small class="text-muted"><?= esc($pb['email']) ?></small>
            </td>
            <td class="small"><?= esc($pb['username']) ?></td>
            <td><strong><?= esc($pb['jumlah_bimbingan']) ?></strong> / <?= esc($pb['kuota_maks']) ?> kelompok</td>
            <td>
              <span class="badge-pastel <?= $pb['sisa_kuota'] > 0 ? 'badge-pastel-green' : 'badge-pastel-red' ?>">
                <?= $pb['sisa_kuota'] > 0 ? 'Tersedia ' . $pb['sisa_kuota'] : 'Penuh' ?>
              </span>
            </td>
            <td>
              <span class="badge-pastel <?= $pb['status_akun'] === 'Aktif' ? 'badge-pastel-green' : 'badge-pastel-red' ?>">
                <?= esc($pb['status_akun']) ?>
              </span>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <button
                  type="button"
                  class="btn btn-sm btn-light border btn-edit-pb"
                  data-bs-toggle="modal"
                  data-bs-target="#modalEditPembimbing"
                  data-id="<?= esc($pb['id_user']) ?>"
                  data-nip="<?= esc($pb['nip']) ?>"
                  data-nama="<?= esc($pb['nama_lengkap']) ?>"
                  data-username="<?= esc($pb['username']) ?>"
                  data-email="<?= esc($pb['email']) ?>"
                  data-kuota="<?= esc($pb['kuota_maks']) ?>"
                ><i class="bi bi-pencil"></i></button>
                <a href="<?= base_url('superadmin/pembimbing/toggle-status/' . $pb['id_user']) ?>" class="btn btn-sm btn-light border" title="Ubah Status">
                  <i class="bi bi-power"></i>
                </a>
                <a href="<?= base_url('superadmin/pembimbing/hapus/' . $pb['id_user']) ?>" class="btn btn-sm btn-outline-danger" data-confirm="Hapus Dosen Pembimbing ini?">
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

<!-- Modal Tambah Pembimbing -->
<div class="modal fade" id="modalTambahPembimbing" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Tambah Dosen Pembimbing</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('superadmin/pembimbing/tambah') ?>" method="post" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">NIP</label>
              <input type="text" name="nip" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Kuota Maksimal Kelompok</label>
              <input type="number" name="kuota_bimbingan" class="form-control" value="2" min="1" max="10" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Nama Lengkap &amp; Gelar</label>
              <input type="text" name="nama_lengkap" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Username</label>
              <input type="text" name="username" class="form-control" required>
            </div>
            <div class="col-md-6">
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

<!-- Modal Edit Pembimbing -->
<div class="modal fade" id="modalEditPembimbing" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Edit Dosen Pembimbing</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEditPembimbing" method="post" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">NIP</label>
              <input type="text" name="nip" id="editPbNip" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Kuota Maksimal Kelompok</label>
              <input type="number" name="kuota_bimbingan" id="editPbKuota" class="form-control" min="1" max="10" required>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Nama Lengkap &amp; Gelar</label>
              <input type="text" name="nama_lengkap" id="editPbNama" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Username</label>
              <input type="text" name="username" id="editPbUser" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" name="email" id="editPbEmail" class="form-control" required>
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
document.querySelectorAll('.btn-edit-pb').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.getElementById('formEditPembimbing').action = '<?= base_url('superadmin/pembimbing/edit') ?>/' + btn.dataset.id;
    document.getElementById('editPbNip').value   = btn.dataset.nip || '';
    document.getElementById('editPbNama').value  = btn.dataset.nama || '';
    document.getElementById('editPbUser').value  = btn.dataset.username || '';
    document.getElementById('editPbEmail').value = btn.dataset.email || '';
    document.getElementById('editPbKuota').value = btn.dataset.kuota || 2;
  });
});
</script>
<?= $this->endSection() ?>
