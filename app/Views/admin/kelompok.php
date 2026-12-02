<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php $prefix = $routePrefix ?? 'admin'; ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Kelola Kelompok PKM</h5>
    <p class="text-muted small mb-0">Kelola susunan kelompok, Dosen Pembimbing, dan reset password akun mahasiswa.</p>
  </div>
  <form method="get" action="<?= base_url($prefix . '/kelompok') ?>" class="d-flex flex-wrap gap-2" data-skeleton-target="adminKelompokTable" data-skeleton-box="adminKelompokSkeleton">
    <input type="text" name="periode" class="form-control form-control-sm" placeholder="Periode (cth: 2026)" value="<?= esc($filter_periode ?? '') ?>" style="width: 140px;">
    <select name="skema" class="form-select form-select-sm" style="width: 150px;">
      <option value="">Semua Skema</option>
      <?php foreach (['PKM-RE','PKM-RSH','PKM-K','PKM-PM','PKM-PI','PKM-KC','PKM-KI','PKM-VGK','PKM-GFT','PKM-AI'] as $sk): ?>
        <option value="<?= $sk ?>" <?= ($filter_skema ?? '') === $sk ? 'selected' : '' ?>><?= $sk ?></option>
      <?php endforeach; ?>
    </select>
    <button type="submit" class="btn btn-navy btn-sm px-3">Filter</button>
  </form>
</div>

<div id="adminKelompokSkeleton" class="clean-card p-4 d-none">
  <?php for ($r = 0; $r < 4; $r++): ?>
    <div class="skeleton-shimmer skeleton-line mb-3" style="height: 22px;"></div>
  <?php endfor; ?>
</div>

<div class="clean-card p-3" id="adminKelompokTable">
  <div class="table-responsive">
    <table class="table clean-table mb-0">
      <thead>
        <tr>
          <th>Nama Kelompok</th>
          <th>Ketua &amp; Anggota</th>
          <th>Dosen Pembimbing</th>
          <th>Proposal</th>
          <th class="text-end">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php if (! empty($daftar_kelompok)): ?>
          <?php foreach ($daftar_kelompok as $k): ?>
            <tr>
              <td>
                <div class="fw-bold text-dark"><?= esc($k['nama_kelompok']) ?></div>
                <small class="text-muted">Periode <?= esc($k['tahun_periode']) ?></small>
              </td>
              <td>
                <div class="small fw-semibold text-dark"><?= esc($k['nama_ketua'] ?? '-') ?> <span class="text-muted">(<?= esc($k['nim_ketua']) ?>)</span></div>
                <small class="text-muted"><?= esc($k['jumlah_anggota']) ?> anggota</small>
              </td>
              <td>
                <div class="small fw-semibold text-dark"><?= esc($k['nama_pembimbing'] ?? '-') ?></div>
                <small class="text-muted">NIP: <?= esc($k['nip_pembimbing'] ?? '-') ?></small>
              </td>
              <td>
                <?php if (! empty($k['judul_proposal'])): ?>
                  <span class="badge-pastel badge-pastel-blue"><?= esc($k['jenis_pkm']) ?></span>
                  <span class="badge-pastel badge-pastel-slate"><?= esc($k['status_proposal']) ?></span>
                <?php else: ?>
                  <span class="badge-pastel badge-pastel-slate">Belum Unggah</span>
                <?php endif; ?>
              </td>
              <td class="text-end">
                <div class="d-inline-flex gap-1">
                  <button
                    type="button"
                    class="btn btn-sm btn-light border btn-lihat-anggota"
                    data-bs-toggle="modal"
                    data-bs-target="#modalAnggotaKelompok"
                    data-nama="<?= esc($k['nama_kelompok']) ?>"
                    data-anggota='<?= json_encode($k['anggota'] ?? [], JSON_HEX_APOS | JSON_HEX_QUOT) ?>'
                    title="Anggota & Reset Password"
                  ><i class="bi bi-people"></i></button>
                  <button
                    type="button"
                    class="btn btn-sm btn-light border btn-edit-kelompok"
                    data-bs-toggle="modal"
                    data-bs-target="#modalEditKelompok"
                    data-id="<?= esc($k['id_kelompok']) ?>"
                    data-nama="<?= esc($k['nama_kelompok']) ?>"
                    data-periode="<?= esc($k['tahun_periode']) ?>"
                    data-pembimbing="<?= esc($k['id_user']) ?>"
                    title="Edit Kelompok & Pembimbing"
                  ><i class="bi bi-pencil"></i></button>
                  <a href="<?= base_url($prefix . '/kelompok/hapus/' . $k['id_kelompok']) ?>" class="btn btn-sm btn-outline-danger" data-confirm="Bubarkan kelompok ini? Seluruh anggota akan dikembalikan menjadi Member bebas." title="Bubarkan">
                    <i class="bi bi-trash"></i>
                  </a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        <?php else: ?>
          <tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada kelompok PKM terdaftar.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>
</div>

