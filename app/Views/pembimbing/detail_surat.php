<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$stTtd    = (string) ($prop['statusPengajuanTtd'] ?? 'Belum Diajukan');
$isSigned = ($stTtd === 'Disetujui & Ber-TTD' && ! empty($prop['ttdPembimbing']));
?>

<div class="flex flex-wrap items-center justify-between gap-3">
  <a href="<?= base_url('pembimbing/pengesahan') ?>" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-[#112250] hover:border-[#112250]">&larr; Kembali ke Daftar Pengesahan</a>
  <div class="flex items-center gap-2">
    <a href="<?= base_url('pembimbing/surat-revisi/cetak/' . (int) $prop['idProposal']) ?>" target="_blank" class="px-4 py-2 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F]">Pratinjau / PDF Surat Pengajuan</a>
    <span class="px-3 py-1.5 rounded-full bg-[#112250] text-white text-xs font-extrabold"><?= esc($stTtd) ?></span>
  </div>
</div>

<!-- SPLIT-SCREEN PEMERIKSAAN SURAT PENGAJUAN + LAMPIRAN DRIVE + CANVAS TTD PEMBIMBING -->
<div class="grid lg:grid-cols-12 gap-6 items-start">
  <!-- PANEL KIRI: RINCIAN REVISI KETUA + LAMPIRAN FOLDER DRIVE -->
  <div class="lg:col-span-7 space-y-5">
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4 text-xs">
      <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
        <h3 class="text-sm font-extrabold text-[#112250]">Rincian Perbaikan / Revisi dari Ketua Tim</h3>
        <span class="px-2.5 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] text-[10px] font-extrabold"><?= esc($prop['jenisPKM']) ?></span>
      </div>
      <p class="font-bold text-[#112250]"><?= esc($prop['judulProposal']) ?></p>
      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 whitespace-pre-line text-slate-700 leading-relaxed">
        <?= trim((string) ($prop['rincianRevisiKetua'] ?? '')) !== '' ? esc($prop['rincianRevisiKetua']) : 'Ketua tim belum mengisi rincian perbaikan pada surat.' ?>
      </div>

      <div class="pt-2 border-t border-slate-100 space-y-2">
        <p class="font-extrabold text-[#112250]">Tautan Folder Google Drive Lampiran Bukti Revisi (Draft Revisi + PDF Surat Peninjau):</p>
        <?php if (! empty($prop['tautanDriveLampiran'])): ?>
          <a href="<?= esc($prop['tautanDriveLampiran']) ?>" target="_blank" rel="noopener noreferrer"
             class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 font-extrabold hover:border-emerald-500 transition break-all">
            <span>Buka Folder Google Drive Lampiran Revisi</span>
            <span>&#8599;</span>
          </a>
        <?php else: ?>
          <p class="text-amber-700 font-semibold">Mahasiswa belum mengunggah tautan Folder Google Drive lampiran pada Kartu 2.</p>
        <?php endif; ?>
      </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
      <div class="px-5 py-3.5 bg-[#FAF8F5] border-b border-slate-200 flex items-center justify-between">
        <span class="text-xs font-extrabold text-[#112250]">Pratinjau Dokumen Google Drive</span>
        <a href="<?= esc($preview['original_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-[#3C507D] hover:underline">Buka Tab Baru &#8599;</a>
      </div>
      <?php if ($preview['is_embeddable']): ?>
        <iframe src="<?= esc($preview['embed_url']) ?>" class="w-full h-[480px] border-0 bg-slate-100"></iframe>
      <?php else: ?>
        <div class="p-8 text-center text-xs text-slate-500">Buka tautan pada tab baru untuk meninjau berkas bukti revisi mahasiswa.</div>
      <?php endif; ?>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-2 text-xs">
      <h3 class="font-extrabold text-[#112250] text-sm">Ringkasan Hasil Peninjauan DKKA</h3>
      <p><strong>Peninjau Administrasi (<?= esc($prop['namaPeninjauAdm'] ?? '-') ?>):</strong> <?= ! empty($parsedAdmin['items']) ? count($parsedAdmin['items']) . ' butir temuan' : (($prop['statusPenugasanAdm'] ?? '') === 'Selesai' ? 'Semua aspek sesuai' : 'Belum selesai') ?></p>
      <p><strong>Peninjau Substansi (<?= esc($prop['namaPeninjauSub'] ?? '-') ?>):</strong> <?= ($prop['statusPenugasanSub'] ?? '') === 'Selesai' ? ((int) ($parsedSubst['total_nilai'] ?? 0) . ' / 700') : 'Belum selesai' ?></p>
    </div>
  </div>

  <!-- PANEL KANAN: PENGESAHAN CANVAS TTD DIGITAL ATAU TOLAK DENGAN CATATAN -->
  <div class="lg:col-span-5 space-y-5">
    <?php if ($isSigned): ?>
      <div class="bg-white rounded-3xl border border-emerald-200 p-6 shadow-xs text-center space-y-3">
        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-xs font-extrabold">Disetujui &amp; Ber-TTD Digital</span>
        <img src="<?= base_url($prop['ttdPembimbing']) ?>" alt="TTD Pembimbing" class="h-24 mx-auto object-contain border border-slate-100 rounded-xl p-2 bg-[#FAF8F5]">
        <p class="text-xs text-slate-500">Disahkan pada tanggal <?= esc($prop['tglTtdPembimbing']) ?></p>
      </div>
    <?php else: ?>
      <!-- FORM SETUJUI & TTD CANVAS -->
      <form id="formTtdPembimbing" action="<?= base_url('pembimbing/surat-revisi/ttd/' . (int) $prop['idProposal']) ?>" method="post" onsubmit="return validatePembimbingSign()" class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
        <?= csrf_field() ?>
        <h3 class="text-sm font-extrabold text-[#112250]">1. Setujui &amp; Bubuhkan TTD Digital Pembimbing</h3>
        <p class="text-xs text-slate-500">Goreskan tanda tangan Anda pada kotak kanvas di bawah ini untuk mengesahkan Surat Pengajuan TTD Pembimbing.</p>

        <div class="rounded-2xl border-2 border-dashed border-[#3C507D]/40 bg-[#FAF8F5] p-2">
          <canvas id="canvasTtdPemb" width="420" height="170" class="w-full h-40 bg-white rounded-xl cursor-crosshair touch-none"></canvas>
        </div>
        <input type="hidden" id="inputTtdPemb" name="ttd_canvas">

        <div class="flex items-center justify-between gap-2">
          <button type="button" id="btnClearTtdPemb" class="px-3.5 py-2 rounded-xl bg-slate-100 text-slate-600 text-xs font-bold hover:bg-slate-200">Bersihkan Kanvas</button>
          <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold hover:bg-emerald-700 shadow-sm">Setujui &amp; Sahkan TTD</button>
        </div>
      </form>

      <!-- FORM TOLAK TTD + CATATAN PENOLAKAN -->
      <form action="<?= base_url('pembimbing/surat-revisi/tolak/' . (int) $prop['idProposal']) ?>" method="post" class="bg-white rounded-3xl border border-rose-200 p-6 shadow-xs space-y-3">
        <?= csrf_field() ?>
        <h3 class="text-sm font-extrabold text-rose-700">2. Tolak TTD &amp; Kembalikan Revisi</h3>
        <textarea name="catatanPenolakanPembimbing" rows="3" required placeholder="Tuliskan catatan bagian yang masih harus diperbaiki mahasiswa sebelum disahkan..." class="w-full px-3.5 py-2.5 rounded-xl bg-rose-50/40 border border-rose-200 text-xs outline-none focus:ring-2 focus:ring-rose-500"></textarea>
        <button type="submit" class="w-full py-2.5 rounded-xl bg-rose-600 text-white text-xs font-extrabold hover:bg-rose-700">Tolak &amp; Kembalikan ke Mahasiswa</button>
      </form>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  const sigPemb = initSignatureCanvas('canvasTtdPemb', 'inputTtdPemb', 'btnClearTtdPemb');
  function validatePembimbingSign() {
    if (!sigPemb || sigPemb.isEmpty()) {
      alert('Silakan bubuhkan Tanda Tangan Digital pada area kanvas terlebih dahulu.');
      return false;
    }
    document.getElementById('inputTtdPemb').value = sigPemb.exportPng();
    return true;
  }
</script>
<?= $this->endSection() ?>
