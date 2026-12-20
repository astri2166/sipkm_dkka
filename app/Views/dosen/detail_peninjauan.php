<?php use App\Models\PeninjauanProposalModel; ?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$jenisTinjauan     = (string) ($jenisTinjauan ?? $pen['jenisTinjauan'] ?? 'Administrasi');
$isAdminTask       = $jenisTinjauan === 'Administrasi';
$hasActiveTemplate = $isAdminTask
    ? (trim((string) $pen['catatanAdministrasi']) !== '')
    : (trim((string) $pen['catatanSubstansi']) !== '');
$taskBadgeCls      = $isAdminTask
    ? 'bg-amber-100 text-amber-800 border-amber-200'
    : 'bg-indigo-100 text-indigo-800 border-indigo-200';
?>

<div class="flex flex-wrap items-center justify-between gap-3">
  <a href="<?= base_url('dosen/peninjauan') ?>" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-[#112250] hover:border-[#112250]">&larr; Kembali ke Daftar Tugas</a>
  <div class="flex flex-wrap items-center gap-2">
    <span class="px-3 py-1.5 rounded-full border text-xs font-extrabold <?= $taskBadgeCls ?>">
      Slot Tugas: Peninjau <?= esc($jenisTinjauan) ?>
    </span>
    <?php if (! empty($pen['ttdPeninjau'])): ?>
      <a href="<?= base_url('dosen/peninjauan/cetak-surat/' . (int) $pen['idPeninjauan']) ?>" target="_blank" class="px-4 py-2 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F]">Lihat Surat Hasil Peninjauan</a>
    <?php endif; ?>
    <span class="px-3 py-1.5 rounded-full text-xs font-extrabold <?= $isLocked ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' ?>">
      <?= $isLocked ? 'Selesai & Ber-TTD Peninjau' : 'Draft Peninjauan Aktif' ?>
    </span>
  </div>
</div>

<!-- FULL-PAGE SPLIT-SCREEN: KIRI IFRAME GOOGLE DOCS / KANAN CARD 1 + CARD 2 + CANVAS TTD PENINJAU -->
<div class="grid lg:grid-cols-12 gap-6 items-start">

  <!-- PANEL KIRI: PRATINJAU GOOGLE DOCS -->
  <div class="lg:col-span-6 lg:sticky lg:top-20 bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-5 py-3.5 bg-[#FAF8F5] border-b border-slate-200 flex items-center justify-between gap-2">
      <div class="min-w-0">
        <p class="text-xs font-extrabold text-[#112250] truncate"><?= esc($pen['judulProposal']) ?></p>
        <p class="text-[11px] text-slate-500"><?= esc($pen['namaKelompok']) ?> · Skema <?= esc($pen['jenisPKM']) ?></p>
      </div>
      <a href="<?= esc($preview['original_url']) ?>" target="_blank" rel="noopener noreferrer" class="shrink-0 text-xs font-bold text-[#3C507D] hover:underline">Buka Tab Baru &#8599;</a>
    </div>
    <?php if ($preview['is_embeddable']): ?>
      <iframe src="<?= esc($preview['embed_url']) ?>" class="w-full h-[680px] border-0 bg-slate-100"></iframe>
    <?php else: ?>
      <div class="p-10 text-center text-xs text-slate-500">Pratinjau tersemat tidak tersedia untuk format URL ini. Silakan buka di tab baru.</div>
    <?php endif; ?>
  </div>

  <!-- PANEL KANAN: 1 TEMPLATE SESUAI TUGAS PLOTTING + TTD PENINJAU -->
  <div class="lg:col-span-6 space-y-6">

    <?php if ($isAdminTask): ?>
    <!-- TEMPLATE ADMINISTRASI (DINAMIS DARI TEMPLATE_PENILAIAN) -->
    <form action="<?= base_url('dosen/peninjauan/simpan-administrasi/' . (int) $pen['idPeninjauan']) ?>" method="post" class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
      <?= csrf_field() ?>
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div>
          <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">Template Administrasi</span>
          <h2 class="text-sm font-extrabold text-[#112250] mt-1">Penilaian Administrasi (<?= count($aspekAdmin) ?> Aspek)</h2>
        </div>
        <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?= $hasActiveTemplate ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' ?>">
          <?= $hasActiveTemplate ? 'Tersimpan' : 'Belum Disimpan' ?>
        </span>
      </div>

      <div class="grid sm:grid-cols-2 gap-3 text-xs">
        <div>
          <label class="block font-bold text-slate-600 mb-1">Bidang Ilmu Pengusul</label>
          <input type="text" name="bidang_ilmu" value="<?= esc($parsedAdmin['bidang_ilmu'] ?? '') ?>" <?= $isLocked ? 'readonly' : '' ?> placeholder="Contoh: Teknologi Informasi" class="w-full px-3 py-2 rounded-xl border border-slate-200">
        </div>
        <label class="flex items-center gap-2 p-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 cursor-pointer self-end">
          <input type="checkbox" name="semua_sesuai" value="1" <?= ! empty($parsedAdmin['semua_sesuai']) ? 'checked' : '' ?> <?= $isLocked ? 'disabled' : '' ?>>
          <span class="font-bold text-[#112250]">Semua Aspek Sesuai (0 Kesalahan)</span>
        </label>
      </div>

      <div class="max-h-72 overflow-y-auto space-y-2 pr-1">
        <?php foreach ($aspekAdmin as $a):
          $no      = (int) $a['no'];
          $checked = ! empty($parsedAdmin['checked'][$no]);
          $note    = $parsedAdmin['notes'][$no] ?? '';
        ?>
          <div class="p-3 rounded-xl bg-[#FAF8F5] border border-slate-200/80 text-xs space-y-1.5">
            <label class="flex items-start gap-2 cursor-pointer">
              <input type="checkbox" name="adm_check[<?= $no ?>]" value="1" <?= $checked ? 'checked' : '' ?> <?= $isLocked ? 'disabled' : '' ?> class="mt-0.5">
              <span class="font-semibold text-slate-700"><strong>#<?= $no ?>.</strong> <?= esc($a['aspek']) ?></span>
            </label>
            <input type="text" name="adm_note[<?= $no ?>]" value="<?= esc($note) ?>" <?= $isLocked ? 'readonly' : '' ?> placeholder="Catatan khusus butir ini (opsional)..." class="w-full px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px]">
          </div>
        <?php endforeach; ?>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Catatan Tambahan Administrasi</label>
        <textarea name="catatan_tambahan" rows="2" <?= $isLocked ? 'readonly' : '' ?> class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs"><?= esc($parsedAdmin['catatan_tambahan'] ?? '') ?></textarea>
      </div>

      <?php if (! $isLocked): ?>
        <div class="flex justify-end">
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#3C507D] text-white text-xs font-extrabold hover:bg-[#112250]">
            Simpan Draf Penilaian Administrasi
          </button>
        </div>
      <?php endif; ?>
    </form>

    <?php else: ?>
    <!-- TEMPLATE SUBSTANSI SESUAI SKEMA PKM (NILAI = BOBOT X SKOR) -->
    <form action="<?= base_url('dosen/peninjauan/simpan-substansi/' . (int) $pen['idPeninjauan']) ?>" method="post" class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
      <?= csrf_field() ?>
      <div class="flex items-center justify-between pb-3 border-b border-slate-100">
        <div>
          <span class="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-extrabold">Template Substansi · <?= esc($pen['jenisPKM']) ?></span>
          <h2 class="text-sm font-extrabold text-[#112250] mt-1">Penilaian Substansi (Nilai = Bobot x Skor)</h2>
        </div>
        <span id="liveSubstTotalBadge" class="px-3 py-1 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-extrabold">
          Total: <?= (int) ($parsedSubst['total_nilai'] ?? 0) ?> / 700
        </span>
      </div>

      <div class="space-y-3">
        <?php foreach ($rubrikSubst as $r):
          $k      = (string) $r['key'];
          $bobot  = (int) $r['bobot'];
          $curS   = (int) ($parsedSubst['scores'][$k] ?? 0);
          $curN   = $curS * $bobot;
          $curC   = $parsedSubst['notes'][$k] ?? '';
        ?>
          <div class="p-3.5 rounded-2xl bg-[#FAF8F5] border border-slate-200/80 text-xs space-y-2 subst-item-row" data-bobot="<?= $bobot ?>">
            <div class="flex items-start justify-between gap-2">
              <p class="font-bold text-[#112250]"><strong>[<?= esc($r['no']) ?>]</strong> <?= esc($r['kriteria']) ?></p>
              <span class="shrink-0 px-2 py-0.5 rounded bg-white border border-slate-200 text-[11px] font-bold">Bobot <?= $bobot ?>%</span>
            </div>
            <div class="grid sm:grid-cols-3 gap-2 items-center">
              <select name="sub_score[<?= esc($k) ?>]" required <?= $isLocked ? 'disabled' : '' ?> onchange="recalcSubstansiTotal()" class="subst-score-select px-3 py-2 rounded-xl bg-white border border-slate-200 font-bold text-[#112250]">
                <option value="">-- Pilih Skor --</option>
                <?php foreach (PeninjauanProposalModel::SKOR_SUBSTANSI as $sVal => $sLbl): ?>
                  <option value="<?= $sVal ?>" <?= $curS === $sVal ? 'selected' : '' ?>><?= $sVal ?> — <?= esc($sLbl) ?></option>
                <?php endforeach; ?>
              </select>
              <input type="text" name="sub_note[<?= esc($k) ?>]" value="<?= esc($curC) ?>" <?= $isLocked ? 'readonly' : '' ?> placeholder="Komentar kriteria ini..." class="px-3 py-2 rounded-xl bg-white border border-slate-200">
              <div class="text-right font-extrabold text-[#112250] subst-nilai-cell">Nilai: <?= $curN ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Komentar & Masukan Umum Substansi</label>
        <textarea name="komentar_substansi" rows="2" <?= $isLocked ? 'readonly' : '' ?> class="w-full px-3.5 py-2 rounded-xl border border-slate-200 text-xs"><?= esc($parsedSubst['komentar'] ?? '') ?></textarea>
      </div>

      <?php if (! $isLocked): ?>
        <div class="flex justify-end">
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#3C507D] text-white text-xs font-extrabold hover:bg-[#112250]">
            Simpan Draf Penilaian Substansi
          </button>
        </div>
      <?php endif; ?>
    </form>
    <?php endif; ?>

    <!-- TTD DIGITAL PENINJAU WAJIB -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
      <?php if ($isLocked): ?>
        <div class="text-center space-y-3">
          <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-extrabold">TTD Peninjau <?= esc($jenisTinjauan) ?> Sudah Sah &amp; Tersimpan</span>
          <img src="<?= base_url($pen['ttdPeninjau']) ?>" alt="TTD Peninjau" class="h-24 mx-auto object-contain border border-slate-100 rounded-xl p-2 bg-[#FAF8F5]">
          <p class="text-xs text-slate-500">Selesai ditinjau pada tanggal <?= esc($pen['tglSelesaiTinjau']) ?></p>
        </div>
      <?php else: ?>
        <form id="formKirimSuratRevisi" action="<?= base_url('dosen/peninjauan/kirim-ke-mahasiswa/' . (int) $pen['idPeninjauan']) ?>" method="post" onsubmit="return validatePeninjauSubmit()" class="space-y-4">
          <?= csrf_field() ?>
          <div>
            <h3 class="text-sm font-extrabold text-[#112250]">Tanda Tangan Digital Dosen Peninjau <?= esc($jenisTinjauan) ?> (Wajib)</h3>
            <p class="text-xs text-slate-500 mt-0.5">Simpan draf Penilaian <?= esc($jenisTinjauan) ?> di atas terlebih dahulu, lalu bubuhkan tanda tangan Anda untuk mengesahkan hasil evaluasi.</p>
          </div>

          <?php if (! $hasActiveTemplate): ?>
            <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs font-semibold text-amber-900">
              Status Draf Penilaian <?= esc($jenisTinjauan) ?>: <strong>Belum Disimpan</strong>. Klik tombol Simpan Draf di atas terlebih dahulu.
            </div>
          <?php endif; ?>

          <div class="rounded-2xl border-2 border-dashed border-[#3C507D]/40 bg-[#FAF8F5] p-2">
            <canvas id="canvasTtdPeninjau" width="480" height="170" class="w-full h-40 bg-white rounded-xl cursor-crosshair touch-none"></canvas>
          </div>
          <input type="hidden" id="inputTtdPeninjau" name="ttd_canvas">

          <div class="flex flex-wrap items-center justify-between gap-2">
            <button type="button" id="btnClearTtdPeninjau" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200">Bersihkan Kanvas</button>
            <button type="submit" <?= ! $hasActiveTemplate ? 'disabled' : '' ?>
                    class="px-6 py-3 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
              Sahkan &amp; Kirim Hasil <?= esc($jenisTinjauan) ?> Ber-TTD
            </button>
          </div>
        </form>
      <?php endif; ?>
    </div>

  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  const sigPen = initSignatureCanvas('canvasTtdPeninjau', 'inputTtdPeninjau', 'btnClearTtdPeninjau');
  const HAS_TEMPLATE_SAVED = <?= $hasActiveTemplate ? 'true' : 'false' ?>;

  function recalcSubstansiTotal() {
    let total = 0;
    document.querySelectorAll('.subst-item-row').forEach((row) => {
      const bobot = parseInt(row.dataset.bobot || '0', 10);
      const sel = row.querySelector('.subst-score-select');
      const cell = row.querySelector('.subst-nilai-cell');
      const skor = parseInt((sel && sel.value) ? sel.value : '0', 10);
      const nilai = bobot * skor;
      total += nilai;
      if (cell) cell.textContent = `Nilai: ${nilai}`;
    });
    const badge = document.getElementById('liveSubstTotalBadge');
    if (badge) badge.textContent = `Total: ${total} / 700`;
  }

  function validatePeninjauSubmit() {
    if (!HAS_TEMPLATE_SAVED) {
      alert('Harap simpan draf Penilaian <?= esc($jenisTinjauan) ?> terlebih dahulu.');
      return false;
    }
    if (!sigPen || sigPen.isEmpty()) {
      alert('Tanda Tangan Digital Peninjau wajib diisi pada area kanvas sebelum mengesahkan hasil.');
      return false;
    }
    document.getElementById('inputTtdPeninjau').value = sigPen.exportPng();
    return confirm('Sahkan hasil Penilaian <?= esc($jenisTinjauan) ?> dengan TTD digital sekarang? Hasil akan terkunci permanen.');
  }
</script>
<?= $this->endSection() ?>
