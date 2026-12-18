<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<!-- PANEL VISUALISASI GRAFIK INTERAKTIF & FILTER SKEMA PKM -->
<?php
$curCounts   = ($activeTab === 'tab2') ? $countsTab2 : $countsTab1;
$curList     = ($activeTab === 'tab2') ? $tab2List : $tab1List;
$barLabels   = $pkmList;
$barValues   = array_map(static fn ($pkm) => (int) ($curCounts[$pkm] ?? 0), $pkmList);

if ($activeTab !== 'tab2') {
    $doughnutLabels = ['Diunggah', 'Sedang Ditinjau', 'Revisi'];
    $doughnutColors = ['#94A3B8', '#3C507D', '#F59E0B'];
    $doughnutTitle  = 'PROPOSAL';
} else {
    $doughnutLabels = ['Revisi Final Terkirim', 'Layak', 'Tidak Layak'];
    $doughnutColors = ['#6366F1', '#10B981', '#F43F5E'];
    $doughnutTitle  = 'KELAYAKAN';
}
$statusMap = array_fill_keys($doughnutLabels, 0);
foreach ($curList as $row) {
    $st = (string) ($row['statusProposal'] ?? '');
    if (isset($statusMap[$st])) {
        $statusMap[$st]++;
    }
}
?>
<div class="grid lg:grid-cols-12 gap-5">
  <!-- GRAFIK BATANG INTERAKTIF: SEBARAN PER SKEMA PKM -->
  <div class="lg:col-span-7 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
    <div class="flex flex-wrap items-center justify-between gap-2">
      <div>
        <h2 class="text-sm font-extrabold text-[#112250]">Grafik Sebaran Proposal per Skema PKM</h2>
        <p class="text-[11px] text-slate-500">Klik batang skema pada grafik atau pilih dropdown untuk menyaring tabel.</p>
      </div>
      <div class="flex items-center gap-2">
        <select onchange="window.location.href = this.value"
                class="px-3 py-1.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-bold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
          <option value="<?= base_url($panelPrefix . '/proposal?tab=' . esc($activeTab)) ?>" <?= $selectedPkm === '' ? 'selected' : '' ?>>
            Semua PKM (<?= $activeTab === 'tab2' ? (int) $tab2Count : (int) $tab1Count ?>)
          </option>
          <?php foreach ($pkmList as $pkm): ?>
            <option value="<?= base_url($panelPrefix . '/proposal?tab=' . esc($activeTab) . '&pkm=' . urlencode($pkm)) ?>" <?= $selectedPkm === $pkm ? 'selected' : '' ?>>
              <?= esc($pkm) ?> (<?= (int) ($curCounts[$pkm] ?? 0) ?>)
            </option>
          <?php endforeach; ?>
        </select>
        <button type="button" onclick="openTambahSkemaModal()"
                class="px-3 py-1.5 rounded-xl border border-dashed border-[#3C507D]/50 bg-[#FAF8F5] text-[#112250] text-[11px] font-extrabold hover:border-[#112250] hover:bg-white transition whitespace-nowrap">
          + Tambah Card PKM
        </button>
      </div>
    </div>
    <div class="h-52">
      <canvas id="chartProposalPerSkema"></canvas>
    </div>
  </div>

  <!-- GRAFIK DOUGHNUT: STATUS PROGRES TAHAP AKTIF -->
  <div class="lg:col-span-5 bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-4">
    <div>
      <h2 class="text-sm font-extrabold text-[#112250]">
        <?= $activeTab !== 'tab2' ? 'Progres Plotting & Peninjauan' : 'Distribusi Penetapan Kelayakan' ?>
      </h2>
      <p class="text-[11px] text-slate-500">
        <?= $selectedPkm !== '' ? 'Filter aktif: ' . esc($selectedPkm) : 'Seluruh skema PKM pada tahap ini' ?>
      </p>
    </div>
    <div class="h-52">
      <canvas id="chartProposalStatusTahap"></canvas>
    </div>
  </div>
