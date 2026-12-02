<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (! $has_kelompok): ?>
  <!-- FORM PENDAFTARAN KELOMPOK PKM (SIAPA CEPAT DIA DAPAT — OTOMATIS JADI KETUA) -->
  <div class="row justify-content-center">
    <div class="col-lg-9">
      <div class="clean-card p-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-1">
          <h5 class="fw-bold mb-0">Daftarkan Kelompok PKM Baru</h5>
          <span class="badge-pastel badge-pastel-blue">Otomatis Menjadi Ketua Kelompok</span>
        </div>
        <p class="text-muted small mb-3">
          Pendaftar kelompok otomatis ditetapkan sebagai <strong>Ketua</strong> (1 orang) dan wajib memilih minimal <strong>2 teman anggota</strong> (Nama &amp; NIM) serta <strong>Dosen Pembimbing</strong>.
        </p>

        <div class="alert alert-warning border-0 small rounded-3 mb-4">
          <i class="bi bi-lock-fill me-1"></i>
          <strong>Perhatian:</strong> Setelah diklik <em>Submit</em>, susunan kelompok <strong>terkunci permanen</strong> dan tidak dapat diubah sendiri. Apabila ada anggota yang ingin dihapus dari keanggotaan, silakan hubungi <strong>Admin DKKA</strong>.
        </div>

        <form action="<?= base_url('mahasiswa/kelompok/buat') ?>" method="post" class="sipkm-form" data-confirm="Pastikan nama kelompok, pembimbing, dan anggota sudah benar. Setelah disubmit, susunan tim tidak dapat diubah sendiri. Lanjutkan?">
          <?= csrf_field() ?>

          <!-- Info Ketua Otomatis (Akun Sedang Login) -->
          <div class="p-3 bg-light rounded-3 border mb-3">
            <div class="small fw-bold text-primary mb-2"><i class="bi bi-person-badge me-1"></i> Ketua Kelompok (Akun Anda)</div>
            <div class="row g-2">
              <div class="col-md-7">
                <label class="form-label small text-muted mb-1">Nama Lengkap Ketua</label>
                <input type="text" class="form-control bg-white" value="<?= esc($mahasiswa['nama_lengkap'] ?? '') ?>" readonly>
              </div>
              <div class="col-md-5">
                <label class="form-label small text-muted mb-1">NIM Ketua</label>
                <input type="text" class="form-control bg-white font-monospace" value="<?= esc($mahasiswa['nim'] ?? '') ?>" readonly>
              </div>
            </div>
          </div>

          <div class="row g-3 mb-3">
            <div class="col-md-8">
              <label for="namaKelompok" class="form-label small fw-semibold">Nama Kelompok PKM <span class="text-danger">*</span></label>
              <input type="text" id="namaKelompok" name="nama_kelompok" class="form-control" placeholder="Contoh: Tim Inovasi Smart Campus UBL" value="<?= old('nama_kelompok') ?>" required>
            </div>
            <div class="col-md-4">
              <label for="tahunPeriode" class="form-label small fw-semibold">Tahun Periode <span class="text-danger">*</span></label>
              <input type="text" id="tahunPeriode" name="tahun_periode" class="form-control" value="<?= old('tahun_periode', $tahun_periode ?? date('Y')) ?>" required>
            </div>
          </div>

          <div class="mb-3">
            <label for="selectPembimbing" class="form-label small fw-semibold">Pilih Dosen Pembimbing (Maks. 2 Kelompok) <span class="text-danger">*</span></label>
            <select id="selectPembimbing" name="id_pembimbing" class="form-select" required>
              <option value="">-- Pilih Dosen Pembimbing --</option>
              <?php foreach (($daftar_pembimbing ?? []) as $pb): ?>
                <?php $isPenuh = (int) $pb['sisa_kuota'] <= 0; ?>
                <option value="<?= esc($pb['id_user']) ?>" <?= $isPenuh ? 'disabled' : '' ?>>
                  <?= esc($pb['nama_lengkap']) ?> — Sisa Kuota: <?= esc($pb['sisa_kuota']) ?>/<?= esc($pb['kuota_maks']) ?><?= $isPenuh ? ' (Penuh)' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label for="selectAnggota" class="form-label small fw-semibold">Pilih Minimal 2 Teman Anggota (Nama &amp; NIM, Maks. 4 Anggota) <span class="text-danger">*</span></label>
            <select id="selectAnggota" name="anggota[]" multiple placeholder="Ketik nama atau NIM mahasiswa...">
              <?php foreach (($daftar_mahasiswa ?? []) as $m): ?>
                <?php $tidakBisaDipilih = ! empty($m['id_kelompok']) || $m['role'] === 'Ketua'; ?>
                <option
                  value="<?= esc($m['id_user']) ?>"
                  data-nama="<?= esc($m['nama_lengkap']) ?>"
                  data-nim="<?= esc($m['nim']) ?>"
                  data-prodi="<?= esc($m['program_studi']) ?>"
                  <?= $tidakBisaDipilih ? 'disabled' : '' ?>
                >
                  <?= esc($m['nama_lengkap']) ?> — NIM: <?= esc($m['nim']) ?> (<?= esc($m['program_studi']) ?>)<?= $tidakBisaDipilih ? ' — Sudah terdaftar di kelompok lain' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
            <small class="text-muted">Mahasiswa yang sudah terdaftar sebagai Ketua/Anggota di kelompok lain otomatis dinonaktifkan.</small>
          </div>

          <!-- Ringkasan Nama & NIM Anggota Terpilih -->
          <div id="previewAnggotaWrap" class="p-3 bg-light rounded-3 border mb-4 d-none">
            <div class="small fw-bold text-dark mb-2">Daftar Anggota Terpilih (<span id="countAnggotaSel">0</span> / minimal 2):</div>
            <div id="previewAnggotaList" class="d-flex flex-column gap-1 small"></div>
          </div>

          <button type="submit" class="btn btn-navy w-100 py-2" id="btnSubmitKelompok" data-loading-text="Mendaftarkan Kelompok...">
            <i class="bi bi-check2-circle me-1"></i> Submit &amp; Daftarkan Kelompok PKM
          </button>
        </form>
      </div>
    </div>
  </div>

