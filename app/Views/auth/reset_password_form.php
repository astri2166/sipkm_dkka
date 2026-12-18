<?php

use App\Libraries\SipkmHelper;

$lang = SipkmHelper::getLang();
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc(SipkmHelper::t('rp_page_title', $lang)) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="min-h-screen bg-[#FAF8F5] flex items-center justify-center p-4">
  <div class="max-w-lg w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-8 space-y-6">
    <div class="flex items-start justify-between gap-3">
      <div>
        <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-extrabold"><?= esc(SipkmHelper::t('rp_badge', $lang)) ?></span>
        <h1 class="text-xl font-extrabold text-[#112250] mt-2"><?= esc(SipkmHelper::t('rp_heading', $lang)) ?></h1>
        <p class="text-xs text-slate-500 mt-1"><?= esc(SipkmHelper::t('rp_account_label', $lang)) ?>: <strong><?= esc($user['namaLengkap']) ?></strong> (<?= esc($user['email']) ?>)</p>
      </div>
      <div class="inline-flex items-center bg-[#F3EFEA] p-0.5 rounded-full border border-slate-200 text-[11px] font-bold">
        <a href="<?= base_url('lang/id') ?>" class="px-2 py-0.5 rounded-full <?= $lang === 'id' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">ID</a>
        <a href="<?= base_url('lang/en') ?>" class="px-2 py-0.5 rounded-full <?= $lang === 'en' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">EN</a>
      </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold">
        <?= session()->getFlashdata('error') ?>
      </div>
    <?php endif; ?>

    <form action="<?= base_url('reset-password/verify') ?>" method="post" class="space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="token" value="<?= esc($token) ?>">
      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= esc(SipkmHelper::t('rp_new_pw_label', $lang)) ?></label>
        <div class="relative">
          <input type="password" id="resetNewPw" name="password_baru" required
                 placeholder="<?= esc(SipkmHelper::t('reg_pw_placeholder', $lang)) ?>"
                 class="w-full px-4 py-3 pr-12 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
          <button type="button" onclick="togglePasswordVisibility('resetNewPw', this)" class="absolute right-3.5 top-3 text-slate-400 hover:text-[#112250]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <div class="mt-2 grid grid-cols-2 gap-1.5 text-[11px] text-slate-400">
          <span id="rstpw-len"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_len', $lang)) ?></span>
          <span id="rstpw-upper"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_upper', $lang)) ?></span>
          <span id="rstpw-num"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_num', $lang)) ?></span>
          <span id="rstpw-sym"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_sym', $lang)) ?></span>
        </div>
      </div>
      <button type="submit" class="w-full py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition">
        <?= esc(SipkmHelper::t('rp_submit', $lang)) ?>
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
<script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
<script>bindPasswordChecklist('resetNewPw', 'rstpw');</script>
</body>
</html>
