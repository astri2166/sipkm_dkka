<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<!-- 2 TAB KELOLA PROPOSAL SESUAI SPESIFIKASI -->
<div class="flex flex-wrap items-center gap-2">
  <a href="<?= base_url($panelPrefix . '/proposal?tab=tab1') ?>"
     class="px-5 py-2.5 rounded-full text-xs font-extrabold transition <?= $activeTab !== 'tab2' ? 'bg-[#112250] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#112250]' ?>">
    Tab 1: Proposal Awal & Plotting Peninjau (<?= (int) $tab1Count ?>)
  </a>
  <a href="<?= base_url($panelPrefix . '/proposal?tab=tab2') ?>"
     class="px-5 py-2.5 rounded-full text-xs font-extrabold transition <?= $activeTab === 'tab2' ? 'bg-[#112250] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#112250]' ?>">
    Tab 2: Revisi Final & Penetapan Kelayakan (<?= (int) $tab2Count ?>)
  </a>
</div>

<!-- KARTU FILTER PER JENIS PKM + SHORTCUT TAMBAH SKEMA -->
<?php $curCounts = ($activeTab === 'tab2') ? $countsTab2 : $countsTab1; ?>
<div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-2.5">
  <a href="<?= base_url($panelPrefix . '/proposal?tab=' . esc($activeTab)) ?>"
     class="p-3 rounded-2xl border transition <?= $selectedPkm === '' ? 'bg-[#112250] text-white border-[#112250]' : 'bg-white border-slate-200 text-slate-700 hover:border-[#112250]' ?>">
    <p class="text-xs font-extrabold">Semua PKM</p>
    <p class="text-[11px] <?= $selectedPkm === '' ? 'text-[#E0C58F]' : 'text-slate-400' ?>"><?= $activeTab === 'tab2' ? $tab2Count : $tab1Count ?> Berkas</p>
  </a>
  <?php foreach ($pkmList as $pkm):
    $cnt = (int) ($curCounts[$pkm] ?? 0);
    $isSel = $selectedPkm === $pkm;
  ?>
    <a href="<?= base_url($panelPrefix . '/proposal?tab=' . esc($activeTab) . '&pkm=' . urlencode($pkm)) ?>"
       class="p-3 rounded-2xl border transition <?= $isSel ? 'bg-[#112250] text-white border-[#112250]' : 'bg-white border-slate-200 text-slate-700 hover:border-[#112250]' ?>">
      <p class="text-xs font-extrabold"><?= esc($pkm) ?></p>
      <p class="text-[11px] <?= $isSel ? 'text-[#E0C58F]' : 'text-slate-400' ?>"><?= $cnt ?> Proposal</p>
    </a>
  <?php endforeach; ?>
  <a href="<?= base_url($panelPrefix . '/template?tab=substansi') ?>"
     class="p-3 rounded-2xl border-2 border-dashed border-[#3C507D]/40 bg-[#FAF8F5] text-[#112250] hover:border-[#112250] flex items-center justify-center text-center text-[11px] font-extrabold">
    + Tambah Kartu Jenis PKM
  </a>
</div>

