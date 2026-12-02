<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/css/tom-select.bootstrap5.min.css" rel="stylesheet">
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php if (! $has_kelompok): ?>
  <?php if ($is_ketua): ?>
    <!-- FORM PEMBENTUKAN KELOMPOK PKM BARU (KHUSUS AKUN KETUA KELOMPOK) -->
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <div class="clean-card p-4">
          <div class="d-flex justify-content-between align-items-center mb-1">
            <h5 class="fw-bold mb-0">Bentuk Kelompok PKM Baru</h5>
            <span class="badge-pastel badge-pastel-yellow">Akun Ketua Kelompok</span>
          </div>
          <p class="text-muted small mb-4">Pilih Dosen Pembimbing yang masih memiliki kuota dan undang mahasiswa berstatus Anggota Kelompok.</p>

          <form action="<?= base_url('mahasiswa/kelompok/buat') ?>" method="post" class="sipkm-form">
            <?= csrf_field() ?>

            <div class="row g-3 mb-3">
              <div class="col-md-8">
                <label for="namaKelompok" class="form-label small fw-semibold">Nama Kelompok PKM</label>
                <input type="text" id="namaKelompok" name="nama_kelompok" class="form-control" placeholder="Contoh: Tim Inovasi Smart Campus UBL" value="<?= old('nama_kelompok') ?>" required>
              </div>
              <div class="col-md-4">
                <label for="tahunPeriode" class="form-label small fw-semibold">Tahun Periode</label>
                <input type="text" id="tahunPeriode" name="tahun_periode" class="form-control" value="<?= old('tahun_periode', $tahun_periode ?? date('Y')) ?>" required>
              </div>
            </div>

            <div class="mb-3">
              <label for="selectPembimbing" class="form-label small fw-semibold">Pilih Dosen Pembimbing (Maks. 2 Kelompok)</label>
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

            <div class="mb-4">
              <label for="selectAnggota" class="form-label small fw-semibold">Pilih Anggota Tim Tambahan (Maks. 4 Anggota)</label>
              <select id="selectAnggota" name="anggota[]" multiple placeholder="Cari nama atau NIM mahasiswa...">
                <?php foreach (($daftar_mahasiswa ?? []) as $m): ?>
                  <?php $tidakBisaDipilih = ! empty($m['id_kelompok']) || $m['role'] === 'Ketua'; ?>
                  <option value="<?= esc($m['id_user']) ?>" <?= $tidakBisaDipilih ? 'disabled' : '' ?>>
                    <?= esc($m['nama_lengkap']) ?> (<?= esc($m['nim']) ?> &bull; <?= esc($m['program_studi']) ?>)<?= $tidakBisaDipilih ? ' — Sudah ada di kelompok lain' : '' ?>
                  </option>
                <?php endforeach; ?>
              </select>
              <small class="text-muted">Hanya mahasiswa Anggota Kelompok yang belum masuk tim lain yang dapat dipilih.</small>
            </div>

            <button type="submit" class="btn btn-navy w-100 py-2" data-loading-text="Membentuk Kelompok...">
              <i class="bi bi-people-fill me-1"></i> Bentuk Kelompok PKM
            </button>
          </form>
        </div>
      </div>
    </div>

  <?php else: ?>
    <!-- TAMPILAN KHUSUS ANGGOTA KELOMPOK YANG BELUM DIUNDANG KETUA -->
    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="clean-card p-4 p-md-5 text-center">
          <div class="kpi-icon-box bg-primary bg-opacity-10 text-primary mx-auto mb-3" style="width: 60px; height: 60px; font-size: 26px;">
            <i class="bi bi-hourglass-split"></i>
          </div>
          <span class="badge-pastel badge-pastel-blue mb-2">Akun Anggota Kelompok</span>
          <h5 class="fw-bold text-dark mb-2">Menunggu Undangan dari Ketua Kelompok</h5>
          <p class="text-muted small mb-4">
            Akun Anda terdaftar sebagai <strong>Anggota Kelompok</strong>. Pembentukan tim baru dilakukan oleh <strong>Ketua Kelompok</strong>. Berikan NIM Anda kepada Ketua agar dimasukkan ke dalam tim PKM.
          </p>

          <div class="p-3 bg-light rounded-3 border d-flex flex-wrap justify-content-between align-items-center gap-2 text-start mb-3">
            <div>
              <small class="text-muted d-block">Identitas Mahasiswa Anda</small>
              <div class="fw-bold text-dark"><?= esc($mahasiswa['nama_lengkap']) ?></div>
              <small class="text-muted">NIM: <strong class="font-monospace text-dark"><?= esc($mahasiswa['nim'] ?? '-') ?></strong> &bull; <?= esc($mahasiswa['program_studi'] ?? '-') ?></small>
            </div>
            <button type="button" class="btn btn-sm btn-outline-navy rounded-pill px-3" onclick="copySipkmText(this, '<?= esc($mahasiswa['nim'] ?? '') ?>')">
              <i class="bi bi-clipboard me-1"></i> Salin NIM
            </button>
          </div>

          <a href="<?= base_url('mahasiswa/dashboard') ?>" class="btn btn-navy btn-sm rounded-pill px-4">
            Kembali ke Dashboard Anggota
          </a>
        </div>
      </div>
    </div>
  <?php endif; ?>

