<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Total Penugasan</p>
    <p class="text-2xl font-extrabold text-[#112250] mt-1"><?= (int) $totalTugas ?></p>
    <a href="<?= base_url('dosen/peninjauan') ?>" class="text-[11px] font-bold text-[#3C507D] hover:underline mt-1 inline-block">Daftar Peninjauan &rarr;</a>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Belum Ditinjau</p>
    <p class="text-2xl font-extrabold text-amber-600 mt-1"><?= (int) $belumTinjau ?></p>
    <p class="text-[11px] text-slate-500 mt-1">Menunggu evaluasi & TTD</p>
  </div>
  <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs">
    <p class="text-[11px] font-bold uppercase text-slate-400">Selesai & Ber-TTD</p>
    <p class="text-2xl font-extrabold text-emerald-600 mt-1"><?= (int) $sudahTinjau ?></p>
    <p class="text-[11px] text-slate-500 mt-1">Surat Revisi sudah terbit</p>
  </div>
</div>

<div class="grid lg:grid-cols-2 gap-6">
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs">
    <h2 class="text-sm font-extrabold text-[#112250] mb-1">Progres Peninjauan Proposal</h2>
    <p class="text-xs text-slate-500 mb-4">Perbandingan proposal yang masih antre dengan yang sudah diterbitkan surat revisinya</p>
    <div class="h-60"><canvas id="chartPeninjau"></canvas></div>
  </div>

  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-3">
    <h2 class="text-sm font-extrabold text-[#112250]">Antrean Penugasan Terbaru</h2>
    <?php if (empty($tugasList)): ?>
      <p class="text-xs text-slate-500 py-8 text-center">Belum ada proposal yang di-plotting kepada Anda.</p>
    <?php else: ?>
      <div class="space-y-2.5">
        <?php foreach (array_slice($tugasList, 0, 5) as $t):
          $jt = (string) ($t['jenisTinjauan'] ?? 'Administrasi');
          $jtCls = $jt === 'Substansi' ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800';
        ?>
          <a href="<?= base_url('dosen/peninjauan/detail/' . (int) $t['idPeninjauan']) ?>" class="block p-3.5 rounded-2xl bg-[#FAF8F5] border border-slate-200 hover:border-[#112250] transition">
            <div class="flex items-center justify-between gap-2">
              <div class="flex items-center gap-1.5">
                <span class="px-2 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] text-[10px] font-bold"><?= esc($t['jenisPKM']) ?></span>
                <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold <?= $jtCls ?>"><?= esc($jt) ?></span>
              </div>
              <span class="text-[10px] font-extrabold <?= $t['statusPenugasan'] === 'Selesai' ? 'text-emerald-600' : 'text-amber-600' ?>"><?= esc($t['statusPenugasan']) ?></span>
            </div>
            <p class="text-xs font-extrabold text-[#112250] mt-1 line-clamp-1"><?= esc($t['judulProposal']) ?></p>
            <p class="text-[11px] text-slate-500"><?= esc($t['namaKelompok']) ?> · Ketua: <?= esc($t['namaKetua'] ?? '-') ?></p>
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
    'chartPeninjau',
    ['Belum Ditinjau', 'Selesai & Ber-TTD'],
    [<?= (int) $belumTinjau ?>, <?= (int) $sudahTinjau ?>],
    ['#F59E0B', '#10B981'],
    'TUGAS'
  );
</script>
<?= $this->endSection() ?>
