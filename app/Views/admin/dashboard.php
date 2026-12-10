<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Menunggu Plotting</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $stats['perluPlot'] ?></p>
    <a href="<?= base_url('admin/proposal?tab=tab1') ?>" class="text-[11px] font-bold text-[#3C507D] hover:underline mt-2 inline-block">Buka Tab 1 &rarr;</a>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Revisi Final Masuk</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $stats['siapLayak'] ?></p>
    <a href="<?= base_url('admin/proposal?tab=tab2') ?>" class="text-[11px] font-bold text-[#3C507D] hover:underline mt-2 inline-block">Penetapan Kelayakan &rarr;</a>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelompok & Mahasiswa</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $stats['kelompok'] ?></p>
    <p class="text-[11px] text-slate-500 mt-1"><?= (int) $stats['mahasiswa'] ?> Akun Mahasiswa</p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Dosen Aktif & Lomba</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) ($stats['dosen'] + $stats['pembimbing']) ?></p>
    <p class="text-[11px] text-emerald-600 font-semibold mt-1"><?= (int) $stats['lombaAktif'] ?> Lomba Aktif Publik</p>
  </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
    <h2 class="text-sm font-extrabold text-[#112250]">Grafik Status Proposal PKM</h2>
    <p class="text-xs text-slate-500 mb-4">Pemantauan status pengajuan dan kelayakan proposal</p>
    <div class="h-64"><canvas id="chartAdminStatus"></canvas></div>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
    <h2 class="text-sm font-extrabold text-[#112250]">Proposal per Jenis PKM</h2>
    <p class="text-xs text-slate-500 mb-4">Distribusi skema usulan mahasiswa</p>
    <div class="h-64"><canvas id="chartAdminPkm"></canvas></div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  renderSipkmDoughnut(
    'chartAdminStatus',
    <?= json_encode(array_keys($statusCounts)) ?>,
    <?= json_encode(array_values($statusCounts)) ?>,
    ['#94A3B8', '#3C507D', '#F59E0B', '#6366F1', '#10B981', '#F43F5E'],
    'PROPOSAL'
  );
  renderSipkmDoughnut(
    'chartAdminPkm',
    <?= json_encode(empty($pkmCounts) ? ['Belum Ada'] : array_keys($pkmCounts)) ?>,
    <?= json_encode(empty($pkmCounts) ? [0] : array_values($pkmCounts)) ?>,
    ['#112250', '#3C507D', '#E0C58F', '#10B981', '#F59E0B', '#6366F1', '#EC4899', '#14B8A6'],
    'SKEMA'
  );
</script>
<?= $this->endSection() ?>