<?php if ($activeTab !== 'tab2'): ?>
<!-- TAB 1: PROPOSAL AWAL & PLOTTING PENINJAU -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <input type="text" id="searchTab1" placeholder="Cari kelompok, ketua, atau judul proposal..." class="w-full lg:w-80 px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">

    <form id="bulkPlotForm" action="<?= base_url($panelPrefix . '/proposal/bulk-plotting') ?>" method="post" class="flex flex-wrap items-center gap-2">
      <?= csrf_field() ?>
      <select name="idPeninjau" required class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
        <option value="">-- Plotting Massal ke Peninjau --</option>
        <?php foreach ($daftarPeninjau as $dp): ?>
          <option value="<?= (int) $dp['idUser'] ?>"><?= esc($dp['namaLengkap']) ?> (NIP <?= esc($dp['nip']) ?>)</option>
        <?php endforeach; ?>
      </select>
      <button type="submit" class="px-4 py-2 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">Terapkan Massal</button>
    </form>
  </div>

  <?php if (empty($tab1List)): ?>
    <div class="p-10 text-center text-xs font-semibold text-slate-500">Tidak ada proposal pada kategori ini.</div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs sm:text-sm">
        <thead>
          <tr class="bg-[#FAF8F5] text-[11px] font-extrabold uppercase text-slate-500 border-b border-slate-200">
            <th class="py-3.5 px-4 w-10"><input type="checkbox" onclick="document.querySelectorAll('.chk-bulk').forEach(c => c.checked = this.checked)"></th>
            <th class="py-3.5 px-4">Kelompok & Judul</th>
            <th class="py-3.5 px-4">Skema</th>
            <th class="py-3.5 px-4">Status</th>
            <th class="py-3.5 px-4">Plotting Dosen Peninjau</th>
          </tr>
        </thead>
        <tbody id="tbodyTab1" class="divide-y divide-slate-100">
          <?php foreach ($tab1List as $row): ?>
            <tr data-row class="hover:bg-slate-50/70">
              <td class="py-3.5 px-4 align-top">
                <input type="checkbox" form="bulkPlotForm" name="proposal_ids[]" value="<?= (int) $row['idProposal'] ?>" class="chk-bulk rounded border-slate-300">
              </td>
              <td class="py-3.5 px-4 align-top max-w-md">
                <p class="font-bold text-[#112250] leading-snug"><?= esc($row['judulProposal']) ?></p>
                <p class="text-[11px] text-slate-500 mt-1"><?= esc($row['namaKelompok']) ?> · Ketua: <?= esc($row['namaKetua'] ?? '-') ?> · Pembimbing: <?= esc($row['namaPembimbing'] ?? '-') ?></p>
                <a href="<?= esc($row['tautanGoogleDocs']) ?>" target="_blank" rel="noopener noreferrer" class="inline-block mt-1 text-[11px] font-bold text-[#3C507D] hover:underline">Buka Tautan Proposal Awal &#8599;</a>
              </td>
              <td class="py-3.5 px-4 align-top">
                <span class="px-2.5 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-xs font-bold"><?= esc($row['jenisPKM']) ?></span>
              </td>
              <td class="py-3.5 px-4 align-top">
                <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?= $row['statusProposal'] === 'Diunggah' ? 'bg-slate-100 text-slate-700' : 'bg-amber-100 text-amber-800' ?>">
                  <?= esc($row['statusProposal']) ?>
                </span>
              </td>
              <td class="py-3.5 px-4 align-top">
                <?php if (($row['statusPenugasan'] ?? '') === 'Selesai'): ?>
                  <span class="text-xs font-bold text-emerald-700"><?= esc($row['namaPeninjau']) ?> (Selesai Tinjau)</span>
                <?php else: ?>
                  <form action="<?= base_url($panelPrefix . '/proposal/plotting') ?>" method="post" class="flex items-center gap-1.5">
                    <?= csrf_field() ?>
                    <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                    <select name="idPeninjau" required class="px-2.5 py-1.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
                      <option value="">-- Pilih Peninjau --</option>
                      <?php foreach ($daftarPeninjau as $dp): ?>
                        <option value="<?= (int) $dp['idUser'] ?>" <?= ((int) ($row['idPeninjau'] ?? 0) === (int) $dp['idUser']) ? 'selected' : '' ?>>
                          <?= esc($dp['namaLengkap']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-[#112250] text-white text-xs font-bold hover:bg-[#3C507D]">
                      <?= ! empty($row['idPeninjau']) ? 'Ubah' : 'Simpan' ?>
                    </button>
                  </form>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div id="pagerTab1" class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3"></div>
  <?php endif; ?>
</div>

<?php else: ?>
<!-- TAB 2: REVISI FINAL & PENETAPAN KELAYAKAN (LAYAK / TIDAK LAYAK) -->
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="p-5 border-b border-slate-100">
    <input type="text" id="searchTab2" placeholder="Cari kelompok, judul proposal, atau status TTD..." class="w-full sm:w-80 px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
  </div>

  <?php if (empty($tab2List)): ?>
    <div class="p-10 text-center text-xs font-semibold text-slate-500">Belum ada berkas Revisi Final yang masuk dari mahasiswa.</div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full text-left border-collapse text-xs sm:text-sm">
        <thead>
          <tr class="bg-[#FAF8F5] text-[11px] font-extrabold uppercase text-slate-500 border-b border-slate-200">
            <th class="py-3.5 px-4">Kelompok & Judul</th>
            <th class="py-3.5 px-4">Status Surat & TTD</th>
            <th class="py-3.5 px-4">Folder Revisi Final</th>
            <th class="py-3.5 px-4">Status Kelayakan</th>
            <th class="py-3.5 px-4 text-right">Tetapkan Hasil</th>
          </tr>
        </thead>
        <tbody id="tbodyTab2" class="divide-y divide-slate-100">
          <?php foreach ($tab2List as $row):
            $hasTtdPemb = ! empty($row['ttdPembimbing']);
          ?>
            <tr data-row class="hover:bg-slate-50/70">
              <td class="py-3.5 px-4 align-top max-w-sm">
                <span class="px-2 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] text-[10px] font-bold"><?= esc($row['jenisPKM']) ?></span>
                <p class="font-bold text-[#112250] mt-1"><?= esc($row['judulProposal']) ?></p>
                <p class="text-[11px] text-slate-500 mt-0.5"><?= esc($row['namaKelompok']) ?> · Ketua: <?= esc($row['namaKetua'] ?? '-') ?></p>
              </td>
              <td class="py-3.5 px-4 align-top text-xs">
                <p class="font-bold text-slate-700"><?= esc($row['statusSuratRevisi'] ?? '-') ?></p>
                <p class="text-[11px] mt-1 <?= $hasTtdPemb ? 'text-emerald-600 font-bold' : 'text-rose-600 font-bold' ?>">
                  <?= $hasTtdPemb ? 'TTD Pembimbing: Lengkap' : 'Peringatan: Belum TTD Pembimbing' ?>
                </p>
              </td>
              <td class="py-3.5 px-4 align-top text-xs">
                <?php if (! empty($row['tautanRevisiFinal'])): ?>
                  <a href="<?= esc($row['tautanRevisiFinal']) ?>" target="_blank" rel="noopener noreferrer" class="px-3 py-1.5 rounded-lg bg-[#FAF8F5] border border-slate-200 text-[#112250] font-bold hover:border-[#112250] inline-block">
                    Buka Folder Drive &#8599;
                  </a>
                  <p class="text-[10px] text-slate-400 mt-1">Dikirim: <?= esc($row['tglUnggahRevisi']) ?></p>
                <?php else: ?>
                  <span class="text-slate-400">-</span>
                <?php endif; ?>
              </td>
              <td class="py-3.5 px-4 align-top">
                <span class="px-3 py-1 rounded-full text-[11px] font-extrabold <?= $row['statusProposal'] === 'Layak' ? 'bg-emerald-100 text-emerald-700' : ($row['statusProposal'] === 'Tidak Layak' ? 'bg-rose-100 text-rose-700' : 'bg-indigo-100 text-indigo-700') ?>">
                  <?= esc($row['statusProposal']) ?>
                </span>
              </td>
              <td class="py-3.5 px-4 align-top text-right">
                <div class="inline-flex items-center gap-1.5">
                  <form action="<?= base_url($panelPrefix . '/proposal/kelayakan') ?>" method="post" onsubmit="return confirm('Tetapkan proposal ini sebagai LAYAK?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                    <input type="hidden" name="statusProposal" value="Layak">
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">Layak</button>
                  </form>
                  <form action="<?= base_url($panelPrefix . '/proposal/kelayakan') ?>" method="post" onsubmit="return confirm('Tetapkan proposal ini sebagai TIDAK LAYAK?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                    <input type="hidden" name="statusProposal" value="Tidak Layak">
                    <button type="submit" class="px-3 py-1.5 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700">Tidak Layak</button>
                  </form>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
    <div id="pagerTab2" class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3"></div>
  <?php endif; ?>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  initTablePagination({ tbodyId: 'tbodyTab1', pagerId: 'pagerTab1', searchId: 'searchTab1', perPage: 20 });
  initTablePagination({ tbodyId: 'tbodyTab2', pagerId: 'pagerTab2', searchId: 'searchTab2', perPage: 20 });
</script>
<?= $this->endSection() ?>
