<?php
$routeBase = ($panelPrefix === 'superadmin') ? 'superadmin/kelola-pembimbing' : 'admin/pembimbing';
$actionBase = ($panelPrefix === 'superadmin') ? 'superadmin/pembimbing' : 'admin/pembimbing';
?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <input type="text" id="searchPembTbl" placeholder="Cari nama, NIP 6 digit, atau surel..." class="w-full sm:w-72 px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
    <button type="button" onclick="openPembModal()" class="px-4 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition shadow-xs">
      + Tambah Dosen Pembimbing
    </button>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full min-w-[740px] text-left border-collapse">
      <thead>
        <tr class="bg-[#FAF8F5] text-[11px] font-extrabold uppercase tracking-wider text-slate-500 border-b border-slate-200">
          <th class="py-3.5 px-5 whitespace-nowrap">NIP</th>
          <th class="py-3.5 px-5">Dosen Pembimbing & Surel</th>
          <th class="py-3.5 px-5 whitespace-nowrap">Kuota Bimbingan</th>
          <th class="py-3.5 px-4 whitespace-nowrap">Status</th>
          <th class="py-3.5 px-5 text-right whitespace-nowrap">Aksi</th>
        </tr>
      </thead>
      <tbody id="tbodyPemb" class="divide-y divide-slate-100 text-xs sm:text-sm">
        <?php foreach ($daftarPembimbing as $p):
          $terpakai = (int) $p['jumlah_dibimbing'];
          $maks     = max(1, (int) $p['kuotaBimbingan']);
          $sisa     = (int) $p['sisa_kuota'];
          $pct      = min(100, (int) round(($terpakai / $maks) * 100));
        ?>
          <tr data-row class="hover:bg-slate-50/70 transition">
            <td class="py-4 px-5 align-middle font-mono font-bold text-[#112250] whitespace-nowrap"><?= esc($p['nip']) ?></td>
            <td class="py-4 px-5 align-middle">
              <p class="font-extrabold text-[#112250] leading-snug"><?= esc($p['namaLengkap']) ?></p>
              <p class="text-[11px] text-slate-500 mt-0.5"><?= esc($p['email']) ?></p>
            </td>
            <td class="py-4 px-5 align-middle whitespace-nowrap">
              <div class="flex items-center gap-2.5">
                <div class="min-w-[130px]">
                  <div class="flex items-center justify-between text-[11px] font-bold">
                    <span class="<?= $sisa > 0 ? 'text-[#112250]' : 'text-amber-700' ?>"><?= $terpakai ?>/<?= $maks ?> Tim</span>
                    <span class="text-slate-400">Sisa <?= $sisa ?></span>
                  </div>
                  <div class="w-full h-1.5 bg-slate-100 rounded-full overflow-hidden mt-1">
                    <div class="h-full rounded-full <?= $sisa > 0 ? 'bg-[#112250]' : 'bg-amber-500' ?>" style="width: <?= $pct ?>%"></div>
                  </div>
                </div>
                <form action="<?= base_url($actionBase . '/tambah-kuota/' . (int) $p['idUser']) ?>" method="post" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" title="Tambah +1 Kuota Bimbingan" class="px-2.5 py-1.5 rounded-lg bg-[#E0C58F]/35 text-[#112250] text-[11px] font-extrabold hover:bg-[#E0C58F] whitespace-nowrap transition">
                    +1 Kuota
                  </button>
                </form>
              </div>
            </td>
            <td class="py-4 px-4 align-middle whitespace-nowrap">
              <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-bold <?= $p['statusAkun'] === 'Aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                <?= esc($p['statusAkun']) ?>
              </span>
            </td>
            <td class="py-4 px-5 align-middle whitespace-nowrap">
              <div class="flex items-center justify-end gap-1.5">
                <button type="button" onclick='openEditPembModal(<?= json_encode([
                  "idUser" => (int) $p["idUser"],
                  "nip" => $p["nip"],
                  "namaLengkap" => $p["namaLengkap"],
                  "email" => $p["email"],
                  "kuotaBimbingan" => (int) $p["kuotaBimbingan"],
                ]) ?>)' title="Edit" class="p-2 rounded-lg bg-slate-100 text-[#112250] hover:bg-[#E0C58F]/40 transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <form action="<?= base_url($actionBase . '/toggle-status/' . (int) $p['idUser']) ?>" method="post" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold border border-slate-200 hover:border-[#112250] text-slate-700 whitespace-nowrap transition">
                    <?= $p['statusAkun'] === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                  </button>
                </form>
                <form action="<?= base_url($actionBase . '/hapus/' . (int) $p['idUser']) ?>" method="post" onsubmit="return confirm('Hapus akun Dosen Pembimbing ini?')" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" title="Hapus" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                  </button>
                </form>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
  <div id="pagerPemb" class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3"></div>
