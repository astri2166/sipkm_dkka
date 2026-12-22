<?php
$isEn        = \App\Libraries\SipkmHelper::getLang() === 'en';
$trCtx       = $ctx ?? null;
$trKel       = is_array($trCtx) ? ($trCtx['kelompok'] ?? null) : null;
$trBimbStats = is_array($trCtx) ? ($trCtx['bimbinganStats'] ?? null) : null;
$trProp      = is_array($trCtx) ? ($trCtx['proposal'] ?? null) : null;
$trPenAdm    = is_array($trCtx) ? ($trCtx['penAdm'] ?? null) : null;
$trPenSub    = is_array($trCtx) ? ($trCtx['penSub'] ?? null) : null;
$trBothDone  = is_array($trCtx) ? ! empty($trCtx['bothReviewDone']) : false;

// Fallback ringan bila halaman mahasiswa tidak mengirim $ctx
if (! is_array($trCtx)) {
    $sessKelId = (int) (session()->get('idKelompok') ?? 0);
    if ($sessKelId > 0) {
        $trKel       = (new \App\Models\KelompokPkmModel())->findDetailById($sessKelId);
        $trBimbStats = (new \App\Models\BimbinganModel())->getStatistikKelompok($sessKelId);
        $trProp      = (new \App\Models\ProposalPkmModel())->findByKelompokId($sessKelId);
        if ($trProp) {
            $penModel   = new \App\Models\PeninjauanProposalModel();
            $pair       = $penModel->getPairByProposalId((int) $trProp['idProposal']);
            $trPenAdm   = $pair['Administrasi'];
            $trPenSub   = $pair['Substansi'];
            $trBothDone = $penModel->isBothCompleted((int) $trProp['idProposal']);
        }
    }
}

$trBimbStats = $trBimbStats ?? ['total' => 0, 'Disetujui' => 0, 'Menunggu Review' => 0, 'Perlu Perbaikan' => 0];
$statusProp  = (string) ($trProp['statusProposal'] ?? 'Belum Diajukan');
$statusTtd   = (string) ($trProp['statusPengajuanTtd'] ?? 'Belum Diajukan');

$statusPropLabel = $isEn ? match ($statusProp) {
    'Belum Diajukan'        => 'Not Submitted',
    'Diunggah'              => 'Uploaded',
    'Sedang Ditinjau'       => 'Under Review',
    'Revisi'                => 'Needs Revision',
    'Revisi Final Terkirim' => 'Final Revision Sent',
    'Layak'                 => 'Eligible',
    'Tidak Layak'           => 'Not Eligible',
    default                 => $statusProp,
} : $statusProp;

$statusTtdLabel = $isEn ? match ($statusTtd) {
    'Belum Diajukan'         => 'Not Submitted',
    'Diajukan ke Pembimbing' => 'Submitted to Advisor',
    'Ditolak Pembimbing'     => 'Rejected by Advisor',
    'Disetujui & Ber-TTD'    => 'Approved & Signed',
    default                  => $statusTtd,
} : $statusTtd;

$step1Bimb  = ((int) ($trBimbStats['total'] ?? 0)) > 0;
$step2TtdP  = ! empty($trProp['ttdPembimbing']) && $statusTtd === 'Disetujui & Ber-TTD';
$step2Rej   = $statusTtd === 'Ditolak Pembimbing';

$step3Prop  = ! empty($trProp);
$step4TtdR  = $trBothDone;
$step5Final = in_array($statusProp, ['Layak', 'Tidak Layak'], true);

$jalur1Done = ($step1Bimb ? 1 : 0) + ($step2TtdP ? 1 : 0);
$jalur2Done = ($step3Prop ? 1 : 0) + ($step4TtdR ? 1 : 0) + ($step5Final ? 1 : 0);
?>