<!-- Modal Edit Kelompok & Ganti Pembimbing -->
<div class="modal fade" id="modalEditKelompok" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Edit Kelompok &amp; Dosen Pembimbing</h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <form id="formEditKelompok" method="post" class="sipkm-form">
        <?= csrf_field() ?>
        <div class="modal-body p-4">
          <div class="mb-3">
            <label class="form-label small fw-semibold">Nama Kelompok</label>
            <input type="text" name="nama_kelompok" id="editKelNama" class="form-control" required>
          </div>
          <div class="mb-3">
            <label class="form-label small fw-semibold">Tahun Periode</label>
            <input type="text" name="tahun_periode" id="editKelPeriode" class="form-control" required>
          </div>
          <div class="mb-0">
            <label class="form-label small fw-semibold">Dosen Pembimbing</label>
            <select name="id_user" id="editKelPembimbing" class="form-select" required>
              <?php foreach (($daftar_pembimbing ?? []) as $pb): ?>
                <option value="<?= esc($pb['id_user']) ?>">
                  <?= esc($pb['nama_lengkap']) ?> — Sisa Kuota: <?= esc($pb['sisa_kuota']) ?>/<?= esc($pb['kuota_maks']) ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="modal-footer border-top">
          <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-navy rounded-pill px-4" data-loading-text="Menyimpan...">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Rincian Anggota & Reset Password Mahasiswa -->
<div class="modal fade" id="modalAnggotaKelompok" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg">
    <div class="modal-content border-0 rounded-4 shadow">
      <div class="modal-header border-bottom">
        <h6 class="modal-title fw-bold">Anggota Kelompok: <span id="modalAnggotaNamaKel"></span></h6>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body p-4">
        <div class="table-responsive">
          <table class="table clean-table mb-0">
            <thead>
              <tr>
                <th>NIM</th>
                <th>Nama &amp; Prodi</th>
                <th>Peran</th>
                <th class="text-end">Reset Password &amp; Keluarkan</th>
              </tr>
            </thead>
            <tbody id="tbodyAnggotaKelompok"></tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const csrfName = '<?= csrf_token() ?>';
const csrfHash = '<?= csrf_hash() ?>';

document.querySelectorAll('.btn-edit-kelompok').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.getElementById('formEditKelompok').action = '<?= base_url($prefix . '/kelompok/update') ?>/' + btn.dataset.id;
    document.getElementById('editKelNama').value       = btn.dataset.nama || '';
    document.getElementById('editKelPeriode').value    = btn.dataset.periode || '';
    document.getElementById('editKelPembimbing').value = btn.dataset.pembimbing || '';
  });
});

document.querySelectorAll('.btn-lihat-anggota').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.getElementById('modalAnggotaNamaKel').textContent = btn.dataset.nama || '';
    const anggota = JSON.parse(btn.dataset.anggota || '[]');
    const tbody   = document.getElementById('tbodyAnggotaKelompok');
    tbody.innerHTML = '';

    anggota.forEach((a) => {
      const tr = document.createElement('tr');

      const tdNim = document.createElement('td');
      tdNim.className = 'font-monospace small';
      tdNim.textContent = a.nim || '-';

      const tdNama = document.createElement('td');
      const divNama = document.createElement('div');
      divNama.className = 'fw-semibold';
      divNama.textContent = a.nama_lengkap || '';
      const smallProdi = document.createElement('small');
      smallProdi.className = 'text-muted';
      smallProdi.textContent = a.program_studi || '-';
      tdNama.appendChild(divNama);
      tdNama.appendChild(smallProdi);

      const tdRole = document.createElement('td');
      const spanRole = document.createElement('span');
      spanRole.className = `badge-pastel ${a.role === 'Ketua' ? 'badge-pastel-yellow' : 'badge-pastel-blue'}`;
      spanRole.textContent = a.role || 'Member';
      tdRole.appendChild(spanRole);

      const tdReset = document.createElement('td');
      tdReset.className = 'text-end';
      const form = document.createElement('form');
      form.action = '<?= base_url($prefix . '/kelompok/reset-password-mahasiswa') ?>';
      form.method = 'post';
      form.className = 'd-inline-flex gap-1 align-items-center';

      const inpCsrf = document.createElement('input');
      inpCsrf.type = 'hidden';
      inpCsrf.name = csrfName;
      inpCsrf.value = csrfHash;

      const inpId = document.createElement('input');
      inpId.type = 'hidden';
      inpId.name = 'id_user';
      inpId.value = String(a.id_user || '');

      const inpPass = document.createElement('input');
      inpPass.type = 'text';
      inpPass.name = 'password_baru';
      inpPass.className = 'form-control form-control-sm';
      inpPass.placeholder = 'password123';
      inpPass.style.width = '120px';

      const btnReset = document.createElement('button');
      btnReset.type = 'submit';
      btnReset.className = 'btn btn-sm btn-outline-navy';
      btnReset.textContent = 'Reset';

      form.appendChild(inpCsrf);
      form.appendChild(inpId);
      form.appendChild(inpPass);
      form.appendChild(btnReset);

      const actionWrap = document.createElement('div');
      actionWrap.className = 'd-inline-flex gap-1 align-items-center justify-content-end';
      actionWrap.appendChild(form);

      if (a.role !== 'Ketua') {
        const delLink = document.createElement('a');
        delLink.href = `<?= base_url($prefix . '/kelompok/hapus-anggota') ?>/${a.id_kelompok}/${a.id_user}`;
        delLink.className = 'btn btn-sm btn-outline-danger';
        delLink.textContent = 'Hapus';
        delLink.title = 'Keluarkan dari keanggotaan';
        delLink.addEventListener('click', (ev) => {
          if (!window.confirm(`Keluarkan ${a.nama_lengkap} dari keanggotaan kelompok?`)) {
            ev.preventDefault();
          }
        });
        actionWrap.appendChild(delLink);
      }

      tdReset.appendChild(actionWrap);

      tr.appendChild(tdNim);
      tr.appendChild(tdNama);
      tr.appendChild(tdRole);
      tr.appendChild(tdReset);
      tbody.appendChild(tr);
    });
  });
});
</script>
<?= $this->endSection() ?>
