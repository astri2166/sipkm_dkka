<?php

use App\Libraries\SipkmHelper;
use App\Models\InformasiLombaModel;

$lang   = SipkmHelper::getLang();
$parsed = InformasiLombaModel::parseDeskripsiDanSyarat((string) $lomba['deskripsiLomba']);
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title) ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="bg-[#FAF8F5] text-slate-800 p-6">
  <div class="max-w-3xl mx-auto bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
    <?php if (! empty($lomba['posterBanner'])): ?>
      <img src="<?= base_url($lomba['posterBanner']) ?>" alt="Poster" class="w-full max-h-72 object-cover">
    <?php endif; ?>
    <div class="p-8 space-y-5">
      <div class="flex items-center justify-between gap-4">
        <span class="px-3 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-xs font-bold"><?= esc($lomba['kategoriLomba']) ?></span>
        <a href="<?= base_url('/') ?>" class="text-xs font-bold text-[#3C507D] hover:underline">&larr; <?= esc(SipkmHelper::t('back_to_board', $lang)) ?></a>
      </div>
      <h1 class="text-2xl font-extrabold text-[#112250]"><?= esc($lomba['judulLomba']) ?></h1>
      <p class="text-xs font-semibold text-slate-500"><?= esc(SipkmHelper::t('active_period', $lang)) ?>: <?= esc($lomba['timelineMulai']) ?> <?= esc(SipkmHelper::t('until_short', $lang)) ?> <?= esc($lomba['timelineSelesai']) ?></p>
      <div class="p-4 rounded-2xl bg-[#FAF8F5] text-sm text-slate-700 leading-relaxed"><?= esc($parsed['ringkasan']) ?></div>
      <?php if (! empty($parsed['syarat'])): ?>
        <div>
          <h2 class="text-sm font-bold text-[#112250] mb-2"><?= esc(SipkmHelper::t('requirements', $lang)) ?></h2>
          <ul class="list-disc pl-5 text-sm text-slate-600 space-y-1">
            <?php foreach ($parsed['syarat'] as $s): ?>
              <li><?= esc($s) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>
      <?php if (! empty($lomba['tautanPendaftaran'])): ?>
        <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center gap-4">
          <a href="<?= esc($lomba['tautanPendaftaran']) ?>" target="_blank" rel="noopener noreferrer" class="px-5 py-3 rounded-xl bg-[#112250] text-white text-sm font-bold hover:bg-[#3C507D]"><?= esc(SipkmHelper::t('register_link', $lang)) ?> &#8599;</a>
        </div>
      <?php endif; ?>
    </div>
  </div>
</body>
</html>
