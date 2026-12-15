<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php if ($selectedTab !== 'substansi'): ?>
<!-- PANEL 1: TEMPLATE ADMINISTRASI (TANPA VALIDASI BOBOT 100%) -->
<form action="<?= base_url($panelPrefix . '/template/simpan-administrasi') ?>" method="post" class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5">
  <?= csrf_field() ?>
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
    <div>
      <h2 class="text-base font-extrabold text-[#112250]">Formulir Evaluasi Administrasi PKM (Universitas Budi Luhur)</h2>
      <p class="text-xs text-slate-500 mt-0.5">Tidak menggunakan bobot persentase; seluruh teks aspek tidak boleh kosong.</p>
    </div>
    <div class="flex items-center gap-2">
      <label class="text-xs font-bold text-slate-600">Tahun Berlaku</label>
      <input type="tel" maxlength="4" name="tahunBerlaku" value="<?= esc($adminRecord['tahunBerlaku'] ?? date('Y')) ?>" class="w-20 px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-center">
    </div>
  </div>

  <div id="adminAspekRows" class="space-y-2.5">
    <?php foreach ($adminAspek as $idx => $a): ?>
      <div class="flex items-center gap-2.5 admin-aspek-row">
        <span class="w-8 h-8 rounded-lg bg-[#FAF8F5] border border-slate-200 flex items-center justify-center text-xs font-bold text-[#112250] row-num"><?= $idx + 1 ?></span>
        <input type="text" name="aspek[]" value="<?= esc($a['aspek']) ?>" required class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold text-slate-800 focus:ring-2 focus:ring-[#112250] outline-none">
        <button type="button" onclick="removeAspekRow(this)" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100" title="Hapus Aspek">&times;</button>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-100">
    <button type="button" onclick="addAspekRow()" class="px-4 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-bold text-[#112250] hover:border-[#112250]">
      + Tambah Butir Aspek
    </button>
    <button type="submit" class="px-6 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] shadow-sm">
      Simpan Template Administrasi
    </button>
  </div>
</form>

<?php else: ?>
<!-- PANEL 2: TEMPLATE SUBSTANSI PER JENIS PKM (DAFTAR SKEMA VERTIKAL KE BAWAH + EDITOR RUBRIK) -->
<?php
$curData  = $substansiMap[$selectedPkm] ?? null;
$curItems = $curData['items'] ?? [['kriteria' => 'Kreativitas & Inovasi Gagasan', 'bobot' => 50], ['kriteria' => 'Metode & Pelaksanaan Program', 'bobot' => 50]];
?>
<div class="grid lg:grid-cols-12 gap-5 items-start">
  <!-- DAFTAR SKEMA PKM VERTIKAL KE BAWAH -->
  <div class="lg:col-span-4 xl:col-span-3 bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-2">
    <div class="px-1 pb-2 border-b border-slate-100 flex items-center justify-between">
      <p class="text-[11px] font-extrabold uppercase tracking-wider text-slate-500">Daftar Skema PKM</p>
      <span class="text-[11px] font-bold text-[#3C507D]"><?= count($pkmList) ?> Skema</span>
    </div>

    <div class="flex flex-col space-y-1.5">
      <?php foreach ($pkmList as $pkm):
        $hasTpl = isset($substansiMap[$pkm]);
        $active = $selectedPkm === $pkm;
      ?>
        <a href="<?= base_url($panelPrefix . '/template?tab=substansi&pkm=' . urlencode($pkm)) ?>"
           class="flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl border transition <?= $active ? 'bg-[#112250] text-white border-[#112250] shadow-sm' : 'bg-[#FAF8F5]/60 text-slate-700 border-slate-200/80 hover:border-[#112250] hover:bg-white' ?>">
          <span class="text-xs font-extrabold"><?= esc($pkm) ?></span>
          <span class="text-[11px] font-semibold <?= $active ? 'text-[#E0C58F]' : 'text-slate-400' ?>">
            <?= $hasTpl ? count($substansiMap[$pkm]['items']) . ' Kriteria' : 'Baru' ?>
          </span>
        </a>
      <?php endforeach; ?>
    </div>

    <button type="button" onclick="document.getElementById('modalNewPkmScheme').classList.remove('hidden')"
            class="w-full mt-2 px-3.5 py-2.5 rounded-xl border-2 border-dashed border-[#3C507D]/40 bg-[#FAF8F5] text-[#112250] text-xs font-extrabold hover:border-[#112250] transition">
      + Tambah Skema PKM
    </button>
  </div>

  <!-- EDITOR RUBRIK SUBSTANSI -->
  <form id="formSubstansiTpl" action="<?= base_url($panelPrefix . '/template/simpan-substansi') ?>" method="post" class="lg:col-span-8 xl:col-span-9 bg-white rounded-2xl border border-slate-200/80 p-6 shadow-xs space-y-5">
  <?= csrf_field() ?>
  <input type="hidden" name="jenisPKM" value="<?= esc($selectedPkm) ?>">
  <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
    <div>
      <h2 class="text-base font-extrabold text-[#112250]">Rubrik Substansi: <?= esc($selectedPkm) ?></h2>
      <p class="text-xs text-slate-500 mt-0.5">Jumlah total bobot seluruh kriteria wajib tepat <strong>100%</strong> agar dapat disimpan.</p>
    </div>
    <div class="flex items-center gap-3">
      <span id="totalBobotBadge" class="px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-700">Total Bobot: 100%</span>
      <input type="tel" maxlength="4" name="tahunBerlaku" value="<?= esc($curData['tahunBerlaku'] ?? date('Y')) ?>" class="w-20 px-3 py-1.5 rounded-xl border border-slate-200 text-xs font-bold text-center">
    </div>
  </div>

  <div id="substansiRows" class="space-y-3">
    <?php foreach ($curItems as $idx => $item): ?>
      <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 substansi-row">
        <span class="w-8 h-9 rounded-lg bg-[#FAF8F5] border border-slate-200 flex items-center justify-center text-xs font-bold text-[#112250] row-num"><?= $idx + 1 ?></span>
        <input type="text" name="kriteria[]" value="<?= esc($item['kriteria']) ?>" required placeholder="Nama kriteria penilaian..." class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
        <div class="flex items-center gap-2">
          <div class="relative w-28">
            <input type="number" name="bobot[]" value="<?= (int) $item['bobot'] ?>" min="1" max="100" required oninput="recalcSubstansiBobot()" class="w-full px-3 py-2 pr-7 rounded-xl border border-slate-200 text-xs font-bold text-[#112250] bobot-input">
            <span class="absolute right-3 top-2 text-xs font-bold text-slate-400">%</span>
          </div>
          <button type="button" onclick="removeSubstansiRow(this)" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100">&times;</button>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <div class="flex flex-wrap items-center justify-between gap-3 pt-4 border-t border-slate-100">
    <button type="button" onclick="addSubstansiRow()" class="px-4 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-bold text-[#112250] hover:border-[#112250]">
      + Tambah Kriteria Substansi
    </button>
    <button id="btnSaveSubstansi" type="submit" class="px-6 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] shadow-sm disabled:opacity-50">
      Simpan Rubrik <?= esc($selectedPkm) ?>
    </button>
  </div>
</form>
</div>

<!-- MODAL TAMBAH SKEMA PKM BARU -->
<div id="modalNewPkmScheme" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#112250]/60 p-4 flex">
  <div class="bg-white rounded-2xl max-w-sm w-full p-6 shadow-2xl space-y-4">
    <h3 class="text-sm font-extrabold text-[#112250]">Tambah Kartu Skema PKM Baru</h3>
    <p class="text-xs text-slate-500">Masukkan kode jenis PKM (misal: PKM-KTI) untuk langsung menyiapkan rubrik substansinya.</p>
    <input type="text" id="newPkmCodeInput" placeholder="PKM-XXX" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm uppercase font-bold outline-none focus:ring-2 focus:ring-[#112250]">
    <div class="flex justify-end gap-2">
      <button type="button" onclick="document.getElementById('modalNewPkmScheme').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600">Batal</button>
      <button type="button" onclick="goNewPkmScheme()" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#112250] text-white">Buat Rubrik</button>
    </div>
  </div>
</div>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function addAspekRow() {
    const container = document.getElementById('adminAspekRows');
    if (!container) return;
    const num = container.children.length + 1;
    const div = document.createElement('div');
    div.className = 'flex items-center gap-2.5 admin-aspek-row';
    div.innerHTML = `
      <span class="w-8 h-8 rounded-lg bg-[#FAF8F5] border border-slate-200 flex items-center justify-center text-xs font-bold text-[#112250] row-num">${num}</span>
      <input type="text" name="aspek[]" required placeholder="Tulis aspek kesalahan administrasi baru..." class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
      <button type="button" onclick="removeAspekRow(this)" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100">&times;</button>
    `;
    container.appendChild(div);
  }
  function removeAspekRow(btn) {
    const container = document.getElementById('adminAspekRows');
    if (container.children.length <= 1) return alert('Minimal 1 aspek wajib tersedia.');
    btn.closest('.admin-aspek-row').remove();
    container.querySelectorAll('.row-num').forEach((el, i) => { el.textContent = i + 1; });
  }

  function addSubstansiRow() {
    const container = document.getElementById('substansiRows');
    if (!container) return;
    const num = container.children.length + 1;
    const div = document.createElement('div');
    div.className = 'flex flex-col sm:flex-row items-stretch sm:items-center gap-2.5 substansi-row';
    div.innerHTML = `
      <span class="w-8 h-9 rounded-lg bg-[#FAF8F5] border border-slate-200 flex items-center justify-center text-xs font-bold text-[#112250] row-num">${num}</span>
      <input type="text" name="kriteria[]" required placeholder="Nama kriteria penilaian..." class="flex-1 px-3.5 py-2 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
      <div class="flex items-center gap-2">
        <div class="relative w-28">
          <input type="number" name="bobot[]" value="10" min="1" max="100" required oninput="recalcSubstansiBobot()" class="w-full px-3 py-2 pr-7 rounded-xl border border-slate-200 text-xs font-bold text-[#112250] bobot-input">
          <span class="absolute right-3 top-2 text-xs font-bold text-slate-400">%</span>
        </div>
        <button type="button" onclick="removeSubstansiRow(this)" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100">&times;</button>
      </div>
    `;
    container.appendChild(div);
    recalcSubstansiBobot();
  }
  function removeSubstansiRow(btn) {
    const container = document.getElementById('substansiRows');
    if (container.children.length <= 1) return alert('Minimal 1 kriteria wajib tersedia.');
    btn.closest('.substansi-row').remove();
    container.querySelectorAll('.row-num').forEach((el, i) => { el.textContent = i + 1; });
    recalcSubstansiBobot();
  }
  function recalcSubstansiBobot() {
    const badge = document.getElementById('totalBobotBadge');
    const saveBtn = document.getElementById('btnSaveSubstansi');
    if (!badge || !saveBtn) return;
    let total = 0;
    document.querySelectorAll('.bobot-input').forEach((inp) => { total += parseInt(inp.value || '0', 10); });
    badge.textContent = `Total Bobot: ${total}%`;
    const ok = total === 100;
    badge.className = ok
      ? 'px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-emerald-100 text-emerald-700'
      : 'px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-rose-100 text-rose-700';
    saveBtn.disabled = !ok;
  }
  function goNewPkmScheme() {
    const code = (document.getElementById('newPkmCodeInput').value || '').trim().toUpperCase();
    if (!code) return alert('Masukkan kode jenis PKM.');
    window.location.href = `<?= base_url($panelPrefix . '/template?tab=substansi&pkm=') ?>${encodeURIComponent(code)}`;
  }
  recalcSubstansiBobot();
</script>
<?= $this->endSection() ?>
