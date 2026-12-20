<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$kel        = $ctx['kelompok'] ?? [];
$bimbStats  = $ctx['bimbinganStats'] ?? ['total' => 0, 'Disetujui' => 0, 'Menunggu Review' => 0, 'Perlu Perbaikan' => 0];
$prop       = $ctx['proposal'] ?? null;
$penAdm     = $ctx['penAdm'] ?? null;
$penSub     = $ctx['penSub'] ?? null;
$statusProp = $prop['statusProposal'] ?? 'Belum Diajukan';
$statusSR   = $prop['statusPengajuanTtd'] ?? 'Belum Diajukan';

$step1Bimb  = ((int) ($bimbStats['total'] ?? 0)) > 0;
$step2TtdP  = ! empty($prop['ttdPembimbing']);
$step2Rej   = $statusSR === 'Ditolak Pembimbing';

$step3Prop  = ! empty($prop);
$step4TtdR  = ! empty($ctx['bothReviewDone']);
$step5Final = in_array($statusProp, ['Layak', 'Tidak Layak'], true);

$jalur1Done = ($step1Bimb ? 1 : 0) + ($step2TtdP ? 1 : 0);
$jalur2Done = ($step3Prop ? 1 : 0) + ($step4TtdR ? 1 : 0) + ($step5Final ? 1 : 0);
$totalDone  = $jalur1Done + $jalur2Done;
$pct        = (int) round(($totalDone / 5) * 100);

$propBadgeClass = match ($statusProp) {
    'Layak'                 => 'bg-emerald-500/20 text-emerald-200 border-emerald-400/40',
    'Tidak Layak'           => 'bg-rose-500/20 text-rose-200 border-rose-400/40',
    'Revisi Final Terkirim' => 'bg-indigo-500/20 text-indigo-200 border-indigo-400/40',
    'Revisi'                => 'bg-amber-500/20 text-amber-200 border-amber-400/40',
    'Sedang Ditinjau'       => 'bg-sky-500/20 text-sky-200 border-sky-400/40',
    'Diunggah'              => 'bg-white/15 text-white border-white/25',
    default                 => 'bg-[#E0C58F]/20 text-[#E0C58F] border-[#E0C58F]/40',
};
?>

<!-- BANNER RINGKASAN PROGRES KESELURUHAN -->
<div class="rounded-3xl bg-gradient-to-r from-[#112250] via-[#1B336B] to-[#112250] text-white p-6 shadow-xs border border-[#112250]/10">
  <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
    <div class="space-y-1.5 min-w-0">
      <div class="flex flex-wrap items-center gap-2">
        <span class="px-2.5 py-0.5 rounded-full bg-[#E0C58F]/20 border border-[#E0C58F]/40 text-[#E0C58F] text-[10px] font-extrabold uppercase tracking-wider whitespace-nowrap">
          <?= esc($kel['namaKelompok'] ?? 'Tim PKM') ?>
        </span>
        <span class="px-2.5 py-0.5 rounded-full bg-white/10 text-slate-200 text-[10px] font-bold whitespace-nowrap">
          Periode <?= esc($kel['tahunPeriode'] ?? date('Y')) ?>
        </span>
        <?php if (! empty($prop['jenisPKM'])): ?>
          <span class="px-2.5 py-0.5 rounded-full bg-white/15 text-white text-[10px] font-extrabold whitespace-nowrap">
            <?= esc($prop['jenisPKM']) ?>
          </span>
        <?php endif; ?>
      </div>
      <h2 class="text-lg font-extrabold tracking-tight">Progres Keseluruhan Tim PKM</h2>
      <p class="text-xs text-slate-200/85">
        <?= $totalDone ?> dari 5 tahapan utama selesai · Pembimbing: <strong class="text-white"><?= esc($kel['namaPembimbing'] ?? '-') ?></strong>
      </p>
    </div>

    <div class="flex flex-col sm:items-end gap-2 shrink-0 min-w-[220px]">
      <div class="flex items-center justify-between sm:justify-end gap-3 w-full">
        <span class="px-3 py-1 rounded-full border text-[11px] font-extrabold whitespace-nowrap <?= $propBadgeClass ?>">
          <?= esc($statusProp) ?>
        </span>
        <span class="text-2xl font-extrabold text-[#E0C58F] tabular-nums"><?= $pct ?>%</span>
      </div>
      <div class="w-full h-2.5 rounded-full bg-white/15 overflow-hidden">
        <div class="h-full rounded-full bg-gradient-to-r from-[#E0C58F] to-amber-300 transition-all duration-500" style="width: <?= $pct ?>%"></div>
      </div>
    </div>
  </div>
