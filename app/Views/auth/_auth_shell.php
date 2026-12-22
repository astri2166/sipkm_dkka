<?php

use App\Libraries\SipkmHelper;

$lang        = SipkmHelper::getLang();
$initialMode = ($initialMode ?? 'login') === 'register' ? 'register' : 'login';
$isRegInit   = $initialMode === 'register';
$pageTitle   = $isRegInit ? SipkmHelper::t('reg_page_title', $lang) : SipkmHelper::t('login_page_title', $lang);
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title id="authDocTitle"><?= esc($pageTitle) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
  <style>
    /* Full-Bleed Desktop Split-Screen (50/50 penuh layar tanpa kotak mengambang) */
    .auth-shell {
      position: relative;
      width: 100%;
    }
    @media (min-width: 1024px) {
      .auth-shell {
        height: 100vh;
        min-height: 600px;
      }
      .auth-form-pane {
        position: absolute !important;
        top: 0;
        bottom: 0;
        width: 50%;
        overflow-y: auto;
        transition: opacity 0.55s cubic-bezier(0.65, 0, 0.35, 1),
                    transform 0.65s cubic-bezier(0.65, 0, 0.35, 1);
      }
      .auth-form-login {
        left: 0;
        z-index: 10;
        opacity: 1;
        transform: translateX(0);
        pointer-events: auto;
      }
      .auth-form-register {
        right: 0;
        z-index: 5;
        opacity: 0;
        transform: translateX(-28px);
        pointer-events: none;
      }
      .auth-shell.is-register .auth-form-login {
        z-index: 5;
        opacity: 0;
        transform: translateX(28px);
        pointer-events: none;
      }
      .auth-shell.is-register .auth-form-register {
        z-index: 10;
        opacity: 1;
        transform: translateX(0);
        pointer-events: auto;
      }

      /* Panel Biru Overlay yang meluncur Kanan <-> Kiri */
      .auth-overlay-panel {
        position: absolute !important;
        top: 0;
        bottom: 0;
        left: 0;
        width: 50%;
        height: 100%;
        z-index: 20;
        transform: translateX(100%);
        transition: transform 0.7s cubic-bezier(0.65, 0, 0.35, 1);
        will-change: transform;
      }
      .auth-shell.is-register .auth-overlay-panel {
        transform: translateX(0%);
      }

      /* Cross-fade teks di dalam panel biru */
      .overlay-copy {
        position: absolute !important;
        inset: 0;
        transition: opacity 0.45s ease, transform 0.55s cubic-bezier(0.65, 0, 0.35, 1);
      }
      .overlay-copy-login {
        opacity: 1;
        transform: translateX(0);
        pointer-events: auto;
      }
      .overlay-copy-register {
        opacity: 0;
        transform: translateX(-24px);
        pointer-events: none;
      }
      .auth-shell.is-register .overlay-copy-login {
        opacity: 0;
        transform: translateX(24px);
        pointer-events: none;
      }
      .auth-shell.is-register .overlay-copy-register {
        opacity: 1;
        transform: translateX(0);
        pointer-events: auto;
      }
    }

    @media (max-width: 1023px) {
      .auth-shell {
        min-height: auto;
      }
      .auth-overlay-panel {
        position: relative;
      }
      .overlay-copy {
        position: relative;
      }
      .auth-form-register,
      .overlay-copy-register {
        display: none !important;
      }
      .auth-shell.is-register .auth-form-login,
      .auth-shell.is-register .overlay-copy-login {
        display: none !important;
      }
      .auth-shell.is-register .auth-form-register,
      .auth-shell.is-register .overlay-copy-register {
        display: flex !important;
      }
    }
  </style>
