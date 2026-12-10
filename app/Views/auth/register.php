<?php use App\Libraries\SipkmHelper; ?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Daftar Akun Mahasiswa | SIPKM-DKKA') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="min-h-screen bg-[#FAF8F5] flex items-center justify-center p-4 sm:p-6">
  <div class="max-w-5xl w-full bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden grid lg:grid-cols-12">

    <!-- PANEL KIRI INFO -->
    <div class="lg:col-span-5 relative bg-[#112250] text-white p-8 sm:p-10 flex flex-col justify-between overflow-hidden">
      <img src="<?= base_url('assets/img/hero-students.jpg') ?>" alt="Mahasiswa UBL" class="absolute inset-0 w-full h-full object-cover opacity-20">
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
            Parsing Otomatis NIM 10 Digit
          </span>
          <h1 class="text-2xl sm:text-3xl font-extrabold leading-tight">Registrasi Akun Mahasiswa PKM</h1>
          <p class="text-xs sm:text-sm text-slate-200 leading-relaxed">
            Program Studi dan Angkatan Anda terisi otomatis saat mengetik <strong>10 digit NIM Universitas Budi Luhur</strong>. Setelah masuk, Anda dapat mendaftarkan kelompok PKM (3–5 mahasiswa lintas prodi).
          </p>
        </div>

        <div class="bg-white/10 rounded-2xl p-4 border border-white/15 space-y-2 text-xs">
          <p class="font-bold text-[#E0C58F]">Contoh Format NIM 10 Digit:</p>
          <p class="text-slate-200"><code class="font-bold text-white">24</code> (Angkatan 2024) + <code class="font-bold text-white">12</code> (Sistem Informasi) + <code class="font-bold text-white">500401</code></p>
        </div>
      </div>

      <div class="relative pt-8 border-t border-white/15 flex items-center justify-between text-xs text-slate-300">
        <a href="<?= base_url('login') ?>" class="hover:text-[#E0C58F] font-semibold">&larr; Sudah Punya Akun</a>
        <a href="<?= base_url('/') ?>" class="hover:text-[#E0C58F] font-semibold">Papan Lomba</a>
      </div>
    </div>

    <!-- PANEL KANAN FORM REGISTRASI -->
    <div class="lg:col-span-7 p-8 sm:p-10">
      <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-[#112250]">Buat Akun Mahasiswa</h2>
        <p class="text-xs sm:text-sm text-slate-500 mt-1">Akun Dosen & Admin didaftarkan langsung oleh Super Admin / Admin DKKA.</p>
      </div>

      <?php if (session()->getFlashdata('error')): ?>
        <div class="mb-5 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-medium">
          <?= session()->getFlashdata('error') ?>
        </div>
      <?php endif; ?>

      <form id="registerForm" action="<?= base_url('register') ?>" method="post" class="space-y-4">
        <?= csrf_field() ?>

        <div>
          <label for="regNim" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">NIM (10 Digit Angka)</label>
          <input type="tel" inputmode="numeric" pattern="[0-9]{10}" maxlength="10"
                 id="regNim" name="nim" value="<?= esc(old('nim')) ?>" required
                 placeholder="Ketik 10 digit NIM Anda, mis. 2412500401"
                 oninput="this.value = this.value.replace(/\D/g, ''); handleNimParse(this.value)"
                 class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
          <p id="nimFeedback" class="mt-1 text-[11px] font-semibold text-slate-400">Ketik tepat 10 digit NIM untuk deteksi otomatis Program Studi & Angkatan.</p>
        </div>

        <div class="grid sm:grid-cols-3 gap-3">
          <div class="sm:col-span-2">
            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Program Studi (Otomatis)</label>
            <input type="text" id="regProdi" readonly tabindex="-1" placeholder="Terdeteksi dari NIM..."
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-bold text-[#112250] cursor-not-allowed">
          </div>
          <div>
            <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Angkatan</label>
            <input type="text" id="regAngkatan" readonly tabindex="-1" placeholder="20XX"
                   class="w-full px-4 py-2.5 rounded-xl bg-slate-100 border border-slate-200 text-sm font-bold text-[#112250] cursor-not-allowed">
          </div>
        </div>

        <div>
          <label for="regNama" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Nama Lengkap</label>
          <input type="text" id="regNama" name="namaLengkap" value="<?= esc(old('namaLengkap')) ?>" required minlength="3" maxlength="60"
                 placeholder="Nama lengkap sesuai KTM"
                 class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
        </div>

        <div>
          <label for="regEmail" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Surel Resmi (Email)</label>
          <input type="email" id="regEmail" name="email" value="<?= esc(old('email')) ?>" required maxlength="60"
                 placeholder="nama@student.budiluhur.ac.id"
                 class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
        </div>

        <div>
          <label for="regPassword" class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi</label>
          <div class="relative">
            <input type="password" id="regPassword" name="password" required
                   placeholder="Minimal 8 karakter dengan kapital, angka & simbol"
                   class="w-full px-4 py-2.5 pr-12 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
            <button type="button" onclick="togglePasswordVisibility('regPassword', this)"
                    class="absolute right-3.5 top-2.5 text-slate-400 hover:text-[#112250]">
              <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </button>
          </div>
          <div class="mt-2 grid grid-cols-2 gap-1.5 text-[11px] text-slate-400">
            <span id="regpw-len"><span data-dot>○</span> Minimal 8 karakter</span>
            <span id="regpw-upper"><span data-dot>○</span> Minimal 1 huruf kapital</span>
            <span id="regpw-num"><span data-dot>○</span> Minimal 1 angka (0-9)</span>
            <span id="regpw-sym"><span data-dot>○</span> Minimal 1 simbol khusus</span>
          </div>
        </div>

        <button id="btnRegisterSubmit" type="submit"
                class="w-full py-3.5 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition shadow-lg disabled:opacity-50 disabled:cursor-not-allowed">
          Daftar Akun Mahasiswa
        </button>
      </form>
    </div>
  </div>

<script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
<script>
  const PRODI_MAP = <?= json_encode($prodi_map ?? SipkmHelper::PRODI_MAP) ?>;
  let nimValidState = false;

  bindPasswordChecklist('regPassword', 'regpw');

  async function handleNimParse(nim) {
    const prodiEl = document.getElementById('regProdi');
    const angEl = document.getElementById('regAngkatan');
    const fb = document.getElementById('nimFeedback');
    const btn = document.getElementById('btnRegisterSubmit');

    if (nim.length < 10) {
      nimValidState = false;
      prodiEl.value = '';
      angEl.value = '';
      fb.textContent = nim.length === 0
        ? 'Ketik tepat 10 digit NIM untuk deteksi otomatis Program Studi & Angkatan.'
        : `Baru ${nim.length} dari 10 digit NIM terketik.`;
      fb.className = 'mt-1 text-[11px] font-semibold text-slate-400';
      return;
    }

    const res = await fetch(`<?= base_url('api/parse-nim') ?>?nim=${encodeURIComponent(nim)}`);
    const data = await res.json();

    if (data.valid) {
      nimValidState = true;
      prodiEl.value = data.programStudi;
      angEl.value = data.angkatan;
      fb.textContent = `NIM valid: Angkatan ${data.angkatan} · Program Studi ${data.programStudi}.`;
      fb.className = 'mt-1 text-[11px] font-bold text-emerald-600';
      btn.disabled = false;
    } else {
      nimValidState = false;
      prodiEl.value = '';
      angEl.value = '';
      fb.textContent = data.error || 'Kode Program Studi tidak dikenali di Universitas Budi Luhur.';
      fb.className = 'mt-1 text-[11px] font-bold text-rose-600';
      btn.disabled = true;
    }
  }

  document.addEventListener('DOMContentLoaded', () => {
    const cur = document.getElementById('regNim')?.value || '';
    if (cur.length === 10) handleNimParse(cur);
  });
</script>
</body>
</html>
