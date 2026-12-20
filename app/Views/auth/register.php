<?php

use App\Libraries\SipkmHelper;

$lang = SipkmHelper::getLang();
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc(SipkmHelper::t('reg_page_title', $lang)) ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="min-h-screen bg-[#FAF8F5] flex items-center justify-center p-4 sm:p-6">
  <div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden grid lg:grid-cols-12">

    <!-- PANEL KIRI INFO -->
    <div class="lg:col-span-5 relative bg-[#112250] text-white p-8 sm:p-10 flex flex-col justify-between overflow-hidden">
      <img src="<?= base_url('assets/img/hero-students.jpg') ?>" alt="UBL Students" class="absolute inset-0 w-full h-full object-cover opacity-20">
      <div class="absolute inset-0 bg-gradient-to-b from-[#112250]/90 via-[#112250]/85 to-[#3C507D]/95"></div>

      <div class="relative space-y-6">
        <a href="<?= base_url('/') ?>" class="inline-flex items-center gap-3">
          <div class="w-11 h-11 rounded-xl bg-white p-1.5 flex items-center justify-center shadow-sm">
            <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="w-full h-full object-contain">
          </div>
          <div>
            <p class="text-base font-extrabold tracking-tight">SIPKM-DKKA</p>
            <p class="text-xs text-[#E0C58F] font-semibold">Universitas Budi Luhur</p>
          </div>
        </a>

        <div class="space-y-3 pt-4">
          <span class="inline-block px-3 py-1 rounded-full bg-white/10 border border-[#E0C58F]/30 text-[#E0C58F] text-[11px] font-bold">
            <?= esc(SipkmHelper::t('reg_badge', $lang)) ?>
          </span>
          <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight"><?= esc(SipkmHelper::t('reg_left_title', $lang)) ?></h1>
          <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
            <?= SipkmHelper::t('reg_left_desc', $lang) ?>
          </p>
        </div>

        <div class="bg-white/10 rounded-2xl p-4 border border-white/15 space-y-2 text-xs">
          <p class="font-bold text-[#E0C58F]"><?= esc(SipkmHelper::t('reg_example_title', $lang)) ?></p>
          <p class="text-slate-200"><?= SipkmHelper::t('reg_example_body', $lang) ?></p>
        </div>
      </div>

      <div class="relative pt-8 border-t border-white/15 flex items-center justify-between gap-2 text-xs text-slate-300">
        <a href="<?= base_url('login') ?>" class="hover:text-[#E0C58F] font-semibold">&larr; <?= esc(SipkmHelper::t('reg_has_account', $lang)) ?></a>
        <div class="flex items-center gap-2">
          <a href="<?= base_url('/') ?>" class="hover:text-[#E0C58F] font-semibold"><?= esc(SipkmHelper::t('reg_board_short', $lang)) ?></a>
          <div class="inline-flex items-center gap-1 bg-white/10 p-0.5 rounded-full">
            <a href="<?= base_url('lang/id') ?>" class="px-2 py-0.5 rounded-full font-bold <?= $lang === 'id' ? 'bg-[#E0C58F] text-[#112250]' : 'text-white/80 hover:text-white' ?>">ID</a>
            <a href="<?= base_url('lang/en') ?>" class="px-2 py-0.5 rounded-full font-bold <?= $lang === 'en' ? 'bg-[#E0C58F] text-[#112250]' : 'text-white/80 hover:text-white' ?>">EN</a>
          </div>
        </div>
      </div>
    </div>

    <!-- PANEL KANAN FORM REGISTRASI -->
    <div class="lg:col-span-7 p-8 sm:p-10">
      <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-[#112250]"><?= esc(SipkmHelper::t('reg_form_title', $lang)) ?></h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1"><?= esc(SipkmHelper::t('reg_form_sub', $lang)) ?></p>
      </div>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-medium">
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <form id="registerForm" action="<?= base_url('register') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div>
          <label for="regNim" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= esc(SipkmHelper::t('reg_nim_label', $lang)) ?></label>
          <input type="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10"
                 id="regNim" name="nim" value="<?= esc(old('nim')) ?>" required
                 placeholder="<?= esc(SipkmHelper::t('reg_nim_placeholder', $lang)) ?>"
                 oninput="this.value = this.value.replace(/\D/g, ''); handleNimParse(this.value)"
                 class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
          <p id="nimFeedback" class="mt-1 text-[11px] font-semibold text-slate-400"><?= esc(SipkmHelper::t('reg_nim_hint', $lang)) ?></p>
        </div>

        <div class="grid sm:grid-cols-3 gap-3">
          <div class="sm:col-span-2">
            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= esc(SipkmHelper::t('reg_prodi_label', $lang)) ?></label>
            <input type="text" id="regProdi" readonly tabindex="-1" placeholder="<?= esc(SipkmHelper::t('reg_prodi_placeholder', $lang)) ?>"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-bold text-[#112250] cursor-not-allowed">
          </div>
          <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= esc(SipkmHelper::t('reg_angkatan_label', $lang)) ?></label>
            <input type="text" id="regAngkatan" readonly tabindex="-1" placeholder="20XX"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-bold text-[#112250] cursor-not-allowed">
          </div>
        </div>

        <div>
          <label for="regNama" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= esc(SipkmHelper::t('reg_name_label', $lang)) ?></label>
          <input type="text" id="regNama" name="namaLengkap" value="<?= esc(old('namaLengkap')) ?>" required minlength="3" maxlength="60"
                 placeholder="<?= esc(SipkmHelper::t('reg_name_placeholder', $lang)) ?>"
                 onblur="formatTitleCaseInput(this)"
                 class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
          <p class="mt-1 text-[11px] font-medium text-slate-500">Gunakan huruf kapital di awal setiap kata (contoh: Budi Santoso).</p>
        </div>

        <div>
          <label for="regEmail" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= esc(SipkmHelper::t('reg_email_label', $lang)) ?></label>
          <input type="email" id="regEmail" name="email" value="<?= esc(old('email')) ?>" required maxlength="60"
                 placeholder="2412500401@student.budiluhur.ac.id"
                 oninput="handleEmailCheck(this.value)"
                 class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
          <p id="emailFeedback" class="mt-1 text-[11px] font-semibold text-slate-500"><?= esc(SipkmHelper::t('reg_email_hint', $lang)) ?></p>
        </div>

        <div>
          <label for="regPassword" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= esc(SipkmHelper::t('password_label', $lang)) ?></label>
          <div class="relative">
            <input type="password" id="regPassword" name="password" required
                   placeholder="<?= esc(SipkmHelper::t('reg_pw_placeholder', $lang)) ?>"
                   class="w-full px-4 py-2.5 pr-12 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
            <button type="button" onclick="togglePasswordVisibility('regPassword', this)"
                    class="absolute right-3.5 top-2.5 text-slate-400 hover:text-[#112250]">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <div class="mt-2 grid grid-cols-2 gap-1.5 text-[11px] text-slate-400">
            <span id="regpw-len"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_len', $lang)) ?></span>
            <span id="regpw-upper"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_upper', $lang)) ?></span>
            <span id="regpw-num"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_num', $lang)) ?></span>
            <span id="regpw-sym"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_sym', $lang)) ?></span>
          </div>
        </div>

        <button id="btnRegisterSubmit" type="submit"
                class="w-full py-3.5 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
          <?= esc(SipkmHelper::t('register_student_cta', $lang)) ?>
        </button>
      </form>
    </div>
  </div>

<script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
<script>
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
      fb.className = 'mt-1 text-[11px] font-semibold text-slate-500';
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
      fb.className = 'mt-1 text-[11px] font-bold text-emerald-600';
    } else {
      isEmailValid = false;
      fb.textContent = REG_MSG.emailInvalid.replace('{expected}', expected);
      fb.className = 'mt-1 text-[11px] font-bold text-rose-600';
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
      fb.className = 'mt-1 text-[11px] font-semibold text-slate-400';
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
      fb.className = 'mt-1 text-[11px] font-bold text-emerald-600';
      if (emailEl) {
        emailEl.value = `${nim}@student.budiluhur.ac.id`;
        handleEmailCheck(emailEl.value);
      }
    } else {
      isNimValid = false;
      prodiEl.value = '';
      angEl.value = '';
      fb.textContent = REG_MSG.invalid;
      fb.className = 'mt-1 text-[11px] font-bold text-rose-600';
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