</head>
<body class="m-0 p-0 min-h-screen lg:h-screen bg-white lg:overflow-hidden">
  <div id="authShell" class="auth-shell <?= $isRegInit ? 'is-register' : '' ?> w-full min-h-screen lg:h-screen bg-white overflow-hidden flex flex-col lg:block">

    <!-- =================================================================== -->
    <!-- PANEL BIRU OVERLAY (MELUNCUR KANAN <-> KIRI SEJAJAR 50/50)          -->
    <!-- =================================================================== -->
    <div class="auth-overlay-panel bg-[#112250] text-white overflow-hidden">
      <img id="overlayBgImg"
           src="<?= base_url($isRegInit ? 'assets/img/hero-students.jpg' : 'assets/img/ubl-gate.jpg') ?>"
           data-login-src="<?= base_url('assets/img/ubl-gate.jpg') ?>"
           data-reg-src="<?= base_url('assets/img/hero-students.jpg') ?>"
           alt="Universitas Budi Luhur"
           class="absolute inset-0 w-full h-full object-cover opacity-20 transition-opacity duration-500">
      <div class="absolute inset-0 bg-gradient-to-br from-[#0D1B42]/95 via-[#112250]/90 to-[#2B4378]/95"></div>

      <!-- KONTEN OVERLAY: MODE LOGIN (Tampil saat panel di kanan) -->
      <div class="overlay-copy overlay-copy-login px-8 py-8 sm:px-14 sm:py-10 flex flex-col justify-between h-full">
        <div class="space-y-6">
          <div>
            <a href="<?= base_url('/') ?>"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white/90 hover:bg-white/20 hover:text-[#E0C58F] transition">
              &larr; <?= esc(SipkmHelper::t('lomba_board', $lang)) ?>
            </a>
          </div>

          <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-white p-1.5 flex items-center justify-center shadow-sm">
              <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="w-full h-full object-contain">
            </div>
            <div>
              <p class="text-base font-extrabold tracking-tight leading-tight">SIPKM-DKKA</p>
              <p class="text-[11px] text-[#E0C58F] font-semibold uppercase tracking-wider">Universitas Budi Luhur</p>
            </div>
          </a>
        </div>

        <div class="space-y-3 py-6">
          <span class="inline-block px-3 py-1 rounded-full bg-white/10 border border-[#E0C58F]/30 text-[#E0C58F] text-[11px] font-bold">
            <?= esc(SipkmHelper::t('login_badge', $lang)) ?>
          </span>
          <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">
            <?= esc(SipkmHelper::t('login_left_title', $lang)) ?>
          </h1>
          <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed">
            <?= SipkmHelper::t('login_left_desc', $lang) ?>
          </p>
        </div>

        <div class="pt-5 border-t border-white/15 flex items-center justify-between gap-3 text-xs text-slate-300">
          <span class="opacity-85">DKKA · Universitas Budi Luhur</span>
          <button type="button" onclick="switchAuthMode('register')"
                  class="px-3.5 py-1.5 rounded-full bg-white/10 border border-[#E0C58F]/40 text-[#E0C58F] font-bold hover:bg-[#E0C58F] hover:text-[#112250] transition">
            <?= esc(SipkmHelper::t('register', $lang)) ?> &rarr;
          </button>
        </div>
      </div>

      <!-- KONTEN OVERLAY: MODE REGISTER (Tampil saat panel meluncur ke kiri) -->
      <div class="overlay-copy overlay-copy-register px-8 py-8 sm:px-14 sm:py-10 flex flex-col justify-between h-full">
        <div class="space-y-6">
          <div>
            <a href="<?= base_url('/') ?>"
               class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/10 border border-white/15 text-xs font-semibold text-white/90 hover:bg-white/20 hover:text-[#E0C58F] transition">
              &larr; <?= esc(SipkmHelper::t('lomba_board', $lang)) ?>
            </a>
          </div>

          <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-3">
            <div class="w-11 h-11 rounded-xl bg-white p-1.5 flex items-center justify-center shadow-sm">
              <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="w-full h-full object-contain">
            </div>
            <div>
              <p class="text-base font-extrabold tracking-tight leading-tight">SIPKM-DKKA</p>
              <p class="text-[11px] text-[#E0C58F] font-semibold uppercase tracking-wider">Universitas Budi Luhur</p>
            </div>
          </a>
        </div>

        <div class="space-y-4 py-6">
          <span class="inline-block px-3 py-1 rounded-full bg-white/10 border border-[#E0C58F]/30 text-[#E0C58F] text-[11px] font-bold">
            <?= esc(SipkmHelper::t('reg_badge', $lang)) ?>
          </span>
          <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">
            <?= esc(SipkmHelper::t('reg_left_title', $lang)) ?>
          </h1>
          <p class="text-xs sm:text-sm text-slate-200/90 leading-relaxed">
            <?= SipkmHelper::t('reg_left_desc', $lang) ?>
          </p>
          <div class="bg-white/10 rounded-2xl p-3.5 border border-white/15 space-y-1 text-xs">
            <p class="font-bold text-[#E0C58F]"><?= esc(SipkmHelper::t('reg_example_title', $lang)) ?></p>
            <p class="text-slate-200"><?= SipkmHelper::t('reg_example_body', $lang) ?></p>
          </div>
        </div>

        <div class="pt-5 border-t border-white/15 flex items-center justify-between gap-3 text-xs text-slate-300">
          <span class="opacity-85">DKKA · Universitas Budi Luhur</span>
          <button type="button" onclick="switchAuthMode('login')"
                  class="px-3.5 py-1.5 rounded-full bg-white/10 border border-[#E0C58F]/40 text-[#E0C58F] font-bold hover:bg-[#E0C58F] hover:text-[#112250] transition">
            &larr; <?= esc(SipkmHelper::t('login', $lang)) ?>
          </button>
        </div>
      </div>
    </div>

    <!-- =================================================================== -->
    <!-- FORM 1: MASUK (POSISI KIRI 50%, PENUH LAYAR DESKTOP)                -->
    <!-- =================================================================== -->
    <div class="auth-form-pane auth-form-login bg-white px-8 py-8 sm:px-14 sm:py-10 flex flex-col justify-between">
      <div class="max-w-lg w-full mx-auto flex items-center justify-between gap-3">
        <span class="px-3 py-1 rounded-full bg-[#FAF8F5] border border-slate-200 text-xs font-bold text-[#112250]">
          SIPKM-DKKA · UBL
        </span>
        <div class="inline-flex items-center gap-1 bg-[#FAF8F5] border border-slate-200 p-0.5 rounded-full text-xs">
          <a href="<?= base_url('lang/id') ?>" class="px-2.5 py-0.5 rounded-full font-extrabold transition <?= $lang === 'id' ? 'bg-[#112250] text-white' : 'text-slate-500 hover:text-[#112250]' ?>">ID</a>
          <a href="<?= base_url('lang/en') ?>" class="px-2.5 py-0.5 rounded-full font-extrabold transition <?= $lang === 'en' ? 'bg-[#112250] text-white' : 'text-slate-500 hover:text-[#112250]' ?>">EN</a>
        </div>
      </div>

      <div class="max-w-lg w-full mx-auto my-auto space-y-5 py-4">
        <div>
          <h2 class="text-2xl sm:text-[28px] font-extrabold text-[#112250] leading-tight"><?= esc(SipkmHelper::t('login_form_title', $lang)) ?></h2>
          <p class="text-sm text-slate-500 mt-1"><?= esc(SipkmHelper::t('login_form_sub', $lang)) ?></p>
        </div>

        <?php if (! $isRegInit && session()->getFlashdata('success')): ?>
          <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium">
            <?= session()->getFlashdata('success') ?>
          </div>
        <?php endif; ?>

        <?php if (! $isRegInit && session()->getFlashdata('error')): ?>
          <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-medium">
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>

        <form action="<?= base_url('login') ?>" method="post" class="space-y-4">
          <?= csrf_field() ?>

          <div>
            <label for="identityInput" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
              <?= esc(SipkmHelper::t('login_id_label', $lang)) ?>
            </label>
            <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="10"
                   id="identityInput" name="identity" value="<?= esc(old('identity')) ?>" required <?= ! $isRegInit ? 'autofocus' : '' ?>
                   placeholder="<?= esc(SipkmHelper::t('login_id_placeholder', $lang)) ?>"
                   oninput="this.value = this.value.replace(/\D/g, ''); validateLoginId(this)"
                   class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none transition">
            <p id="loginIdHint" class="mt-1.5 text-[11px] font-semibold text-slate-400"><?= esc(SipkmHelper::t('login_id_hint', $lang)) ?></p>
          </div>

          <div>
            <div class="flex items-center justify-between mb-1.5">
              <label for="loginPassword" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">
                <?= esc(SipkmHelper::t('password_label', $lang)) ?>
              </label>
              <a href="<?= base_url('forgot-password') ?>" class="text-xs font-bold text-[#3C507D] hover:text-[#112250] hover:underline">
                <?= esc(SipkmHelper::t('forgot_password_q', $lang)) ?>
              </a>
            </div>
            <div class="relative">
              <input type="password" id="loginPassword" name="password" required
                     placeholder="<?= esc(SipkmHelper::t('password_placeholder', $lang)) ?>"
                     class="w-full px-4 py-3 pr-12 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none transition">
              <button type="button" onclick="togglePasswordVisibility('loginPassword', this)"
                      class="absolute right-3.5 top-3 text-slate-400 hover:text-[#112250]">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>

          <button type="submit" class="w-full py-3.5 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition shadow-lg">
            <?= esc(SipkmHelper::t('login_submit', $lang)) ?>
          </button>
        </form>
      </div>

      <div class="max-w-lg w-full mx-auto mt-4 pt-5 border-t border-slate-100 text-center">
        <p class="text-xs sm:text-sm text-slate-500">
          <?= esc(SipkmHelper::t('login_no_account', $lang)) ?>
          <a href="<?= base_url('register') ?>" onclick="event.preventDefault(); switchAuthMode('register');"
             class="font-extrabold text-[#112250] hover:underline ml-1 cursor-pointer">
            <?= esc(SipkmHelper::t('register_student_cta', $lang)) ?>
          </a>
        </p>
      </div>
    </div>

    <!-- =================================================================== -->
    <!-- FORM 2: DAFTAR MAHASISWA (POSISI KANAN 50%, PENUH LAYAR DESKTOP)    -->
    <!-- =================================================================== -->
    <div class="auth-form-pane auth-form-register bg-white px-8 py-6 sm:px-14 sm:py-8 flex flex-col justify-between">
      <div class="max-w-lg w-full mx-auto flex items-center justify-between gap-3">
        <span class="px-3 py-1 rounded-full bg-[#FAF8F5] border border-slate-200 text-xs font-bold text-[#112250]">
          <?= $lang === 'en' ? 'Self-Registration' : 'Registrasi Mandiri' ?>
        </span>
        <div class="inline-flex items-center gap-1 bg-[#FAF8F5] border border-slate-200 p-0.5 rounded-full text-xs">
          <a href="<?= base_url('lang/id') ?>" class="px-2.5 py-0.5 rounded-full font-extrabold transition <?= $lang === 'id' ? 'bg-[#112250] text-white' : 'text-slate-500 hover:text-[#112250]' ?>">ID</a>
          <a href="<?= base_url('lang/en') ?>" class="px-2.5 py-0.5 rounded-full font-extrabold transition <?= $lang === 'en' ? 'bg-[#112250] text-white' : 'text-slate-500 hover:text-[#112250]' ?>">EN</a>
        </div>
      </div>

      <div class="max-w-lg w-full mx-auto my-auto space-y-3.5 py-2">
        <div>
          <h2 class="text-2xl sm:text-[26px] font-extrabold text-[#112250] leading-tight"><?= esc(SipkmHelper::t('reg_form_title', $lang)) ?></h2>
          <p class="text-xs sm:text-sm text-slate-500 mt-1"><?= esc(SipkmHelper::t('reg_form_sub', $lang)) ?></p>
        </div>

        <?php if ($isRegInit && session()->getFlashdata('error')): ?>
          <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-medium">
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>

        <form id="registerForm" action="<?= base_url('register') ?>" method="post" class="space-y-3">
          <?= csrf_field() ?>

          <div class="grid sm:grid-cols-12 gap-2.5">
            <div class="sm:col-span-5">
              <label for="regNim" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1"><?= $lang === 'en' ? 'NIM (10 Digits)' : 'NIM (10 Digit)' ?></label>
              <input type="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10"
                     id="regNim" name="nim" value="<?= esc(old('nim')) ?>" required
                     placeholder="2412500401"
                     oninput="this.value = this.value.replace(/\D/g, ''); handleNimParse(this.value)"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
            </div>
            <div class="sm:col-span-5">
              <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1"><?= $lang === 'en' ? 'Study Program' : 'Program Studi' ?></label>
              <input type="text" id="regProdi" readonly tabindex="-1" placeholder="<?= esc($lang === 'en' ? 'Auto-detected...' : 'Otomatis dari NIM...') ?>"
                     class="w-full px-3.5 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-bold text-[#112250] cursor-not-allowed">
            </div>
            <div class="sm:col-span-2">
              <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1"><?= $lang === 'en' ? 'Cohort' : 'Angk.' ?></label>
              <input type="text" id="regAngkatan" readonly tabindex="-1" placeholder="20XX"
                     class="w-full px-2 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-bold text-center text-[#112250] cursor-not-allowed">
            </div>
          </div>
          <p id="nimFeedback" class="-mt-1 text-[11px] font-semibold text-slate-400"><?= esc(SipkmHelper::t('reg_nim_hint', $lang)) ?></p>

          <div>
            <label for="regNama" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1"><?= esc(SipkmHelper::t('reg_name_label', $lang)) ?></label>
            <input type="text" id="regNama" name="namaLengkap" value="<?= esc(old('namaLengkap')) ?>" required minlength="3" maxlength="60"
                   placeholder="<?= esc(SipkmHelper::t('reg_name_placeholder', $lang)) ?>"
                   onblur="formatTitleCaseInput(this)"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
            <p class="mt-1 text-[11px] font-medium text-slate-500"><?= $lang === 'en' ? 'Capitalize the first letter of each word (e.g., Budi Santoso).' : 'Gunakan huruf kapital di awal setiap kata (contoh: Budi Santoso).' ?></p>
          </div>

          <div>
            <label for="regEmail" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1"><?= esc(SipkmHelper::t('reg_email_label', $lang)) ?></label>
            <input type="email" id="regEmail" name="email" value="<?= esc(old('email')) ?>" required maxlength="60"
                   placeholder="2412500401@student.budiluhur.ac.id"
                   oninput="handleEmailCheck(this.value)"
                   class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
            <p id="emailFeedback" class="mt-1 text-[11px] font-semibold text-slate-500 truncate"><?= $lang === 'en' ? 'Required format: &lt;NIM&gt;@student.budiluhur.ac.id (auto-filled from NIM).' : 'Format wajib: &lt;NIM&gt;@student.budiluhur.ac.id (otomatis dari NIM).' ?></p>
          </div>

          <div>
            <label for="regPassword" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1"><?= esc(SipkmHelper::t('password_label', $lang)) ?></label>
            <div class="relative">
              <input type="password" id="regPassword" name="password" required
                     placeholder="<?= esc(SipkmHelper::t('reg_pw_placeholder', $lang)) ?>"
                     class="w-full px-3.5 py-2.5 pr-11 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
              <button type="button" onclick="togglePasswordVisibility('regPassword', this)"
                      class="absolute right-3.5 top-2.5 text-slate-400 hover:text-[#112250]">
                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
            <div class="mt-1.5 grid grid-cols-2 gap-x-2 gap-y-1 text-[11px] text-slate-400">
              <span id="regpw-len"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_len', $lang)) ?></span>
              <span id="regpw-upper"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_upper', $lang)) ?></span>
              <span id="regpw-num"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_num', $lang)) ?></span>
              <span id="regpw-sym"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_sym', $lang)) ?></span>
            </div>
          </div>

          <button id="btnRegisterSubmit" type="submit"
                  class="w-full py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition shadow-md disabled:opacity-50 disabled:cursor-not-allowed">
            <?= esc(SipkmHelper::t('register_student_cta', $lang)) ?>
          </button>
        </form>
      </div>

      <div class="max-w-lg w-full mx-auto pt-3 border-t border-slate-100 text-center">
        <p class="text-xs sm:text-sm text-slate-500">
          <?= esc(SipkmHelper::t('reg_has_account', $lang)) ?>?
          <a href="<?= base_url('login') ?>" onclick="event.preventDefault(); switchAuthMode('login');"
             class="font-extrabold text-[#112250] hover:underline ml-1 cursor-pointer">
            <?= esc(SipkmHelper::t('login', $lang)) ?> <?= $lang === 'en' ? 'here' : 'di sini' ?>
          </a>
        </p>
      </div>
    </div>

  </div>

<script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
<script>
  const AUTH_URLS = {
    login: <?= json_encode(base_url('login')) ?>,
    register: <?= json_encode(base_url('register')) ?>,
  };
  const AUTH_TITLES = {
    login: <?= json_encode(SipkmHelper::t('login_page_title', $lang)) ?>,
    register: <?= json_encode(SipkmHelper::t('reg_page_title', $lang)) ?>,
  };

  function switchAuthMode(mode) {
    const shell = document.getElementById('authShell');
    const bgImg = document.getElementById('overlayBgImg');
    if (!shell) return;
    const isReg = mode === 'register';
    shell.classList.toggle('is-register', isReg);
    document.title = isReg ? AUTH_TITLES.register : AUTH_TITLES.login;
    if (bgImg) {
      bgImg.src = isReg ? bgImg.dataset.regSrc : bgImg.dataset.loginSrc;
    }
    if (window.history && window.history.replaceState) {
      window.history.replaceState({ mode }, '', isReg ? AUTH_URLS.register : AUTH_URLS.login);
    }
  }

  // ---- VALIDASI LOGIN ----
  const LOGIN_MSG = {
    nimOk: <?= json_encode(SipkmHelper::t('login_id_nim_ok', $lang)) ?>,
    nipOk: <?= json_encode(SipkmHelper::t('login_id_nip_ok', $lang)) ?>,
    warn: <?= json_encode(SipkmHelper::t('login_id_len_warn', $lang)) ?>,
    hint: <?= json_encode(SipkmHelper::t('login_id_hint', $lang)) ?>,
  };
  function validateLoginId(el) {
    const len = el.value.length;
    const hint = document.getElementById('loginIdHint');
    if (!hint) return;
    if (len === 10) {
      hint.textContent = LOGIN_MSG.nimOk;
      hint.className = 'mt-1.5 text-[11px] font-bold text-emerald-600';
    } else if (len === 6) {
      hint.textContent = LOGIN_MSG.nipOk;
      hint.className = 'mt-1.5 text-[11px] font-bold text-emerald-600';
    } else if (len > 0) {
      hint.textContent = LOGIN_MSG.warn.replace('{n}', String(len));
      hint.className = 'mt-1.5 text-[11px] font-semibold text-amber-600';
    } else {
      hint.textContent = LOGIN_MSG.hint;
      hint.className = 'mt-1.5 text-[11px] font-semibold text-slate-400';
    }
  }

  // ---- VALIDASI REGISTER ----
  const REG_MSG = {
    hint: <?= json_encode(SipkmHelper::t('reg_nim_hint', $lang)) ?>,
    progress: <?= json_encode(SipkmHelper::t('reg_nim_progress', $lang)) ?>,
    valid: <?= json_encode(SipkmHelper::t('reg_nim_valid', $lang)) ?>,
    invalid: <?= json_encode(SipkmHelper::t('reg_nim_invalid', $lang)) ?>,
    emailHint: <?= json_encode(SipkmHelper::t('reg_email_hint', $lang)) ?>,
    emailOk: <?= json_encode(SipkmHelper::t('reg_email_ok', $lang)) ?>,
    emailInvalid: <?= json_encode(SipkmHelper::t('reg_email_invalid', $lang)) ?>,
  };

  let isNimValid = true;
  let isEmailValid = true;

  function syncRegisterBtn() {
    const btn = document.getElementById('btnRegisterSubmit');
    if (btn) btn.disabled = !(isNimValid && isEmailValid);
  }

  function handleEmailCheck(val) {
    const fb = document.getElementById('emailFeedback');
    const nimVal = (document.getElementById('regNim')?.value || '').trim();
    if (!fb) return;
    const clean = (val || '').trim();
    if (clean === '') {
      isEmailValid = true;
      fb.textContent = REG_MSG.emailHint;
      fb.className = 'mt-0.5 text-[10px] font-semibold text-slate-500';
      syncRegisterBtn();
      return;
    }
    const expected = nimVal.length === 10 ? `${nimVal}@student.budiluhur.ac.id` : '<NIM>@student.budiluhur.ac.id';
    const matched = nimVal.length === 10
      ? clean.toLowerCase() === expected.toLowerCase()
      : /^\d{10}@student\.budiluhur\.ac\.id$/i.test(clean);

    if (matched) {
      isEmailValid = true;
      fb.textContent = REG_MSG.emailOk;
      fb.className = 'mt-0.5 text-[10px] font-bold text-emerald-600';
    } else {
      isEmailValid = false;
      fb.textContent = REG_MSG.emailInvalid.replace('{expected}', expected);
      fb.className = 'mt-0.5 text-[10px] font-bold text-rose-600';
    }
    syncRegisterBtn();
  }

  bindPasswordChecklist('regPassword', 'regpw');

  async function handleNimParse(nim) {
    const prodiEl = document.getElementById('regProdi');
    const angEl = document.getElementById('regAngkatan');
    const emailEl = document.getElementById('regEmail');
    const fb = document.getElementById('nimFeedback');

    if (nim.length < 10) {
      isNimValid = true;
      prodiEl.value = '';
      angEl.value = '';
      fb.textContent = nim.length === 0
        ? REG_MSG.hint
        : REG_MSG.progress.replace('{n}', String(nim.length));
      fb.className = '-mt-1.5 text-[11px] font-semibold text-slate-400';
      if (emailEl && emailEl.value !== '') handleEmailCheck(emailEl.value);
      syncRegisterBtn();
      return;
    }

    const res = await fetch(`<?= base_url('api/parse-nim') ?>?nim=${encodeURIComponent(nim)}`);
    const data = await res.json();

    if (data.valid) {
      isNimValid = true;
      prodiEl.value = data.programStudi;
      angEl.value = data.angkatan;
      fb.textContent = REG_MSG.valid.replace('{year}', data.angkatan).replace('{prodi}', data.programStudi);
      fb.className = '-mt-1.5 text-[11px] font-bold text-emerald-600';
      if (emailEl) {
        emailEl.value = `${nim}@student.budiluhur.ac.id`;
        handleEmailCheck(emailEl.value);
      }
    } else {
      isNimValid = false;
      prodiEl.value = '';
      angEl.value = '';
      fb.textContent = REG_MSG.invalid;
      fb.className = '-mt-1.5 text-[11px] font-bold text-rose-600';
    }
    syncRegisterBtn();
  }

  document.addEventListener('DOMContentLoaded', () => {
    const cur = document.getElementById('regNim')?.value || '';
    if (cur.length === 10) handleNimParse(cur);
    const curEmail = document.getElementById('regEmail')?.value || '';
    if (curEmail !== '') handleEmailCheck(curEmail);
  });
</script>
</body>
</html>
