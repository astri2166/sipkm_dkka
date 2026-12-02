<?= $this->extend('layouts/main_layout') ?>

<?= $this->section('content') ?>
<?php $prefix = $routePrefix ?? 'admin'; ?>
<?php $tab = $active_tab ?? 'awal'; ?>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
  <div>
    <h5 class="fw-bold mb-1">Pengelolaan Proposal PKM (3 Tahap)</h5>
    <p class="text-muted small mb-0">Alur revisi 1× terpisah per tahap agar plotting awal, revisi final, dan penetapan kelayakan tidak tertukar.</p>
  </div>
</div>

<!-- 3 Tab Navigasi Terpisah -->
<ul class="nav nav-pills gap-2 mb-4" id="proposalTabs" role="tablist">
  <li class="nav-item" role="presentation">
    <button class="nav-link rounded-pill px-4 <?= $tab === 'awal' ? 'active' : 'bg-white border text-dark' ?>" data-bs-toggle="pill" data-bs-target="#tabAwal" type="button">
      1. Proposal Awal &amp; Plotting
      <span class="badge bg-warning text-dark ms-1"><?= count($tab_proposal_awal ?? []) ?></span>
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link rounded-pill px-4 <?= $tab === 'revisi' ? 'active' : 'bg-white border text-dark' ?>" data-bs-toggle="pill" data-bs-target="#tabRevisiFinal" type="button">
      2. Pengumpulan Revisi Final
      <span class="badge bg-info text-dark ms-1"><?= count($tab_revisi_final ?? []) ?></span>
    </button>
  </li>
  <li class="nav-item" role="presentation">
    <button class="nav-link rounded-pill px-4 <?= $tab === 'kelayakan' ? 'active' : 'bg-white border text-dark' ?>" data-bs-toggle="pill" data-bs-target="#tabKelayakan" type="button">
      3. Penetapan Kelayakan
      <span class="badge bg-success ms-1"><?= count($tab_penetapan_kelayakan ?? []) ?></span>
    </button>
  </li>
</ul>

<!-- Skeleton Shimmer Table saat perpindahan tab -->
<div id="adminTabSkeleton" class="clean-card p-4 d-none mb-3">
  <?php for ($r = 0; $r < 4; $r++): ?>
    <div class="skeleton-shimmer skeleton-line mb-3" style="height: 22px;"></div>
  <?php endfor; ?>
</div>

