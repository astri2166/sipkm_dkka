<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php if (! $has_kelompok): ?>
  <div class="clean-card p-5 text-center">
    <i class="bi bi-people fs-1 text-muted"></i>
    <h5 class="fw-bold mt-3">Anda Belum Tergabung dalam Kelompok PKM</h5>
    <p class="text-muted small mb-4">Bentuk kelompok bersama Dosen Pembimbing terlebih dahulu sebelum mengajukan proposal.</p>
    <a href="<?= base_url('mahasiswa/kelompok') ?>" class="btn btn-navy px-4 rounded-pill">Kelola Kelompok PKM</a>
  </div>

<?php else: ?>
  <?php
    $statusProp  = $proposal['status_proposal'] ?? null;
    $statusSurat = $proposal['status_surat_revisi'] ?? 'Belum Ada';
    $locked      = $has_proposal;
    $canEditAwal = $is_ketua && (! $has_proposal || $statusProp === 'Diunggah');
  ?>

  <div class="row g-4">
    <!-- BAGIAN 1: PROPOSAL AWAL GOOGLE DRIVE -->
    <div class="col-lg-6">
      <div class="clean-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
          <div>
            <span class="badge-pastel badge-pastel-blue mb-1">Bagian 1</span>
            <h6 class="fw-bold mb-0">Proposal Awal (Google Drive)</h6>
          </div>
          <?php if ($has_proposal && $canEditAwal): ?>
            <button type="button" id="btnEditProposal" class="btn btn-sm btn-outline-navy rounded-pill px-3" onclick="bukaEditProposal()">
              <i class="bi bi-pencil me-1"></i> Edit Proposal
            </button>
          <?php elseif ($has_proposal): ?>
            <span class="badge-pastel badge-pastel-slate">
              <i class="bi bi-lock-fill"></i> Proposal Awal Terkunci
            </span>
          <?php endif; ?>
        </div>

        <?php if ($has_proposal && ! $canEditAwal): ?>
          <div class="alert alert-light border small text-muted mb-3">
            <i class="bi bi-info-circle-fill text-primary me-1"></i>
            Proposal Awal sudah dikunci karena telah masuk tahap peninjauan. Silakan unggah link proposal hasil revisi di <strong>Bagian 2</strong>.
          </div>
        <?php endif; ?>

        <form action="<?= base_url('mahasiswa/proposal/simpan') ?>" method="post" class="sipkm-form" id="formProposalAwal">
          <?= csrf_field() ?>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Skema PKM</label>
            <select name="jenis_pkm" id="jenisPkmInput" class="form-select" <?= $locked || ! $is_ketua ? 'disabled' : '' ?> required>
              <option value="">-- Pilih Skema PKM --</option>
              <?php foreach (['PKM-RE','PKM-RSH','PKM-K','PKM-PM','PKM-PI','PKM-KC','PKM-KI','PKM-VGK','PKM-GFT','PKM-AI'] as $sk): ?>
                <option value="<?= $sk ?>" <?= ($proposal['jenis_pkm'] ?? '') === $sk ? 'selected' : '' ?>><?= $sk ?></option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Judul Proposal PKM</label>
            <textarea name="judul_proposal" id="judulPropInput" class="form-control" rows="3" maxlength="255" data-inline-validate="required|min10" data-feedback-id="fbJudulProp" <?= $locked || ! $is_ketua ? 'disabled' : '' ?> required><?= esc(old('judul_proposal', $proposal['judul_proposal'] ?? '')) ?></textarea>
            <div id="fbJudulProp" class="inline-field-feedback"></div>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-semibold">Tautan Google Drive Proposal</label>
            <div class="input-group">
              <input type="url" name="tautan_google_docs" id="docsPropInput" class="form-control" placeholder="https://drive.google.com/file/d/..." value="<?= esc(old('tautan_google_docs', $proposal['tautan_google_docs'] ?? '')) ?>" data-inline-validate="required|drive" data-feedback-id="fbDocsProp" <?= $locked || ! $is_ketua ? 'disabled' : '' ?> required>
              <?php if ($is_ketua): ?>
                <button type="button" class="btn btn-outline-navy px-3" id="btnCekDriveAwal" onclick="cekAksesDrive('docsPropInput', 'driveAccessResultAwal')">
                  <i class="bi bi-shield-check me-1"></i> Cek Akses
                </button>
              <?php endif; ?>
              <?php if (! empty($proposal['tautan_google_docs'])): ?>
                <a href="<?= esc($proposal['tautan_google_docs']) ?>" target="_blank" rel="noopener" class="btn btn-outline-secondary px-3" title="Buka Tautan Google Drive">
                  <i class="bi bi-box-arrow-up-right"></i>
                </a>
              <?php endif; ?>
            </div>
            <div id="fbDocsProp" class="inline-field-feedback"></div>
            <div id="driveAccessResultAwal" class="small mt-2 d-none"></div>

            <!-- Panduan Hak Akses Google Drive agar Tidak Terkunci -->
            <div class="mt-3 p-3 rounded-3 bg-warning bg-opacity-10 border border-warning border-opacity-25 small">
              <div class="fw-bold text-dark mb-1">
                <i class="bi bi-unlock me-1 text-warning-emphasis"></i> Wajib Buka Hak Akses Lihat Google Drive
              </div>
              <div class="text-muted lh-sm">
                Pastikan link berasal dari <strong>Google Drive</strong> (<code>drive.google.com</code>) dan pengaturan <strong>Bagikan (Share)</strong> sudah diubah dari <em>Dibatasi</em> menjadi:
                <strong>"Siapa saja yang memiliki link" &rarr; Peran: Pelihat (Viewer)</strong> agar Dosen &amp; Admin dapat membuka dokumen tanpa terkunci.
              </div>
              <?php if ($is_ketua): ?>
                <div class="form-check mt-2 <?= $locked ? 'd-none' : '' ?>" id="wrapChkAksesAwal">
                  <input class="form-check-input" type="checkbox" id="chkAksesDriveAwal" name="konfirmasi_akses_drive" value="1" <?= $locked ? 'disabled' : 'required' ?>>
                  <label class="form-check-label fw-semibold text-dark" for="chkAksesDriveAwal">
                    Saya pastikan akses lihat (Viewer) Google Drive sudah dibuka dan tidak terkunci.
                  </label>
                </div>
              <?php endif; ?>
            </div>
          </div>

          <?php if ($canEditAwal): ?>
            <div id="wrapSaveProposal" class="<?= $locked ? 'd-none' : '' ?> d-flex justify-content-end gap-2 pt-2">
              <?php if ($locked): ?>
                <button type="button" class="btn btn-light rounded-pill px-3" onclick="tutupEditProposal()">Batal</button>
              <?php endif; ?>
              <button type="submit" class="btn btn-navy rounded-pill px-4" data-loading-text="Menyimpan...">
                <i class="bi bi-check2-circle me-1"></i> Simpan Proposal Awal
              </button>
            </div>
          <?php elseif (! $is_ketua): ?>
            <div class="small text-muted pt-2"><i class="bi bi-info-circle me-1"></i> Hanya Ketua Kelompok yang dapat mengisi atau mengubah proposal.</div>
          <?php endif; ?>
        </form>
      </div>
    </div>

    <!-- BAGIAN 2: KELOLA SURAT REVISI & REVISI FINAL (BERTAHAP SESUAI STATUS) -->
    <div class="col-lg-6">
      <div class="clean-card p-4 h-100">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
          <div>
            <span class="badge-pastel badge-pastel-yellow mb-1">Bagian 2</span>
            <h6 class="fw-bold mb-0">Surat Revisi Digital &amp; Revisi Final</h6>
          </div>
          <span class="badge-pastel badge-pastel-slate"><?= esc($statusSurat) ?></span>
        </div>

        <?php if (! $has_proposal || $statusSurat === 'Belum Ada'): ?>
          <div class="text-center py-4 text-muted small">
            <i class="bi bi-hourglass fs-2 d-block mb-2"></i>
            Tahap ini terbuka otomatis setelah Dosen Peninjau selesai mengisi Card 1 &amp; Card 2 dan mengirim revisi.
          </div>

        <?php else: ?>
          <!-- Ringkasan Visual Terstruktur Card 1 (Administrasi) & Card 2 (Substansi) -->
          <div class="mb-3">
            <?= view('partials/hasil_peninjauan_cards', [
                'prefixId'        => 'mhsProp',
                'tabMode'         => true,
                'jenisPkm'        => $proposal['jenis_pkm'] ?? 'PKM-RE',
                'catatanAdminRaw' => $proposal['catatan_administrasi'] ?? '',
                'catatanSubsRaw'  => $proposal['catatan_substansi'] ?? '',
            ]) ?>
          </div>

          <!-- Tombol Aksi & Upload Revisi Bertahap Sesuai status_surat_revisi -->
          <?php if ($statusSurat === 'Tersedia'): ?>
            <?php if ($is_ketua): ?>
              <form action="<?= base_url('mahasiswa/proposal/ajukan-ttd') ?>" method="post" class="sipkm-form border-top pt-3" data-confirm="Sudah selesai memperbaiki proposal dan memastikan link Google Drive Hasil Revisi dapat dilihat (Viewer)?">
                <?= csrf_field() ?>
                <label for="tautanProposalRevisi" class="form-label small fw-semibold">
                  <i class="bi bi-cloud-arrow-up text-primary me-1"></i> Unggah Link Google Drive Proposal Hasil Revisi
                </label>
                <div class="input-group mb-2">
                  <input type="url" id="tautanProposalRevisi" name="tautan_proposal_revisi" class="form-control" placeholder="https://drive.google.com/file/d/..." value="<?= esc(old('tautan_proposal_revisi', $proposal['tautan_proposal_revisi'] ?? '')) ?>" data-inline-validate="required|drive" data-feedback-id="fbPropRevisi" required>
                  <button type="button" class="btn btn-outline-navy px-3" onclick="cekAksesDrive('tautanProposalRevisi', 'driveAccessResultRevisi')">Cek Akses</button>
                </div>
                <div id="fbPropRevisi" class="inline-field-feedback"></div>
                <div id="driveAccessResultRevisi" class="small mt-1 mb-2 d-none"></div>
                <div class="small text-muted mb-3">
                  Unggah file hasil perbaikan Anda di sini (bukan di Bagian 1) dengan akses <strong>Pelihat (Viewer)</strong> agar dapat diperiksa Dosen Pembimbing.
                </div>
                <button type="submit" class="btn btn-gold w-100 py-2" data-loading-text="Mengajukan...">
                  <i class="bi bi-send me-1"></i> Simpan Link Revisi &amp; Ajukan TTD ke Pembimbing
                </button>
              </form>
            <?php else: ?>
              <div class="small text-muted">Menunggu Ketua Kelompok mengunggah proposal hasil revisi dan mengajukan TTD ke Dosen Pembimbing.</div>
            <?php endif; ?>

          <?php elseif ($statusSurat === 'Menunggu TTD Pembimbing'): ?>
            <div class="alert alert-warning border-0 small mb-3">
              <i class="bi bi-clock-history me-1"></i> Surat Revisi sedang diperiksa oleh Dosen Pembimbing (<strong><?= esc($kelompok['nama_pembimbing'] ?? '-') ?></strong>) untuk dibubuhi TTD Digital.
            </div>

            <?php if (! empty($proposal['tautan_proposal_revisi'])): ?>
              <div class="p-3 bg-primary bg-opacity-10 border border-primary border-opacity-25 rounded-3 small mb-3">
                <div class="fw-bold text-primary mb-1"><i class="bi bi-file-earmark-check me-1"></i> Link Google Drive Proposal Hasil Revisi Tersimpan</div>
                <a href="<?= esc($proposal['tautan_proposal_revisi']) ?>" target="_blank" rel="noopener" class="text-break"><?= esc($proposal['tautan_proposal_revisi']) ?></a>
              </div>
            <?php endif; ?>

            <?php if ($is_ketua): ?>
              <form action="<?= base_url('mahasiswa/proposal/simpan-revisi-tahap2') ?>" method="post" class="sipkm-form border-top pt-3">
                <?= csrf_field() ?>
                <label for="tautanProposalRevisiWait" class="form-label small fw-semibold">
                  <i class="bi bi-cloud-arrow-up text-primary me-1"></i>
                  <?= empty($proposal['tautan_proposal_revisi']) ? 'Unggah Link Google Drive Proposal Hasil Revisi (Wajib di Bagian 2)' : 'Perbarui Link Google Drive Proposal Hasil Revisi' ?>
                </label>
                <div class="input-group mb-2">
                  <input type="url" id="tautanProposalRevisiWait" name="tautan_proposal_revisi" class="form-control" placeholder="https://drive.google.com/file/d/..." value="<?= esc(old('tautan_proposal_revisi', $proposal['tautan_proposal_revisi'] ?? '')) ?>" data-inline-validate="required|drive" data-feedback-id="fbPropRevisiWait" required>
                  <button type="button" class="btn btn-outline-navy px-3" onclick="cekAksesDrive('tautanProposalRevisiWait', 'driveAccessResultRevisiWait')">Cek Akses</button>
                  <button type="submit" class="btn btn-navy px-3" data-loading-text="Menyimpan...">Simpan Revisi</button>
                </div>
                <div id="fbPropRevisiWait" class="inline-field-feedback"></div>
                <div id="driveAccessResultRevisiWait" class="small mt-2 d-none"></div>
              </form>
            <?php endif; ?>

          <?php elseif ($statusSurat === 'Disetujui & Ber-TTD'): ?>
            <?php if (! empty($proposal['tautan_proposal_revisi'])): ?>
              <div class="p-3 bg-light border rounded-3 small mb-3">
                <div class="fw-semibold text-dark mb-1"><i class="bi bi-file-earmark-check text-primary me-1"></i> Link Proposal Hasil Revisi</div>
                <a href="<?= esc($proposal['tautan_proposal_revisi']) ?>" target="_blank" rel="noopener" class="text-break"><?= esc($proposal['tautan_proposal_revisi']) ?></a>
              </div>
            <?php endif; ?>

            <div class="d-grid gap-2 mb-4">
              <a href="<?= base_url('mahasiswa/proposal/cetak-surat-revisi') ?>" target="_blank" class="btn btn-success rounded-pill py-2 fw-semibold">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Download PDF Surat Revisi (Ber-TTD)
              </a>
            </div>

            <?php if (! empty($proposal['tautan_revisi_final'])): ?>
              <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 small mb-3">
                <div class="fw-bold text-success mb-1"><i class="bi bi-check-circle-fill me-1"></i> Folder Drive Revisi Final Terkirim</div>
                <a href="<?= esc($proposal['tautan_revisi_final']) ?>" target="_blank" rel="noopener" class="text-break"><?= esc($proposal['tautan_revisi_final']) ?></a>
              </div>
            <?php endif; ?>

            <?php if ($is_ketua && ! in_array($statusProp, ['Layak', 'Tidak Layak'], true)): ?>
              <form action="<?= base_url('mahasiswa/proposal/kirim-revisi-final') ?>" method="post" class="sipkm-form border-top pt-3">
                <?= csrf_field() ?>
                <label for="tautanFinalDrive" class="form-label small fw-semibold">
                  Link Folder Google Drive Revisi Final (Isi: Proposal Revisi + PDF Surat Ber-TTD)
                </label>
                <div class="input-group mb-2">
                  <input type="url" id="tautanFinalDrive" name="tautan_revisi_final" class="form-control" placeholder="https://drive.google.com/drive/folders/..." value="<?= esc(old('tautan_revisi_final', $proposal['tautan_revisi_final'] ?? '')) ?>" data-inline-validate="required|drive" data-feedback-id="fbDriveFinal" required>
                  <button type="button" class="btn btn-outline-navy px-3" onclick="cekAksesDrive('tautanFinalDrive', 'driveAccessResultFinal')">Cek Akses</button>
                  <button type="submit" class="btn btn-navy px-3" data-loading-text="Mengirim...">Kirim ke Admin</button>
                </div>
                <div id="fbDriveFinal" class="inline-field-feedback"></div>
                <div id="driveAccessResultFinal" class="small mt-2 d-none"></div>
              </form>
            <?php endif; ?>
          <?php endif; ?>
        <?php endif; ?>
      </div>
    </div>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
