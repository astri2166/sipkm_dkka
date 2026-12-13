<?php

use App\Libraries\SipkmHelper;

$lang = SipkmHelper::getLang();
?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-3xl border border-slate-200/80 p-8 sm:p-12 shadow-xs text-center max-w-2xl mx-auto space-y-6">
  <div class="w-16 h-16 rounded-2xl bg-[#112250] text-[#E0C58F] mx-auto flex items-center justify-center shadow-lg">
    <svg class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
  </div>

  <div class="space-y-2">
    <span class="px-3 py-1 rounded-full bg-[#E0C58F]/35 text-[#112250] text-[11px] font-extrabold">
      <?= esc(SipkmHelper::t('onboarding_status', $lang)) ?>
    </span>
    <h2 class="text-xl sm:text-2xl font-extrabold text-[#112250] pt-1">
      <?= $lang === 'en' ? 'Welcome to Universitas Budi Luhur PKM Portal!' : esc($featureTitle ?? 'Selamat Datang di Portal PKM Universitas Budi Luhur!') ?>
    </h2>
    <p class="text-xs sm:text-sm text-slate-500 leading-relaxed max-w-lg mx-auto">
      <?= SipkmHelper::t('onboarding_desc', $lang) ?>
    </p>
  </div>

  <div class="pt-2">
    <a href="<?= base_url('mahasiswa/kelompok') ?>" class="inline-flex items-center gap-2 px-6 py-3.5 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition shadow-lg">
      <span><?= esc(SipkmHelper::t('register_team', $lang)) ?></span>
      <span>&rarr;</span>
    </a>
  </div>
</div>
<?= $this->endSection() ?>
