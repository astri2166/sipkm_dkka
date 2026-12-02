<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php
  $anggotaList = $daftar_anggota ?? [];
  $ketuaData   = null;
  $memberList  = [];
  foreach ($anggotaList as $ang) {
      if (($ang['role'] ?? '') === 'Ketua') {
          $ketuaData = $ang;
      } else {
          $memberList[] = $ang;
      }
  }

  $aspekList     = $aspek_administrasi ?? [];
  $formState     = $admin_form ?? ['bidang_ilmu' => '', 'semua_sesuai' => false, 'checked' => [], 'notes' => [], 'catatan_tambahan' => ''];
  $oldChecks     = old('admin_check') ?? [];
  $oldNotes      = old('admin_note') ?? [];
  $checkedMap    = ! empty($oldChecks) ? $oldChecks : ($formState['checked'] ?? []);
  $notesMap      = ! empty($oldNotes) ? $oldNotes : ($formState['notes'] ?? []);
  $bidangIlmuVal = old('bidang_ilmu', $formState['bidang_ilmu'] ?? '');
  $extraNoteVal  = old('catatan_tambahan', $formState['catatan_tambahan'] ?? '');
  $semuaSesuai   = old('admin_semua_sesuai') !== null
      ? (old('admin_semua_sesuai') === '1')
      : ! empty($formState['semua_sesuai']);

  // State Formulir Substansi Dinamis sesuai Skema PKM
  $rubrikList     = $rubrik_substansi ?? [];
  $skorOptions    = $skor_substansi ?? [1 => 'Buruk', 2 => 'Sangat Kurang', 3 => 'Kurang', 5 => 'Cukup', 6 => 'Baik', 7 => 'Sangat Baik'];
  $subsState      = $substansi_form ?? ['scores' => [], 'notes' => [], 'komentar' => ''];
  $oldSubsScores  = old('subs_skor') ?? [];
  $oldSubsNotes   = old('subs_note') ?? [];
  $subsScoresMap  = ! empty($oldSubsScores) ? $oldSubsScores : ($subsState['scores'] ?? []);
  $subsNotesMap   = ! empty($oldSubsNotes) ? $oldSubsNotes : ($subsState['notes'] ?? []);
  $subsKomentar   = old('subs_komentar', $subsState['komentar'] ?? '');

  $hasSavedAdmin  = trim((string) ($tugas['catatan_administrasi'] ?? '')) !== '';
  $hasSavedSubs   = trim((string) ($tugas['catatan_substansi'] ?? '')) !== '';
  $siapKirim      = $hasSavedAdmin && $hasSavedSubs;
  $sudahTerkirim  = ($tugas['status_penugasan'] ?? '') === 'Selesai';
?>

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

