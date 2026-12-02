<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Manajemen Akun Administrator</h5>
    <p class="text-muted small mb-0">Tambah, perbarui, atau nonaktifkan akun Admin DKKA.</p>
  </div>
  <button type="button" class="btn btn-navy px-4" data-bs-toggle="modal" data-bs-target="#modalTambahAdmin">
    <i class="bi bi-plus-lg me-1"></i> Tambah Admin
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
          <th>Jabatan</th>
          <th>Status</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach (($daftar_admin ?? []) as $adm): ?>
          <tr>
            <td class="font-monospace small"><?= esc($adm['nip'] ?? '-') ?></td>
            <td>
              <div class="fw-semibold text-dark"><?= esc($adm['nama_lengkap']) ?></div>
              <small class="text-muted"><?= esc($adm['email']) ?></small>
            </td>
            <td class="small"><?= esc($adm['username']) ?></td>
            <td><span class="badge-pastel badge-pastel-blue"><?= esc($adm['jabatan'] ?? $adm['role']) ?></span></td>
            <td>
              <span class="badge-pastel <?= $adm['status_akun'] === 'Aktif' ? 'badge-pastel-green' : 'badge-pastel-red' ?>">
                <?= esc($adm['status_akun']) ?>
              </span>
            </td>
            <td class="text-end">
              <div class="d-inline-flex gap-1">
                <button
                  type="button"
                  class="btn btn-sm btn-light border btn-edit-admin"
                  data-bs-toggle="modal"
                  data-bs-target="#modalEditAdmin"
                  data-id="<?= esc($adm['id_user']) ?>"
                  data-nip="<?= esc($adm['nip'] ?? '') ?>"
                  data-nama="<?= esc($adm['nama_lengkap']) ?>"
                  data-jabatan="<?= esc($adm['jabatan'] ?? 'Admin DKKA') ?>"
                  data-username="<?= esc($adm['username']) ?>"
                  data-email="<?= esc($adm['email']) ?>"
                  title="Edit"
                ><i class="bi bi-pencil"></i></button>
                <a href="<?= base_url('superadmin/admin/toggle-status/' . $adm['id_user']) ?>" class="btn btn-sm btn-light border" title="Ubah Status">
                  <i class="bi bi-power"></i>
                </a>
                <a href="<?= base_url('superadmin/admin/hapus/' . $adm['id_user']) ?>" class="btn btn-sm btn-outline-danger" data-confirm="Hapus akun administrator ini?" title="Hapus">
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

<!-- Modal Tambah Admin -->
<div class="modal fade" id="modalTambahAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Tambah Administrator Baru</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form action="<?= base_url('superadmin/admin/tambah') ?>" method="post" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">NIP</label>
              <input type="text" name="nip" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Jabatan</label>
              <select name="jabatan" class="form-select" required>
                <option value="Admin DKKA">Admin DKKA</option>
                <option value="Super Admin DKKA">Super Admin DKKA</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Nama Lengkap</label>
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
          <button type="submit" class="btn btn-navy rounded-pill px-4" data-loading-text="Menyimpan...">Simpan Admin</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit Admin -->
<div class="modal fade" id="modalEditAdmin" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Edit Akun Administrator</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEditAdmin" method="post" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="row g-3">
            <div class="col-md-6">
              <label class="form-label small fw-semibold">NIP</label>
              <input type="text" name="nip" id="editAdmNip" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Jabatan</label>
              <select name="jabatan" id="editAdmJabatan" class="form-select" required>
                <option value="Admin DKKA">Admin DKKA</option>
                <option value="Super Admin DKKA">Super Admin DKKA</option>
              </select>
            </div>
            <div class="col-12">
              <label class="form-label small fw-semibold">Nama Lengkap</label>
              <input type="text" name="nama_lengkap" id="editAdmNama" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Username</label>
              <input type="text" name="username" id="editAdmUser" class="form-control" required>
            </div>
            <div class="col-md-6">
              <label class="form-label small fw-semibold">Email</label>
              <input type="email" name="email" id="editAdmEmail" class="form-control" required>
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
document.querySelectorAll('.btn-edit-admin').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.getElementById('formEditAdmin').action = '<?= base_url('superadmin/admin/edit') ?>/' + btn.dataset.id;
    document.getElementById('editAdmNip').value     = btn.dataset.nip || '';
    document.getElementById('editAdmNama').value    = btn.dataset.nama || '';
    document.getElementById('editAdmJabatan').value = btn.dataset.jabatan || 'Admin DKKA';
    document.getElementById('editAdmUser').value    = btn.dataset.username || '';
    document.getElementById('editAdmEmail').value   = btn.dataset.email || '';
  });
});
</script>
<?= $this->endSection() ?>
