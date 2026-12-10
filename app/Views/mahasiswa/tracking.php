<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$bimbStats  = $ctx['bimbinganStats'];
$prop       = $ctx['proposal'];
$pen        = $ctx['peninjauan'];
$statusProp = $prop['statusProposal'] ?? 'Belum Diajukan';
$statusSR   = $pen['statusSuratRevisi'] ?? 'Belum Terbit';
?>

<div class="grid lg:grid-cols-2 gap-6">
  <!-- JALUR 1: PEMBIMBINGAN & PENGESAHAN TTD PEMBIMBING -->
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
      <div>
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#3C507D]">Jalur 1</span>
        <h2 class="text-base font-extrabold text-[#112250]">Bimbingan & TTD Dosen Pembimbing</h2>
      </div>
      <span class="px-3 py-1 rounded-full bg-slate-100 text-xs font-bold text-[#112250]"><?= esc($ctx['kelompok']['namaPembimbing'] ?? '-') ?></span>
    </div>

    <div class="space-y-4 text-xs">
      <div class="p-4 rounded-2xl <?= $bimbStats['total'] > 0 ? 'bg-emerald-50 border-emerald-200' : 'bg-slate-50 border-slate-200' ?> border">
        <p class="font-extrabold text-[#112250]">1. Logbook Bimbingan Rutin</p>
        <p class="text-slate-600 mt-1"><?= (int) $bimbStats['Disetujui'] ?> Disetujui · <?= (int) $bimbStats['Menunggu Review'] ?> Menunggu · <?= (int) $bimbStats['Perlu Perbaikan'] ?> Perbaikan</p>
      </div>

      <div class="p-4 rounded-2xl <?= ! empty($pen['ttdPembimbing']) ? 'bg-emerald-50 border-emerald-200' : ($statusSR === 'Ditolak Pembimbing' ? 'bg-rose-50 border-rose-200' : 'bg-slate-50 border-slate-200') ?> border">
        <p class="font-extrabold text-[#112250]">2. Pengesahan Pra-Final & TTD Pembimbing</p>
        <p class="text-slate-600 mt-1">Status Surat: <strong><?= esc($statusSR) ?></strong></p>
        <?php if (! empty($pen['tglTtdPembimbing'])): ?>
          <p class="text-emerald-700 font-bold mt-1">Disahkan tanggal <?= esc($pen['tglTtdPembimbing']) ?></p>
        <?php elseif (! empty($pen['catatanPenolakanPembimbing'])): ?>
          <p class="text-rose-700 font-semibold mt-1">Catatan penolakan: <?= esc($pen['catatanPenolakanPembimbing']) ?></p>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- JALUR 2: PLOTTING, PENINJAUAN & KELAYAKAN DKKA -->
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
      <div>
        <span class="text-[11px] font-extrabold uppercase tracking-wider text-[#3C507D]">Jalur 2</span>
        <h2 class="text-base font-extrabold text-[#112250]">Peninjauan Penilai & Kelayakan DKKA</h2>
      </div>
      <span class="px-3 py-1 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-bold"><?= esc($statusProp) ?></span>
    </div>

    <div class="space-y-4 text-xs">
      <div class="p-4 rounded-2xl <?= $prop ? 'bg-emerald-50 border-emerald-200' : 'bg-slate-50 border-slate-200' ?> border">
        <p class="font-extrabold text-[#112250]">1. Proposal Awal & Plotting Peninjau</p>
        <p class="text-slate-600 mt-1"><?= $prop ? esc($prop['jenisPKM']) . ' · Diunggah ' . esc($prop['tglUnggah']) : 'Belum mengunggah Proposal Awal.' ?></p>
        <p class="text-slate-600 mt-0.5">Dosen Peninjau: <strong><?= esc($pen['namaPeninjau'] ?? 'Menunggu plotting Admin DKKA') ?></strong></p>
      </div>

      <div class="p-4 rounded-2xl <?= ! empty($pen['ttdPeninjau']) ? 'bg-emerald-50 border-emerald-200' : 'bg-slate-50 border-slate-200' ?> border">
        <p class="font-extrabold text-[#112250]">2. Penilaian Administrasi, Substansi & TTD Peninjau</p>
        <p class="text-slate-600 mt-1"><?= ! empty($pen['ttdPeninjau']) ? 'Selesai ditinjau & ber-TTD pada ' . esc($pen['tglSelesaiTinjau']) : 'Sedang menunggu hasil peninjauan.' ?></p>
      </div>

      <div class="p-4 rounded-2xl <?= in_array($statusProp, ['Layak', 'Tidak Layak'], true) ? ($statusProp === 'Layak' ? 'bg-emerald-50 border-emerald-300' : 'bg-rose-50 border-rose-300') : 'bg-slate-50 border-slate-200' ?> border">
        <p class="font-extrabold text-[#112250]">3. Pengumpulan Final & Penetapan Kelayakan</p>
        <p class="text-slate-600 mt-1">Status Akhir: <strong><?= esc($statusProp) ?></strong></p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
