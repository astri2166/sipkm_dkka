<?php use App\Libraries\SipkmHelper; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Masuk Portal | SIPKM-DKKA') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="min-h-screen bg-[#FAF8F5] flex items-center justify-center p-4 sm:p-6">
  <div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden grid lg:grid-cols-12">

    <!-- PANEL KIRI ARSITEKTUR UBL -->
    <div class="lg:col-span-5 relative bg-[#112250] text-white p-8 sm:p-10 flex flex-col justify-between overflow-hidden">
      <img src="<?= base_url('assets/img/ubl-gate.jpg') ?>" alt="Gerbang UBL" class="absolute inset-0 w-full h-full object-cover opacity-20">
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
            Portal Pintu Tunggal (Single-Door Auth)
          </span>
          <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">Masuk Portal PKM & Pembinaan DKKA</h1>
          <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
            Gunakan <strong>NIM (10 digit)</strong> untuk Mahasiswa/Ketua Kelompok atau <strong>NIP (6 digit)</strong> untuk Dosen Pembimbing, Dosen Peninjau, Admin DKKA, dan Super Admin.
          </p>
        </div>
      </div>

      <div class="relative pt-8 border-t border-white/15 flex items-center justify-between text-xs text-slate-300">
        <a href="<?= base_url('/') ?>" class="hover:text-[#E0C58F] font-semibold">&larr; Papan Informasi Lomba</a>
        <div class="flex gap-1.5">
          <a href="<?= base_url('lang/id') ?>" class="px-2 py-0.5 rounded bg-white/10 font-bold">ID</a>
          <a href="<?= base_url('lang/en') ?>" class="px-2 py-0.5 rounded bg-white/10 font-bold">EN</a>
        </div>
      </div>
    </div>

    <!-- PANEL KANAN FORM LOGIN -->
    <div class="lg:col-span-7 p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
      <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-[#112250]">Masuk ke Akun Anda</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Masukkan nomor induk resmi dan kata sandi Anda.</p>
      </div>

      <?php if (session()->getFlashdata('success')): ?>
        <div class="mb-5 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-medium">
          <?= session()->getFlashdata('success') ?>
        </div>
      <?php endif; ?>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-medium">
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <form action="<?= base_url('login') ?>" method="post" class="space-y-5">
        <?= csrf_field() ?>

        <div>
          <label for="identityInput" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-2">
            NIM (10 Digit) atau NIP (6 Digit)
          </label>
          <input type="tel" inputmode="numeric" pattern="[0-9]*" maxlength="10"
                 id="identityInput" name="identity" value="<?= esc(old('identity')) ?>" required autofocus
                 placeholder="Contoh: 2412500401 atau 100001"
                 oninput="this.value = this.value.replace(/\D/g, ''); validateLoginId(this)"
                 class="w-full px-4 py-3 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none transition">
          <p id="loginIdHint" class="mt-1.5 text-[11px] font-semibold text-slate-400">Ketik tepat 10 digit NIM Mahasiswa atau 6 digit NIP Dosen/Admin.</p>
        </div>

        <div>
          <div class="flex items-center justify-between mb-2">
            <label for="loginPassword" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600">
              Kata Sandi
            </label>
            <a href="<?= base_url('forgot-password') ?>" class="text-xs font-bold text-[#3C507D] hover:text-[#112250] hover:underline">
              Lupa Kata Sandi?
            </a>
          </div>
          <div class="relative">
            <input type="password" id="loginPassword" name="password" required
                   placeholder="Masukkan kata sandi Anda"
                   class="w-full px-4 py-3 pr-12 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none transition">
            <button type="button" onclick="togglePasswordVisibility('loginPassword', this)"
                    class="absolute right-3.5 top-3 text-slate-400 hover:text-[#112250]">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
        </div>

        <button type="submit" class="w-full py-3.5 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition shadow-lg">
          Masuk Sekarang
        </button>
      </form>

      <div class="mt-7 pt-6 border-t border-slate-100 text-center">
        <p class="text-xs text-slate-500">
          Mahasiswa baru Universitas Budi Luhur dan belum memiliki akun?
          <a href="<?= base_url('register') ?>" class="font-extrabold text-[#112250] hover:underline ml-1">Daftar Akun Mahasiswa</a>
        </p>
      </div>
    </div>
  </div>

<script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
<script>
  function validateLoginId(el) {
    const len = el.value.length;
    const hint = document.getElementById('loginIdHint');
    if (!hint) return;
    if (len === 10) {
      hint.textContent = 'Terdeteksi format NIM Mahasiswa (10 digit).';
      hint.className = 'mt-1.5 text-[11px] font-bold text-emerald-600';
    } else if (len === 6) {
      hint.textContent = 'Terdeteksi format NIP Dosen / Admin / Super Admin (6 digit).';
      hint.className = 'mt-1.5 text-[11px] font-bold text-emerald-600';
    } else if (len > 0) {
      hint.textContent = `Jumlah digit saat ini: ${len} (harus tepat 6 digit NIP atau 10 digit NIM).`;
      hint.className = 'mt-1.5 text-[11px] font-semibold text-amber-600';
    } else {
      hint.textContent = 'Ketik tepat 10 digit NIM Mahasiswa atau 6 digit NIP Dosen/Admin.';
      hint.className = 'mt-1.5 text-[11px] font-semibold text-slate-400';
    }
  }
</script>
</body>
</html>
