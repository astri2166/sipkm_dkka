<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<!-- KARTU FILTER JENIS PKM (HORIZONTAL SCROLL) -->
<div class="flex items-stretch gap-2.5 overflow-x-auto pb-1.5">
  <a href="<?= base_url('dosen/peninjauan') ?>"
     class="shrink-0 min-w-[130px] p-3 rounded-2xl border transition <?= $selectedPkm === '' ? 'bg-[#112250] text-white border-[#112250]' : 'bg-white border-slate-200 text-slate-700 hover:border-[#112250]' ?>">
    <p class="text-xs font-extrabold whitespace-nowrap">Semua PKM</p>
    <p class="text-[11px] whitespace-nowrap <?= $selectedPkm === '' ? 'text-[#E0C58F]' : 'text-slate-400' ?>"><?= (int) $totalAll ?> Proposal</p>
  </a>
  <?php foreach ($pkmList as $pkm):
    $cnt = (int) ($pkmCounts[$pkm] ?? 0);
    if ($cnt === 0) continue;
    $sel = $selectedPkm === $pkm;
  ?>
    <a href="<?= base_url('dosen/peninjauan?pkm=' . urlencode($pkm)) ?>"
       class="shrink-0 min-w-[130px] p-3 rounded-2xl border transition <?= $sel ? 'bg-[#112250] text-white border-[#112250]' : 'bg-white border-slate-200 text-slate-700 hover:border-[#112250]' ?>">
      <p class="text-xs font-extrabold whitespace-nowrap"><?= esc($pkm) ?></p>
      <p class="text-[11px] whitespace-nowrap <?= $sel ? 'text-[#E0C58F]' : 'text-slate-400' ?>"><?= $cnt ?> Proposal</p>
    </a>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <?php if (empty($tugasList)): ?>
    <div class="p-10 text-center text-xs text-slate-500">Belum ada proposal PKM yang ditugaskan kepada Anda pada kategori ini.</div>
  <?php else: ?>
    <div class="divide-y divide-slate-100">
      <?php foreach ($tugasList as $t):
        $jt    = (string) ($t['jenisTinjauan'] ?? 'Administrasi');
        $jtCls = $jt === 'Substansi' ? 'bg-indigo-100 text-indigo-800 border-indigo-200' : 'bg-amber-100 text-amber-800 border-amber-200';
      ?>
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
          <div class="space-y-1 max-w-2xl">
            <div class="flex flex-wrap items-center gap-2 text-[11px]">
              <span class="px-2.5 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] font-bold"><?= esc($t['jenisPKM']) ?></span>
              <span class="px-2.5 py-0.5 rounded-full border font-extrabold <?= $jtCls ?>">Tugas: <?= esc($jt) ?></span>
              <span class="font-extrabold text-[#112250]"><?= esc($t['namaKelompok']) ?></span>
              <span class="px-2.5 py-0.5 rounded-full font-extrabold <?= $t['statusPenugasan'] === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' ?>"><?= esc($t['statusPenugasan']) ?></span>
            </div>
            <h3 class="text-sm font-extrabold text-[#112250]"><?= esc($t['judulProposal']) ?></h3>
            <p class="text-xs text-slate-500">Ketua: <?= esc($t['namaKetua'] ?? '-') ?> · Pembimbing: <?= esc($t['namaPembimbing'] ?? '-') ?> · Ditugaskan: <?= esc($t['tglPenugasan']) ?></p>
          </div>
          <div class="shrink-0">
            <a href="<?= base_url('dosen/peninjauan/detail/' . (int) $t['idPeninjauan']) ?>"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] shadow-xs">
              <?= $t['statusPenugasan'] === 'Selesai' ? 'Lihat Hasil & Surat' : 'Mulai Tinjau ' . esc($jt) ?> &rarr;
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
