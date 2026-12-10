<?php use App\Libraries\SipkmHelper; ?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="grid lg:grid-cols-12 gap-6">
  <!-- FORM PENDAFTARAN KELOMPOK -->
  <form id="formBuatKelompok" action="<?= base_url('mahasiswa/kelompok/buat') ?>" method="post" class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
    <?= csrf_field() ?>

    <div class="pb-4 border-b border-slate-100">
      <h2 class="text-base font-extrabold text-[#112250]">Form Pembentukan Kelompok PKM</h2>
      <p class="text-xs text-slate-500 mt-0.5">Ketua & Anggota dipilih dari mahasiswa yang sudah memiliki akun aktif & belum berkelompok. Peran Ketua/Anggota dipisahkan otomatis saat submit.</p>
    </div>

    <div class="grid sm:grid-cols-3 gap-4">
      <div class="sm:col-span-2">
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Nama Kelompok / Tim</label>
        <input type="text" name="namaKelompok" value="<?= esc(old('namaKelompok')) ?>" required maxlength="50"
               placeholder="Contoh: Tim Innovate UBL"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:ring-2 focus:ring-[#112250] outline-none">
      </div>
      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Tahun Periode</label>
        <input type="tel" maxlength="4" name="tahunPeriode" value="<?= esc(old('tahunPeriode', date('Y'))) ?>" required
               oninput="this.value=this.value.replace(/\D/g,'')"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-bold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
      </div>
    </div>

    <div>
      <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5">Pilih Dosen Pembimbing (Tersedia Kuota)</label>
      <select name="idPembimbing" required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
        <option value="">-- Pilih Dosen Pembimbing --</option>
        <?php foreach ($daftarPembimbing as $p): ?>
          <option value="<?= (int) $p['idUser'] ?>" <?= $p['sisa_kuota'] <= 0 ? 'disabled' : '' ?>>
            <?= esc($p['namaLengkap']) ?> (NIP <?= esc($p['nip']) ?>) — Sisa Kuota: <?= (int) $p['sisa_kuota'] ?>/<?= (int) $p['kuotaBimbingan'] ?>
            <?= $p['sisa_kuota'] <= 0 ? ' [Penuh]' : '' ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <!-- KETUA KELOMPOK (AUTOCOMPLETE + KETIK MANUAL) -->
    <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 space-y-2 relative">
      <div class="flex items-center justify-between">
        <label class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">Ketua Kelompok (1 Orang · Akses Penuh)</label>
        <span class="px-2 py-0.5 rounded-full bg-[#112250] text-[#E0C58F] text-[10px] font-bold">Role &rarr; Ketua</span>
      </div>
      <input type="text" id="ketuaSearchInput" name="ketua_nim" value="<?= esc(old('ketua_nim', $user['namaLengkap'] . ' (' . $user['nim'] . ' - ' . $user['programStudi'] . ')')) ?>" required
             autocomplete="off" placeholder="Ketik Nama atau 10 digit NIM Ketua..."
             oninput="handleStudentSearch(this, 'ketuaSuggestions')"
             class="w-full px-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
      <div id="ketuaSuggestions" class="hidden absolute z-20 left-4 right-4 bg-white border border-slate-200 rounded-xl shadow-lg max-h-48 overflow-y-auto"></div>
    </div>

    <!-- ANGGOTA KELOMPOK (2 - 4 ORANG) -->
    <div class="space-y-3">
      <div class="flex items-center justify-between">
        <label class="text-xs font-extrabold uppercase tracking-wider text-slate-600">Anggota Kelompok (2 s.d. 4 Orang · Mode Pantau)</label>
        <button type="button" id="btnAddAnggotaSlot" onclick="addMemberSlot()" class="px-3 py-1.5 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F]">
          + Tambah Slot Anggota (Maks 4)
        </button>
      </div>

      <div id="anggotaSlotsContainer" class="space-y-3">
        <?php for ($i = 1; $i <= 2; $i++): ?>
          <div class="relative p-3.5 rounded-2xl bg-[#FAF8F5] border border-slate-200 member-slot">
            <div class="flex items-center justify-between mb-1.5">
              <span class="text-[11px] font-bold text-[#3C507D] slot-title">Anggota #<?= $i ?> <?= $i <= 2 ? '(Wajib)' : '(Opsional)' ?></span>
            </div>
            <input type="text" name="anggota_nim[]" required autocomplete="off"
                   placeholder="Ketik Nama atau 10 digit NIM mahasiswa belum berkelompok..."
                   oninput="handleStudentSearch(this, null)"
                   class="member-input w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
            <div class="suggestions-box hidden absolute z-20 left-3.5 right-3.5 bg-white border border-slate-200 rounded-xl shadow-lg max-h-48 overflow-y-auto"></div>
          </div>
        <?php endfor; ?>
      </div>
    </div>

    <div class="pt-2 flex justify-end">
      <button type="submit" id="btnSubmitKelompok" class="px-6 py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition shadow-lg">
        Daftarkan & Kunci Kelompok PKM
      </button>
    </div>
  </form>

  <!-- PANEL PANDUAN & VALIDATOR KOMPOSISI LIVE -->
  <div class="lg:col-span-4 space-y-5">
    <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
      <h3 class="text-sm font-extrabold text-[#112250]">Validasi Komposisi Tim (Live)</h3>
      <div class="space-y-2.5 text-xs">
        <div id="ruleTeamSize" class="p-3 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-600">
          1. Total Tim: 3–5 Orang (1 Ketua + 2–4 Anggota)
        </div>
        <div id="ruleProdi" class="p-3 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-600">
          2. Lintas Prodi: Minimal 2 Program Studi berbeda
        </div>
        <div id="ruleAngkatan" class="p-3 rounded-xl bg-slate-50 border border-slate-200 font-semibold text-slate-600">
          3. Batas Angkatan: Maksimal 2 orang dari tahun masuk sama
        </div>
      </div>
      <div class="pt-3 border-t border-slate-100">
        <p class="text-[11px] font-bold uppercase tracking-wider text-slate-400 mb-2">Mahasiswa Siap Diajak (Bebas)</p>
        <div class="max-h-56 overflow-y-auto space-y-1.5 pr-1">
          <?php foreach ($freeStudents as $fs): ?>
            <div class="p-2 rounded-xl bg-[#FAF8F5] border border-slate-200/70 text-[11px]">
              <p class="font-bold text-[#112250]"><?= esc($fs['namaLengkap']) ?></p>
              <p class="text-slate-500 font-mono"><?= esc($fs['nim']) ?> · <?= esc($fs['programStudi']) ?></p>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  const FREE_STUDENTS = <?= json_encode(array_map(function ($s) {
    $p = SipkmHelper::parseNimUbl((string) $s['nim']);
    return [
      'idUser' => (int) $s['idUser'],
      'nim' => $s['nim'],
      'namaLengkap' => $s['namaLengkap'],
      'programStudi' => $s['programStudi'] ?: ($p['programStudi'] ?? '-'),
      'angkatan' => $p['angkatan'] ?? ('20' . substr((string) $s['nim'], 0, 2)),
    ];
  }, $freeStudents)) ?>;

  function addMemberSlot() {
    const container = document.getElementById('anggotaSlotsContainer');
    if (container.children.length >= 4) {
      return alert('Maksimal 4 Anggota (+ 1 Ketua = 5 orang per kelompok).');
    }
    const idx = container.children.length + 1;
    const div = document.createElement('div');
    div.className = 'relative p-3.5 rounded-2xl bg-[#FAF8F5] border border-slate-200 member-slot';
    div.innerHTML = `
      <div class="flex items-center justify-between mb-1.5">
        <span class="text-[11px] font-bold text-[#3C507D] slot-title">Anggota #${idx} (Tambahan)</span>
        <button type="button" onclick="this.closest('.member-slot').remove(); updateLiveComposition();" class="text-xs font-bold text-rose-600 hover:underline">Hapus Slot</button>
      </div>
      <input type="text" name="anggota_nim[]" autocomplete="off"
             placeholder="Ketik Nama atau 10 digit NIM mahasiswa belum berkelompok..."
             oninput="handleStudentSearch(this, null)"
             class="member-input w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
      <div class="suggestions-box hidden absolute z-20 left-3.5 right-3.5 bg-white border border-slate-200 rounded-xl shadow-lg max-h-48 overflow-y-auto"></div>
    `;
    container.appendChild(div);
  }

  function handleStudentSearch(inputEl, explicitBoxId) {
    const box = explicitBoxId
      ? document.getElementById(explicitBoxId)
      : inputEl.parentElement.querySelector('.suggestions-box');
    const q = (inputEl.value || '').trim().toLowerCase();

    updateLiveComposition();

    if (!box) return;
    if (q.length < 1) {
      box.classList.add('hidden');
      box.innerHTML = '';
      return;
    }

    const matches = FREE_STUDENTS.filter((s) =>
      s.namaLengkap.toLowerCase().includes(q) || s.nim.includes(q) || s.programStudi.toLowerCase().includes(q)
    ).slice(0, 8);

    if (matches.length === 0) {
      box.innerHTML = '<div class="p-3 text-[11px] font-semibold text-rose-600">Tidak ada akun mahasiswa bebas yang cocok.</div>';
      box.classList.remove('hidden');
      return;
    }

    box.innerHTML = matches.map((s) => `
      <button type="button" onclick="pickStudent(this, '${s.namaLengkap.replace(/'/g, '')} (${s.nim} - ${s.programStudi.replace(/'/g, '')})')"
              class="w-full text-left px-3.5 py-2 hover:bg-[#FAF8F5] border-b border-slate-100 last:border-0 text-xs">
        <span class="font-bold text-[#112250]">${s.namaLengkap}</span>
        <span class="text-slate-500 font-mono"> · ${s.nim}</span>
        <span class="block text-[10px] text-[#3C507D]">${s.programStudi} (Angkatan ${s.angkatan})</span>
      </button>
    `).join('');
    box.classList.remove('hidden');
  }

  function pickStudent(btn, label) {
    const wrapper = btn.closest('.relative');
    const inp = wrapper.querySelector('input');
    const box = wrapper.querySelector('div[id], .suggestions-box');
    if (inp) inp.value = label;
    if (box) box.classList.add('hidden');
    updateLiveComposition();
  }

  document.addEventListener('click', (e) => {
    if (!e.target.closest('.relative')) {
      document.querySelectorAll('#ketuaSuggestions, .suggestions-box').forEach((b) => b.classList.add('hidden'));
    }
  });

  function resolveFromInputVal(val) {
    const v = (val || '').trim();
    if (!v) return null;
    const nimMatch = v.match(/\b(\d{10})\b/);
    if (nimMatch) {
      return FREE_STUDENTS.find((s) => s.nim === nimMatch[1]) || null;
    }
    return FREE_STUDENTS.find((s) => s.namaLengkap.toLowerCase() === v.toLowerCase()) || null;
  }

  function updateLiveComposition() {
    const inputs = [document.getElementById('ketuaSearchInput'), ...document.querySelectorAll('.member-input')];
    const resolved = [];
    const seen = new Set();

    inputs.forEach((inp) => {
      if (!inp) return;
      const st = resolveFromInputVal(inp.value);
      if (st && !seen.has(st.idUser)) {
        seen.add(st.idUser);
        resolved.push(st);
      }
    });

    const prodiSet = new Set(resolved.map((s) => s.programStudi));
    const angCounts = {};
    resolved.forEach((s) => { angCounts[s.angkatan] = (angCounts[s.angkatan] || 0) + 1; });
    const maxAng = Object.values(angCounts).reduce((a, b) => Math.max(a, b), 0);

    const setBadge = (id, ok, text) => {
      const el = document.getElementById(id);
      if (!el) return;
      el.textContent = text;
      el.className = ok
        ? 'p-3 rounded-xl bg-emerald-50 border border-emerald-200 font-bold text-emerald-700'
        : 'p-3 rounded-xl bg-amber-50 border border-amber-200 font-semibold text-amber-800';
    };

    const okSize = resolved.length >= 3 && resolved.length <= 5;
    const okProdi = prodiSet.size >= 2;
    const okAng = maxAng <= 2 && resolved.length >= 1;

    setBadge('ruleTeamSize', okSize, `1. Total Tim Valid: ${resolved.length} / 3–5 Orang`);
    setBadge('ruleProdi', okProdi, `2. Sebaran Prodi: ${prodiSet.size} Program Studi (Min. 2)`);
    setBadge('ruleAngkatan', okAng && maxAng > 0, `3. Maks. Seangkatan: ${maxAng} / 2 Orang`);
  }

  updateLiveComposition();
</script>
<?= $this->endSection() ?>