</div>

<!-- 2 JALUR TIMELINE -->
<div class="grid lg:grid-cols-2 gap-6 items-stretch">
  <!-- JALUR 1: PEMBIMBINGAN & PENGESAHAN TTD PEMBIMBING -->
  <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs flex flex-col overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 bg-[#FAF8F5]/70 flex items-start justify-between gap-3">
      <div class="flex items-start gap-3 min-w-0">
        <div class="w-10 h-10 rounded-2xl bg-[#112250] text-[#E0C58F] flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
          </svg>
        </div>
        <div class="min-w-0">
          <div class="flex items-center gap-2">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#3C507D]">Jalur 1</span>
            <span class="px-2 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] text-[10px] font-extrabold whitespace-nowrap"><?= $jalur1Done ?>/2 Tahap</span>
          </div>
          <h3 class="text-sm sm:text-base font-extrabold text-[#112250] mt-0.5 leading-snug">Bimbingan &amp; TTD Dosen Pembimbing</h3>
        </div>
      </div>
    </div>

    <div class="p-6 flex-1 flex flex-col justify-between space-y-5">
      <div class="relative pl-8 space-y-5 before:content-[''] before:absolute before:left-[13px] before:top-3 before:bottom-3 before:w-0.5 before:bg-slate-200">
        <!-- TAHAP 1.1 -->
        <div class="relative">
          <span class="absolute -left-8 top-3 w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold ring-4 ring-white <?= $step1Bimb ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' ?>">
            <?= $step1Bimb ? '✓' : '1' ?>
          </span>
          <div class="p-4 rounded-2xl border <?= $step1Bimb ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/90' ?>">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <p class="text-xs font-extrabold text-[#112250]">Logbook Bimbingan Rutin</p>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap <?= $step1Bimb ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200/80 text-slate-600' ?>">
                <?= $step1Bimb ? 'Berjalan' : 'Belum Ada Sesi' ?>
              </span>
            </div>
            <div class="grid grid-cols-3 gap-2 mt-3 text-center">
              <div class="p-2 rounded-xl bg-white border border-slate-200/70">
                <p class="text-sm font-extrabold text-emerald-600 tabular-nums"><?= (int) $bimbStats['Disetujui'] ?></p>
                <p class="text-[10px] font-semibold text-slate-500">Disetujui</p>
              </div>
              <div class="p-2 rounded-xl bg-white border border-slate-200/70">
                <p class="text-sm font-extrabold text-amber-600 tabular-nums"><?= (int) $bimbStats['Menunggu Review'] ?></p>
                <p class="text-[10px] font-semibold text-slate-500">Menunggu</p>
              </div>
              <div class="p-2 rounded-xl bg-white border border-slate-200/70">
                <p class="text-sm font-extrabold text-rose-600 tabular-nums"><?= (int) $bimbStats['Perlu Perbaikan'] ?></p>
                <p class="text-[10px] font-semibold text-slate-500">Perbaikan</p>
              </div>
            </div>
            <div class="mt-3 pt-2.5 border-t border-slate-200/60 flex justify-end">
              <a href="<?= base_url('mahasiswa/bimbingan') ?>" class="text-[11px] font-extrabold text-[#3C507D] hover:text-[#112250] hover:underline whitespace-nowrap">
                Buka Logbook Bimbingan &rarr;
              </a>
            </div>
          </div>
        </div>

        <!-- TAHAP 1.2 -->
        <div class="relative">
          <span class="absolute -left-8 top-3 w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold ring-4 ring-white <?= $step2TtdP ? 'bg-emerald-600 text-white' : ($step2Rej ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-600') ?>">
            <?= $step2TtdP ? '✓' : ($step2Rej ? '!' : '2') ?>
          </span>
          <div class="p-4 rounded-2xl border <?= $step2TtdP ? 'bg-emerald-50/70 border-emerald-200' : ($step2Rej ? 'bg-rose-50/70 border-rose-200' : 'bg-[#FAF8F5] border-slate-200/90') ?>">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <p class="text-xs font-extrabold text-[#112250]">Pengesahan Pra-Final &amp; TTD Pembimbing</p>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap <?= $step2TtdP ? 'bg-emerald-100 text-emerald-700' : ($step2Rej ? 'bg-rose-100 text-rose-700' : 'bg-slate-200/80 text-slate-600') ?>">
                <?= esc($statusSR) ?>
              </span>
            </div>
            <p class="text-[11px] text-slate-600 mt-1.5">
              Pembimbing: <strong class="text-[#112250]"><?= esc($kel['namaPembimbing'] ?? '-') ?></strong>
            </p>
            <?php if (! empty($prop['tglTtdPembimbing'])): ?>
              <p class="text-[11px] text-emerald-700 font-bold mt-1">✓ Disahkan pada <?= esc($prop['tglTtdPembimbing']) ?></p>
            <?php elseif (! empty($prop['catatanPenolakanPembimbing'])): ?>
              <p class="text-[11px] text-rose-700 font-semibold mt-1.5 p-2 rounded-lg bg-white border border-rose-200">
                Catatan penolakan: <?= esc($prop['catatanPenolakanPembimbing']) ?>
              </p>
            <?php else: ?>
              <p class="text-[11px] text-slate-500 mt-1">Ajukan Surat Pengajuan TTD Pembimbing &amp; lampiran Drive di menu Catatan Bimbingan Tab 2.</p>
            <?php endif; ?>
            <div class="mt-3 pt-2.5 border-t border-slate-200/60 flex justify-end">
              <a href="<?= base_url('mahasiswa/bimbingan?tab=pra_final') ?>" class="text-[11px] font-extrabold text-[#3C507D] hover:text-[#112250] hover:underline whitespace-nowrap">
                Kelola Pengajuan TTD &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JALUR 2: PLOTTING, PENINJAUAN & KELAYAKAN DKKA -->
  <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs flex flex-col overflow-hidden">
    <div class="px-6 py-5 border-b border-slate-100 bg-[#FAF8F5]/70 flex items-start justify-between gap-3">
      <div class="flex items-start gap-3 min-w-0">
        <div class="w-10 h-10 rounded-2xl bg-[#112250] text-[#E0C58F] flex items-center justify-center shrink-0">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
          </svg>
        </div>
        <div class="min-w-0">
          <div class="flex items-center gap-2">
            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#3C507D]">Jalur 2</span>
            <span class="px-2 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] text-[10px] font-extrabold whitespace-nowrap"><?= $jalur2Done ?>/3 Tahap</span>
          </div>
          <h3 class="text-sm sm:text-base font-extrabold text-[#112250] mt-0.5 leading-snug">Peninjauan Penilai &amp; Kelayakan DKKA</h3>
        </div>
      </div>
    </div>

    <div class="p-6 flex-1">
      <div class="relative pl-8 space-y-4 before:content-[''] before:absolute before:left-[13px] before:top-3 before:bottom-3 before:w-0.5 before:bg-slate-200">
        <!-- TAHAP 2.1 -->
        <div class="relative">
          <span class="absolute -left-8 top-3 w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold ring-4 ring-white <?= $step3Prop ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' ?>">
            <?= $step3Prop ? '✓' : '1' ?>
          </span>
          <div class="p-4 rounded-2xl border <?= $step3Prop ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/90' ?>">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <p class="text-xs font-extrabold text-[#112250]">Proposal Awal &amp; Plotting Peninjau</p>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap <?= $step3Prop ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200/80 text-slate-600' ?>">
                <?= $step3Prop ? 'Terunggah' : 'Belum Diunggah' ?>
              </span>
            </div>
            <p class="text-[11px] text-slate-600 mt-1.5">
              <?= $prop ? esc($prop['jenisPKM']) . ' · Diunggah ' . esc($prop['tglUnggah']) : 'Belum mengunggah Proposal Awal PKM.' ?>
            </p>
            <p class="text-[11px] text-slate-600 mt-0.5">
              Peninjau Adm: <strong class="text-[#112250]"><?= esc($penAdm['namaPeninjau'] ?? 'Menunggu plotting') ?></strong> · Subst: <strong class="text-[#112250]"><?= esc($penSub['namaPeninjau'] ?? 'Menunggu plotting') ?></strong>
            </p>
            <div class="mt-2.5 pt-2 border-t border-slate-200/60 flex justify-end">
              <a href="<?= base_url('mahasiswa/proposal') ?>" class="text-[11px] font-extrabold text-[#3C507D] hover:text-[#112250] hover:underline whitespace-nowrap">
                <?= $prop ? 'Lihat Proposal Awal →' : 'Unggah Proposal Awal →' ?>
              </a>
            </div>
          </div>
        </div>

        <!-- TAHAP 2.2 -->
        <div class="relative">
          <span class="absolute -left-8 top-3 w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold ring-4 ring-white <?= $step4TtdR ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' ?>">
            <?= $step4TtdR ? '✓' : '2' ?>
          </span>
          <div class="p-4 rounded-2xl border <?= $step4TtdR ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/90' ?>">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <p class="text-xs font-extrabold text-[#112250]">Penilaian Administrasi, Substansi &amp; 2 TTD Peninjau</p>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap <?= $step4TtdR ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200/80 text-slate-600' ?>">
                <?= $step4TtdR ? 'Keduanya Selesai ✓' : 'Menunggu' ?>
              </span>
            </div>
            <p class="text-[11px] text-slate-600 mt-1.5">
              <?= $step4TtdR ? 'Kedua Dosen Peninjau (Administrasi & Substansi) telah selesai menilai & membubuhkan TTD.' : 'Menunggu peninjauan & TTD dari Dosen Peninjau Administrasi dan Substansi.' ?>
            </p>
          </div>
        </div>

        <!-- TAHAP 2.3 -->
        <div class="relative">
          <span class="absolute -left-8 top-3 w-7 h-7 rounded-full flex items-center justify-center text-xs font-extrabold ring-4 ring-white <?= $statusProp === 'Layak' ? 'bg-emerald-600 text-white' : ($statusProp === 'Tidak Layak' ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-600') ?>">
            <?= $statusProp === 'Layak' ? '✓' : ($statusProp === 'Tidak Layak' ? '!' : '3') ?>
          </span>
          <div class="p-4 rounded-2xl border <?= $statusProp === 'Layak' ? 'bg-emerald-50/80 border-emerald-300' : ($statusProp === 'Tidak Layak' ? 'bg-rose-50/80 border-rose-300' : 'bg-[#FAF8F5] border-slate-200/90') ?>">
            <div class="flex flex-wrap items-center justify-between gap-2">
              <p class="text-xs font-extrabold text-[#112250]">Pengumpulan Final &amp; Penetapan Kelayakan</p>
              <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap <?= $statusProp === 'Layak' ? 'bg-emerald-600 text-white' : ($statusProp === 'Tidak Layak' ? 'bg-rose-600 text-white' : 'bg-[#112250]/10 text-[#112250]') ?>">
                <?= esc($statusProp) ?>
              </span>
            </div>
            <p class="text-[11px] text-slate-600 mt-1.5">
              <?= $statusProp === 'Layak'
                ? 'Selamat! Proposal Anda ditetapkan Layak oleh DKKA.'
                : ($statusProp === 'Tidak Layak'
                  ? 'Proposal ditetapkan Tidak Layak pada periode ini.'
                  : 'Unggah tautan Google Drive Revisi Final setelah surat revisi terbit.') ?>
            </p>
            <div class="mt-2.5 pt-2 border-t border-slate-200/60 flex justify-end">
              <a href="<?= base_url('mahasiswa/revisi') ?>" class="text-[11px] font-extrabold text-[#3C507D] hover:text-[#112250] hover:underline whitespace-nowrap">
                Buka Surat &amp; Revisi Final &rarr;
              </a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