</div>

<!-- KARTU PER SKEMA PKM (KLIK CARD UNTUK LIHAT SEMUA PROPOSAL SKEMA TERSEBUT + TAMBAH CARD) -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-xs space-y-3.5">
  <div class="flex flex-wrap items-center justify-between gap-2">
    <div>
      <h2 class="text-sm font-extrabold text-[#112250]">Pilih Kartu Skema PKM</h2>
      <p class="text-[11px] text-slate-500">Klik salah satu kartu skema untuk menampilkan seluruh proposal skema tersebut dari berbagai kelompok.</p>
    </div>
    <?php if ($selectedPkm !== ''): ?>
      <a href="<?= base_url($panelPrefix . '/proposal?tab=' . esc($activeTab)) ?>"
         class="px-3 py-1.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-extrabold text-[#112250] hover:border-[#112250] transition whitespace-nowrap">
        &larr; Tampilkan Semua Skema
      </a>
    <?php endif; ?>
  </div>

  <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2.5">
    <a href="<?= base_url($panelPrefix . '/proposal?tab=' . esc($activeTab)) ?>"
       class="p-3.5 rounded-2xl border transition flex flex-col justify-between <?= $selectedPkm === '' ? 'bg-[#112250] text-white border-[#112250] shadow-sm' : 'bg-[#FAF8F5] border-slate-200 text-[#112250] hover:bg-white hover:border-[#112250]' ?>">
      <span class="text-xs font-extrabold">Semua PKM</span>
      <span class="text-[11px] mt-1 font-semibold <?= $selectedPkm === '' ? 'text-[#E0C58F]' : 'text-slate-500' ?>">
        <?= $activeTab === 'tab2' ? (int) $tab2Count : (int) $tab1Count ?> Berkas
      </span>
    </a>

    <?php foreach ($pkmList as $pkm):
      $cnt      = (int) ($curCounts[$pkm] ?? 0);
      $isActive = ($selectedPkm === $pkm);
    ?>
      <a href="<?= base_url($panelPrefix . '/proposal?tab=' . esc($activeTab) . '&pkm=' . urlencode($pkm)) ?>"
         class="p-3.5 rounded-2xl border transition flex flex-col justify-between <?= $isActive ? 'bg-[#112250] text-white border-[#112250] shadow-sm' : 'bg-[#FAF8F5] border-slate-200 text-[#112250] hover:bg-white hover:border-[#112250]' ?>">
        <div class="flex items-center justify-between gap-1">
          <span class="text-xs font-extrabold truncate"><?= esc($pkm) ?></span>
          <?php if ($cnt > 0): ?>
            <span class="w-2 h-2 rounded-full shrink-0 <?= $isActive ? 'bg-[#E0C58F]' : 'bg-emerald-500' ?>"></span>
          <?php endif; ?>
        </div>
        <span class="text-[11px] mt-1 font-semibold <?= $isActive ? 'text-[#E0C58F]' : 'text-slate-500' ?>">
          <?= $cnt ?> Proposal
        </span>
      </a>
    <?php endforeach; ?>

    <button type="button" onclick="openTambahSkemaModal()"
            class="p-3.5 rounded-2xl border-2 border-dashed border-[#3C507D]/40 bg-[#FAF8F5]/70 hover:bg-white hover:border-[#112250] text-[#112250] transition flex flex-col items-center justify-center text-center gap-0.5">
      <span class="text-sm font-extrabold leading-none">+</span>
      <span class="text-[11px] font-extrabold leading-tight">Tambah Card</span>
    </button>
  </div>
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
              <td class="py-4 px-4 align-top">
                <input type="checkbox" form="bulkPlotForm" name="proposal_ids[]" value="<?= (int) $row['idProposal'] ?>" class="chk-bulk mt-1 rounded border-slate-300">
              </td>
              <td class="py-4 px-4 align-top min-w-[260px] max-w-md">
                <p class="font-bold text-[#112250] leading-snug"><?= esc($row['judulProposal']) ?></p>
                <p class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                  <strong class="text-slate-600"><?= esc($row['namaKelompok']) ?></strong> · Ketua: <?= esc($row['namaKetua'] ?? '-') ?> · Pembimbing: <?= esc($row['namaPembimbing'] ?? '-') ?>
                </p>
                <a href="<?= esc($row['tautanGoogleDocs']) ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1 mt-2 px-2.5 py-1 rounded-lg bg-[#FAF8F5] border border-slate-200 text-[11px] font-bold text-[#3C507D] hover:border-[#112250] hover:text-[#112250] transition whitespace-nowrap">
                  <span>Buka Tautan Proposal Awal</span>
                  <span>&#8599;</span>
                </a>
              </td>
              <td class="py-4 px-4 align-top whitespace-nowrap">
                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-[11px] font-extrabold whitespace-nowrap"><?= esc($row['jenisPKM']) ?></span>
              </td>
              <td class="py-4 px-4 align-top whitespace-nowrap">
                <?php
                $stBadge = match ($row['statusProposal']) {
                  'Diunggah'        => 'bg-slate-100 text-slate-700 border-slate-200',
                  'Sedang Ditinjau' => 'bg-amber-50 text-amber-800 border-amber-200',
                  'Revisi'          => 'bg-orange-50 text-orange-700 border-orange-200',
                  default           => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                };
                ?>
                <span class="inline-flex items-center px-3 py-1 rounded-full border text-[11px] font-extrabold whitespace-nowrap <?= $stBadge ?>">
                  <?= esc($row['statusProposal']) ?>
                </span>
              </td>
              <td class="py-4 px-4 align-top min-w-[265px]">
                <?php if (($row['statusPenugasan'] ?? '') === 'Selesai'): ?>
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 border border-emerald-200 text-[11px] font-bold text-emerald-700 whitespace-nowrap">
                    ✓ <?= esc($row['namaPeninjau']) ?> (Selesai)
                  </span>
                <?php else: ?>
                  <form action="<?= base_url($panelPrefix . '/proposal/plotting') ?>" method="post" class="flex items-center gap-2">
                    <?= csrf_field() ?>
                    <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                    <select name="idPeninjau" required class="flex-1 min-w-[180px] max-w-[240px] px-3 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250]">
                      <option value="">-- Pilih Peninjau --</option>
                      <?php foreach ($daftarPeninjau as $dp): ?>
                        <option value="<?= (int) $dp['idUser'] ?>" <?= ((int) ($row['idPeninjau'] ?? 0) === (int) $dp['idUser']) ? 'selected' : '' ?>>
                          <?= esc($dp['namaLengkap']) ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                    <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#112250] text-white text-xs font-bold hover:bg-[#3C507D] transition whitespace-nowrap shrink-0">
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
<!-- TAB 2: REVISI FINAL & PENETAPAN KELAYAKAN (LAYOUT KARTU EKSEKUTIF, TANPA SCROLL HORIZONTAL) -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
    <input type="text" id="searchTab2" placeholder="Cari kelompok, judul proposal, peninjau, atau status TTD..."
           class="w-full sm:w-96 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250] transition">
    <span class="text-xs font-bold text-slate-400 whitespace-nowrap">Total <?= count($tab2List) ?> Berkas Revisi Final</span>
  </div>

  <?php if (empty($tab2List)): ?>
    <div class="p-10 text-center text-xs font-semibold text-slate-500">Belum ada berkas Revisi Final yang masuk dari mahasiswa.</div>
  <?php else: ?>
    <table class="w-full border-collapse">
      <tbody id="tbodyTab2" class="divide-y divide-slate-100">
        <?php foreach ($tab2List as $row):
          $hasTtdPemb = ! empty($row['ttdPembimbing']);
          $hasTtdPen  = ! empty($row['ttdPeninjau']);
          $statusCls  = match ($row['statusProposal']) {
            'Layak'       => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'Tidak Layak' => 'bg-rose-100 text-rose-700 border-rose-200',
            default       => 'bg-indigo-50 text-indigo-700 border-indigo-200',
          };
        ?>
          <tr data-row>
            <td class="p-4 sm:p-5">
              <div class="rounded-2xl border border-slate-200/80 bg-[#FAF8F5]/60 hover:bg-white hover:border-[#112250]/25 hover:shadow-sm transition p-5 space-y-4">
                <!-- BARIS ATAS: IDENTITAS TIM + STATUS KELAYAKAN + AKSI -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3.5 border-b border-slate-200/70">
                  <div class="flex flex-wrap items-center gap-2 text-xs">
                    <span class="px-3 py-1 rounded-full bg-[#112250] text-[#E0C58F] text-[11px] font-extrabold whitespace-nowrap">
                      <?= esc($row['jenisPKM']) ?>
                    </span>
                    <span class="font-extrabold text-[#112250]"><?= esc($row['namaKelompok']) ?></span>
                    <span class="text-slate-300">·</span>
                    <span class="text-slate-600 font-medium">Ketua: <strong class="text-slate-700"><?= esc($row['namaKetua'] ?? '-') ?></strong></span>
                    <?php if (! empty($row['tglUnggahRevisi'])): ?>
                      <span class="text-slate-300">·</span>
                      <span class="text-[11px] text-slate-400">Dikirim <?= esc($row['tglUnggahRevisi']) ?></span>
                    <?php endif; ?>
                  </div>

                  <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <span class="inline-flex items-center px-3 py-1 rounded-full border text-[11px] font-extrabold whitespace-nowrap <?= $statusCls ?>">
                      <?= esc($row['statusProposal']) ?>
                    </span>
                    <div class="inline-flex items-center gap-1.5 pl-1 border-l border-slate-200">
                      <form action="<?= base_url($panelPrefix . '/proposal/kelayakan') ?>" method="post" onsubmit="return confirm('Tetapkan proposal ini sebagai LAYAK?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                        <input type="hidden" name="statusProposal" value="Layak">
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold hover:bg-emerald-700 shadow-xs transition whitespace-nowrap">✓ Layak</button>
                      </form>
                      <form action="<?= base_url($panelPrefix . '/proposal/kelayakan') ?>" method="post" onsubmit="return confirm('Tetapkan proposal ini sebagai TIDAK LAYAK?')">
                        <?= csrf_field() ?>
                        <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                        <input type="hidden" name="statusProposal" value="Tidak Layak">
                        <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-600 text-white text-xs font-extrabold hover:bg-rose-700 shadow-xs transition whitespace-nowrap">✕ Tidak Layak</button>
                      </form>
                    </div>
                  </div>
                </div>

                <!-- JUDUL PROPOSAL FULL-WIDTH -->
                <div>
                  <h3 class="text-sm sm:text-base font-extrabold text-[#112250] leading-snug">
                    <?= esc($row['judulProposal']) ?>
                  </h3>
                </div>

                <!-- GRID BAWAH: KIRI STATUS TTD & KANAN DOKUMEN LENGKAP -->
                <div class="grid md:grid-cols-12 gap-4 items-stretch">
                  <!-- PANEL STATUS TTD -->
                  <div class="md:col-span-6 p-3.5 rounded-2xl bg-white border border-slate-200/80 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                      <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Pengesahan TTD Surat Revisi</span>
                      <span class="text-[11px] font-extrabold text-[#112250]"><?= esc($row['statusSuratRevisi'] ?? '-') ?></span>
                    </div>
                    <div class="grid sm:grid-cols-2 gap-2">
                      <div class="p-2.5 rounded-xl border <?= $hasTtdPen ? 'bg-emerald-50/70 border-emerald-200' : 'bg-amber-50/70 border-amber-200' ?>">
                        <p class="text-[11px] font-extrabold <?= $hasTtdPen ? 'text-emerald-700' : 'text-amber-700' ?>">
                          <?= $hasTtdPen ? '✓ TTD Peninjau Lengkap' : '• TTD Peninjau Belum' ?>
                        </p>
                        <p class="text-[11px] text-slate-600 truncate mt-0.5"><?= esc($row['namaPeninjau'] ?? '-') ?></p>
                      </div>
                      <div class="p-2.5 rounded-xl border <?= $hasTtdPemb ? 'bg-emerald-50/70 border-emerald-200' : 'bg-rose-50/70 border-rose-200' ?>">
                        <p class="text-[11px] font-extrabold <?= $hasTtdPemb ? 'text-emerald-700' : 'text-rose-700' ?>">
                          <?= $hasTtdPemb ? '✓ TTD Pembimbing Lengkap' : '! TTD Pembimbing Belum' ?>
                        </p>
                        <p class="text-[11px] text-slate-600 truncate mt-0.5"><?= esc($row['namaPembimbing'] ?? '-') ?></p>
                      </div>
                    </div>
                  </div>

                  <!-- PANEL DOKUMEN LENGKAP -->
                  <div class="md:col-span-6 p-3.5 rounded-2xl bg-white border border-slate-200/80 flex flex-col justify-between space-y-2.5">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Dokumen Terverifikasi</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                      <?php if (! empty($row['idPeninjauan']) && $hasTtdPen): ?>
                        <a href="<?= base_url($panelPrefix . '/proposal/surat-revisi/' . (int) $row['idPeninjauan']) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1 px-2.5 py-2.5 rounded-xl bg-[#112250] text-[#E0C58F] text-[11px] font-extrabold hover:bg-[#3C507D] transition whitespace-nowrap shadow-xs">
                          <span>Surat Revisi</span>
                          <span>&#8599;</span>
                        </a>
                      <?php endif; ?>
                      <?php if (! empty($row['tautanGoogleDocs'])): ?>
                        <a href="<?= esc($row['tautanGoogleDocs']) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1 px-2.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-[#112250] text-[11px] font-bold hover:border-[#112250] transition whitespace-nowrap">
                          <span>Draft Pembimbing</span>
                          <span>&#8599;</span>
                        </a>
                      <?php endif; ?>
                      <?php if (! empty($row['tautanRevisiFinal'])): ?>
                        <a href="<?= esc($row['tautanRevisiFinal']) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1 px-2.5 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-extrabold hover:border-emerald-500 transition whitespace-nowrap">
                          <span>Folder Final</span>
                          <span>&#8599;</span>
                        </a>
                      <?php endif; ?>
                    </div>
                  </div>
                </div>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div id="pagerTab2" class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3"></div>
  <?php endif; ?>
