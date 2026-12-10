<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<!-- KARTU STATISTIK RINGKAS -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Admin DKKA</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $stats['admin'] ?></p>
    <a href="<?= base_url('superadmin/kelola-admin') ?>" class="text-[11px] font-bold text-[#3C507D] hover:underline mt-2 inline-block">Kelola Admin &rarr;</a>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Peninjau & Pembimbing</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) ($stats['dosen'] + $stats['pembimbing']) ?></p>
    <p class="text-[11px] text-slate-500 mt-1"><?= (int) $stats['dosen'] ?> Peninjau · <?= (int) $stats['pembimbing'] ?> Pembimbing</p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Kelompok PKM</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $stats['kelompok'] ?></p>
    <p class="text-[11px] text-slate-500 mt-1"><?= (int) $stats['mahasiswa'] ?> Mahasiswa Terdaftar</p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400">Total Proposal PKM</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $stats['proposal'] ?></p>
    <p class="text-[11px] text-emerald-600 font-semibold mt-1"><?= (int) ($statusCounts['Layak'] ?? 0) ?> Layak Didanai</p>
  </div>
</div>

<!-- GRAFIK DOUGHNUT CHART.JS 4.4.1 -->
<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
    <div class="mb-4">
      <h2 class="text-sm font-extrabold text-[#112250]">Distribusi Status Proposal PKM</h2>
      <p class="text-xs text-slate-500">Proporsi tahapan proposal dari unggah awal hingga kelayakan</p>
    </div>
    <div class="h-64">
      <canvas id="chartSuperAdminStatus"></canvas>
    </div>
  </div>

  <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
    <div class="mb-4">
      <h2 class="text-sm font-extrabold text-[#112250]">Sebaran Skema PKM Aktif</h2>
      <p class="text-xs text-slate-500">Komposisi pengajuan proposal lintas bidang PKM</p>
    </div>
    <div class="h-64">
      <canvas id="chartSuperAdminPkm"></canvas>
    </div>
  </div>
</div>

<!-- AKSES CEPAT KONTROL -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs">
  <h2 class="text-sm font-extrabold text-[#112250] mb-4">Kendali Master & Operasional</h2>
  <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-3">
    <a href="<?= base_url('superadmin/kelola-admin') ?>" class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 hover:border-[#112250] transition">
      <p class="text-xs font-extrabold text-[#112250]">Kelola Admin DKKA</p>
      <p class="text-[11px] text-slate-500 mt-1">Tambah, edit & nonaktifkan operator DKKA</p>
    </a>
    <a href="<?= base_url('superadmin/template') ?>" class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 hover:border-[#112250] transition">
      <p class="text-xs font-extrabold text-[#112250]">Template Penilaian</p>
      <p class="text-[11px] text-slate-500 mt-1">Atur aspek Administrasi & bobot 100% Substansi</p>
    </a>
    <a href="<?= base_url('superadmin/proposal') ?>" class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 hover:border-[#112250] transition">
      <p class="text-xs font-extrabold text-[#112250]">Plotting & Kelayakan</p>
      <p class="text-[11px] text-slate-500 mt-1">Plotting Dosen Peninjau & penetapan kelayakan</p>
    </a>
    <a href="<?= base_url('superadmin/laporan') ?>" class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 hover:border-[#112250] transition">
      <p class="text-xs font-extrabold text-[#112250]">Laporan Rekap PDF</p>
      <p class="text-[11px] text-slate-500 mt-1">Cetak laporan eksekutif seluruh proposal UBL</p>
    </a>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  renderSipkmDoughnut(
    'chartSuperAdminStatus',
    <?= json_encode(array_keys($statusCounts)) ?>,
    <?= json_encode(array_values($statusCounts)) ?>,
    ['#94A3B8', '#3C507D', '#F59E0B', '#6366F1', '#10B981', '#F43F5E'],
    'PROPOSAL'
  );
  renderSipkmDoughnut(
    'chartSuperAdminPkm',
    <?= json_encode(empty($pkmCounts) ? ['Belum Ada Proposal'] : array_keys($pkmCounts)) ?>,
    <?= json_encode(empty($pkmCounts) ? [0] : array_values($pkmCounts)) ?>,
    ['#112250', '#3C507D', '#E0C58F', '#10B981', '#F59E0B', '#6366F1', '#EC4899', '#14B8A6'],
    'SKEMA'
  );
</script>
<?= $this->endSection() ?>