<!-- Split-Screen 1 Tab: Kiri Preview Drive | Kanan Formulir Administrasi (29 Aspek) & Card 2 Substansi -->
<div class="row g-4 align-items-start">
  <!-- Kolom Kiri (50%): Embed Preview Google Drive /preview -->
  <div class="col-lg-6">
    <div class="clean-card p-3 sticky-lg-top" style="top: 84px;">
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

  <!-- Kolom Kanan (50%): Card 1 (Simpan Administrasi), Card 2 (Simpan Substansi), lalu Kirim ke Mahasiswa -->
  <div class="col-lg-6">
    <!-- FORM 1: CARD 1 FORMULIR PENILAIAN ADMINISTRASI PROPOSAL PKM -->
    <form
      action="<?= base_url('dosen/peninjauan/simpan-administrasi/' . $tugas['id_peninjauan']) ?>"
      method="post"
      class="sipkm-form"
      id="formPeninjauanAdmin"
    >
      <?= csrf_field() ?>

      <div class="clean-card p-4 mb-3" id="card-administrasi">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <div>
            <h6 class="fw-bold mb-0 text-dark">
              <span class="badge-pastel badge-pastel-blue me-1">Card 1</span> Formulir Penilaian Administrasi PKM
            </h6>
            <small class="text-muted">Universitas Budi Luhur &bull; Tahun <?= esc($tugas['tahun_periode'] ?? date('Y')) ?></small>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge-pastel badge-pastel-yellow" id="badgeCountKesalahan">
              <?= count(array_filter($checkedMap)) ?> Kesalahan
            </span>
            <span class="badge-pastel <?= $hasSavedAdmin ? 'badge-pastel-green' : 'badge-pastel-slate' ?>">
              <?= $hasSavedAdmin ? 'Tersimpan' : 'Belum Disimpan' ?>
            </span>
          </div>
        </div>

        <!-- Identitas Proposal & Tim (Terisi Otomatis + Bidang Ilmu) -->
        <div class="p-3 bg-light rounded-3 border mb-3 small">
          <div class="d-flex justify-content-between align-items-center mb-2">
            <span class="fw-bold text-dark"><i class="bi bi-card-list me-1 text-primary"></i> Identitas Formulir Administrasi</span>
            <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none fw-semibold" data-bs-toggle="collapse" data-bs-target="#collapseIdentitasAdmin">
              Lihat / Sembunyikan Detail Tim
            </button>
          </div>

          <div class="row g-2 align-items-center mb-2">
            <div class="col-sm-4 text-muted">Bidang Kegiatan</div>
            <div class="col-sm-8 fw-semibold text-dark"><?= esc($tugas['jenis_pkm']) ?> &bull; <?= count($anggotaList) ?> Anggota</div>
          </div>

          <div class="row g-2 align-items-center">
            <label for="inputBidangIlmu" class="col-sm-4 col-form-label col-form-label-sm text-muted">Bidang Ilmu</label>
            <div class="col-sm-8">
              <input type="text" id="inputBidangIlmu" name="bidang_ilmu" class="form-control form-control-sm" placeholder="Contoh: Teknologi Informasi / Kesehatan" value="<?= esc($bidangIlmuVal) ?>">
            </div>
          </div>

          <div class="collapse mt-3 pt-2 border-top" id="collapseIdentitasAdmin">
            <table class="table table-sm table-borderless mb-0 small">
              <tbody>
                <tr><td class="text-muted" style="width: 145px;">Judul Kegiatan</td><td>: <?= esc($tugas['judul_proposal']) ?></td></tr>
                <tr><td class="text-muted">Perguruan Tinggi</td><td>: Universitas Budi Luhur</td></tr>
                <tr><td class="text-muted">Fakultas / Prodi</td><td>: <?= esc($tugas['prodi_ketua'] ?? '-') ?></td></tr>
                <tr><td class="text-muted">Dosen Pendamping</td><td>: <?= esc($tugas['nama_pembimbing'] ?? '-') ?></td></tr>
                <tr>
                  <td class="text-muted">NIM / Nama Ketua</td>
                  <td>: <?= esc(($ketuaData['nim'] ?? $tugas['nim_ketua'] ?? '-') . ' / ' . ($ketuaData['nama_lengkap'] ?? $tugas['nama_ketua'] ?? '-')) ?></td>
                </tr>
                <?php for ($i = 0; $i < 4; $i++): ?>
                  <?php $m = $memberList[$i] ?? null; ?>
                  <tr>
                    <td class="text-muted">NIM / Anggota <?= $i + 1 ?></td>
                    <td>: <?= $m ? esc(($m['nim'] ?? '-') . ' / ' . ($m['nama_lengkap'] ?? '-')) : '-' ?></td>
                  </tr>
                <?php endfor; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Toolbar Filter & Opsi Lolos Semua -->
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <div class="input-group input-group-sm" style="max-width: 260px;">
            <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
            <input type="text" id="filterAspekInput" class="form-control" placeholder="Cari aspek 1–29...">
          </div>
          <div class="form-check form-check-inline mb-0 small">
            <input class="form-check-input" type="checkbox" id="chkSemuaSesuai" name="admin_semua_sesuai" value="1" <?= $semuaSesuai ? 'checked' : '' ?>>
            <label class="form-check-label fw-semibold text-success" for="chkSemuaSesuai">
              Semua 29 Aspek Sesuai (Tidak Ada Kesalahan)
            </label>
          </div>
        </div>

        <!-- Tabel 29 Aspek Penilaian Administrasi -->
        <div class="table-responsive border rounded-3 mb-3" style="max-height: 390px; overflow-y: auto;">
          <table class="table table-sm align-middle mb-0 small" id="tabelAspekAdmin">
            <thead class="table-light sticky-top">
              <tr>
                <th class="text-center" style="width: 38px;">No</th>
                <th class="text-center" style="width: 50px;">Check</th>
                <th>Jenis Kesalahan &amp; Catatan</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($aspekList as $no => $label): ?>
                <?php
                  $isChecked = ! empty($checkedMap[$no]);
                  $rowNote   = (string) ($notesMap[$no] ?? '');
                ?>
                <tr class="aspek-row <?= $isChecked ? 'table-warning' : '' ?>" data-search="<?= esc(strtolower($no . ' ' . $label)) ?>">
                  <td class="text-center fw-semibold text-muted"><?= $no ?></td>
                  <td class="text-center">
                    <input
                      type="checkbox"
                      class="form-check-input admin-check-item"
                      id="adminCheck<?= $no ?>"
                      name="admin_check[<?= $no ?>]"
                      value="1"
                      <?= $isChecked ? 'checked' : '' ?>
                    >
                  </td>
                  <td class="py-2">
                    <label for="adminCheck<?= $no ?>" class="d-block fw-medium text-dark mb-1" style="cursor: pointer;">
                      <?= esc($label) ?>
                    </label>
                    <input
                      type="text"
                      name="admin_note[<?= $no ?>]"
                      id="adminNote<?= $no ?>"
                      class="form-control form-control-sm"
                      placeholder="Catatan poin <?= $no ?> (opsional)..."
                      value="<?= esc($rowNote) ?>"
                    >
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <!-- Catatan Tambahan Administrasi -->
        <div class="mb-2">
          <label for="catatanTambahanAdmin" class="form-label small fw-semibold mb-1">Catatan Tambahan Administrasi</label>
          <textarea
            id="catatanTambahanAdmin"
            name="catatan_tambahan"
            class="form-control form-control-sm"
            rows="2"
            placeholder="Tuliskan catatan tambahan administrasi apabila diperlukan..."
          ><?= esc($extraNoteVal) ?></textarea>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted pt-2 border-top">
          <div>
            <span>Jakarta, <?= esc(date('d F Y')) ?></span> &bull;
            <span>Reviewer: <strong><?= esc($userName ?? 'Dosen Peninjau') ?></strong></span>
          </div>
          <button type="submit" class="btn btn-navy btn-sm rounded-pill px-4" data-loading-text="Menyimpan Administrasi...">
            <i class="bi bi-save me-1"></i> Simpan Administrasi
          </button>
        </div>
      </div>
    </form>

    <!-- FORM 2: CARD 2 FORMULIR PENILAIAN SUBSTANSI SESUAI SKEMA PKM -->
    <form
      action="<?= base_url('dosen/peninjauan/simpan-substansi/' . $tugas['id_peninjauan']) ?>"
      method="post"
      class="sipkm-form"
      id="formPeninjauanSubstansi"
    >
      <?= csrf_field() ?>

      <div class="clean-card p-4 mb-3" id="card-substansi">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
          <div>
            <h6 class="fw-bold mb-0 text-dark">
              <span class="badge-pastel badge-pastel-yellow me-1">Card 2</span> Formulir Penilaian Substansi <?= esc($tugas['jenis_pkm']) ?>
            </h6>
            <small class="text-muted">Aspek penilaian otomatis menyesuaikan skema yang dipilih mahasiswa</small>
          </div>
          <div class="d-flex align-items-center gap-2">
            <span class="badge-pastel badge-pastel-blue" id="badgeTotalNilaiSubs">
              Total Nilai: 0 / 700
            </span>
            <span class="badge-pastel <?= $hasSavedSubs ? 'badge-pastel-green' : 'badge-pastel-slate' ?>">
              <?= $hasSavedSubs ? 'Tersimpan' : 'Belum Disimpan' ?>
            </span>
          </div>
        </div>

        <div class="table-responsive border rounded-3 mb-3">
          <table class="table table-sm align-middle mb-0 small" id="tabelAspekSubstansi">
            <thead class="table-light">
              <tr>
                <th class="text-center" style="width: 36px;">No</th>
                <th>Kriteria Penilaian</th>
                <th class="text-center" style="width: 56px;">Bobot</th>
                <th style="width: 145px;">Skor</th>
                <th class="text-center" style="width: 60px;">Nilai</th>
              </tr>
            </thead>
            <tbody>
              <?php
                $lastGroup = null;
                $totalBobot = 0;
              ?>
              <?php foreach ($rubrikList as $item): ?>
                <?php
                  $k       = $item['key'];
                  $bobot   = (int) $item['bobot'];
                  $totalBobot += $bobot;
                  $curSkor = (int) ($subsScoresMap[$k] ?? 0);
                  $curNilai = $curSkor > 0 ? ($bobot * $curSkor) : 0;
                  $curNote  = (string) ($subsNotesMap[$k] ?? '');
                ?>
                <?php if (! empty($item['group']) && $item['group'] !== $lastGroup): ?>
                  <?php $lastGroup = $item['group']; ?>
                  <tr class="table-secondary">
                    <td colspan="5" class="fw-bold text-dark py-1 px-2"><?= esc($item['group']) ?></td>
                  </tr>
                <?php elseif (empty($item['group'])): ?>
                  <?php $lastGroup = null; ?>
                <?php endif; ?>

                <tr>
                  <td class="text-center fw-semibold text-muted"><?= empty($item['group']) ? esc($item['no']) : '&bull;' ?></td>
                  <td class="py-2">
                    <div class="fw-medium text-dark mb-1"><?= esc($item['kriteria']) ?></div>
                    <input
                      type="text"
                      name="subs_note[<?= esc($k) ?>]"
                      class="form-control form-control-sm"
                      placeholder="Catatan kriteria (opsional)..."
                      value="<?= esc($curNote) ?>"
                    >
                  </td>
                  <td class="text-center fw-bold text-dark"><?= $bobot ?></td>
                  <td>
                    <select
                      name="subs_skor[<?= esc($k) ?>]"
                      class="form-select form-select-sm subs-skor-select"
                      data-bobot="<?= $bobot ?>"
                      data-key="<?= esc($k) ?>"
                      required
                    >
                      <option value="">-- Skor --</option>
                      <?php foreach ($skorOptions as $sVal => $sLabel): ?>
                        <option value="<?= $sVal ?>" <?= $curSkor === $sVal ? 'selected' : '' ?>>
                          <?= $sVal ?> - <?= esc($sLabel) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </td>
                  <td class="text-center fw-bold text-primary subs-nilai-cell" id="subsNilai_<?= esc($k) ?>">
                    <?= $curNilai ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot class="table-light">
              <tr>
                <td colspan="2" class="fw-bold text-end">Total</td>
                <td class="text-center fw-bold"><?= $totalBobot ?></td>
                <td class="text-muted text-end small">Total Nilai:</td>
                <td class="text-center fw-bold text-primary" id="subsTotalNilaiCell">0</td>
              </tr>
            </tfoot>
          </table>
        </div>

        <div class="p-2 rounded-3 bg-light border small text-muted mb-3">
          <strong>Keterangan:</strong> Nilai = Bobot &times; Skor (1=Buruk; 2=Sangat Kurang; 3=Kurang; 5=Cukup; 6=Baik; 7=Sangat Baik)
        </div>

        <div class="mb-2">
          <label for="subsKomentarInput" class="form-label small fw-semibold mb-1">Komentar Reviewer Substansi</label>
          <textarea
            id="subsKomentarInput"
            name="subs_komentar"
            class="form-control"
            rows="3"
            placeholder="Tuliskan komentar dan arahan perbaikan substansi untuk mahasiswa..."
            data-inline-validate="required"
            minlength="5"
            data-feedback-id="fbCatatanSubs"
            required
          ><?= esc($subsKomentar) ?></textarea>
          <div id="fbCatatanSubs" class="inline-field-feedback"></div>
        </div>

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 small text-muted pt-2 border-top">
          <div>
            <span>Jakarta, <?= esc(date('d F Y')) ?></span> &bull;
            <span>Reviewer: <strong><?= esc($userName ?? 'Dosen Peninjau') ?></strong></span>
          </div>
          <button type="submit" class="btn btn-navy btn-sm rounded-pill px-4" data-loading-text="Menyimpan Substansi...">
            <i class="bi bi-save me-1"></i> Simpan Substansi
          </button>
        </div>
      </div>
    </form>

    <!-- FORM 3: KONFIRMASI FINAL & KIRIM KE MAHASISWA -->
    <div class="clean-card p-4 border-2 <?= $siapKirim ? 'border-warning' : '' ?>" id="card-kirim">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
          <h6 class="fw-bold mb-0 text-dark">
            <i class="bi bi-send-check text-primary me-1"></i> Konfirmasi &amp; Kirim Hasil Review
          </h6>
          <small class="text-muted">Pastikan Card 1 (Administrasi) dan Card 2 (Substansi) sudah disimpan sebelum dikirim ke mahasiswa.</small>
        </div>
        <span class="badge-pastel <?= $sudahTerkirim ? 'badge-pastel-green' : ($siapKirim ? 'badge-pastel-blue' : 'badge-pastel-slate') ?>">
          <?= $sudahTerkirim ? 'Sudah Terkirim' : ($siapKirim ? 'Siap Dikirim' : 'Menunggu Simpan') ?>
        </span>
      </div>

      <div class="row g-2 mb-3 small">
        <div class="col-sm-6">
          <div class="p-2 rounded-3 border d-flex align-items-center justify-content-between <?= $hasSavedAdmin ? 'bg-success bg-opacity-10 border-success border-opacity-25' : 'bg-light' ?>">
            <span class="fw-semibold text-dark">1. Review Administrasi</span>
            <span class="badge-pastel <?= $hasSavedAdmin ? 'badge-pastel-green' : 'badge-pastel-slate' ?>">
              <?= $hasSavedAdmin ? '✓ Tersimpan' : 'Belum' ?>
            </span>
          </div>
        </div>
        <div class="col-sm-6">
          <div class="p-2 rounded-3 border d-flex align-items-center justify-content-between <?= $hasSavedSubs ? 'bg-success bg-opacity-10 border-success border-opacity-25' : 'bg-light' ?>">
            <span class="fw-semibold text-dark">2. Review Substansi</span>
            <span class="badge-pastel <?= $hasSavedSubs ? 'badge-pastel-green' : 'badge-pastel-slate' ?>">
              <?= $hasSavedSubs ? '✓ Tersimpan' : 'Belum' ?>
            </span>
          </div>
        </div>
      </div>

      <form
        action="<?= base_url('dosen/peninjauan/kirim-ke-mahasiswa/' . $tugas['id_peninjauan']) ?>"
        method="post"
        class="sipkm-form"
        data-confirm="Yakin ingin mengirim seluruh hasil penilaian Administrasi dan Substansi ini ke Mahasiswa sekarang?"
      >
        <?= csrf_field() ?>

        <div class="form-check small mb-3">
          <input class="form-check-input" type="checkbox" id="chkYakinKirim" required <?= $siapKirim ? '' : 'disabled' ?>>
          <label class="form-check-label fw-semibold text-dark" for="chkYakinKirim">
            Yakin, hasil penilaian Administrasi &amp; Substansi sudah selesai dan siap dikirim ke mahasiswa.
          </label>
        </div>

        <button
          type="submit"
          class="btn btn-gold w-100 py-2"
          data-loading-text="Mengirim ke Mahasiswa..."
          <?= $siapKirim ? '' : 'disabled' ?>
        >
          <i class="bi bi-send-check-fill me-1"></i>
          <?= $sudahTerkirim ? 'Kirim Ulang Pembaruan Review ke Mahasiswa' : 'Yakin &amp; Kirim ke Mahasiswa' ?>
        </button>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