</div>
<?php endif; ?>

<!-- POP-UP MODAL TAMBAH CARD SKEMA PKM BARU -->
<div id="modalTambahSkemaPkm" onclick="if(event.target === this) closeTambahSkemaModal()"
     class="hidden fixed inset-0 z-50 bg-[#112250]/60 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-[#112250] to-[#1E356E] text-white flex items-center justify-between gap-3">
      <div>
        <h3 class="text-sm sm:text-base font-extrabold">Tambah Card Skema PKM Baru</h3>
        <p class="text-[11px] text-slate-200/90 mt-0.5">Otomatis aktif di Plotting, Template Substansi &amp; Mahasiswa</p>
      </div>
      <button type="button" onclick="closeTambahSkemaModal()"
              class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold flex items-center justify-center transition">&times;</button>
    </div>

    <form action="<?= base_url($panelPrefix . '/proposal/tambah-skema') ?>" method="post" class="p-6 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="activeTab" value="<?= esc($activeTab) ?>">

      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Kode / Nama Skema PKM</label>
        <input type="text" id="inputKodeSkemaBaru" name="jenisPKM" required maxlength="20"
               placeholder="Cth. PKM-V atau PKM-R"
               oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9\-]/g, '')"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-extrabold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250]">
        <p class="mt-1 text-[11px] text-slate-500">Gunakan huruf kapital, angka, dan tanda hubung (tanpa spasi).</p>
      </div>

      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Tahun Berlaku</label>
        <input type="tel" name="tahunBerlaku" value="<?= date('Y') ?>" maxlength="4" required
               oninput="this.value = this.value.replace(/\D/g, '')"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-bold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250]">
      </div>

      <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900 leading-relaxed">
        Rubrik Substansi awal (total bobot <strong>100%</strong>) otomatis dibuatkan untuk skema baru ini dan dapat Anda sesuaikan kapan saja di menu <strong>Template Penilaian</strong>.
      </div>

      <div class="pt-2 flex items-center justify-end gap-2">
        <button type="button" onclick="closeTambahSkemaModal()"
                class="px-4 py-2.5 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition">
          Batal
        </button>
        <button type="submit"
                class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition shadow-sm">
          Simpan &amp; Tambah Card
        </button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function openTambahSkemaModal() {
    const modal = document.getElementById('modalTambahSkemaPkm');
    if (modal) {
      modal.classList.remove('hidden');
      document.getElementById('inputKodeSkemaBaru')?.focus();
    }
  }
  function closeTambahSkemaModal() {
    document.getElementById('modalTambahSkemaPkm')?.classList.add('hidden');
  }
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeTambahSkemaModal();
  });
