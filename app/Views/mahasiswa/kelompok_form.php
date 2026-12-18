<?php use App\Libraries\SipkmHelper; ?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="grid lg:grid-cols-12 gap-6 items-start">
  <!-- FORM PENDAFTARAN KELOMPOK -->
  <form id="formBuatKelompok" action="<?= base_url('mahasiswa/kelompok/buat') ?>" method="post"
        class="lg:col-span-8 bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
    <?= csrf_field() ?>

    <!-- HEADER KARTU -->
    <div class="px-6 sm:px-8 py-5 bg-gradient-to-r from-[#112250] to-[#1E356E] text-white flex items-center gap-4">
      <div class="w-11 h-11 rounded-2xl bg-[#E0C58F]/20 border border-[#E0C58F]/40 flex items-center justify-center shrink-0">
        <svg class="w-5 h-5 text-[#E0C58F]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
          <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>
      </div>
      <div class="min-w-0">
        <h2 class="text-base font-extrabold tracking-tight">Form Pembentukan Kelompok PKM</h2>
        <p class="text-xs text-slate-200/90 mt-0.5">Pilih mahasiswa aktif yang belum berkelompok. Peran Ketua &amp; Anggota dikunci otomatis saat submit.</p>
      </div>
    </div>

    <div class="p-6 sm:p-8 space-y-7">
      <!-- LANGKAH 1: IDENTITAS TIM & PEMBIMBING -->
      <section class="space-y-4">
        <div class="flex items-center gap-2.5">
          <span class="w-6 h-6 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-extrabold flex items-center justify-center shrink-0">1</span>
          <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">Identitas Tim &amp; Dosen Pembimbing</h3>
        </div>

        <div class="grid sm:grid-cols-12 gap-4">
          <div class="sm:col-span-8">
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nama Kelompok / Tim</label>
            <input type="text" name="namaKelompok" value="<?= esc(old('namaKelompok')) ?>" required maxlength="50"
                   placeholder="Contoh: Tim Innovate UBL"
                   class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:border-[#112250] focus:ring-2 focus:ring-[#112250]/15 outline-none transition">
          </div>
          <div class="sm:col-span-4">
            <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Tahun Periode</label>
            <input type="tel" maxlength="4" name="tahunPeriode" value="<?= esc(old('tahunPeriode', date('Y'))) ?>" required
                   oninput="this.value=this.value.replace(/\D/g,'')"
                   class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-bold text-[#112250] focus:bg-white focus:border-[#112250] focus:ring-2 focus:ring-[#112250]/15 outline-none transition">
          </div>
        </div>

        <div>
          <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Pilih Dosen Pembimbing (Tersedia Kuota)</label>
          <select name="idPembimbing" required
                  class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] focus:bg-white focus:border-[#112250] focus:ring-2 focus:ring-[#112250]/15 outline-none transition">
            <option value="">-- Pilih Dosen Pembimbing --</option>
            <?php foreach ($daftarPembimbing as $p): ?>
              <option value="<?= (int) $p['idUser'] ?>" <?= $p['sisa_kuota'] <= 0 ? 'disabled' : '' ?>>
                <?= esc($p['namaLengkap']) ?> (NIP <?= esc($p['nip']) ?>) — Sisa Kuota: <?= (int) $p['sisa_kuota'] ?>/<?= (int) $p['kuotaBimbingan'] ?>
                <?= $p['sisa_kuota'] <= 0 ? ' [Penuh]' : '' ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </section>

      <hr class="border-slate-100">

      <!-- LANGKAH 2: KETUA KELOMPOK -->
      <section class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <div class="flex items-center gap-2.5">
            <span class="w-6 h-6 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-extrabold flex items-center justify-center shrink-0">2</span>
            <div>
              <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">Ketua Kelompok</h3>
              <p class="text-[11px] text-slate-500">1 Orang · Akses penuh pengajuan proposal &amp; logbook</p>
            </div>
          </div>
          <span class="px-2.5 py-1 rounded-full bg-[#112250] text-[#E0C58F] text-[10px] font-extrabold tracking-wide whitespace-nowrap">Role &rarr; Ketua</span>
        </div>

        <div class="p-4 rounded-2xl bg-gradient-to-br from-[#FAF8F5] to-white border border-[#112250]/20 space-y-2 relative">
          <div class="relative">
            <span class="pointer-events-none absolute inset-y-0 left-3.5 flex items-center text-slate-400">
              <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z" />
              </svg>
            </span>
            <input type="text" id="ketuaSearchInput" name="ketua_nim"
                   value="<?= esc(old('ketua_nim', $user['namaLengkap'] . ' (' . $user['nim'] . ' - ' . $user['programStudi'] . ')')) ?>"
                   required autocomplete="off" placeholder="Ketik Nama atau 10 digit NIM Ketua..."
                   oninput="handleStudentSearch(this, 'ketuaSuggestions')"
                   class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-[#112250] outline-none focus:border-[#112250] focus:ring-2 focus:ring-[#112250]/15 transition">
          </div>
          <div id="ketuaMeta" class="text-[11px] text-slate-500 flex flex-wrap items-center gap-1.5"></div>
          <div id="ketuaSuggestions" class="hidden absolute z-30 left-4 right-4 top-[3.7rem] bg-white border border-slate-200 rounded-2xl shadow-xl max-h-52 overflow-y-auto"></div>
        </div>
      </section>

      <hr class="border-slate-100">

      <!-- LANGKAH 3: ANGGOTA KELOMPOK -->
      <section class="space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
          <div class="flex items-center gap-2.5">
            <span class="w-6 h-6 rounded-full bg-[#112250] text-[#E0C58F] text-xs font-extrabold flex items-center justify-center shrink-0">3</span>
            <div>
              <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">Anggota Kelompok</h3>
              <p class="text-[11px] text-slate-500">2 s.d. 4 Orang · Mode Pantau (Read-Only)</p>
            </div>
          </div>
          <button type="button" id="btnAddAnggotaSlot" onclick="addMemberSlot()"
                  class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#E0C58F]/35 border border-[#E0C58F] text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F]/60 transition whitespace-nowrap shrink-0">
            <span>+ Tambah Anggota</span>
            <span id="slotCounterBadge" class="px-1.5 py-0.5 rounded-md bg-white/80 text-[10px] font-extrabold text-[#112250]">2/4</span>
          </button>
        </div>

        <div id="anggotaSlotsContainer" class="space-y-3">
          <?php for ($i = 1; $i <= 2; $i++): ?>
            <div class="relative p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200/90 hover:border-slate-300 transition member-slot">
              <div class="flex items-center justify-between gap-2 mb-2">
                <div class="flex items-center gap-2">
                  <span class="w-5 h-5 rounded-md bg-[#3C507D]/10 text-[#3C507D] text-[10px] font-extrabold flex items-center justify-center slot-num"><?= $i ?></span>
                  <span class="text-xs font-bold text-[#112250] slot-title">Anggota #<?= $i ?></span>
                  <span class="px-2 py-0.5 rounded-full bg-slate-200/80 text-slate-600 text-[10px] font-bold">Wajib</span>
                </div>
                <span class="member-meta text-[11px] text-slate-400"></span>
              </div>
              <input type="text" name="anggota_nim[]" required autocomplete="off"
                     placeholder="Ketik Nama atau 10 digit NIM mahasiswa belum berkelompok..."
                     oninput="handleStudentSearch(this, null)"
                     class="member-input w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-[#112250] outline-none focus:border-[#112250] focus:ring-2 focus:ring-[#112250]/15 transition">
              <div class="suggestions-box hidden absolute z-30 left-4 right-4 bg-white border border-slate-200 rounded-2xl shadow-xl max-h-52 overflow-y-auto mt-1"></div>
            </div>
          <?php endfor; ?>
        </div>
      </section>

      <!-- FOOTER AKSI -->
      <div class="pt-5 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <p class="text-[11px] text-slate-500 flex items-center gap-1.5">
          <svg class="w-4 h-4 text-amber-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
          </svg>
          <span>Susunan tim akan langsung dikunci setelah didaftarkan.</span>
        </p>
        <button type="submit" id="btnSubmitKelompok"
                class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] transition shadow-md whitespace-nowrap">
          <span>Daftarkan &amp; Kunci Kelompok PKM</span>
          <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" />
          </svg>
        </button>
      </div>
    </div>
  </form>

  <!-- PANEL KANAN: VALIDATOR LIVE & DAFTAR MAHASISWA SIAP DIAJAK -->
  <div class="lg:col-span-4 space-y-5 lg:sticky lg:top-6">
    <!-- KARTU VALIDASI LIVE -->
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-3.5">
      <div class="flex items-center justify-between gap-2">
        <h3 class="text-sm font-extrabold text-[#112250]">Validasi Komposisi Tim (Live)</h3>
        <span id="overallStatusBadge" class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold whitespace-nowrap">0/3 Syarat</span>
      </div>

      <div class="space-y-2 text-xs">
        <div id="ruleTeamSize" class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-2.5">
          <span class="rule-icon mt-0.5 shrink-0">•</span>
          <div class="min-w-0">
            <p class="font-bold leading-snug rule-title">Total Tim: 3–5 Orang</p>
            <p class="text-[11px] opacity-80 rule-sub">1 Ketua + 2–4 Anggota</p>
          </div>
        </div>
        <div id="ruleProdi" class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-2.5">
          <span class="rule-icon mt-0.5 shrink-0">•</span>
          <div class="min-w-0">
            <p class="font-bold leading-snug rule-title">Lintas Prodi: Min. 2 Prodi</p>
            <p class="text-[11px] opacity-80 rule-sub">Minimal 2 Program Studi berbeda</p>
          </div>
        </div>
        <div id="ruleAngkatan" class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-start gap-2.5">
          <span class="rule-icon mt-0.5 shrink-0">•</span>
          <div class="min-w-0">
            <p class="font-bold leading-snug rule-title">Batas Angkatan: Maks. 2 Orang</p>
            <p class="text-[11px] opacity-80 rule-sub">Maksimal 2 orang per tahun masuk</p>
          </div>
        </div>
      </div>
    </div>

    <!-- KARTU DAFTAR SELURUH MAHASISWA (BEBAS & SUDAH BERKELOMPOK) -->
    <?php
    $allStudentList = $allStudents ?? $freeStudents;
    $takenCount     = max(0, count($allStudentList) - count($freeStudents));
    ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 p-5 shadow-xs space-y-3">
      <div class="flex items-start justify-between gap-2">
        <div>
          <h3 class="text-xs font-extrabold uppercase tracking-wider text-[#112250]">Daftar Mahasiswa Terdaftar</h3>
          <p class="text-[11px] text-slate-400">Klik <strong class="text-[#112250]">+ Pilih</strong> untuk mahasiswa bebas; yang sudah bertim tampil sebagai info.</p>
        </div>
        <div class="flex flex-col items-end gap-1 shrink-0">
          <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 text-[10px] font-extrabold whitespace-nowrap"><?= count($freeStudents) ?> Bebas</span>
          <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-500 text-[10px] font-bold whitespace-nowrap"><?= $takenCount ?> Berkelompok</span>
        </div>
      </div>

      <input type="text" id="filterFreeStudents" placeholder="Filter nama, NIM, prodi, atau tim..."
             oninput="filterFreeStudentCards()"
             class="w-full px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:bg-white focus:border-[#112250] transition">

      <div id="freeStudentList" class="max-h-80 overflow-y-auto space-y-2 pr-1">
        <?php foreach ($allStudentList as $fs):
          $parsed   = SipkmHelper::parseNimUbl((string) $fs['nim']);
          $ang      = $parsed['angkatan'] ?? ('20' . substr((string) $fs['nim'], 0, 2));
          $parts    = preg_split('/\s+/', trim((string) $fs['namaLengkap']));
          $init     = strtoupper(substr($parts[0] ?? 'M', 0, 1) . substr($parts[1] ?? '', 0, 1));
          $isTaken  = ! empty($fs['idKelompok']);
          $teamName = (string) ($fs['namaKelompok'] ?? '');
          $label    = $fs['namaLengkap'] . ' (' . $fs['nim'] . ' - ' . ($fs['programStudi'] ?: '-') . ')';
        ?>
          <div class="free-student-card p-2.5 rounded-2xl border transition flex items-center justify-between gap-2.5 <?= $isTaken ? 'bg-slate-50/90 border-slate-200/70 opacity-80' : 'bg-[#FAF8F5] border-slate-200/70 hover:border-[#112250]/30' ?>"
               data-user-id="<?= (int) $fs['idUser'] ?>"
               data-taken="<?= $isTaken ? '1' : '0' ?>"
               data-search="<?= esc(strtolower($fs['namaLengkap'] . ' ' . $fs['nim'] . ' ' . $fs['programStudi'] . ' ' . $ang . ' ' . $teamName)) ?>">
            <div class="flex items-center gap-2.5 min-w-0">
              <div class="w-8 h-8 rounded-xl <?= $isTaken ? 'bg-slate-300 text-slate-600' : 'bg-[#112250] text-[#E0C58F]' ?> text-[11px] font-extrabold flex items-center justify-center shrink-0">
                <?= esc($init) ?>
              </div>
              <div class="min-w-0">
                <p class="text-xs font-bold <?= $isTaken ? 'text-slate-600' : 'text-[#112250]' ?> truncate"><?= esc($fs['namaLengkap']) ?></p>
                <p class="text-[10px] text-slate-500 truncate">
                  <span class="font-mono"><?= esc($fs['nim']) ?></span> · <?= esc($fs['programStudi']) ?> · <?= esc($ang) ?>
                </p>
                <?php if ($isTaken && $teamName !== ''): ?>
                  <p class="text-[10px] font-semibold text-slate-400 truncate mt-0.5">Tim: <?= esc($teamName) ?></p>
                <?php endif; ?>
              </div>
            </div>
            <?php if ($isTaken): ?>
              <span class="px-2.5 py-1 rounded-lg bg-slate-200/80 text-slate-600 text-[10px] font-bold whitespace-nowrap shrink-0">
                Sudah Bertim
              </span>
            <?php else: ?>
              <button type="button"
                      data-pick-btn
                      onclick="quickAddStudent(<?= (int) $fs['idUser'] ?>, <?= esc(json_encode($label), 'attr') ?>)"
                      class="px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-[#112250] text-[11px] font-extrabold hover:bg-[#112250] hover:text-white hover:border-[#112250] transition whitespace-nowrap shrink-0">
                + Pilih
              </button>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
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

  function refreshSlotNumbers() {
    const container = document.getElementById('anggotaSlotsContainer');
    const slots = Array.from(container.querySelectorAll('.member-slot'));
    slots.forEach((slot, i) => {
      const numEl = slot.querySelector('.slot-num');
      const titleEl = slot.querySelector('.slot-title');
      if (numEl) numEl.textContent = String(i + 1);
      if (titleEl) titleEl.textContent = `Anggota #${i + 1}`;
    });
    const badge = document.getElementById('slotCounterBadge');
    if (badge) badge.textContent = `${slots.length}/4`;
    const btnAdd = document.getElementById('btnAddAnggotaSlot');
    if (btnAdd) {
      btnAdd.disabled = slots.length >= 4;
      btnAdd.classList.toggle('opacity-50', slots.length >= 4);
      btnAdd.classList.toggle('cursor-not-allowed', slots.length >= 4);
    }
  }

  function addMemberSlot(initialValue) {
    const container = document.getElementById('anggotaSlotsContainer');
    if (container.children.length >= 4) {
      alert('Maksimal 4 Anggota (+ 1 Ketua = 5 orang per kelompok).');
      return null;
    }
    const idx = container.children.length + 1;
    const div = document.createElement('div');
    div.className = 'relative p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200/90 hover:border-slate-300 transition member-slot';
    div.innerHTML = `
      <div class="flex items-center justify-between gap-2 mb-2">
        <div class="flex items-center gap-2">
          <span class="w-5 h-5 rounded-md bg-[#E0C58F]/40 text-[#112250] text-[10px] font-extrabold flex items-center justify-center slot-num">${idx}</span>
          <span class="text-xs font-bold text-[#112250] slot-title">Anggota #${idx}</span>
          <span class="px-2 py-0.5 rounded-full bg-[#E0C58F]/35 text-[#112250] text-[10px] font-bold">Opsional</span>
        </div>
        <div class="flex items-center gap-2">
          <span class="member-meta text-[11px] text-slate-400"></span>
          <button type="button" onclick="this.closest('.member-slot').remove(); refreshSlotNumbers(); updateLiveComposition();"
                  class="px-2 py-0.5 rounded-lg bg-rose-50 text-rose-600 text-[11px] font-bold hover:bg-rose-100 transition">Hapus</button>
        </div>
      </div>
      <input type="text" name="anggota_nim[]" autocomplete="off"
             placeholder="Ketik Nama atau 10 digit NIM mahasiswa belum berkelompok..."
             oninput="handleStudentSearch(this, null)"
             class="member-input w-full px-3.5 py-2.5 rounded-xl bg-white border border-slate-200 text-xs sm:text-sm font-semibold text-[#112250] outline-none focus:border-[#112250] focus:ring-2 focus:ring-[#112250]/15 transition">
      <div class="suggestions-box hidden absolute z-30 left-4 right-4 bg-white border border-slate-200 rounded-2xl shadow-xl max-h-52 overflow-y-auto mt-1"></div>
    `;
    container.appendChild(div);
    const inp = div.querySelector('.member-input');
    if (initialValue && inp) inp.value = initialValue;
    refreshSlotNumbers();
    updateLiveComposition();
    return inp;
  }

  function quickAddStudent(userId, label) {
    const memberInputs = Array.from(document.querySelectorAll('.member-input'));
    const emptySlot = memberInputs.find((inp) => !inp.value.trim());
    if (emptySlot) {
      emptySlot.value = label;
      emptySlot.focus();
      updateLiveComposition();
      return;
    }
    if (memberInputs.length < 4) {
      addMemberSlot(label);
    } else {
      alert('Semua 4 slot anggota sudah terisi.');
    }
  }

  function filterFreeStudentCards() {
    const q = (document.getElementById('filterFreeStudents')?.value || '').trim().toLowerCase();
    document.querySelectorAll('.free-student-card').forEach((card) => {
      const hay = card.dataset.search || '';
      card.style.display = (!q || hay.includes(q)) ? '' : 'none';
    });
  }

  function handleStudentSearch(inputEl, explicitBoxId) {
    const box = explicitBoxId
      ? document.getElementById(explicitBoxId)
      : inputEl.closest('.member-slot')?.querySelector('.suggestions-box');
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
              class="w-full text-left px-3.5 py-2.5 hover:bg-[#FAF8F5] border-b border-slate-100 last:border-0 text-xs transition">
        <span class="font-bold text-[#112250]">${s.namaLengkap}</span>
        <span class="text-slate-500 font-mono"> · ${s.nim}</span>
        <span class="block text-[10px] text-[#3C507D] mt-0.5">${s.programStudi} · Angkatan ${s.angkatan}</span>
      </button>
    `).join('');
    box.classList.remove('hidden');
  }

  function pickStudent(btn, label) {
    const wrapper = btn.closest('.member-slot') || btn.closest('.relative');
    const inp = wrapper.querySelector('input');
    const box = wrapper.querySelector('#ketuaSuggestions, .suggestions-box');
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
    const ketuaInput = document.getElementById('ketuaSearchInput');
    const memberInputs = Array.from(document.querySelectorAll('.member-input'));
    const inputs = [ketuaInput, ...memberInputs];
    const resolved = [];
    const seen = new Set();

    // Update meta chip untuk Ketua
    const ketuaMeta = document.getElementById('ketuaMeta');
    const ketuaSt = ketuaInput ? resolveFromInputVal(ketuaInput.value) : null;
    if (ketuaMeta) {
      ketuaMeta.innerHTML = ketuaSt
        ? `<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold">✓ Terverifikasi</span>
           <span>${ketuaSt.programStudi} · Angkatan ${ketuaSt.angkatan}</span>`
        : `<span class="text-amber-600 font-semibold">Ketik nama atau 10 digit NIM mahasiswa yang terdaftar</span>`;
    }

    // Update meta chip untuk tiap Anggota
    memberInputs.forEach((inp) => {
      const slot = inp.closest('.member-slot');
      const meta = slot ? slot.querySelector('.member-meta') : null;
      const st = resolveFromInputVal(inp.value);
      if (meta) {
        meta.innerHTML = st
          ? `<span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 font-bold text-[10px]">${st.programStudi} · ${st.angkatan}</span>`
          : '';
      }
    });

    inputs.forEach((inp) => {
      if (!inp) return;
      const st = resolveFromInputVal(inp.value);
      if (st && !seen.has(st.idUser)) {
        seen.add(st.idUser);
        resolved.push(st);
      }
    });

    // Tandai kartu di panel kanan yang sudah dipilih
    document.querySelectorAll('.free-student-card').forEach((card) => {
      const uid = Number(card.dataset.userId);
      const btn = card.querySelector('[data-pick-btn]');
      const isPicked = seen.has(uid);
      if (btn) {
        btn.disabled = isPicked;
        btn.textContent = isPicked ? '✓ Dipilih' : '+ Pilih';
        btn.className = isPicked
          ? 'px-2.5 py-1.5 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-[11px] font-extrabold whitespace-nowrap shrink-0 cursor-default'
          : 'px-2.5 py-1.5 rounded-lg bg-white border border-slate-200 text-[#112250] text-[11px] font-extrabold hover:bg-[#112250] hover:text-white hover:border-[#112250] transition whitespace-nowrap shrink-0';
      }
    });

    const prodiSet = new Set(resolved.map((s) => s.programStudi));
    const angCounts = {};
    resolved.forEach((s) => { angCounts[s.angkatan] = (angCounts[s.angkatan] || 0) + 1; });
    const maxAng = Object.values(angCounts).reduce((a, b) => Math.max(a, b), 0);

    const setRuleCard = (id, ok, title, sub) => {
      const el = document.getElementById(id);
      if (!el) return;
      el.className = ok
        ? 'p-3 rounded-2xl bg-emerald-50/90 border border-emerald-200 text-emerald-800 flex items-start gap-2.5 transition'
        : 'p-3 rounded-2xl bg-amber-50/90 border border-amber-200 text-amber-900 flex items-start gap-2.5 transition';
      const icon = el.querySelector('.rule-icon');
      if (icon) {
        icon.innerHTML = ok
          ? '<span class="w-5 h-5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold flex items-center justify-center">✓</span>'
          : '<span class="w-5 h-5 rounded-full bg-amber-500 text-white text-[10px] font-extrabold flex items-center justify-center">!</span>';
      }
      const t = el.querySelector('.rule-title');
      const s = el.querySelector('.rule-sub');
      if (t) t.textContent = title;
      if (s) s.textContent = sub;
    };

    const okSize = resolved.length >= 3 && resolved.length <= 5;
    const okProdi = prodiSet.size >= 2;
    const okAng = maxAng <= 2 && resolved.length >= 1;
    const passed = [okSize, okProdi, okAng].filter(Boolean).length;

    setRuleCard('ruleTeamSize', okSize, `Total Tim: ${resolved.length} / 3–5 Orang`, okSize ? 'Jumlah anggota memenuhi syarat' : 'Minimal 1 Ketua + 2 Anggota');
    setRuleCard('ruleProdi', okProdi, `Lintas Prodi: ${prodiSet.size} Program Studi`, okProdi ? 'Syarat minimal 2 prodi terpenuhi' : 'Pilih minimal 2 prodi berbeda');
    setRuleCard('ruleAngkatan', okAng, `Maks. Seangkatan: ${maxAng} / 2 Orang`, okAng ? 'Sebaran angkatan sesuai ketentuan' : 'Maksimal 2 orang dari angkatan sama');

    const overall = document.getElementById('overallStatusBadge');
    if (overall) {
      overall.textContent = passed === 3 ? '✓ Siap Daftar' : `${passed}/3 Syarat`;
      overall.className = passed === 3
        ? 'px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold whitespace-nowrap'
        : 'px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold whitespace-nowrap';
    }
  }

  refreshSlotNumbers();
  updateLiveComposition();
</script>
<?= $this->endSection() ?>
