<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5">
  <div class="flex items-center justify-between">
    <div>
      <h2 class="text-base font-extrabold text-[#112250]"><?= esc($dosen['namaLengkap']) ?></h2>
      <p class="text-xs text-slate-500">NIP: <?= esc($dosen['nip']) ?> · <?= esc($dosen['email']) ?></p>
    </div>
    <a href="<?= base_url($panelPrefix . '/dosen') ?>" class="px-4 py-2 rounded-xl bg-slate-100 text-xs font-bold text-slate-700 hover:bg-slate-200">&larr; Kembali</a>
  </div>

  <?php if (empty($daftarTugas)): ?>
    <div class="p-8 rounded-2xl bg-[#FAF8F5] border border-slate-200 text-center text-xs font-semibold text-slate-500">
      Dosen ini belum menerima penugasan peninjauan proposal PKM.
    </div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs sm:text-sm">
        <thead>
          <tr class="bg-[#FAF8F5] text-[11px] font-extrabold uppercase text-slate-500 border-b border-slate-200">
            <th class="py-3 px-4">Kelompok & Ketua</th>
            <th class="py-3 px-4">Skema</th>
            <th class="py-3 px-4">Judul Proposal</th>
            <th class="py-3 px-4">Jenis Tinjauan</th>
            <th class="py-3 px-4">Status Tugas</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($daftarTugas as $t):
            $jt = (string) ($t['jenisTinjauan'] ?? 'Administrasi');
            $jtCls = $jt === 'Substansi' ? 'bg-indigo-100 text-indigo-800' : 'bg-amber-100 text-amber-800';
          ?>
            <tr>
              <td class="py-3 px-4 font-bold text-[#112250]"><?= esc($t['namaKelompok']) ?><br><span class="text-xs font-normal text-slate-500"><?= esc($t['namaKetua'] ?? '-') ?></span></td>
              <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-xs font-bold"><?= esc($t['jenisPKM']) ?></span></td>
              <td class="py-3 px-4 max-w-xs"><?= esc($t['judulProposal']) ?></td>
              <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?= $jtCls ?>"><?= esc($jt) ?></span></td>
              <td class="py-3 px-4"><span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?= $t['statusPenugasan'] === 'Selesai' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' ?>"><?= esc($t['statusPenugasan']) ?></span></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>