</div>

<!-- MODAL TAMBAH / EDIT PEMBIMBING (TANPA PROGRAM STUDI) -->
<div id="modalPemb" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#112250]/60 backdrop-blur-xs p-4 flex">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 id="modalPembTitle" class="text-base font-extrabold text-[#112250]">Tambah Dosen Pembimbing</h3>
      <button type="button" onclick="document.getElementById('modalPemb').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
    </div>
    <form id="formPemb" action="<?= base_url($actionBase . '/tambah') ?>" method="post" class="mt-4 space-y-4">
      <?= csrf_field() ?>
      <div class="grid grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">NIP (6 Digit)</label>
          <input type="tel" inputmode="numeric" maxlength="6" id="pembNip" name="nip" required oninput="this.value=this.value.replace(/\D/g,'')" placeholder="300203" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Kuota Maks. Kelompok</label>
          <input type="number" min="1" max="15" id="pembKuota" name="kuotaBimbingan" value="2" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap &amp; Gelar</label>
        <input type="text" id="pembNama" name="namaLengkap" required maxlength="60" onblur="formatTitleCaseInput(this)" placeholder="Contoh: Budi Santoso, M.T.I." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
        <p class="mt-1 text-[11px] text-slate-500">Gunakan huruf kapital di awal setiap kata (contoh: Budi Santoso).</p>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Surel (Email)</label>
        <input type="email" id="pembEmail" name="email" required maxlength="60" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
      </div>
      <div id="pembPwWrap">
        <label id="pembPwLabel" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
        <div class="relative">
          <input type="password" id="pembPw" name="password" class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
          <button type="button" onclick="togglePasswordVisibility('pembPw', this)" class="absolute right-3 top-2.5 text-slate-400 hover:text-[#112250]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <div class="mt-2 grid grid-cols-2 gap-1 text-[11px] text-slate-400">
          <span id="pembpw-len"><span data-dot>○</span> Min. 8 karakter</span>
          <span id="pembpw-upper"><span data-dot>○</span> 1 huruf kapital</span>
          <span id="pembpw-num"><span data-dot>○</span> 1 angka (0-9)</span>
          <span id="pembpw-sym"><span data-dot>○</span> 1 simbol khusus</span>
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="document.getElementById('modalPemb').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#112250] text-white hover:bg-[#3C507D]">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  initTablePagination({ tbodyId: 'tbodyPemb', pagerId: 'pagerPemb', searchId: 'searchPembTbl', perPage: 20 });
  bindPasswordChecklist('pembPw', 'pembpw');

  function openPembModal() {
    document.getElementById('modalPembTitle').textContent = 'Tambah Dosen Pembimbing';
    document.getElementById('formPemb').action = '<?= base_url($actionBase . '/tambah') ?>';
    document.getElementById('pembNip').value = '';
    document.getElementById('pembNama').value = '';
    document.getElementById('pembEmail').value = '';
    document.getElementById('pembKuota').value = '2';
    document.getElementById('pembPw').value = '';
    document.getElementById('pembPw').disabled = false;
    document.getElementById('pembPw').required = true;
    document.getElementById('pembPwWrap').classList.remove('hidden');
    document.getElementById('pembPwLabel').textContent = 'Kata Sandi (Wajib)';
    document.getElementById('modalPemb').classList.remove('hidden');
  }

  function openEditPembModal(d) {
    document.getElementById('modalPembTitle').textContent = 'Ubah Dosen Pembimbing';
    document.getElementById('formPemb').action = `<?= base_url($actionBase . '/edit') ?>/${d.idUser}`;
    document.getElementById('pembNip').value = d.nip;
    document.getElementById('pembNama').value = d.namaLengkap;
    document.getElementById('pembEmail').value = d.email;
    document.getElementById('pembKuota').value = d.kuotaBimbingan;
    document.getElementById('pembPw').value = '';
    document.getElementById('pembPw').required = false;
    document.getElementById('pembPw').disabled = true;
    document.getElementById('pembPwWrap').classList.add('hidden');
    document.getElementById('modalPemb').classList.remove('hidden');
  }
</script>
<?= $this->endSection() ?>