<div class="tab-content">
  <!-- ====================================================================== -->
  <!-- TAB 1: PROPOSAL AWAL & PLOTTING DOSEN PENINJAU                         -->
  <!-- ====================================================================== -->
  <div class="tab-pane fade <?= $tab === 'awal' ? 'show active' : '' ?>" id="tabAwal">
    <div class="clean-card p-3">
      <!-- Bulk Plotting Bar -->
      <form action="<?= base_url($prefix . '/proposal/bulk-plotting') ?>" method="post" class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3 mb-3 border-bottom" id="formBulkPlotting">
        <?= csrf_field() ?>
        <input type="hidden" name="selectedProposals" id="bulkProposalIds" value="">
        <div class="small text-muted">
          Centang proposal awal lalu pilih Dosen Peninjau untuk plotting massal.
        </div>
        <div class="d-flex gap-2">
          <select name="id_user" class="form-select form-select-sm" style="min-width: 220px;" required>
            <option value="">-- Pilih Dosen Peninjau --</option>
            <?php foreach (($daftar_dosen ?? []) as $d): ?>
              <option value="<?= esc($d['id_user']) ?>"><?= esc($d['nama_lengkap']) ?></option>
            <?php endforeach; ?>
          </select>
          <button type="submit" class="btn btn-navy btn-sm px-3" onclick="return prepareBulkIds();">
            Plotting Massal
          </button>
        </div>
      </form>

      <div class="table-responsive">
        <table class="table clean-table mb-0">
          <thead>
            <tr>
              <th style="width: 36px;"><input type="checkbox" class="form-check-input" id="checkAllAwal"></th>
              <th>Kelompok &amp; Judul Proposal</th>
              <th>Skema</th>
              <th>Status</th>
              <th>Dosen Peninjau</th>
              <th class="text-end">Plotting Satuan</th>
            </tr>
          </thead>
          <tbody>
            <?php if (! empty($tab_proposal_awal)): ?>
              <?php foreach ($tab_proposal_awal as $p): ?>
                <tr>
                  <td><input type="checkbox" class="form-check-input chk-proposal-awal" value="<?= esc($p['id_proposal']) ?>"></td>
                  <td>
                    <div class="fw-semibold text-dark"><?= esc($p['judul_proposal']) ?></div>
                    <small class="text-muted"><?= esc($p['nama_kelompok']) ?> &bull; Ketua: <?= esc($p['nama_ketua'] ?? '-') ?></small>
                  </td>
                  <td><span class="badge-pastel badge-pastel-blue"><?= esc($p['jenis_pkm']) ?></span></td>
                  <td>
                    <span class="badge-pastel <?= $p['status_proposal'] === 'Diunggah' ? 'badge-pastel-yellow' : 'badge-pastel-blue' ?>">
                      <?= esc($p['status_proposal']) ?>
                    </span>
                  </td>
                  <td class="small"><?= esc($p['nama_peninjau'] ?? 'Belum di-plotting') ?></td>
                  <td class="text-end">
                    <form action="<?= base_url($prefix . '/proposal/plotting') ?>" method="post" class="d-inline-flex gap-1">
                      <?= csrf_field() ?>
                      <input type="hidden" name="id_proposal" value="<?= esc($p['id_proposal']) ?>">
                      <select name="id_user" class="form-select form-select-sm" style="width: 180px;" required>
                        <option value="">-- Pilih Peninjau --</option>
                        <?php foreach (($daftar_dosen ?? []) as $d): ?>
                          <option value="<?= esc($d['id_user']) ?>" <?= (int) ($p['id_peninjau'] ?? 0) === (int) $d['id_user'] ? 'selected' : '' ?>>
                            <?= esc($d['nama_lengkap']) ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="btn btn-sm btn-outline-navy">Plot</button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="6" class="text-center py-4 text-muted small">Tidak ada proposal awal pada tahap ini.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ====================================================================== -->
  <!-- TAB 2: PENGUMPULAN REVISI FINAL (FOLDER DRIVE DARI MAHASISWA)          -->
  <!-- ====================================================================== -->
  <div class="tab-pane fade <?= $tab === 'revisi' ? 'show active' : '' ?>" id="tabRevisiFinal">
    <div class="clean-card p-3">
      <div class="table-responsive">
        <table class="table clean-table mb-0">
          <thead>
            <tr>
              <th>Kelompok &amp; Judul Proposal</th>
              <th>Dosen Pembimbing</th>
              <th>Status Surat Revisi</th>
              <th>Tgl Unggah Revisi</th>
              <th class="text-end">Folder Drive Revisi Final</th>
            </tr>
          </thead>
          <tbody>
            <?php if (! empty($tab_revisi_final)): ?>
              <?php foreach ($tab_revisi_final as $p): ?>
                <tr>
                  <td>
                    <div class="fw-semibold text-dark"><?= esc($p['judul_proposal']) ?></div>
                    <small class="text-muted"><?= esc($p['nama_kelompok']) ?> &bull; <?= esc($p['jenis_pkm']) ?></small>
                  </td>
                  <td class="small"><?= esc($p['nama_pembimbing'] ?? '-') ?></td>
                  <td>
                    <span class="badge-pastel <?= ($p['status_surat_revisi'] ?? '') === 'Disetujui & Ber-TTD' ? 'badge-pastel-green' : 'badge-pastel-yellow' ?>">
                      <?= esc($p['status_surat_revisi'] ?? '-') ?>
                    </span>
                  </td>
                  <td class="small"><?= esc($p['tgl_unggah_revisi'] ?? 'Belum diunggah') ?></td>
                  <td class="text-end">
                    <?php if (! empty($p['tautan_revisi_final'])): ?>
                      <a href="<?= esc($p['tautan_revisi_final']) ?>" target="_blank" rel="noopener" class="btn btn-sm btn-navy rounded-pill px-3">
                        <i class="bi bi-folder2-open me-1"></i> Buka Folder Drive
                      </a>
                    <?php else: ?>
                      <span class="badge-pastel badge-pastel-slate">Menunggu Mahasiswa</span>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="5" class="text-center py-4 text-muted small">Belum ada berkas Revisi Final yang dikumpulkan mahasiswa.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- ====================================================================== -->
  <!-- TAB 3: PENETAPAN KELAYAKAN AKHIR (LAYAK / TIDAK LAYAK)                 -->
  <!-- ====================================================================== -->
  <div class="tab-pane fade <?= $tab === 'kelayakan' ? 'show active' : '' ?>" id="tabKelayakan">
    <div class="clean-card p-3">
      <div class="table-responsive">
        <table class="table clean-table mb-0">
          <thead>
            <tr>
              <th>Kelompok &amp; Judul Proposal</th>
              <th>Berkas Final</th>
              <th>Status Akhir</th>
              <th class="text-end">Penetapan Kelayakan</th>
            </tr>
          </thead>
          <tbody>
            <?php if (! empty($tab_penetapan_kelayakan)): ?>
              <?php foreach ($tab_penetapan_kelayakan as $p): ?>
                <?php
                  $badgeCls = match ($p['status_proposal']) {
                      'Layak'       => 'badge-pastel-green',
                      'Tidak Layak' => 'badge-pastel-red',
                      default       => 'badge-pastel-blue',
                  };
                ?>
                <tr>
                  <td>
                    <div class="fw-semibold text-dark"><?= esc($p['judul_proposal']) ?></div>
                    <small class="text-muted"><?= esc($p['nama_kelompok']) ?> &bull; Pembimbing: <?= esc($p['nama_pembimbing'] ?? '-') ?></small>
                  </td>
                  <td>
                    <?php if (! empty($p['tautan_revisi_final'])): ?>
                      <a href="<?= esc($p['tautan_revisi_final']) ?>" target="_blank" rel="noopener" class="small text-decoration-none fw-semibold">
                        <i class="bi bi-box-arrow-up-right me-1"></i> Cek Drive Final
                      </a>
                    <?php endif; ?>
                  </td>
                  <td><span class="badge-pastel <?= $badgeCls ?>"><?= esc($p['status_proposal']) ?></span></td>
                  <td class="text-end">
                    <div class="d-inline-flex gap-1">
                      <form action="<?= base_url($prefix . '/proposal/kelayakan') ?>" method="post" data-confirm="Tetapkan proposal ini sebagai LAYAK?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_proposal" value="<?= esc($p['id_proposal']) ?>">
                        <input type="hidden" name="status_proposal" value="Layak">
                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                          <i class="bi bi-check2-circle me-1"></i> Tetapkan Layak
                        </button>
                      </form>
                      <form action="<?= base_url($prefix . '/proposal/kelayakan') ?>" method="post" data-confirm="Tetapkan proposal ini sebagai TIDAK LAYAK?">
                        <?= csrf_field() ?>
                        <input type="hidden" name="id_proposal" value="<?= esc($p['id_proposal']) ?>">
                        <input type="hidden" name="status_proposal" value="Tidak Layak">
                        <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                          <i class="bi bi-x-circle me-1"></i> Tidak Layak
                        </button>
                      </form>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php else: ?>
              <tr><td colspan="4" class="text-center py-4 text-muted small">Belum ada proposal yang siap ditetapkan kelayakannya.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
const checkAll = document.getElementById('checkAllAwal');
if (checkAll) {
  checkAll.addEventListener('change', () => {
    document.querySelectorAll('.chk-proposal-awal').forEach((chk) => {
      chk.checked = checkAll.checked;
    });
  });
}

function prepareBulkIds() {
  const checked = Array.from(document.querySelectorAll('.chk-proposal-awal:checked')).map((el) => el.value);
  if (checked.length === 0) {
    showSipkmToast('Pilih minimal satu proposal untuk di-plotting massal.', 'warning');
    return false;
  }
  document.getElementById('bulkProposalIds').value = checked.join(',');
  return true;
}
</script>
<?= $this->endSection() ?>