<?php else: ?>
  <!-- TAMPILAN DATA KELOMPOK AKTIF (TERKUNCI PERMANEN) -->
  <div class="alert alert-light border shadow-sm rounded-3 small d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
    <div>
      <i class="bi bi-lock-fill text-primary me-1"></i>
      <strong>Keanggotaan Kelompok Terkunci:</strong> Data Ketua &amp; Anggota tidak dapat diubah mandiri.
      <?php if (! $is_ketua): ?>
        Jika Anda tidak bersedia tergabung di kelompok ini, hubungi <strong>Admin DKKA</strong> untuk menghapus nama Anda dari keanggotaan.
      <?php else: ?>
        Hubungi <strong>Admin DKKA</strong> apabila perlu menghapus anggota dari kelompok.
      <?php endif; ?>
    </div>
    <span class="badge-pastel <?= $is_ketua ? 'badge-pastel-yellow' : 'badge-pastel-blue' ?>">
      Peran Anda: <?= $is_ketua ? 'Ketua Kelompok' : 'Anggota Kelompok' ?>
    </span>
  </div>

  <div class="row g-4">
    <div class="col-lg-4">
      <div class="clean-card p-4 h-100">
        <span class="badge-pastel badge-pastel-blue mb-2"><?= esc($kode_kelompok) ?></span>
        <h5 class="fw-bold text-dark mb-1"><?= esc($kelompok['nama_kelompok']) ?></h5>
        <p class="small text-muted mb-3">Periode <?= esc($kelompok['tahun_periode']) ?> &bull; <?= esc($kelompok['jumlah_anggota']) ?> Mahasiswa</p>

        <div class="p-3 bg-light rounded-3 border mb-3">
          <small class="text-muted d-block">Dosen Pembimbing</small>
          <div class="fw-bold text-dark"><?= esc($kelompok['nama_pembimbing'] ?? '-') ?></div>
          <small class="text-muted">NIP: <?= esc($kelompok['nip_pembimbing'] ?? '-') ?></small>
        </div>

        <div class="p-3 bg-light rounded-3 border">
          <small class="text-muted d-block">Ketua Kelompok</small>
          <div class="fw-bold text-dark"><?= esc($kelompok['nama_ketua'] ?? '-') ?></div>
          <small class="text-muted">NIM: <?= esc($kelompok['nim_ketua']) ?></small>
        </div>
      </div>
    </div>

    <div class="col-lg-8">
      <div class="clean-card p-4">
        <h6 class="fw-bold mb-3">Susunan Anggota Kelompok</h6>
        <div class="table-responsive">
          <table class="table clean-table mb-0">
            <thead>
              <tr>
                <th>NIM</th>
                <th>Nama Lengkap</th>
                <th>Program Studi</th>
                <th>Peran</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach (($daftar_anggota ?? []) as $ang): ?>
                <tr>
                  <td class="font-monospace small"><?= esc($ang['nim'] ?? '-') ?></td>
                  <td class="fw-semibold text-dark"><?= esc($ang['nama_lengkap']) ?></td>
                  <td class="small"><?= esc($ang['program_studi'] ?? '-') ?></td>
                  <td>
                    <span class="badge-pastel <?= $ang['role'] === 'Ketua' ? 'badge-pastel-yellow' : 'badge-pastel-blue' ?>">
                      <?= $ang['role'] === 'Ketua' ? 'Ketua' : 'Anggota' ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
const selectAnggotaEl = document.getElementById('selectAnggota');
if (selectAnggotaEl) {
  const ts = new TomSelect(selectAnggotaEl, {
    maxItems: 4,
    plugins: ['remove_button'],
    placeholder: 'Cari nama atau NIM teman anggota (minimal 2 orang)...',
    onChange: function () {
      updateAnggotaPreview();
    }
  });

  function updateAnggotaPreview() {
    const selected = ts.items;
    const wrap     = document.getElementById('previewAnggotaWrap');
    const list     = document.getElementById('previewAnggotaList');
    const countEl  = document.getElementById('countAnggotaSel');
    if (!wrap || !list || !countEl) return;

    countEl.textContent = selected.length;
    list.innerHTML = '';

    if (selected.length === 0) {
      wrap.classList.add('d-none');
      return;
    }

    wrap.classList.remove('d-none');
    selected.forEach((val, idx) => {
      const opt = selectAnggotaEl.querySelector(`option[value="${val}"]`);
      if (!opt) return;
      const row = document.createElement('div');
      row.textContent = `${idx + 1}. ${opt.dataset.nama} (NIM: ${opt.dataset.nim} — ${opt.dataset.prodi})`;
      list.appendChild(row);
    });
  }

  selectAnggotaEl.closest('form')?.addEventListener('submit', (e) => {
    if (ts.items.length < 2) {
      e.preventDefault();
      showSipkmToast('Minimal wajib memilih 2 teman anggota kelompok (total tim 3 mahasiswa termasuk Ketua).', 'warning');
      const btn = document.getElementById('btnSubmitKelompok');
      if (btn && btn.disabled) {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-check2-circle me-1"></i> Submit & Daftarkan Kelompok PKM';
      }
    }
  });
}
</script>
<?= $this->endSection() ?>
