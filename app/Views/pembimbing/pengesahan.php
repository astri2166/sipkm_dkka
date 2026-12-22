<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<!-- KARTU SKEMA PKM (HORIZONTAL SCROLL) -->
<div class="flex items-stretch gap-2.5 overflow-x-auto pb-1.5">
  <a href="<?= base_url('pembimbing/pengesahan') ?>"
     class="shrink-0 min-w-[130px] p-3 rounded-2xl border transition <?= $selectedPkm === '' ? 'bg-[#112250] text-white border-[#112250]' : 'bg-white border-slate-200 text-slate-700 hover:border-[#112250]' ?>">
    <p class="text-xs font-extrabold whitespace-nowrap">Semua PKM</p>
    <p class="text-[11px] whitespace-nowrap <?= $selectedPkm === '' ? 'text-[#E0C58F]' : 'text-slate-400' ?>"><?= (int) $totalAll ?> Proposal</p>
  </a>
  <?php foreach ($pkmList as $pkm):
    $cnt = (int) ($pkmCounts[$pkm] ?? 0);
    if ($cnt === 0) continue;
    $sel = $selectedPkm === $pkm;
  ?>
    <a href="<?= base_url('pembimbing/pengesahan?pkm=' . urlencode($pkm)) ?>"
       class="shrink-0 min-w-[130px] p-3 rounded-2xl border transition <?= $sel ? 'bg-[#112250] text-white border-[#112250]' : 'bg-white border-slate-200 text-slate-700 hover:border-[#112250]' ?>">
      <p class="text-xs font-extrabold whitespace-nowrap"><?= esc($pkm) ?></p>
      <p class="text-[11px] whitespace-nowrap <?= $sel ? 'text-[#E0C58F]' : 'text-slate-400' ?>"><?= $cnt ?> Proposal</p>
    </a>
  <?php endforeach; ?>
</div>

<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <?php if (empty($items)): ?>
    <div class="p-10 text-center text-xs text-slate-500">Belum ada proposal bimbingan yang mengajukan TTD Pembimbing.</div>
  <?php else: ?>
    <div class="divide-y divide-slate-100">
      <?php foreach ($items as $it):
        $st = (string) ($it['statusPengajuanTtd'] ?? 'Belum Diajukan');
        $badgeCls = match ($st) {
          'Disetujui & Ber-TTD'    => 'bg-emerald-100 text-emerald-700',
          'Diajukan ke Pembimbing' => 'bg-indigo-100 text-indigo-700',
          'Ditolak Pembimbing'     => 'bg-rose-100 text-rose-700',
          default                  => 'bg-slate-100 text-slate-600',
        };
      ?>
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70">
          <div class="space-y-1 max-w-2xl">
            <div class="flex flex-wrap items-center gap-2 text-[11px]">
              <span class="px-2.5 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] font-bold"><?= esc($it['jenisPKM']) ?></span>
              <span class="font-extrabold text-[#112250]"><?= esc($it['namaKelompok']) ?></span>
              <span class="px-2.5 py-0.5 rounded-full font-extrabold <?= $badgeCls ?>"><?= esc($st) ?></span>
              <?php if (! empty($it['tautanDriveLampiran'])): ?>
                <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold">✓ Drive Lampiran Ada</span>
              <?php endif; ?>
            </div>
            <h3 class="text-sm font-extrabold text-[#112250]"><?= esc($it['judulProposal']) ?></h3>
            <p class="text-xs text-slate-500">Ketua: <?= esc($it['namaKetua'] ?? '-') ?> · Peninjau Adm: <?= esc($it['namaPeninjauAdm'] ?? '-') ?> · Peninjau Subst: <?= esc($it['namaPeninjauSub'] ?? '-') ?></p>
          </div>
          <div class="shrink-0">
            <a href="<?= base_url('pembimbing/surat-revisi/detail/' . (int) $it['idProposal']) ?>"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">
              Periksa &amp; Bubuhkan TTD &rarr;
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
