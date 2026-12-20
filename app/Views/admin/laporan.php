<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
  <form method="get" action="<?= base_url($panelPrefix . '/laporan') ?>" class="flex flex-wrap items-end gap-3">
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Tahun Periode</label>
      <input type="tel" maxlength="4" name="tahun" value="<?= esc($filterTahun) ?>" placeholder="2026" class="w-28 px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
    </div>
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Skema PKM</label>
      <select name="pkm" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
        <option value="">Semua Skema</option>
        <?php foreach ($pkmList as $pkm): ?>
          <option value="<?= esc($pkm) ?>" <?= $filterPkm === $pkm ? 'selected' : '' ?>><?= esc($pkm) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="block text-[11px] font-bold text-slate-500 mb-1">Status Proposal</label>
      <select name="status" class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold">
        <option value="">Semua Status</option>
        <?php foreach (['Diunggah', 'Sedang Ditinjau', 'Revisi', 'Revisi Final Terkirim', 'Layak', 'Tidak Layak'] as $st): ?>
          <option value="<?= esc($st) ?>" <?= $filterStatus === $st ? 'selected' : '' ?>><?= esc($st) ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <button type="submit" class="px-4 py-2 rounded-xl bg-[#112250] text-white text-xs font-bold">Filter</button>
    <a href="<?= base_url($panelPrefix . '/laporan/cetak?tahun=' . urlencode($filterTahun) . '&pkm=' . urlencode($filterPkm) . '&status=' . urlencode($filterStatus)) ?>" <?= ! empty($daftarLaporan) ? 'target="_blank"' : '' ?>
       class="ml-auto px-4 py-2 rounded-xl bg-[#E0C58F] text-[#112250] text-xs font-extrabold hover:bg-[#ebd3a6]">
      Cetak / Simpan PDF Resmi
    </a>
  </form>

  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse text-xs">
      <thead>
        <tr class="bg-[#FAF8F5] text-[11px] font-extrabold uppercase text-slate-500 border-b border-slate-200">
          <th class="py-3 px-4">No</th>
          <th class="py-3 px-4">Kelompok & Ketua</th>
          <th class="py-3 px-4">Skema</th>
          <th class="py-3 px-4">Judul Proposal</th>
          <th class="py-3 px-4">Pembimbing & Peninjau</th>
          <th class="py-3 px-4">Status</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php foreach ($daftarLaporan as $i => $row): ?>
          <tr>
            <td class="py-3 px-4 font-bold text-slate-400"><?= $i + 1 ?></td>
            <td class="py-3 px-4 font-bold text-[#112250]"><?= esc($row['namaKelompok']) ?><br><span class="font-normal text-slate-500"><?= esc($row['namaKetua'] ?? '-') ?> (<?= esc($row['nimKetua'] ?? '-') ?>)</span></td>
            <td class="py-3 px-4 font-bold"><?= esc($row['jenisPKM']) ?></td>
            <td class="py-3 px-4 max-w-xs"><?= esc($row['judulProposal']) ?></td>
            <td class="py-3 px-4 text-slate-600">
              Pembimbing: <?= esc($row['namaPembimbing'] ?? '-') ?><br>
              Peninjau Adm: <?= esc($row['namaPeninjauAdm'] ?? '-') ?><br>
              Peninjau Subst: <?= esc($row['namaPeninjauSub'] ?? '-') ?>
            </td>
            <td class="py-3 px-4 font-bold"><?= esc($row['statusProposal']) ?></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