<div class="space-y-3.5 xl:sticky xl:top-20">
  <!-- CARD 1: JALUR 1 — BIMBINGAN & TTD PEMBIMBING -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-3.5 py-3 bg-[#FAF8F5] border-b border-slate-100 flex items-center justify-between gap-2">
      <div class="min-w-0">
        <p class="text-[9px] font-extrabold uppercase tracking-wider text-[#3C507D]"><?= $isEn ? 'Track 1 · Tracking' : 'Jalur 1 · Tracking' ?></p>
        <h3 class="text-xs font-extrabold text-[#112250] truncate"><?= $isEn ? 'Mentoring & Advisor Sign' : 'Bimbingan & TTD Pembimbing' ?></h3>
      </div>
      <span class="px-2 py-0.5 rounded-full bg-[#112250] text-[#E0C58F] text-[10px] font-extrabold shrink-0"><?= $jalur1Done ?>/2</span>
    </div>

    <div class="p-3 max-h-56 overflow-y-auto space-y-2.5 text-[11px]">
      <!-- Step 1.1: Logbook -->
      <div class="p-2.5 rounded-xl border <?= $step1Bimb ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/80' ?> space-y-1.5">
        <div class="flex items-center justify-between gap-1.5">
          <span class="font-extrabold text-[#112250] flex items-center gap-1.5 min-w-0 truncate">
            <span class="w-4 h-4 rounded-full text-[9px] font-extrabold flex items-center justify-center shrink-0 <?= $step1Bimb ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' ?>"><?= $step1Bimb ? '✓' : '1' ?></span>
            <span class="truncate"><?= $isEn ? 'Routine Logbook' : 'Logbook Rutin' ?></span>
          </span>
          <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full whitespace-nowrap shrink-0 <?= $step1Bimb ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-200 text-slate-600' ?>">
            <?= $step1Bimb ? ($isEn ? 'Active' : 'Berjalan') : ($isEn ? 'None' : 'Belum') ?>
          </span>
        </div>
        <div class="grid grid-cols-3 gap-1 text-center pt-0.5">
          <div class="py-1 rounded-lg bg-white border border-slate-200/70">
            <p class="text-xs font-extrabold text-emerald-600 leading-none"><?= (int) $trBimbStats['Disetujui'] ?></p>
            <p class="text-[9px] text-slate-500 mt-0.5"><?= $isEn ? 'Done' : 'ACC' ?></p>
          </div>
          <div class="py-1 rounded-lg bg-white border border-slate-200/70">
            <p class="text-xs font-extrabold text-amber-600 leading-none"><?= (int) $trBimbStats['Menunggu Review'] ?></p>
            <p class="text-[9px] text-slate-500 mt-0.5"><?= $isEn ? 'Pending' : 'Tunggu' ?></p>
          </div>
          <div class="py-1 rounded-lg bg-white border border-slate-200/70">
            <p class="text-xs font-extrabold text-rose-600 leading-none"><?= (int) $trBimbStats['Perlu Perbaikan'] ?></p>
            <p class="text-[9px] text-slate-500 mt-0.5"><?= $isEn ? 'Revise' : 'Revisi' ?></p>
          </div>
        </div>
        <a href="<?= base_url('mahasiswa/bimbingan?tab=logbook') ?>" class="block text-right text-[10px] font-bold text-[#3C507D] hover:underline"><?= $isEn ? 'Open Logbook' : 'Buka Logbook' ?> &rarr;</a>
      </div>

      <!-- Step 1.2: Pengesahan TTD Pembimbing -->
      <div class="p-2.5 rounded-xl border <?= $step2TtdP ? 'bg-emerald-50/70 border-emerald-200' : ($step2Rej ? 'bg-rose-50/70 border-rose-200' : 'bg-[#FAF8F5] border-slate-200/80') ?> space-y-1">
        <div class="flex items-center justify-between gap-1.5">
          <span class="font-extrabold text-[#112250] flex items-center gap-1.5 min-w-0 truncate">
            <span class="w-4 h-4 rounded-full text-[9px] font-extrabold flex items-center justify-center shrink-0 <?= $step2TtdP ? 'bg-emerald-600 text-white' : ($step2Rej ? 'bg-rose-600 text-white' : 'bg-slate-200 text-slate-600') ?>"><?= $step2TtdP ? '✓' : ($step2Rej ? '!' : '2') ?></span>
            <span class="truncate"><?= $isEn ? 'Advisor Signature' : 'TTD Pembimbing' ?></span>
          </span>
        </div>
        <p class="text-[10px] font-bold <?= $step2TtdP ? 'text-emerald-700' : ($step2Rej ? 'text-rose-700' : 'text-slate-600') ?>">
          <?= esc($statusTtdLabel) ?>
        </p>
        <p class="text-[10px] text-slate-500 truncate"><?= esc($trKel['namaPembimbing'] ?? '-') ?></p>
        <a href="<?= base_url('mahasiswa/bimbingan?tab=pra_final') ?>" class="block text-right text-[10px] font-bold text-[#3C507D] hover:underline"><?= $isEn ? 'Request Signature' : 'Pengajuan TTD' ?> &rarr;</a>
      </div>
    </div>
  </div>

  <!-- CARD 2: JALUR 2 — PENINJAUAN & KELAYAKAN DKKA -->
  <div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
    <div class="px-3.5 py-3 bg-[#FAF8F5] border-b border-slate-100 flex items-center justify-between gap-2">
      <div class="min-w-0">
        <p class="text-[9px] font-extrabold uppercase tracking-wider text-[#3C507D]"><?= $isEn ? 'Track 2 · Tracking' : 'Jalur 2 · Tracking' ?></p>
        <h3 class="text-xs font-extrabold text-[#112250] truncate"><?= $isEn ? 'Review & DKKA Eligibility' : 'Peninjauan & Kelayakan DKKA' ?></h3>
      </div>
      <span class="px-2 py-0.5 rounded-full bg-[#112250] text-[#E0C58F] text-[10px] font-extrabold shrink-0"><?= $jalur2Done ?>/3</span>
    </div>

    <div class="p-3 max-h-60 overflow-y-auto space-y-2.5 text-[11px]">
      <!-- Step 2.1: Proposal Awal & Plotting -->
      <div class="p-2.5 rounded-xl border <?= $step3Prop ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/80' ?> space-y-1">
        <div class="flex items-center justify-between gap-1.5">
          <span class="font-extrabold text-[#112250] flex items-center gap-1.5 min-w-0 truncate">
            <span class="w-4 h-4 rounded-full text-[9px] font-extrabold flex items-center justify-center shrink-0 <?= $step3Prop ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' ?>"><?= $step3Prop ? '✓' : '1' ?></span>
            <span class="truncate"><?= $isEn ? 'Proposal & Plotting' : 'Proposal & Plotting' ?></span>
          </span>
          <?php if (! empty($trProp['jenisPKM'])): ?>
            <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] whitespace-nowrap shrink-0"><?= esc($trProp['jenisPKM']) ?></span>
          <?php endif; ?>
        </div>
        <p class="text-[10px] text-slate-600 truncate">Adm: <strong><?= esc($trPenAdm['namaPeninjau'] ?? ($isEn ? 'Pending' : 'Menunggu')) ?></strong></p>
        <p class="text-[10px] text-slate-600 truncate">Subst: <strong><?= esc($trPenSub['namaPeninjau'] ?? ($isEn ? 'Pending' : 'Menunggu')) ?></strong></p>
        <a href="<?= base_url('mahasiswa/proposal') ?>" class="block text-right text-[10px] font-bold text-[#3C507D] hover:underline"><?= $isEn ? 'Initial Proposal' : 'Proposal Awal' ?> &rarr;</a>
      </div>

      <!-- Step 2.2: Penilaian & 2 TTD Peninjau -->
      <div class="p-2.5 rounded-xl border <?= $step4TtdR ? 'bg-emerald-50/70 border-emerald-200' : 'bg-[#FAF8F5] border-slate-200/80' ?> space-y-1">
        <div class="flex items-center justify-between gap-1.5">
          <span class="font-extrabold text-[#112250] flex items-center gap-1.5 min-w-0 truncate">
            <span class="w-4 h-4 rounded-full text-[9px] font-extrabold flex items-center justify-center shrink-0 <?= $step4TtdR ? 'bg-emerald-600 text-white' : 'bg-slate-200 text-slate-600' ?>"><?= $step4TtdR ? '✓' : '2' ?></span>
            <span class="truncate"><?= $isEn ? '2 Reviewer Signs' : '2 TTD Peninjau' ?></span>
          </span>
          <span class="text-[9px] font-extrabold px-2 py-0.5 rounded-full whitespace-nowrap shrink-0 <?= $step4TtdR ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-800' ?>">
            <?= $step4TtdR ? ($isEn ? 'Complete' : 'Lengkap') : ($isEn ? 'In Progress' : 'Proses') ?>
          </span>
        </div>
        <p class="text-[10px] text-slate-500">
          Adm: <?= ! empty($trPenAdm['ttdPeninjau']) ? ($isEn ? '✓ Signed' : '✓ TTD') : ($isEn ? 'Pending' : 'Belum') ?> · Subst: <?= ! empty($trPenSub['ttdPeninjau']) ? ($isEn ? '✓ Signed' : '✓ TTD') : ($isEn ? 'Pending' : 'Belum') ?>
        </p>
        <a href="<?= base_url('mahasiswa/revisi') ?>" class="block text-right text-[10px] font-bold text-[#3C507D] hover:underline"><?= $isEn ? 'Review Letter' : 'Surat Peninjauan' ?> &rarr;</a>
      </div>

      <!-- Step 2.3: Revisi Final & Kelayakan -->
      <div class="p-2.5 rounded-xl border <?= $step5Final ? ($statusProp === 'Layak' ? 'bg-emerald-50/70 border-emerald-200' : 'bg-rose-50/70 border-rose-200') : 'bg-[#FAF8F5] border-slate-200/80' ?> space-y-1">
        <div class="flex items-center justify-between gap-1.5">
          <span class="font-extrabold text-[#112250] flex items-center gap-1.5 min-w-0 truncate">
            <span class="w-4 h-4 rounded-full text-[9px] font-extrabold flex items-center justify-center shrink-0 <?= $step5Final ? ($statusProp === 'Layak' ? 'bg-emerald-600 text-white' : 'bg-rose-600 text-white') : 'bg-slate-200 text-slate-600' ?>"><?= $step5Final ? '✓' : '3' ?></span>
            <span class="truncate"><?= $isEn ? 'DKKA Eligibility' : 'Kelayakan DKKA' ?></span>
          </span>
        </div>
        <p class="text-[10px] font-bold <?= $statusProp === 'Layak' ? 'text-emerald-700' : ($statusProp === 'Tidak Layak' ? 'text-rose-700' : 'text-slate-600') ?>">
          Status: <?= esc($statusPropLabel) ?>
        </p>
      </div>
    </div>
  </div>
</div>
