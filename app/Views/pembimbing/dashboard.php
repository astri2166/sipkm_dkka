<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Kuota Bimbingan</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $terpakai ?> / <?= (int) $kuotaMaks ?></p>
    <p class="text-[11px] text-slate-500 mt-1">Sisa <?= max(0, (int) ($kuotaMaks - $terpakai)) ?> Slot Tim</p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Menunggu Review Logbook</p>
    <p class="text-2xl font-extrabold text-amber-600 mt-1"><?= (int) $bimbinganCounts['Menunggu Review'] ?></p>
    <a href="<?= base_url('pembimbing/bimbingan') ?>" class="text-[11px] font-bold text-[#3C507D] hover:underline mt-1 inline-block">Buka Logbook &rarr;</a>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Pengajuan TTD Masuk</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $menungguTtd ?></p>
    <a href="<?= base_url('pembimbing/pengesahan') ?>" class="text-[11px] font-bold text-[#3C507D] hover:underline mt-1 inline-block">Pengesahan TTD &rarr;</a>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Surat Ber-TTD</p>
    <p class="text-2xl font-extrabold text-emerald-600 mt-1"><?= (int) $sudahTtd ?></p>
    <p class="text-[11px] text-slate-500 mt-1">Telah disahkan</p>
  </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
    <h2 class="text-sm font-extrabold text-[#112250] mb-1">Statistik Evaluasi Logbook Bimbingan</h2>
    <p class="text-xs text-slate-500 mb-4">Sebaran status sesi bimbingan seluruh kelompok Anda</p>
    <div class="h-60"><canvas id="chartPembBimbingan"></canvas></div>
  </div>

  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
    <h2 class="text-sm font-extrabold text-[#112250]">Daftar Kelompok Bimbingan Aktif</h2>
    <?php if (empty($kelompokList)): ?>
      <p class="text-xs text-slate-500 py-8 text-center">Belum ada kelompok PKM yang memilih Anda sebagai pembimbing.</p>
    <?php else: ?>
      <div class="space-y-2.5">
        <?php foreach ($kelompokList as $k): ?>
          <a href="<?= base_url('pembimbing/bimbingan?kelompok=' . (int) $k['idKelompok']) ?>" class="block p-3.5 rounded-2xl bg-[#FAF8F5] border border-slate-200 hover:border-[#112250] transition">
            <div class="flex items-center justify-between gap-2">
              <p class="text-xs font-extrabold text-[#112250]"><?= esc($k['namaKelompok']) ?></p>
              <span class="px-2 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] text-[10px] font-bold"><?= esc($k['jenisPKM'] ?? 'Belum Ajukan') ?></span>
            </div>
            <p class="text-[11px] text-slate-500 mt-1">Ketua: <?= esc($k['namaKetua'] ?? '-') ?> · <?= (int) $k['bimbinganPending'] ?> Sesi Pending</p>
          </a>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  renderSipkmDoughnut(
    'chartPembBimbingan',
    ['Menunggu Review', 'Perlu Perbaikan', 'Disetujui'],
    [<?= (int) $bimbinganCounts['Menunggu Review'] ?>, <?= (int) $bimbinganCounts['Perlu Perbaikan'] ?>, <?= (int) $bimbinganCounts['Disetujui'] ?>],
    ['#F59E0B', '#F43F5E', '#10B981'],
    'SESI'
  );
</script>
<?= $this->endSection() ?>
