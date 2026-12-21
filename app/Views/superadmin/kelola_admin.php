<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <input type="text" id="searchAdminTbl" placeholder="Cari nama, NIP 6 digit, atau surel..." class="w-full sm:w-72 px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
    <button type="button" onclick="openAdminModal()" class="px-4 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition shadow-xs">
      + Tambah Admin DKKA
    </button>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full text-left border-collapse">
      <thead>
        <tr class="bg-[#FAF8F5] text-[11px] font-extrabold uppercase tracking-wider text-slate-500 border-b border-slate-200">
          <th class="py-3.5 px-5">NIP (6 Digit)</th>
          <th class="py-3.5 px-5">Nama Lengkap</th>
          <th class="py-3.5 px-5">Surel (Email)</th>
          <th class="py-3.5 px-5">Status</th>
          <th class="py-3.5 px-5 text-right">Aksi</th>
        </tr>
      </thead>
      <tbody id="tbodyAdmin" class="divide-y divide-slate-100 text-xs sm:text-sm">
        <?php foreach ($daftarAdmin as $adm): ?>
          <tr data-row class="hover:bg-slate-50/70 transition">
            <td class="py-3.5 px-5 font-mono font-bold text-[#112250]"><?= esc($adm['nip']) ?></td>
            <td class="py-3.5 px-5 font-bold text-slate-800"><?= esc($adm['namaLengkap']) ?></td>
            <td class="py-3.5 px-5 text-slate-600"><?= esc($adm['email']) ?></td>
            <td class="py-3.5 px-5">
              <span class="px-2.5 py-1 rounded-full text-[11px] font-bold <?= $adm['statusAkun'] === 'Aktif' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' ?>">
                <?= esc($adm['statusAkun']) ?>
              </span>
            </td>
            <td class="py-3.5 px-5">
              <div class="flex items-center justify-end gap-1.5">
                <button type="button" onclick='openEditAdminModal(<?= json_encode([
                  "idUser" => (int) $adm["idUser"],
                  "nip" => $adm["nip"],
                  "namaLengkap" => $adm["namaLengkap"],
                  "email" => $adm["email"],
                ]) ?>)' title="Ubah Data" class="p-2 rounded-lg bg-slate-100 text-[#112250] hover:bg-[#E0C58F]/40">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <form action="<?= base_url('superadmin/admin/toggle-status/' . (int) $adm['idUser']) ?>" method="post" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" class="px-2.5 py-1.5 rounded-lg text-[11px] font-bold border border-slate-200 hover:border-[#112250] text-slate-700">
                    <?= $adm['statusAkun'] === 'Aktif' ? 'Nonaktifkan' : 'Aktifkan' ?>
                  </button>
                </form>
                <form action="<?= base_url('superadmin/admin/hapus/' . (int) $adm['idUser']) ?>" method="post" onsubmit="return confirm('Hapus akun Admin ini permanen?')" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" title="Hapus" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100">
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
  <div id="pagerAdmin" class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3"></div>
</div>

<!-- MODAL TAMBAH / EDIT ADMIN -->
<div id="modalAdmin" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#112250]/60 backdrop-blur-xs p-4 flex">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 id="modalAdminTitle" class="text-base font-extrabold text-[#112250]">Tambah Admin DKKA</h3>
      <button type="button" onclick="document.getElementById('modalAdmin').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
    </div>
    <form id="formAdmin" action="<?= base_url('superadmin/admin/tambah') ?>" method="post" class="mt-4 space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">NIP (6 Digit Angka)</label>
        <input type="tel" inputmode="numeric" maxlength="6" id="admNip" name="nip" required oninput="this.value=this.value.replace(/\D/g,'')" placeholder="100003" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap</label>
        <input type="text" id="admNama" name="namaLengkap" required maxlength="60" onblur="formatTitleCaseInput(this)" placeholder="Contoh: Budi Santoso, S.Kom." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
        <p class="mt-1 text-[11px] text-slate-500">Gunakan huruf kapital di awal setiap kata (contoh: Budi Santoso).</p>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Surel (Email)</label>
        <input type="email" id="admEmail" name="email" required maxlength="60" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
      </div>
      <div id="admPwWrap">
        <label id="admPwLabel" class="block text-xs font-bold text-slate-700 mb-1">Kata Sandi</label>
        <div class="relative">
          <input type="password" id="admPw" name="password" class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
          <button type="button" onclick="togglePasswordVisibility('admPw', this)" class="absolute right-3 top-2.5 text-slate-400 hover:text-[#112250]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <div class="mt-2 grid grid-cols-2 gap-1 text-[11px] text-slate-400">
          <span id="admpw-len"><span data-dot>○</span> Min. 8 karakter</span>
          <span id="admpw-upper"><span data-dot>○</span> 1 huruf kapital</span>
          <span id="admpw-num"><span data-dot>○</span> 1 angka (0-9)</span>
          <span id="admpw-sym"><span data-dot>○</span> 1 simbol khusus</span>
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="document.getElementById('modalAdmin').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600">Batal</button>
        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#112250] text-white hover:bg-[#3C507D]">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  initTablePagination({ tbodyId: 'tbodyAdmin', pagerId: 'pagerAdmin', searchId: 'searchAdminTbl', perPage: 20 });
  bindPasswordChecklist('admPw', 'admpw');

  function openAdminModal() {
    document.getElementById('modalAdminTitle').textContent = 'Tambah Admin DKKA';
    document.getElementById('formAdmin').action = '<?= base_url('superadmin/admin/tambah') ?>';
    document.getElementById('admNip').value = '';
    document.getElementById('admNama').value = '';
    document.getElementById('admEmail').value = '';
    document.getElementById('admPw').value = '';
    document.getElementById('admPw').disabled = false;
    document.getElementById('admPw').required = true;
    document.getElementById('admPwWrap').classList.remove('hidden');
    document.getElementById('admPwLabel').textContent = 'Kata Sandi (Wajib)';
    document.getElementById('modalAdmin').classList.remove('hidden');
  }

  function openEditAdminModal(d) {
    document.getElementById('modalAdminTitle').textContent = 'Ubah Data Admin DKKA';
    document.getElementById('formAdmin').action = `<?= base_url('superadmin/admin/edit') ?>/${d.idUser}`;
    document.getElementById('admNip').value = d.nip;
    document.getElementById('admNama').value = d.namaLengkap;
    document.getElementById('admEmail').value = d.email;
    document.getElementById('admPw').value = '';
    document.getElementById('admPw').required = false;
    document.getElementById('admPw').disabled = true;
    document.getElementById('admPwWrap').classList.add('hidden');
    document.getElementById('modalAdmin').classList.remove('hidden');
  }
</script>
<?= $this->endSection() ?>
