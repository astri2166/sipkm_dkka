<?php

use App\Libraries\SipkmHelper;

$lang           = SipkmHelper::getLang();
$resetInfo      = session()->getFlashdata('reset_info');
$pendingAccount = $pendingAccount ?? null;
$step           = is_array($resetInfo) ? 3 : ($pendingAccount ? 2 : 1);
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
  <div class="max-w-lg w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-7 sm:p-8 space-y-6">
    <!-- HEADER -->
    <div class="flex items-start justify-between gap-3">
      <div>
        <span class="px-3 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-[11px] font-extrabold"><?= esc(SipkmHelper::t('fp_badge', $lang)) ?></span>
        <h1 class="text-xl font-extrabold text-[#112250] mt-2"><?= esc(SipkmHelper::t('fp_heading', $lang)) ?></h1>
      </div>
      <div class="inline-flex items-center bg-[#F3EFEA] p-0.5 rounded-full border border-slate-200 text-[11px] font-bold shrink-0">
        <a href="<?= base_url('lang/id') ?>" class="px-2 py-0.5 rounded-full <?= $lang === 'id' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">ID</a>
        <a href="<?= base_url('lang/en') ?>" class="px-2 py-0.5 rounded-full <?= $lang === 'en' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">EN</a>
      </div>
    </div>

    <!-- INDIKATOR 3 LANGKAH -->
    <div class="grid grid-cols-3 gap-2 text-[11px] font-bold">
      <div class="p-2 rounded-xl text-center border <?= $step >= 1 ? 'bg-[#112250] text-white border-[#112250]' : 'bg-slate-50 text-slate-400 border-slate-200' ?>">
        1. <?= $lang === 'en' ? 'Find NIM/NIP' : 'Cari NIM/NIP' ?>
      </div>
      <div class="p-2 rounded-xl text-center border <?= $step >= 2 ? 'bg-[#112250] text-white border-[#112250]' : 'bg-slate-50 text-slate-400 border-slate-200' ?>">
        2. <?= $lang === 'en' ? 'Confirm Email' : 'Konfirmasi Email' ?>
      </div>
      <div class="p-2 rounded-xl text-center border <?= $step >= 3 ? 'bg-emerald-600 text-white border-emerald-600' : 'bg-slate-50 text-slate-400 border-slate-200' ?>">
        3. <?= $lang === 'en' ? 'Check Inbox' : 'Cek Kotak Masuk' ?>
      </div>
    </div>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold leading-relaxed">
        <?= esc(session()->getFlashdata('error')) ?>
      </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold leading-relaxed">
        <?= esc(session()->getFlashdata('success')) ?>
      </div>
    <?php endif; ?>

    <?php if ($step === 3): ?>
      <!-- TAHAP 3: EMAIL TERKIRIM (TANPA TAUTAN RESET BOCOR DI LAYAR) -->
      <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 space-y-3 text-xs text-emerald-900">
        <div class="flex items-center gap-2">
          <span class="w-6 h-6 rounded-full bg-emerald-600 text-white font-extrabold flex items-center justify-center shrink-0">✓</span>
          <p class="font-extrabold text-sm text-emerald-800">
            <?= $lang === 'en' ? 'Reset Link Sent to Your Email' : 'Tautan Reset Terkirim ke Email Anda' ?>
          </p>
        </div>
        <p class="leading-relaxed">
          <?= $lang === 'en'
            ? 'We have sent a secure HMAC-SHA256 password reset link (valid for 15 minutes, one-time use) to <strong>' . esc($resetInfo['reset_sent_email']) . '</strong>. Please open your email inbox or Spam folder to continue.'
            : 'Sistem telah mengirimkan tautan atur ulang kata sandi (berlaku <strong>15 menit</strong>, sekali pakai) menuju email <strong>' . esc($resetInfo['reset_sent_email']) . '</strong>. Silakan buka <strong>Kotak Masuk</strong> atau folder <strong>Spam</strong> email Anda untuk melanjutkan.' ?>
        </p>
      </div>

    <?php elseif ($step === 2 && is_array($pendingAccount)): ?>
      <!-- TAHAP 2: KONFIRMASI KEPEMILIKAN AKUN & INPUT EMAIL TERDAFTAR -->
      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 space-y-2 text-xs">
        <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#3C507D]">
          <?= $lang === 'en' ? 'Is this your account?' : 'Apakah benar ini akun Anda?' ?>
        </p>
        <div class="flex items-center justify-between gap-2">
          <div>
            <p class="text-sm font-extrabold text-[#112250]"><?= esc($pendingAccount['masked_name']) ?></p>
            <p class="text-[11px] text-slate-500 font-mono mt-0.5"><?= esc($pendingAccount['identity']) ?> · <?= esc($pendingAccount['role_label']) ?></p>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-white border border-slate-200 text-[10px] font-bold text-slate-600">
            <?= esc($pendingAccount['masked_email']) ?>
          </span>
        </div>
      </div>

      <form action="<?= base_url('forgot-password/kirim') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>
        <div>
          <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
            <?= $lang === 'en' ? 'Confirm Your Registered Email Address' : 'Konfirmasi Alamat Email Terdaftar Anda' ?>
          </label>
          <input type="email" name="confirm_email" value="<?= esc(old('confirm_email')) ?>" required autocomplete="email"
                 placeholder="<?= $lang === 'en' ? 'Type your full registered email...' : 'Ketik alamat email lengkap sesuai akun...' ?>"
                 class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
          <p class="mt-1.5 text-[11px] text-slate-500">
            <?= $lang === 'en'
              ? 'For security, the password reset link will ONLY be sent to your verified email inbox.'
              : 'Demi keamanan, tautan ganti kata sandi hanya dikirim langsung ke kotak masuk email Anda.' ?>
          </p>
        </div>
        <div class="flex flex-col sm:flex-row gap-2.5">
          <button type="submit" class="flex-1 py-3 px-4 rounded-xl bg-[#112250] text-white text-xs sm:text-sm font-extrabold hover:bg-[#3C507D] transition shadow-sm">
            <?= $lang === 'en' ? 'Yes, It\'s Me — Send Reset Email' : 'Ya, Ini Saya — Kirim ke Email' ?>
          </button>
          <a href="<?= base_url('forgot-password/batal') ?>"
             class="py-3 px-4 rounded-xl bg-slate-100 text-slate-700 text-xs sm:text-sm font-bold hover:bg-slate-200 text-center transition">
            <?= $lang === 'en' ? 'Not Me' : 'Bukan Saya' ?>
          </a>
        </div>
      </form>

    <?php else: ?>
      <!-- TAHAP 1: INPUT NIM (10 DIGIT) ATAU NIP (6 DIGIT) -->
      <form action="<?= base_url('forgot-password/cek-akun') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>
        <div>
          <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">
            <?= $lang === 'en' ? 'NIM (10 Digits) or NIP (6 Digits)' : 'NIM (10 Digit) atau NIP (6 Digit)' ?>
          </label>
          <input type="tel" name="identity" value="<?= esc(old('identity')) ?>" required maxlength="10"
                 oninput="this.value=this.value.replace(/\D/g,'')"
                 placeholder="<?= $lang === 'en' ? 'Enter your 10-digit NIM or 6-digit NIP' : 'Masukkan 10 digit NIM atau 6 digit NIP Anda' ?>"
                 class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
        </div>
        <button type="submit" class="w-full py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition">
          <?= $lang === 'en' ? 'Find Account & Continue' : 'Cari Akun & Lanjutkan' ?>
        </button>
      </form>
    <?php endif; ?>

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
