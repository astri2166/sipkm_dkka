<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$prop             = $ctx['proposal'];
$pen              = $ctx['peninjauan'];
$isKetua          = $ctx['isKetua'];
$statusProp       = $prop['statusProposal'] ?? '';
?>

<!-- PENGUMUMAN KELAYAKAN DARI ADMIN DKKA -->
<?php if (in_array($statusProp, ['Layak', 'Tidak Layak'], true)): ?>
  <div class="p-5 rounded-3xl border <?= $statusProp === 'Layak' ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-900' ?> shadow-xs">
    <span class="px-3 py-1 rounded-full text-xs font-extrabold <?= $statusProp === 'Layak' ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' ?>">Hasil Penetapan Kelayakan DKKA</span>
    <p class="text-base font-extrabold mt-2">Status Proposal Tim Anda: <?= esc($statusProp) ?></p>
  </div>
<?php endif; ?>

<?php if (! $hasTtdPeninjau): ?>
  <!-- ATURAN 5(b): PRATINJAU SURAT REVISI BARU MUNCUL SETELAH DOSEN PENINJAU MEMBUBUHKAN TTD -->
  <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center space-y-3">
    <h2 class="text-base font-extrabold text-[#112250]">Surat Hasil Revisi Belum Terbit</h2>
    <p class="text-xs text-slate-500 max-w-lg mx-auto">
      Pratinjau Surat Hasil Revisi resmi, unduhan PDF, serta form pengumpulan Google Drive Final akan terbuka otomatis setelah Dosen Peninjau menyelesaikan evaluasi Administrasi, Substansi, dan membubuhkan Tanda Tangan Digital Peninjau.
    </p>
  </div>