function bukaEditProposal() {
  ['jenisPkmInput', 'judulPropInput', 'docsPropInput'].forEach((id) => {
    const el = document.getElementById(id);
    if (el) el.disabled = false;
  });
  const chk = document.getElementById('chkAksesDriveAwal');
  if (chk) {
    chk.disabled = false;
    chk.required = true;
    chk.checked = false;
  }
  document.getElementById('wrapChkAksesAwal')?.classList.remove('d-none');
  document.getElementById('wrapSaveProposal')?.classList.remove('d-none');
  document.getElementById('btnEditProposal')?.classList.add('d-none');
}

function tutupEditProposal() {
  window.location.reload();
}

async function cekAksesDrive(inputId, resultId) {
  const input = document.getElementById(inputId);
  const resultBox = document.getElementById(resultId);
  if (!input || !resultBox) return;

  const url = input.value.trim();
  resultBox.classList.remove('d-none');

  if (!/^https:\/\/drive\.google\.com\/.+/.test(url)) {
    resultBox.className = 'small mt-2 p-2 rounded-3 bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25';
    resultBox.innerHTML = '<i class="bi bi-x-circle me-1"></i> Tautan harus berasal dari Google Drive resmi (https://drive.google.com/...).';
    return;
  }

  resultBox.className = 'small mt-2 p-2 rounded-3 bg-light text-muted border';
  resultBox.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Mengecek hak akses tautan Google Drive...';

  try {
    const body = new URLSearchParams({ url });
    const res = await sipkmFetch('<?= base_url('mahasiswa/proposal/cek-akses-drive') ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded;charset=UTF-8' },
      body: body.toString(),
    });
    const data = await res.json();

    if (data.csrf_hash) {
      document.querySelector('meta[name="csrf-token"]')?.setAttribute('content', data.csrf_hash);
      document.querySelectorAll('input[name="<?= csrf_token() ?>"]').forEach((el) => {
        el.value = data.csrf_hash;
      });
    }

    if (data.status === 'open') {
      resultBox.className = 'small mt-2 p-2 rounded-3 bg-success bg-opacity-10 text-success border border-success border-opacity-25 fw-semibold';
      resultBox.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> ' + data.message;
    } else if (data.status === 'locked' || data.status === 'invalid') {
      resultBox.className = 'small mt-2 p-2 rounded-3 bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 fw-semibold';
      resultBox.innerHTML = '<i class="bi bi-lock-fill me-1"></i> ' + data.message;
    } else {
      resultBox.className = 'small mt-2 p-2 rounded-3 bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25';
      resultBox.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i> ' + data.message;
    }
  } catch (err) {
    resultBox.className = 'small mt-2 p-2 rounded-3 bg-warning bg-opacity-10 text-warning-emphasis border border-warning border-opacity-25';
    resultBox.innerHTML = '<i class="bi bi-exclamation-triangle me-1"></i> Gagal memeriksa otomatis. Pastikan manual akses Drive disetel ke Pelihat (Viewer).';
  }
}
</script>
<?= $this->endSection() ?>
