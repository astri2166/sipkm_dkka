<?php

use App\Libraries\SipkmHelper;

$lang      = SipkmHelper::getLang();
$resetInfo = session()->getFlashdata('reset_info');
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc(SipkmHelper::t('fp_page_title', $lang)) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="min-h-screen bg-[#FAF8F5] flex items-center justify-center p-4">
  <div class="max-w-lg w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-8 space-y-6">
    <div class="flex items-start justify-between gap-3">
      <div>
        <span class="px-3 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-[11px] font-extrabold"><?= esc(SipkmHelper::t('fp_badge', $lang)) ?></span>
        <h1 class="text-xl font-extrabold text-[#112250] mt-2"><?= esc(SipkmHelper::t('fp_heading', $lang)) ?></h1>
      </div>
      <div class="flex items-center gap-2">
        <div class="inline-flex items-center bg-[#F3EFEA] p-0.5 rounded-full border border-slate-200 text-[11px] font-bold">
          <a href="<?= base_url('lang/id') ?>" class="px-2 py-0.5 rounded-full <?= $lang === 'id' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">ID</a>
          <a href="<?= base_url('lang/en') ?>" class="px-2 py-0.5 rounded-full <?= $lang === 'en' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">EN</a>
        </div>
        <a href="<?= base_url('login') ?>" class="text-xs font-bold text-[#3C507D] hover:underline">&larr; <?= esc(SipkmHelper::t('login', $lang)) ?></a>
      </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <?php if (is_array($resetInfo)): ?>
      <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-3 text-xs text-emerald-900">
        <p class="font-extrabold text-sm text-emerald-800"><?= esc(SipkmHelper::t('fp_sent_title', $lang)) ?></p>
        <p><?= str_replace(['{name}', '{email}'], [esc($resetInfo['reset_nama']), esc($resetInfo['reset_sent_email'])], SipkmHelper::t('fp_sent_desc', $lang)) ?></p>
        <?php if (! empty($resetInfo['dev_verify_url'])): ?>
          <div class="mt-3 p-4 rounded-xl bg-white border border-emerald-300 space-y-2.5">
            <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#112250]"><?= esc(SipkmHelper::t('fp_dev_preview', $lang)) ?></p>
            <p class="text-slate-600"><?= esc(SipkmHelper::t('fp_dev_question', $lang)) ?></p>
            <div class="flex flex-wrap gap-2 pt-1">
              <a href="<?= esc($resetInfo['dev_verify_url']) ?>" class="px-4 py-2 rounded-xl bg-[#112250] text-white font-bold hover:bg-[#3C507D]">
                <?= esc(SipkmHelper::t('fp_yes_btn', $lang)) ?>
              </a>
              <a href="<?= esc($resetInfo['dev_reject_url']) ?>" class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 font-bold hover:bg-slate-200">
                <?= esc(SipkmHelper::t('fp_no_btn', $lang)) ?>
              </a>
            </div>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('forgot-password/kirim') ?>" method="post" class="space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= esc(SipkmHelper::t('fp_id_label', $lang)) ?></label>
        <input type="text" name="identity" value="<?= esc(old('identity')) ?>" required
               placeholder="<?= esc(SipkmHelper::t('fp_id_placeholder', $lang)) ?>"
               class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
      </div>
      <button type="submit" class="w-full py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition">
        <?= esc(SipkmHelper::t('fp_submit', $lang)) ?>
      </button>
    </form>

    <div class="pt-4 border-t border-slate-100">
      <a href="<?= base_url('login') ?>"
         class="w-full inline-flex items-center justify-center gap-2 py-2.5 px-4 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-extrabold text-[#112250] hover:border-[#112250] hover:bg-slate-50 transition">
        <span>&larr;</span>
        <span><?= $lang === 'en' ? 'Back to Sign In' : 'Kembali ke Halaman Masuk' ?></span>
      </a>
    </div>
  </div>
</body>
</html>
