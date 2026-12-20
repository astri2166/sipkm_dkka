<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$pkmFullNames = [
  'PKM-RE'  => 'Riset Eksakta',
  'PKM-RSH' => 'Riset Sosial Humaniora',
  'PKM-K'   => 'Kewirausahaan',
  'PKM-PM'  => 'Pengabdian Masyarakat',
  'PKM-PI'  => 'Penerapan IPTEK',
  'PKM-KC'  => 'Karsa Cipta',
  'PKM-KI'  => 'Karya Inovatif',
  'PKM-VGK' => 'Video Gagasan Konstruktif',
  'PKM-GFT' => 'Gagasan Futuristik Tertulis',
  'PKM-AI'  => 'Artikel Ilmiah',
];
$plottingStats = $plottingStats ?? [];
?>

<?php if ($activeTab !== 'tab2'): ?>
<!-- TAB 1: PROPOSAL AWAL & PLOTTING PENINJAU (LEVEL 1: KARTU JENIS PKM -> LEVEL 2: DAFTAR & PLOTTING) -->
  <?php if ($selectedPkm === ''): ?>
    <!-- LEVEL 1: GRID KARTU JENIS PKM (TANPA GRAFIK, PERSIS PROTOTIPE) -->
    <div class="space-y-5">
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <input type="text" id="filterPkmCards" placeholder="Cari jenis PKM (cth. PKM-PM, PKM-KC)..."
               oninput="filterPkmCardGrid()"
               class="w-full sm:w-80 px-4 py-2.5 rounded-2xl bg-white border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250] shadow-xs transition">
        <button type="button" onclick="openTambahSkemaModal()"
                class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-full bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition shadow-sm whitespace-nowrap">
          <span>+ Tambah Kartu Jenis PKM</span>
        </button>
      </div>

      <div id="pkmCardGrid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        <?php foreach ($pkmList as $pkm):
          $pkmKey   = strtoupper((string) $pkm);
          $totalPkm = (int) ($countsTab1[$pkmKey] ?? 0);
          $belumPl  = (int) ($plottingStats[$pkmKey]['belum'] ?? 0);
          $sudahPl  = (int) ($plottingStats[$pkmKey]['sudah'] ?? 0);
          $fullName = $pkmFullNames[$pkmKey] ?? ('Skema ' . $pkmKey);
        ?>
          <a href="<?= base_url($panelPrefix . '/proposal?tab=tab1&pkm=' . urlencode($pkmKey)) ?>"
             data-pkm-card="<?= esc(strtolower($pkmKey . ' ' . $fullName)) ?>"
             class="group bg-white rounded-3xl border border-slate-200/90 hover:border-[#112250] hover:shadow-lg hover:-translate-y-0.5 transition-all p-5 flex flex-col justify-between space-y-4">
            <div class="space-y-2.5">
              <div class="flex items-center justify-between gap-2">
                <span class="px-3 py-1 rounded-full bg-[#112250] text-white text-[11px] font-extrabold tracking-wide whitespace-nowrap">
                  <?= esc($pkmKey) ?>
                </span>
                <span class="text-xs font-extrabold text-[#112250] whitespace-nowrap">
                  <?= $totalPkm ?> Total Proposal
                </span>
              </div>
              <h3 class="text-base font-extrabold text-[#112250] leading-snug">
                <?= esc($fullName) ?>
              </h3>
            </div>

            <div class="grid grid-cols-2 gap-3">
              <div class="p-3 rounded-2xl border <?= $belumPl > 0 ? 'bg-amber-50/80 border-amber-200' : 'bg-[#FAF8F5] border-slate-200/70' ?>">
                <p class="text-lg font-extrabold tabular-nums <?= $belumPl > 0 ? 'text-amber-700' : 'text-slate-400' ?>"><?= $belumPl ?></p>
                <p class="text-[11px] font-semibold leading-tight mt-0.5 <?= $belumPl > 0 ? 'text-amber-700' : 'text-slate-500' ?>">Belum Plotting</p>
              </div>
              <div class="p-3 rounded-2xl border <?= $sudahPl > 0 ? 'bg-emerald-50/80 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/70' ?>">
                <p class="text-lg font-extrabold tabular-nums <?= $sudahPl > 0 ? 'text-emerald-700' : 'text-slate-400' ?>"><?= $sudahPl ?></p>
                <p class="text-[11px] font-semibold leading-tight mt-0.5 <?= $sudahPl > 0 ? 'text-emerald-700' : 'text-slate-500' ?>">Sudah Plotting</p>
              </div>
            </div>

            <div class="pt-3 border-t border-slate-100 flex items-center justify-between text-xs font-extrabold text-[#112250]">
              <span>Buka Daftar <?= esc($pkmKey) ?></span>
              <span class="group-hover:translate-x-1 transition">&rarr;</span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>
    </div>

  <?php else: ?>
    <!-- LEVEL 2: DAFTAR PROPOSAL & PLOTTING UNTUK CARD SKEMA YANG DIKLIK -->
    <?php $activeFullName = $pkmFullNames[$selectedPkm] ?? ('Skema ' . $selectedPkm); ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
      <div class="px-5 py-4 bg-[#FAF8F5] border-b border-slate-200/80 flex flex-wrap items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-3">
          <a href="<?= base_url($panelPrefix . '/proposal?tab=tab1') ?>"
             class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-[#112250] hover:border-[#112250] transition whitespace-nowrap">
            &larr; Kembali ke Kartu Jenis PKM
          </a>
          <div>
            <h2 class="text-sm sm:text-base font-extrabold text-[#112250]">
              <?= esc($selectedPkm) ?> — <?= esc($activeFullName) ?>
            </h2>
            <p class="text-[11px] text-slate-500">Daftar seluruh proposal <?= esc($selectedPkm) ?> dari berbagai kelompok untuk plotting Dosen Peninjau</p>
          </div>
        </div>
        <span class="px-3 py-1 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-extrabold whitespace-nowrap">
          <?= count($tab1List) ?> Proposal
        </span>
      </div>

      <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
        <input type="text" id="searchTab1" placeholder="Cari kelompok, ketua, atau judul proposal..."
               class="w-full lg:w-80 px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold outline-none focus:bg-white focus:ring-2 focus:ring-[#112250]">

        <form id="bulkPlotForm" action="<?= base_url($panelPrefix . '/proposal/bulk-plotting') ?>" method="post" class="flex flex-wrap items-center gap-2">
          <?= csrf_field() ?>
          <input type="hidden" name="selectedPkm" value="<?= esc($selectedPkm) ?>">
          <select name="jenisTinjauan" required class="px-3 py-2 rounded-xl border border-slate-200 text-xs font-bold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
            <option value="Administrasi">Slot: Administrasi</option>
            <option value="Substansi">Slot: Substansi</option>
          </select>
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
        <div class="p-12 text-center space-y-3">
          <p class="text-sm font-extrabold text-[#112250]">Belum ada proposal pada kartu <?= esc($selectedPkm) ?>.</p>
          <p class="text-xs text-slate-500">Proposal mahasiswa yang memilih skema ini akan otomatis tampil di halaman ini.</p>
          <a href="<?= base_url($panelPrefix . '/proposal?tab=tab1') ?>"
             class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-[#112250] text-white text-xs font-bold hover:bg-[#3C507D]">
            &larr; Pilih Kartu Jenis PKM Lain
          </a>
        </div>
      <?php else: ?>
        <div class="divide-y divide-slate-100" id="tbodyTab1">
          <?php foreach ($tab1List as $row):
            $stBadge = match ($row['statusProposal']) {
              'Diunggah'        => 'bg-slate-100 text-slate-700 border-slate-200',
              'Sedang Ditinjau' => 'bg-amber-50 text-amber-800 border-amber-200',
              'Revisi'          => 'bg-orange-50 text-orange-700 border-orange-200',
              'Layak'           => 'bg-emerald-100 text-emerald-700 border-emerald-200',
              'Tidak Layak'     => 'bg-rose-100 text-rose-700 border-rose-200',
              default           => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            };
            $idPenAdm  = (int) ($row['idPeninjauAdm'] ?? 0);
            $idPenSub  = (int) ($row['idPeninjauSub'] ?? 0);
            $doneAdm   = ($row['statusPenugasanAdm'] ?? '') === 'Selesai';
            $doneSub   = ($row['statusPenugasanSub'] ?? '') === 'Selesai';
          ?>
            <div data-row class="p-5 hover:bg-slate-50/60 transition space-y-4">
              <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
                <div class="flex items-start gap-3">
                  <input type="checkbox" form="bulkPlotForm" name="proposal_ids[]" value="<?= (int) $row['idProposal'] ?>" class="chk-bulk mt-1 rounded border-slate-300">
                  <div>
                    <div class="flex flex-wrap items-center gap-2 mb-1">
                      <span class="px-2.5 py-0.5 rounded-full bg-[#112250] text-white text-[10px] font-extrabold"><?= esc($row['jenisPKM']) ?></span>
                      <span class="text-xs font-extrabold text-[#112250]"><?= esc($row['namaKelompok']) ?></span>
                      <span class="inline-flex items-center px-2.5 py-0.5 rounded-full border text-[10px] font-extrabold <?= $stBadge ?>"><?= esc($row['statusProposal']) ?></span>
                    </div>
                    <h3 class="text-sm font-extrabold text-[#112250] leading-snug"><?= esc($row['judulProposal']) ?></h3>
                    <p class="text-[11px] text-slate-500 mt-1">
                      Diunggah: <?= esc($row['tglUnggah']) ?> · Ketua: <strong class="text-slate-600"><?= esc($row['namaKetua'] ?? '-') ?></strong> · Pembimbing: <?= esc($row['namaPembimbing'] ?? '-') ?> · <span class="text-[#112250] font-semibold">Wajib 2 peninjau berbeda (Administrasi &amp; Substansi)</span>
                    </p>
                  </div>
                </div>
                <a href="<?= esc($row['tautanGoogleDocs']) ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-[11px] font-bold text-[#3C507D] hover:border-[#112250] hover:text-[#112250] transition whitespace-nowrap shrink-0">
                  <span>Buka Proposal Awal</span>
                  <span>&#8599;</span>
                </a>
              </div>

              <!-- 2 SLOT PLOTTING TERPISAH: ADMINISTRASI vs SUBSTANSI -->
              <div class="grid md:grid-cols-2 gap-3.5 pl-0 sm:pl-7">
                <!-- SLOT 1: PENINJAU ADMINISTRASI -->
                <div class="p-4 rounded-2xl border <?= $doneAdm ? 'bg-emerald-50/50 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/90' ?> space-y-2.5">
                  <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">Template Administrasi</span>
                    <span class="text-[10px] font-bold text-slate-400">
                      <?= $doneAdm ? 'Selesai Ditinjau ✓' : ($idPenAdm > 0 ? 'Belum Ditinjau' : 'Belum Di-plotting') ?>
                    </span>
                  </div>
                  <?php if ($doneAdm): ?>
                    <div class="p-2.5 rounded-xl bg-white border border-emerald-200 flex items-center justify-between gap-2">
                      <div>
                        <p class="text-xs font-extrabold text-[#112250]"><?= esc($row['namaPeninjauAdm']) ?></p>
                        <p class="text-[10px] text-emerald-700 font-semibold">NIP <?= esc($row['nipPeninjauAdm'] ?? '-') ?> · TTD Peninjau Tersimpan</p>
                      </div>
                      <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold">Selesai</span>
                    </div>
                  <?php else: ?>
                    <form action="<?= base_url($panelPrefix . '/proposal/plotting') ?>" method="post" class="flex items-center gap-2">
                      <?= csrf_field() ?>
                      <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                      <input type="hidden" name="jenisTinjauan" value="Administrasi">
                      <input type="hidden" name="selectedPkm" value="<?= esc($selectedPkm) ?>">
                      <select name="idPeninjau" required class="flex-1 min-w-0 px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
                        <option value="">-- Pilih Peninjau Administrasi --</option>
                        <?php foreach ($daftarPeninjau as $dp):
                          $isSameAsSub = ($idPenSub > 0 && $idPenSub === (int) $dp['idUser']);
                        ?>
                          <option value="<?= (int) $dp['idUser'] ?>"
                                  <?= ($idPenAdm === (int) $dp['idUser']) ? 'selected' : '' ?>
                                  <?= $isSameAsSub ? 'disabled' : '' ?>>
                            <?= esc($dp['namaLengkap']) ?><?= $isSameAsSub ? ' (Sudah jadi Peninjau Substansi)' : '' ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition whitespace-nowrap shrink-0">
                        <?= $idPenAdm > 0 ? 'Ubah' : 'Simpan' ?>
                      </button>
                    </form>
                  <?php endif; ?>
                </div>

                <!-- SLOT 2: PENINJAU SUBSTANSI -->
                <div class="p-4 rounded-2xl border <?= $doneSub ? 'bg-emerald-50/50 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/90' ?> space-y-2.5">
                  <div class="flex items-center justify-between gap-2">
                    <span class="px-2.5 py-0.5 rounded-full bg-indigo-100 text-indigo-800 text-[10px] font-extrabold">Template Substansi</span>
                    <span class="text-[10px] font-bold text-slate-400">
                      Skema <?= esc($row['jenisPKM']) ?> · <?= $doneSub ? 'Selesai Ditinjau ✓' : ($idPenSub > 0 ? 'Belum Ditinjau' : 'Belum Di-plotting') ?>
                    </span>
                  </div>
                  <?php if ($doneSub): ?>
                    <div class="p-2.5 rounded-xl bg-white border border-emerald-200 flex items-center justify-between gap-2">
                      <div>
                        <p class="text-xs font-extrabold text-[#112250]"><?= esc($row['namaPeninjauSub']) ?></p>
                        <p class="text-[10px] text-emerald-700 font-semibold">NIP <?= esc($row['nipPeninjauSub'] ?? '-') ?> · TTD Peninjau Tersimpan</p>
                      </div>
                      <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold">Selesai</span>
                    </div>
                  <?php else: ?>
                    <form action="<?= base_url($panelPrefix . '/proposal/plotting') ?>" method="post" class="flex items-center gap-2">
                      <?= csrf_field() ?>
                      <input type="hidden" name="idProposal" value="<?= (int) $row['idProposal'] ?>">
                      <input type="hidden" name="jenisTinjauan" value="Substansi">
                      <input type="hidden" name="selectedPkm" value="<?= esc($selectedPkm) ?>">
                      <select name="idPeninjau" required class="flex-1 min-w-0 px-3 py-2 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
                        <option value="">-- Pilih Peninjau Substansi --</option>
                        <?php foreach ($daftarPeninjau as $dp):
                          $isSameAsAdm = ($idPenAdm > 0 && $idPenAdm === (int) $dp['idUser']);
                        ?>
                          <option value="<?= (int) $dp['idUser'] ?>"
                                  <?= ($idPenSub === (int) $dp['idUser']) ? 'selected' : '' ?>
                                  <?= $isSameAsAdm ? 'disabled' : '' ?>>
                            <?= esc($dp['namaLengkap']) ?><?= $isSameAsAdm ? ' (Sudah jadi Peninjau Administrasi)' : '' ?>
                          </option>
                        <?php endforeach; ?>
                      </select>
                      <button type="submit" class="px-3.5 py-2 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition whitespace-nowrap shrink-0">
                        <?= $idPenSub > 0 ? 'Ubah' : 'Simpan' ?>
                      </button>
                    </form>
                  <?php endif; ?>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
        <div id="pagerTab1" class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3"></div>
      <?php endif; ?>
    </div>
  <?php endif; ?>

<?php else: ?>
<!-- TAB 2: REVISI FINAL & PENETAPAN KELAYAKAN (FILTER SKEMA + KARTU EKSEKUTIF, TANPA GRAFIK) -->
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="px-5 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
    <input type="text" id="searchTab2" placeholder="Cari kelompok, judul proposal, peninjau, atau status TTD..."
           class="w-full sm:w-96 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250] transition">
    <div class="flex flex-wrap items-center gap-2">
      <select onchange="window.location.href = this.value"
              class="px-3 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-bold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
        <option value="<?= base_url($panelPrefix . '/proposal?tab=tab2') ?>" <?= $selectedPkm === '' || $selectedPkm === 'ALL' ? 'selected' : '' ?>>
          Semua Skema PKM (<?= (int) $tab2Count ?>)
        </option>
        <?php foreach ($pkmList as $pkm): ?>
          <option value="<?= base_url($panelPrefix . '/proposal?tab=tab2&pkm=' . urlencode($pkm)) ?>" <?= $selectedPkm === $pkm ? 'selected' : '' ?>>
            <?= esc($pkm) ?> (<?= (int) ($countsTab2[$pkm] ?? 0) ?>)
          </option>
        <?php endforeach; ?>
      </select>
      <span class="text-xs font-bold text-slate-400 whitespace-nowrap">Total <?= count($tab2List) ?> Berkas</span>
    </div>
  </div>

  <?php if (empty($tab2List)): ?>
    <div class="p-10 text-center text-xs font-semibold text-slate-500">Belum ada berkas Revisi Final yang masuk dari mahasiswa.</div>
  <?php else: ?>
    <table class="w-full border-collapse">
      <tbody id="tbodyTab2" class="divide-y divide-slate-100">
        <?php foreach ($tab2List as $row):
          $hasTtdPemb = ! empty($row['ttdPembimbing']);
          $hasTtdAdm  = ! empty($row['ttdPeninjauAdm']);
          $hasTtdSub  = ! empty($row['ttdPeninjauSub']);
          $statusCls  = match ($row['statusProposal']) {
            'Layak'       => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'Tidak Layak' => 'bg-rose-100 text-rose-700 border-rose-200',
            default       => 'bg-indigo-50 text-indigo-700 border-indigo-200',
          };
        ?>
          <tr data-row>
            <td class="p-4 sm:p-5">
              <div class="rounded-2xl border border-slate-200/80 bg-[#FAF8F5]/60 hover:bg-white hover:border-[#112250]/25 hover:shadow-sm transition p-5 space-y-4">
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

                <div>
                  <h3 class="text-sm sm:text-base font-extrabold text-[#112250] leading-snug">
                    <?= esc($row['judulProposal']) ?>
                  </h3>
                </div>

                <div class="grid md:grid-cols-12 gap-4 items-stretch">
                  <div class="md:col-span-7 p-3.5 rounded-2xl bg-white border border-slate-200/80 space-y-2.5">
                    <div class="flex items-center justify-between gap-2">
                      <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Status TTD Peninjau &amp; Pembimbing</span>
                      <span class="text-[11px] font-extrabold text-[#112250]"><?= esc($row['statusPengajuanTtd'] ?? 'Belum Diajukan') ?></span>
                    </div>
                    <div class="grid sm:grid-cols-3 gap-2">
                      <div class="p-2.5 rounded-xl border <?= $hasTtdAdm ? 'bg-emerald-50/70 border-emerald-200' : 'bg-amber-50/70 border-amber-200' ?>">
                        <p class="text-[10px] font-extrabold <?= $hasTtdAdm ? 'text-emerald-700' : 'text-amber-700' ?>">
                          <?= $hasTtdAdm ? '✓ TTD Adm.' : '• Adm. Belum' ?>
                        </p>
                        <p class="text-[11px] text-slate-600 truncate mt-0.5"><?= esc($row['namaPeninjauAdm'] ?? '-') ?></p>
                      </div>
                      <div class="p-2.5 rounded-xl border <?= $hasTtdSub ? 'bg-emerald-50/70 border-emerald-200' : 'bg-amber-50/70 border-amber-200' ?>">
                        <p class="text-[10px] font-extrabold <?= $hasTtdSub ? 'text-emerald-700' : 'text-amber-700' ?>">
                          <?= $hasTtdSub ? '✓ TTD Substansi' : '• Subst. Belum' ?>
                        </p>
                        <p class="text-[11px] text-slate-600 truncate mt-0.5"><?= esc($row['namaPeninjauSub'] ?? '-') ?></p>
                      </div>
                      <div class="p-2.5 rounded-xl border <?= $hasTtdPemb ? 'bg-emerald-50/70 border-emerald-200' : 'bg-rose-50/70 border-rose-200' ?>">
                        <p class="text-[10px] font-extrabold <?= $hasTtdPemb ? 'text-emerald-700' : 'text-rose-700' ?>">
                          <?= $hasTtdPemb ? '✓ TTD Pembimbing' : '! Pemb. Belum' ?>
                        </p>
                        <p class="text-[11px] text-slate-600 truncate mt-0.5"><?= esc($row['namaPembimbing'] ?? '-') ?></p>
                      </div>
                    </div>
                  </div>

                  <div class="md:col-span-5 p-3.5 rounded-2xl bg-white border border-slate-200/80 flex flex-col justify-between space-y-2.5">
                    <span class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Dokumen Terverifikasi</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                      <?php if ($hasTtdAdm || $hasTtdSub): ?>
                        <a href="<?= base_url($panelPrefix . '/proposal/surat-revisi/' . (int) $row['idProposal']) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1 px-2.5 py-2.5 rounded-xl bg-[#112250] text-[#E0C58F] text-[11px] font-extrabold hover:bg-[#3C507D] transition whitespace-nowrap shadow-xs">
                          <span>Surat Peninjau</span>
                          <span>&#8599;</span>
                        </a>
                      <?php endif; ?>
                      <?php if (! empty($row['tautanDriveLampiran'])): ?>
                        <a href="<?= esc($row['tautanDriveLampiran']) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1 px-2.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-[#112250] text-[11px] font-bold hover:border-[#112250] transition whitespace-nowrap">
                          <span>Drive Pemb.</span>
                          <span>&#8599;</span>
                        </a>
                      <?php elseif (! empty($row['tautanGoogleDocs'])): ?>
                        <a href="<?= esc($row['tautanGoogleDocs']) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center gap-1 px-2.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-[#112250] text-[11px] font-bold hover:border-[#112250] transition whitespace-nowrap">
                          <span>Draft Awal</span>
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

<!-- POP-UP MODAL TAMBAH KARTU JENIS PKM BARU -->
<div id="modalTambahSkemaPkm" onclick="if(event.target === this) closeTambahSkemaModal()"
     class="hidden fixed inset-0 z-50 bg-[#112250]/60 backdrop-blur-xs flex items-center justify-center p-4">
  <div class="w-full max-w-md bg-white rounded-3xl shadow-2xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-[#112250] to-[#1E356E] text-white flex items-center justify-between gap-3">
      <div>
        <h3 class="text-sm sm:text-base font-extrabold">Tambah Kartu Jenis PKM Baru</h3>
        <p class="text-[11px] text-slate-200/90 mt-0.5">Otomatis aktif di Plotting, Template Substansi &amp; Mahasiswa</p>
      </div>
      <button type="button" onclick="closeTambahSkemaModal()"
              class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold flex items-center justify-center transition">&times;</button>
    </div>

    <form action="<?= base_url($panelPrefix . '/proposal/tambah-skema') ?>" method="post" class="p-6 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="activeTab" value="<?= esc($activeTab) ?>">

      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Kode / Nama Jenis PKM</label>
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
          Simpan &amp; Tambah Kartu
        </button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function filterPkmCardGrid() {
    const q = (document.getElementById('filterPkmCards')?.value || '').trim().toLowerCase();
    document.querySelectorAll('[data-pkm-card]').forEach((card) => {
      const hay = card.dataset.pkmCard || '';
      card.style.display = (!q || hay.includes(q)) ? '' : 'none';
    });
  }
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

  if (document.getElementById('tbodyTab1')) {
    initTablePagination({ tbodyId: 'tbodyTab1', pagerId: 'pagerTab1', searchId: 'searchTab1', perPage: 20 });
  }
  if (document.getElementById('tbodyTab2')) {
    initTablePagination({ tbodyId: 'tbodyTab2', pagerId: 'pagerTab2', searchId: 'searchTab2', perPage: 20 });
  }
</script>
<?= $this->endSection() ?>