<?php else: ?>
  <!-- TAMPILAN DATA KELOMPOK AKTIF -->
  <div class="row g-4">
    <div class="col-lg-4">
      <div class="clean-card p-4 h-100">
        <span class="badge-pastel badge-pastel-blue mb-2"><?= esc($kode_kelompok) ?></span>
        <h5 class="fw-bold text-dark mb-1"><?= esc($kelompok['nama_kelompok']) ?></h5>
        <p class="small text-muted mb-3">Periode <?= esc($kelompok['tahun_periode']) ?> &bull; <?= esc($kelompok['jumlah_anggota']) ?> Anggota</p>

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
      <div class="clean-card p-4 mb-4">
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
                      <?= esc($ang['role']) ?>
                    </span>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>

      <?php if ($is_ketua && count($daftar_anggota ?? []) < 5): ?>
        <div class="clean-card p-4">
          <h6 class="fw-bold mb-2">Undang Anggota Tambahan</h6>
          <form action="<?= base_url('mahasiswa/kelompok/tambah-anggota') ?>" method="post" class="d-flex flex-wrap gap-2 sipkm-form">
            <?= csrf_field() ?>
            <select name="nim" class="form-select flex-grow-1" required>
              <option value="">-- Pilih Mahasiswa Bebas --</option>
              <?php foreach (($daftar_mahasiswa ?? []) as $m): ?>
                <?php $disabled = ! empty($m['id_kelompok']) || $m['role'] === 'Ketua'; ?>
                <option value="<?= esc($m['nim']) ?>" <?= $disabled ? 'disabled' : '' ?>>
                  <?= esc($m['nama_lengkap']) ?> (<?= esc($m['nim']) ?>)<?= $disabled ? ' — Sudah ada di kelompok lain' : '' ?>
                </option>
              <?php endforeach; ?>
            </select>
            <button type="submit" class="btn btn-navy px-4" data-loading-text="Menambahkan...">Tambah Anggota</button>
          </form>
        </div>
      <?php endif; ?>
    </div>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/tom-select@2.3.1/dist/js/tom-select.complete.min.js"></script>
<script>
const selectAnggotaEl = document.getElementById('selectAnggota');
if (selectAnggotaEl) {
  new TomSelect(selectAnggotaEl, {
    maxItems: 4,
    plugins: ['remove_button'],
    placeholder: 'Cari nama atau NIM mahasiswa bebas...'
  });
}
</script>
<?= $this->endSection() ?>
