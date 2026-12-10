<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'Atur Ulang Kata Sandi | SIPKM-DKKA') ?></title>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
</head>
<body class="min-h-screen bg-[#FAF8F5] flex items-center justify-center p-4">
  <div class="max-w-lg w-full bg-white rounded-3xl shadow-xl border border-slate-200 p-8 space-y-6">
    <div>
      <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[11px] font-extrabold">Token HMAC Terverifikasi</span>
      <h1 class="text-xl font-extrabold text-[#112250] mt-2">Buat Kata Sandi Baru</h1>
      <p class="text-xs text-slate-500 mt-1">Akun: <strong><?= esc($user['namaLengkap']) ?></strong> (<?= esc($user['email']) ?>)</p>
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
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Kata Sandi Baru</label>
        <div class="relative">
          <input type="password" id="resetNewPw" name="password_baru" required
                 placeholder="Minimal 8 karakter dengan kapital, angka & simbol"
                 class="w-full px-4 py-3 pr-12 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
          <button type="button" onclick="togglePasswordVisibility('resetNewPw', this)" class="absolute right-3.5 top-3 text-slate-400 hover:text-[#112250]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <div class="mt-2 grid grid-cols-2 gap-1.5 text-[11px] text-slate-400">
          <span id="rstpw-len"><span data-dot>○</span> Minimal 8 karakter</span>
          <span id="rstpw-upper"><span data-dot>○</span> Minimal 1 huruf kapital</span>
          <span id="rstpw-num"><span data-dot>○</span> Minimal 1 angka (0-9)</span>
          <span id="rstpw-sym"><span data-dot>○</span> Minimal 1 simbol khusus</span>
        </div>
      </div>
      <button type="submit" class="w-full py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition">
        Simpan Kata Sandi Baru
      </button>
    </form>
  </div>
<script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
<script>bindPasswordChecklist('resetNewPw', 'rstpw');</script>
</body>
</html>
