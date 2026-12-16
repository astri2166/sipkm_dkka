<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<!-- LEVEL 1 DRILL-DOWN: KARTU KELOMPOK BIMBINGAN -->
<div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-3">
  <a href="<?= base_url('pembimbing/bimbingan') ?>"
     class="p-4 rounded-2xl border transition <?= ! $selectedKelompok ? 'bg-[#112250] text-white border-[#112250] shadow-md' : 'bg-white border-slate-200 text-slate-700 hover:border-[#112250]' ?>">
    <p class="text-xs font-extrabold">Semua Kelompok Bimbingan</p>
    <p class="text-[11px] <?= ! $selectedKelompok ? 'text-[#E0C58F]' : 'text-slate-400' ?> mt-0.5"><?= count($kelompokList) ?> Kelompok Aktif</p>
  </a>

  <?php foreach ($kelompokList as $k):
    $isSel = $selectedKelompok && (int) $selectedKelompok['idKelompok'] === (int) $k['idKelompok'];
  ?>
    <a href="<?= base_url('pembimbing/bimbingan?kelompok=' . (int) $k['idKelompok']) ?>"
       class="p-4 rounded-2xl border transition <?= $isSel ? 'bg-[#112250] text-white border-[#112250] shadow-md' : 'bg-white border-slate-200 text-slate-700 hover:border-[#112250]' ?>">
      <div class="flex items-center justify-between gap-2">
        <p class="text-xs font-extrabold truncate"><?= esc($k['namaKelompok']) ?></p>
        <span class="text-[10px] font-bold px-2 py-0.5 rounded-full <?= $isSel ? 'bg-white/20 text-[#E0C58F]' : 'bg-slate-100 text-slate-600' ?>"><?= esc($k['jenisPKM'] ?? 'Draft') ?></span>
      </div>
      <p class="text-[11px] <?= $isSel ? 'text-slate-200' : 'text-slate-500' ?> mt-1">
        <?= (int) $k['bimbinganDisetujui'] ?>/<?= (int) $k['totalBimbingan'] ?> Disetujui · <?= (int) $k['bimbinganPending'] ?> Pending
      </p>
    </a>
  <?php endforeach; ?>
</div>

<!-- LEVEL 2 DRILL-DOWN: DAFTAR SESI LOGBOOK BIMBINGAN -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="p-5 border-b border-slate-100 flex items-center justify-between">
    <h2 class="text-sm font-extrabold text-[#112250]">
      <?= $selectedKelompok ? 'Riwayat Sesi Logbook: ' . esc($selectedKelompok['namaKelompok']) : 'Seluruh Sesi Logbook Bimbingan' ?>
    </h2>
    <span class="text-xs font-bold text-slate-400"><?= count($sesiList) ?> Sesi</span>
  </div>

  <?php if (empty($sesiList)): ?>
    <div class="p-10 text-center text-xs text-slate-500">Belum ada catatan sesi bimbingan pada pilihan ini.</div>
  <?php else: ?>
    <div class="divide-y divide-slate-100">
      <?php foreach ($sesiList as $s):
        $parsedS  = \App\Models\BimbinganModel::parseRiwayat($s);
        $badgeCls = match ($s['statusBimbingan']) {
          'Disetujui'       => 'bg-emerald-100 text-emerald-700',
          'Perlu Perbaikan' => 'bg-rose-100 text-rose-700',
          default           => 'bg-amber-100 text-amber-800',
        };
      ?>
        <div class="p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4 hover:bg-slate-50/70 transition">
          <div class="space-y-1 max-w-2xl">
            <div class="flex flex-wrap items-center gap-2 text-[11px]">
              <span class="font-bold text-slate-400"><?= esc($s['tglBimbingan']) ?></span>
              <?php if (! empty($s['namaKelompok'])): ?>
                <span class="font-extrabold text-[#112250]">· <?= esc($s['namaKelompok']) ?></span>
              <?php endif; ?>
              <span class="px-2.5 py-0.5 rounded-full font-extrabold <?= $badgeCls ?>"><?= esc($s['statusBimbingan']) ?></span>
              <?php if ($parsedS['jumlahRevisi'] > 0): ?>
                <span class="px-2 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] font-bold"><?= $parsedS['jumlahRevisi'] ?>x Revisi</span>
              <?php endif; ?>
            </div>
            <h3 class="text-sm font-extrabold text-[#112250]"><?= esc($s['topikBimbingan']) ?></h3>
            <p class="text-xs text-slate-600 line-clamp-2"><?= esc($parsedS['latest']) ?></p>
          </div>
          <div class="shrink-0">
            <a href="<?= base_url('pembimbing/bimbingan/sesi/' . (int) $s['idBimbingan']) ?>"
               class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] shadow-xs">
              Buka Split-Screen Review &rarr;
            </a>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