(() => {
  const checkboxes  = Array.from(document.querySelectorAll('.admin-check-item'));
  const badgeCount  = document.getElementById('badgeCountKesalahan');
  const chkSesuai   = document.getElementById('chkSemuaSesuai');
  const filterInput = document.getElementById('filterAspekInput');

  function updateAdminCount() {
    const total = checkboxes.filter((c) => c.checked).length;
    if (badgeCount) {
      badgeCount.textContent = `${total} Kesalahan`;
      badgeCount.className = total > 0
        ? 'badge-pastel badge-pastel-red'
        : 'badge-pastel badge-pastel-green';
    }
  }

  checkboxes.forEach((chk) => {
    chk.addEventListener('change', () => {
      const row = chk.closest('tr');
      if (row) {
        row.classList.toggle('table-warning', chk.checked);
      }
      if (chk.checked && chkSesuai) {
        chkSesuai.checked = false;
      }
      updateAdminCount();
    });
  });

  if (chkSesuai) {
    chkSesuai.addEventListener('change', () => {
      if (chkSesuai.checked) {
        checkboxes.forEach((chk) => {
          chk.checked = false;
          chk.closest('tr')?.classList.remove('table-warning');
        });
      }
      updateAdminCount();
    });
  }

  if (filterInput) {
    filterInput.addEventListener('input', () => {
      const q = filterInput.value.trim().toLowerCase();
      document.querySelectorAll('.aspek-row').forEach((row) => {
        const hay = row.getAttribute('data-search') || '';
        row.style.display = (q === '' || hay.includes(q)) ? '' : 'none';
      });
    });
  }

  updateAdminCount();

  // Live kalkulator Nilai = Bobot x Skor pada Card 2 (Substansi)
  const skorSelects     = Array.from(document.querySelectorAll('.subs-skor-select'));
  const totalCell       = document.getElementById('subsTotalNilaiCell');
  const badgeTotalNilai = document.getElementById('badgeTotalNilaiSubs');

  function updateSubstansiScores() {
    let totalNilai = 0;
    skorSelects.forEach((sel) => {
      const bobot = parseInt(sel.getAttribute('data-bobot') || '0', 10);
      const key   = sel.getAttribute('data-key') || '';
      const skor  = parseInt(sel.value || '0', 10);
      const nilai = bobot * skor;
      totalNilai += nilai;

      const cell = document.getElementById('subsNilai_' + key);
      if (cell) {
        cell.textContent = nilai;
      }
    });

    if (totalCell) totalCell.textContent = totalNilai;
    if (badgeTotalNilai) badgeTotalNilai.textContent = `Total Nilai: ${totalNilai} / 700`;
  }

  skorSelects.forEach((sel) => {
    sel.addEventListener('change', updateSubstansiScores);
  });

  updateSubstansiScores();
})();
</script>
<?= $this->endSection() ?>
