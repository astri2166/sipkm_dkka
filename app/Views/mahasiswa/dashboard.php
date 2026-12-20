<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$kel        = $ctx['kelompok'];
$prop       = $ctx['proposal'];
$penAdm     = $ctx['penAdm'] ?? null;
$penSub     = $ctx['penSub'] ?? null;
$bimbStats  = $ctx['bimbinganStats'];
$isKetua    = $ctx['isKetua'];
$statusProp = $prop['statusProposal'] ?? 'Belum Diajukan';
$statusTtd  = $prop['statusPengajuanTtd'] ?? 'Belum Diajukan';
?>

<!-- BANNER PENGUMUMAN KELAYAKAN FINAL -->
<?php if (in_array($statusProp, ['Layak', 'Tidak Layak'], true)): ?>
  <div class="p-5 rounded-3xl border <?= $statusProp === 'Layak' ? 'bg-emerald-50 border-emerald-300 text-emerald-900' : 'bg-rose-50 border-rose-300 text-rose-900' ?> shadow-xs flex items-center justify-between gap-4">
    <div>
      <span class="px-3 py-1 rounded-full text-xs font-extrabold <?= $statusProp === 'Layak' ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white' ?>">Pengumuman Kelayakan Resmi DKKA</span>
      <h2 class="text-lg font-extrabold mt-2">Proposal Anda Ditetapkan: <?= esc($statusProp) ?></h2>
      <p class="text-xs mt-1"><?= $statusProp === 'Layak' ? 'Selamat! Proposal PKM tim Anda dinyatakan Layak oleh Direktorat Kemahasiswaan & Karir Alumni.' : 'Proposal dinyatakan Tidak Layak pada periode ini. Anda tetap dapat mengunduh riwayat peninjauan sebagai bahan perbaikan.' ?></p>
    </div>
  </div>
<?php endif; ?>

<!-- KARTU METRIK UTAMA -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Anggota Kelompok</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= count($ctx['anggota']) ?> / 5</p>
    <p class="text-[11px] text-slate-500 mt-1"><?= count($prodiMap) ?> Program Studi</p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Logbook Bimbingan</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $bimbStats['total'] ?> Sesi</p>
    <p class="text-[11px] text-emerald-600 font-semibold mt-1"><?= (int) $bimbStats['Disetujui'] ?> Disetujui</p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Status Proposal</p>
    <p class="text-base font-extrabold text-[#112250] mt-2"><?= esc($statusProp) ?></p>
    <p class="text-[11px] text-slate-500 mt-1"><?= esc($prop['jenisPKM'] ?? 'Belum dipilih') ?></p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Pengajuan TTD Pemb.</p>
    <p class="text-base font-extrabold text-[#112250] mt-2"><?= esc($statusTtd) ?></p>
    <p class="text-[11px] text-slate-500 mt-1"><?= ! empty($prop['ttdPembimbing']) ? 'Ber-TTD Pembimbing' : 'Menunggu Pengesahan' ?></p>
  </div>
</div>

<!-- GRAFIK & AKSI CEPAT -->
<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
    <h2 class="text-sm font-extrabold text-[#112250]">Sebaran Program Studi Anggota Tim</h2>
    <p class="text-xs text-slate-500 mb-4">Dosen Pembimbing: <?= esc($kel['namaPembimbing'] ?? '-') ?></p>
    <div class="h-60"><canvas id="chartDashProdi"></canvas></div>
  </div>

  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
    <h2 class="text-sm font-extrabold text-[#112250]">Status Bimbingan & Tindak Lanjut</h2>
    <div class="h-44"><canvas id="chartDashBimbingan"></canvas></div>
    <div class="pt-3 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-3 gap-2">
      <a href="<?= base_url('mahasiswa/bimbingan') ?>" class="px-2.5 py-2 rounded-xl bg-[#112250] text-white text-[11px] font-bold hover:bg-[#3C507D] text-center whitespace-nowrap transition">Logbook Bimbingan</a>
      <a href="<?= base_url('mahasiswa/proposal') ?>" class="px-2.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-[#112250] text-[11px] font-bold hover:border-[#112250] text-center whitespace-nowrap transition">Proposal Awal</a>
      <a href="<?= base_url('mahasiswa/revisi') ?>" class="px-2.5 py-2 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-[11px] font-bold hover:bg-[#E0C58F] text-center whitespace-nowrap transition">Surat &amp; Revisi Final</a>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('right_panel') ?>
<div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
  <h2 class="text-sm font-extrabold text-[#112250]">Pelacakan Progres Tim</h2>
  <div class="space-y-3 text-xs">
    <div class="p-3 rounded-xl bg-[#FAF8F5] border border-slate-200">
      <p class="text-[11px] font-bold text-slate-400">Jalur 1 · Bimbingan & Pembimbing</p>
      <p class="font-extrabold text-[#112250] mt-0.5"><?= (int) $bimbStats['Disetujui'] ?>/<?= (int) $bimbStats['total'] ?> Sesi Disetujui</p>
      <p class="text-[11px] text-slate-500 mt-0.5">TTD Pembimbing: <?= ! empty($prop['ttdPembimbing']) ? 'Sah' : 'Belum TTD' ?></p>
    </div>
    <div class="p-3 rounded-xl bg-[#FAF8F5] border border-slate-200">
      <p class="text-[11px] font-bold text-slate-400">Jalur 2 · Peninjauan & Kelayakan DKKA</p>
      <p class="font-extrabold text-[#112250] mt-0.5"><?= esc($statusProp) ?></p>
      <p class="text-[11px] text-slate-500 mt-0.5">Adm: <?= esc($penAdm['namaPeninjau'] ?? 'Belum') ?> · Subst: <?= esc($penSub['namaPeninjau'] ?? 'Belum') ?></p>
    </div>
  </div>
  <a href="<?= base_url('mahasiswa/tracking') ?>" class="block text-center py-2.5 rounded-xl bg-[#112250] text-white text-xs font-bold hover:bg-[#3C507D]">Buka Pelacakan 2 Jalur</a>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  renderSipkmDoughnut(
    'chartDashProdi',
    <?= json_encode(array_keys($prodiMap)) ?>,
    <?= json_encode(array_values($prodiMap)) ?>,
    ['#112250', '#3C507D', '#E0C58F', '#10B981', '#F59E0B'],
    'ANGGOTA'
  );
  renderSipkmDoughnut(
    'chartDashBimbingan',
    ['Disetujui', 'Menunggu Review', 'Perlu Perbaikan'],
    [<?= (int) $bimbStats['Disetujui'] ?>, <?= (int) $bimbStats['Menunggu Review'] ?>, <?= (int) $bimbStats['Perlu Perbaikan'] ?>],
    ['#10B981', '#3C507D', '#F59E0B'],
    'SESI'
  );
</script>
<?= $this->endSection() ?>