<?php else: ?>
  <!-- ATURAN 5(c): PERINGATAN RISIKO TIDAK LAYAK BILA TTD PEMBIMBING BELUM DISAHKAN -->
  <?php if (! $hasTtdPembimbing): ?>
    <div class="p-5 rounded-2xl bg-amber-50 border-2 border-amber-300 text-amber-950 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="space-y-1 text-xs">
        <p class="font-extrabold text-sm text-amber-900">Peringatan: TTD Dosen Pembimbing Belum Disahkan</p>
        <p>Anda tetap diperbolehkan mengunduh PDF Surat Revisi dan mengirim tautan Google Drive Revisi Final karena TTD Peninjau telah terbit, namun <strong>proposal berisiko ditetapkan berstatus Tidak Layak</strong> oleh DKKA apabila TTD Dosen Pembimbing belum disahkan.</p>
      </div>
      <a href="<?= base_url('mahasiswa/bimbingan?tab=pra_final') ?>" class="shrink-0 px-4 py-2 rounded-xl bg-amber-600 text-white text-xs font-extrabold hover:bg-amber-700">
        Ajukan TTD ke Pembimbing &rarr;
      </a>
    </div>
  <?php endif; ?>

  <!-- PRATINJAU SURAT HASIL REVISI RESMI -->
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
      <div>
        <h2 class="text-base font-extrabold text-[#112250]">Pratinjau Surat Hasil Revisi Proposal PKM</h2>
        <p class="text-xs text-slate-500">Peninjau: <?= esc($pen['namaPeninjau']) ?> · Status Surat: <strong class="text-[#112250]"><?= esc($pen['statusSuratRevisi']) ?></strong></p>
      </div>
      <a href="<?= base_url('mahasiswa/proposal/cetak-surat-revisi') ?>" target="_blank"
         class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] shadow-sm">
        Unduh / Cetak PDF Surat Revisi
      </a>
    </div>

    <div class="grid lg:grid-cols-2 gap-6">
      <!-- RINGKASAN ADMINISTRASI -->
      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 space-y-3">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">Evaluasi Administrasi</h3>
        <?php if (! empty($parsedAdmin['semua_sesuai']) || empty($parsedAdmin['items'])): ?>
          <p class="text-xs font-semibold text-emerald-700">Tidak ada temuan kesalahan administrasi.</p>
        <?php else: ?>
          <ul class="space-y-1.5 text-xs text-slate-700">
            <?php foreach ($parsedAdmin['items'] as $it): ?>
              <li><strong>#<?= (int) $it['no'] ?>.</strong> <?= esc($it['aspek']) ?><?= $it['note'] !== '' ? ' <span class="text-rose-700 font-semibold">(' . esc($it['note']) . ')</span>' : '' ?></li>
            <?php endforeach; ?>
          </ul>
        <?php endif; ?>
        <?php if (! empty($parsedAdmin['catatan_tambahan'])): ?>
          <p class="text-xs text-slate-600 pt-2 border-t border-slate-200"><strong>Catatan:</strong> <?= esc($parsedAdmin['catatan_tambahan']) ?></p>
        <?php endif; ?>
      </div>

      <!-- RINGKASAN SUBSTANSI -->
      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 space-y-3">
        <div class="flex items-center justify-between">
          <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">Evaluasi Substansi (<?= esc($prop['jenisPKM']) ?>)</h3>
          <span class="px-2.5 py-1 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-extrabold">Total: <?= (int) ($parsedSubst['total_nilai'] ?? 0) ?> / 700</span>
        </div>
        <div class="space-y-1.5 text-xs">
          <?php foreach ($parsedSubst['rows'] ?? [] as $r): ?>
            <div class="flex justify-between gap-2 pb-1 border-b border-slate-200/70">
              <span class="text-slate-700"><?= esc($r['kriteria']) ?></span>
              <span class="font-bold text-[#112250] shrink-0">Skor <?= (int) $r['skor'] ?> · <?= (int) $r['nilai'] ?></span>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>

    <!-- STATUS TTD PENINJAU & PEMBIMBING -->
    <div class="grid sm:grid-cols-2 gap-4 pt-2">
      <div class="p-4 rounded-2xl border border-slate-200 text-center space-y-2">
        <p class="text-[11px] font-bold uppercase text-slate-400">TTD Dosen Pembimbing</p>
        <?php if (! empty($pen['ttdPembimbing'])): ?>
          <img src="<?= base_url($pen['ttdPembimbing']) ?>" alt="TTD Pembimbing" class="h-16 mx-auto object-contain">
          <p class="text-xs font-bold text-emerald-700">Disahkan <?= esc($pen['tglTtdPembimbing']) ?></p>
        <?php else: ?>
          <p class="text-xs font-bold text-amber-600 py-4">[Belum Disahkan Pembimbing]</p>
        <?php endif; ?>
      </div>
      <div class="p-4 rounded-2xl border border-slate-200 text-center space-y-2">
        <p class="text-[11px] font-bold uppercase text-slate-400">TTD Dosen Peninjau</p>
        <img src="<?= base_url($pen['ttdPeninjau']) ?>" alt="TTD Peninjau" class="h-16 mx-auto object-contain">
        <p class="text-xs font-bold text-emerald-700"><?= esc($pen['namaPeninjau']) ?></p>
      </div>
    </div>
  </div>

  <!-- FORM PENGIRIMAN FOLDER GOOGLE DRIVE REVISI FINAL KE DKKA -->
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
    <h2 class="text-base font-extrabold text-[#112250]">Pengumpulan Folder Google Drive Revisi Final (DKKA)</h2>
    <p class="text-xs text-slate-500">Kumpulkan folder Google Drive berisi berkas proposal final beserta surat hasil revisi yang sudah Anda perbaiki.</p>

    <?php if (! empty($prop['tautanRevisiFinal'])): ?>
      <div class="p-4 rounded-2xl bg-indigo-50 border border-indigo-200 text-xs flex flex-wrap items-center justify-between gap-2">
        <div>
          <p class="font-bold text-indigo-900">Folder Revisi Final Sudah Terkirim (<?= esc($prop['tglUnggahRevisi']) ?>)</p>
          <a href="<?= esc($prop['tautanRevisiFinal']) ?>" target="_blank" class="text-indigo-700 font-bold hover:underline"><?= esc($prop['tautanRevisiFinal']) ?> &#8599;</a>
        </div>
        <span class="px-3 py-1 rounded-full bg-indigo-600 text-white font-bold"><?= esc($statusProp) ?></span>
      </div>
    <?php endif; ?>

    <?php if ($isKetua && ! in_array($statusProp, ['Layak', 'Tidak Layak'], true)): ?>
      <form action="<?= base_url('mahasiswa/proposal/kirim-revisi-final') ?>" method="post" class="flex flex-col sm:flex-row gap-3">
        <?= csrf_field() ?>
        <input type="url" name="tautanRevisiFinal" value="<?= esc($prop['tautanRevisiFinal'] ?? '') ?>" required
               placeholder="https://drive.google.com/drive/folders/..."
               class="flex-1 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs sm:text-sm font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
        <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#112250] text-white text-xs sm:text-sm font-extrabold hover:bg-[#3C507D]">
          Kirim Revisi Final ke DKKA
        </button>
      </form>
    <?php endif; ?>
  </div>
<?php endif; ?>
<?= $this->endSection() ?>
