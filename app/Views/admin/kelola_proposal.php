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
        <a href="<?= base_url($panelPrefix . '/template?tab=substansi') ?>"
           class="px-3 py-1.5 rounded-xl border border-dashed border-[#3C507D]/50 bg-[#FAF8F5] text-[#112250] text-[11px] font-extrabold hover:border-[#112250] whitespace-nowrap">
          + Skema PKM
        </a>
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
            <th class="py-3.5 px-4 whitespace-nowrap">Kelompok &amp; Judul</th>
            <th class="py-3.5 px-4 whitespace-nowrap">Status Surat &amp; TTD</th>
            <th class="py-3.5 px-4 whitespace-nowrap">Dokumen &amp; Revisi Final</th>
            <th class="py-3.5 px-4 whitespace-nowrap">Status Kelayakan</th>
            <th class="py-3.5 px-4 text-right whitespace-nowrap">Tetapkan Hasil</th>
          </tr>
        </thead>
        <tbody id="tbodyTab2" class="divide-y divide-slate-100">
          <?php foreach ($tab2List as $row):
            $hasTtdPemb = ! empty($row['ttdPembimbing']);
            $hasTtdPen  = ! empty($row['ttdPeninjau']);
          ?>
            <tr data-row class="hover:bg-slate-50/70">
              <td class="py-4 px-4 align-top max-w-sm">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] text-[10px] font-extrabold whitespace-nowrap"><?= esc($row['jenisPKM']) ?></span>
                <p class="font-bold text-[#112250] mt-1 leading-snug"><?= esc($row['judulProposal']) ?></p>
                <p class="text-[11px] text-slate-500 mt-0.5"><?= esc($row['namaKelompok']) ?> · Ketua: <?= esc($row['namaKetua'] ?? '-') ?></p>
              </td>
              <td class="py-4 px-4 align-top text-xs min-w-[200px] space-y-1.5">
                <p class="font-extrabold text-[#112250]"><?= esc($row['statusSuratRevisi'] ?? '-') ?></p>
                <div class="space-y-1 text-[11px]">
                  <p class="<?= $hasTtdPen ? 'text-emerald-700 font-bold' : 'text-amber-600 font-bold' ?>">
                    <?= $hasTtdPen ? '✓ TTD Peninjau: Lengkap' : '• TTD Peninjau: Belum' ?>
                    <?php if (! empty($row['namaPeninjau'])): ?>
                      <span class="block text-[10px] font-normal text-slate-500 pl-3"><?= esc($row['namaPeninjau']) ?></span>
                    <?php endif; ?>
                  </p>
                  <p class="<?= $hasTtdPemb ? 'text-emerald-700 font-bold' : 'text-rose-600 font-bold' ?>">
                    <?= $hasTtdPemb ? '✓ TTD Pembimbing: Lengkap' : '! TTD Pembimbing: Belum' ?>
                    <?php if (! empty($row['namaPembimbing'])): ?>
                      <span class="block text-[10px] font-normal text-slate-500 pl-3"><?= esc($row['namaPembimbing']) ?></span>
                    <?php endif; ?>
                  </p>
                </div>
              </td>
              <td class="py-4 px-4 align-top text-xs min-w-[220px]">
                <div class="flex flex-col items-start gap-1.5">
                  <?php if (! empty($row['idPeninjauan']) && $hasTtdPen): ?>
                    <a href="<?= base_url($panelPrefix . '/proposal/surat-revisi/' . (int) $row['idPeninjauan']) ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#112250] text-[#E0C58F] text-[11px] font-extrabold hover:bg-[#3C507D] transition whitespace-nowrap">
                      <span>Lihat Surat Revisi &amp; TTD</span>
                      <span>&#8599;</span>
                    </a>
                  <?php endif; ?>
                  <?php if (! empty($row['tautanGoogleDocs'])): ?>
                    <a href="<?= esc($row['tautanGoogleDocs']) ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-[#FAF8F5] border border-slate-200 text-[#3C507D] text-[11px] font-bold hover:border-[#112250] hover:text-[#112250] transition whitespace-nowrap">
                      <span>Draft Pra-Final (Pembimbing)</span>
                      <span>&#8599;</span>
                    </a>
                  <?php endif; ?>
                  <?php if (! empty($row['tautanRevisiFinal'])): ?>
                    <a href="<?= esc($row['tautanRevisiFinal']) ?>" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 text-[11px] font-bold hover:border-emerald-500 transition whitespace-nowrap">
                      <span>Folder Drive Revisi Final</span>
                      <span>&#8599;</span>
                    </a>
                    <p class="text-[10px] text-slate-400">Dikirim: <?= esc($row['tglUnggahRevisi']) ?></p>
                  <?php endif; ?>
                </div>
              </td>
              <td class="py-4 px-4 align-top whitespace-nowrap">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-[11px] font-extrabold whitespace-nowrap <?= $row['statusProposal'] === 'Layak' ? 'bg-emerald-100 text-emerald-700' : ($row['statusProposal'] === 'Tidak Layak' ? 'bg-rose-100 text-rose-700' : 'bg-indigo-100 text-indigo-700') ?>">
                  <?= esc($row['statusProposal']) ?>
                </span>
              </td>
              <td class="py-4 px-4 align-top text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <form action="<?= base_url($panelPrefix . '/proposal/kelayakan') ?>" method="post" onsubmit="return confirm('Tetapkan proposal ini sebagai LAYAK?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                    <input type="hidden" name="statusProposal" value="Layak">
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 whitespace-nowrap">Layak</button>
                  </form>
                  <form action="<?= base_url($panelPrefix . '/proposal/kelayakan') ?>" method="post" onsubmit="return confirm('Tetapkan proposal ini sebagai TIDAK LAYAK?')">
                    <?= csrf_field() ?>
                    <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                    <input type="hidden" name="statusProposal" value="Tidak Layak">
                    <button type="submit" class="px-3.5 py-1.5 rounded-xl bg-rose-600 text-white text-xs font-bold hover:bg-rose-700 whitespace-nowrap">Tidak Layak</button>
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