</script>
<script>
  initTablePagination({ tbodyId: 'tbodyTab1', pagerId: 'pagerTab1', searchId: 'searchTab1', perPage: 20 });
  initTablePagination({ tbodyId: 'tbodyTab2', pagerId: 'pagerTab2', searchId: 'searchTab2', perPage: 20 });

  (function () {
    const barCanvas = document.getElementById('chartProposalPerSkema');
    const labels = <?= json_encode($barLabels) ?>;
    const values = <?= json_encode($barValues) ?>;
    const selectedPkm = <?= json_encode($selectedPkm) ?>;
    const baseFilterUrl = <?= json_encode(base_url($panelPrefix . '/proposal?tab=' . $activeTab)) ?>;

    if (barCanvas && typeof Chart !== 'undefined') {
      const bgColors = labels.map((lbl) => {
        if (selectedPkm && lbl === selectedPkm) return '#E0C58F';
        return '#112250';
      });
      new Chart(barCanvas, {
        type: 'bar',
        data: {
          labels,
          datasets: [{
            label: (document.documentElement.lang || '').toLowerCase() === 'en' ? 'Proposals' : 'Jumlah Proposal',
            data: values,
            backgroundColor: bgColors,
            hoverBackgroundColor: '#3C507D',
            borderRadius: 8,
            maxBarThickness: 28,
          }],
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          onClick: (evt, elems) => {
            if (!elems || !elems.length) return;
            const clickedPkm = labels[elems[0].index];
            if (!clickedPkm) return;
            const url = (clickedPkm === selectedPkm)
              ? baseFilterUrl
              : `${baseFilterUrl}&pkm=${encodeURIComponent(clickedPkm)}`;
            window.location.href = url;
          },
          plugins: {
            legend: { display: false },
            tooltip: {
              backgroundColor: '#112250',
              padding: 10,
              cornerRadius: 10,
            },
          },
          scales: {
            y: {
              beginAtZero: true,
              ticks: { stepSize: 1, precision: 0, color: '#64748B', font: { size: 11 } },
              grid: { color: '#F1F5F9' },
            },
            x: {
              ticks: { color: '#334155', font: { size: 11, weight: '700' } },
              grid: { display: false },
            },
          },
        },
      });
    }

    renderSipkmDoughnut(
      'chartProposalStatusTahap',
      <?= json_encode($doughnutLabels) ?>,
      <?= json_encode(array_values($statusMap)) ?>,
      <?= json_encode($doughnutColors) ?>,
      <?= json_encode($doughnutTitle) ?>
    );
  })();
</script>
<?= $this->endSection() ?>
