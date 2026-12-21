<?php use App\Libraries\SipkmHelper; ?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="px-5 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <input type="text" id="searchKelompokTbl" placeholder="Cari kelompok, ketua, pembimbing, atau skema..."
           class="w-full sm:w-96 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250] transition">
    <span class="px-3 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-xs font-extrabold whitespace-nowrap">Total <?= count($daftarKelompok) ?> Kelompok</span>
  </div>

  <?php if (empty($daftarKelompok)): ?>
    <div class="p-10 text-center text-xs font-semibold text-slate-500">Belum ada kelompok PKM terdaftar.</div>
  <?php else: ?>
    <table class="w-full border-collapse">
      <tbody id="tbodyKelompok" class="divide-y divide-slate-100">
        <?php foreach ($daftarKelompok as $kel):
          $payload = [
            'idKelompok'   => (int) $kel['idKelompok'],
            'namaKelompok' => $kel['namaKelompok'],
            'tahunPeriode' => $kel['tahunPeriode'],
            'idPembimbing' => (int) $kel['idPembimbing'],
            'anggotaList'  => $kel['anggotaList'] ?? [],
          ];
          $propStatus = (string) ($kel['statusProposal'] ?? '');
          $propBadge  = match ($propStatus) {
            'Layak'                 => 'bg-emerald-100 text-emerald-700 border-emerald-200',
            'Tidak Layak'           => 'bg-rose-100 text-rose-700 border-rose-200',
            'Revisi Final Terkirim' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
            'Sedang Ditinjau', 'Revisi' => 'bg-amber-50 text-amber-800 border-amber-200',
            default                 => 'bg-slate-100 text-slate-700 border-slate-200',
          };
          $teamInit = strtoupper(substr(trim((string) $kel['namaKelompok']), 0, 2));
        ?>
          <tr data-row>
            <td class="p-4 sm:p-5">
              <div class="rounded-2xl border border-slate-200/80 bg-[#FAF8F5]/60 hover:bg-white hover:border-[#112250]/25 hover:shadow-sm transition p-4 sm:p-5 space-y-4">
                <!-- HEADER KARTU KELOMPOK -->
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-3 pb-3.5 border-b border-slate-200/70">
                  <div class="flex items-center gap-3 min-w-0">
                    <div class="w-10 h-10 rounded-2xl bg-[#112250] text-[#E0C58F] text-xs font-extrabold flex items-center justify-center shrink-0 shadow-xs">
                      <?= esc($teamInit) ?>
                    </div>
                    <div class="min-w-0">
                      <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-sm sm:text-base font-extrabold text-[#112250] truncate"><?= esc($kel['namaKelompok']) ?></h3>
                        <span class="px-2 py-0.5 rounded-md bg-[#E0C58F]/35 text-[#112250] text-[10px] font-extrabold whitespace-nowrap"><?= esc($kel['tahunPeriode']) ?></span>
                        <span class="text-[11px] font-semibold text-slate-500 whitespace-nowrap">
                          <?= (int) $kel['jumlahAnggota'] ?>/5 Orang · <?= (int) $kel['jumlahProdi'] ?> Prodi
                        </span>
                      </div>
                    </div>
                  </div>

                  <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <?php if (! empty($kel['idProposal'])): ?>
                      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full border text-[11px] font-extrabold whitespace-nowrap <?= $propBadge ?>">
                        <span><?= esc($kel['jenisPKM']) ?></span>
                        <span class="opacity-50">·</span>
                        <span><?= esc($propStatus) ?></span>
                      </span>
                    <?php else: ?>
                      <span class="inline-flex items-center px-3 py-1 rounded-full bg-slate-100 border border-slate-200 text-slate-500 text-[11px] font-semibold whitespace-nowrap">
                        Belum mengajukan proposal
                      </span>
                    <?php endif; ?>

                    <button type="button" onclick='openKelompokEditModal(<?= json_encode($payload) ?>)'
                            class="px-3.5 py-1.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] whitespace-nowrap transition shadow-xs">
                      Kelola Tim
                    </button>
                    <form action="<?= base_url($panelPrefix . '/kelompok/hapus/' . (int) $kel['idKelompok']) ?>" method="post" onsubmit="return confirm('Bubarkan kelompok ini? Seluruh anggota akan dilepas dan bisa mendaftar kembali.')" class="inline">
                      <?= csrf_field() ?>
                      <button type="submit" title="Bubarkan Kelompok"
                              class="p-2 rounded-xl bg-rose-50 border border-rose-200/70 text-rose-600 hover:bg-rose-100 transition">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                      </button>
                    </form>
                  </div>
                </div>

                <!-- BODY: ANGGOTA TIM (KIRI) & DOSEN PEMBIMBING (KANAN) -->
                <div class="grid md:grid-cols-12 gap-4 items-stretch">
                  <div class="md:col-span-8 space-y-2">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Komposisi Ketua &amp; Anggota</p>
                    <div class="grid sm:grid-cols-2 gap-2">
                      <?php foreach ($kel['anggotaList'] as $a):
                        $isKetua = ($a['role'] === 'Ketua');
                      ?>
                        <div class="p-2.5 rounded-xl bg-white border <?= $isKetua ? 'border-[#112250]/25' : 'border-slate-200/80' ?> flex items-center justify-between gap-2">
                          <div class="min-w-0">
                            <p class="text-xs font-bold text-[#112250] truncate"><?= esc($a['namaLengkap']) ?></p>
                            <p class="text-[10px] text-slate-400 font-mono"><?= esc($a['nim']) ?></p>
                          </div>
                          <span class="px-2 py-0.5 rounded-full text-[10px] font-extrabold whitespace-nowrap shrink-0 <?= $isKetua ? 'bg-[#112250] text-[#E0C58F]' : 'bg-slate-100 text-slate-600' ?>">
                            <?= $isKetua ? 'Ketua' : 'Anggota' ?>
                          </span>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  </div>

                  <div class="md:col-span-4 p-3.5 rounded-2xl bg-white border border-slate-200/80 flex flex-col justify-center space-y-1">
                    <p class="text-[10px] font-extrabold uppercase tracking-wider text-slate-400">Dosen Pembimbing</p>
                    <p class="text-xs sm:text-sm font-extrabold text-[#112250] leading-snug"><?= esc($kel['namaPembimbing'] ?? '-') ?></p>
                    <p class="text-[11px] text-slate-500 font-mono">NIP <?= esc($kel['nipPembimbing'] ?? '-') ?></p>
                  </div>
                </div>
              </div>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    <div id="pagerKelompok" class="px-5 py-3.5 border-t border-slate-100 flex flex-wrap items-center justify-between gap-3"></div>
  <?php endif; ?>
</div>

<!-- MODAL KELOLA KOMPOSISI & INFO KELOMPOK -->
<div id="modalKelompok" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#112250]/60 backdrop-blur-xs p-4 flex">
  <div class="bg-white rounded-3xl max-w-2xl w-full p-6 shadow-2xl border border-slate-200 max-h-[90vh] overflow-y-auto space-y-6">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 id="kelModalHeading" class="text-base font-extrabold text-[#112250]">Kelola Kelompok PKM</h3>
      <button type="button" onclick="document.getElementById('modalKelompok').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
    </div>

    <!-- Form 1: Info Kelompok & Pembimbing -->
    <form id="formUpdateKel" method="post" class="space-y-4">
      <?= csrf_field() ?>
      <div class="grid sm:grid-cols-3 gap-3">
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-700 mb-1">Nama Kelompok</label>
          <input type="text" id="kelEditNama" name="namaKelompok" required maxlength="50" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Periode</label>
          <input type="tel" maxlength="4" id="kelEditTahun" name="tahunPeriode" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Dosen Pembimbing</label>
        <select id="kelEditPembimbing" name="idPembimbing" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm outline-none focus:ring-2 focus:ring-[#112250]">
          <?php foreach ($daftarPembimbing as $p): ?>
            <option value="<?= (int) $p['idUser'] ?>"><?= esc($p['namaLengkap']) ?> (NIP <?= esc($p['nip']) ?> · Sisa Kuota: <?= (int) $p['sisa_kuota'] ?>)</option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="px-4 py-2 rounded-xl bg-[#112250] text-white text-xs font-bold hover:bg-[#3C507D]">Simpan Perubahan Info Kelompok</button>
      </div>
    </form>

    <!-- Daftar Anggota + Ganti Ketua / Hapus -->
    <div class="pt-4 border-t border-slate-100 space-y-3">
      <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Daftar Anggota Saat Ini</h4>
      <div id="kelMemberListContainer" class="space-y-2"></div>
    </div>

    <!-- Form 2: Tambah Anggota Bebas (Ketik Manual + Autocomplete) -->
    <form id="formAddMemberKel" method="post" class="pt-4 border-t border-slate-100 space-y-3">
      <?= csrf_field() ?>
      <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Tambah Mahasiswa Belum Berkelompok</h4>
      <div class="flex flex-col sm:flex-row gap-2">
        <div class="relative flex-1" id="adminFreeMhsWrap">
          <input type="text" id="adminFreeMhsInput" name="member_identity" required autocomplete="off"
                 placeholder="Ketik Nama atau 10 digit NIM mahasiswa belum berkelompok..."
                 oninput="handleAdminFreeMhsSearch(this.value)"
                 class="w-full px-3.5 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250]">
          <div id="adminFreeMhsSuggestions" class="hidden absolute z-40 left-0 right-0 bottom-full mb-1.5 bg-white border border-slate-200 rounded-2xl shadow-xl max-h-52 overflow-y-auto"></div>
        </div>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700 whitespace-nowrap shrink-0">+ Tambah Anggota</button>
      </div>
      <p class="text-[11px] text-slate-400">Ketik minimal 1 huruf nama atau angka NIM untuk memunculkan daftar saran otomatis mahasiswa yang belum berkelompok.</p>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  initTablePagination({ tbodyId: 'tbodyKelompok', pagerId: 'pagerKelompok', searchId: 'searchKelompokTbl', perPage: 20 });
  const CSRF_NAME = '<?= csrf_token() ?>';
  const CSRF_HASH = '<?= csrf_hash() ?>';
  const ADMIN_FREE_STUDENTS = <?= json_encode(array_map(static function ($s) {
    $nim = (string) ($s['nim'] ?? '');
    return [
      'idUser'       => (int) $s['idUser'],
      'nim'          => $nim,
      'namaLengkap'  => (string) $s['namaLengkap'],
      'programStudi' => (string) ($s['programStudi'] ?: '-'),
      'angkatan'     => strlen($nim) >= 2 ? ('20' . substr($nim, 0, 2)) : '-',
    ];
  }, $mahasiswaBebas)) ?>;

  function handleAdminFreeMhsSearch(rawVal) {
    const box = document.getElementById('adminFreeMhsSuggestions');
    if (!box) return;
    const q = (rawVal || '').trim().toLowerCase();
    if (q.length < 1) {
      box.classList.add('hidden');
      box.innerHTML = '';
      return;
    }

    const matches = ADMIN_FREE_STUDENTS.filter((s) =>
      s.namaLengkap.toLowerCase().includes(q) || s.nim.includes(q) || s.programStudi.toLowerCase().includes(q)
    ).slice(0, 8);

    if (matches.length === 0) {
      box.innerHTML = '<div class="p-3 text-[11px] font-semibold text-rose-600">Tidak ada mahasiswa bebas yang cocok.</div>';
      box.classList.remove('hidden');
      return;
    }

    box.innerHTML = matches.map((s) => {
      const safeName = s.namaLengkap.replace(/'/g, '');
      const safeProdi = s.programStudi.replace(/'/g, '');
      const label = `${safeName} (${s.nim} - ${safeProdi})`;
      return `
        <button type="button" onclick="pickAdminFreeMhs('${label}')"
                class="w-full text-left px-3.5 py-2.5 hover:bg-[#FAF8F5] border-b border-slate-100 last:border-0 text-xs transition">
          <span class="font-bold text-[#112250]">${s.namaLengkap}</span>
          <span class="text-slate-500 font-mono"> · ${s.nim}</span>
          <span class="block text-[10px] text-[#3C507D] mt-0.5">${s.programStudi} · Angkatan ${s.angkatan}</span>
        </button>
      `;
    }).join('');
    box.classList.remove('hidden');
  }

  function pickAdminFreeMhs(label) {
    const inp = document.getElementById('adminFreeMhsInput');
    const box = document.getElementById('adminFreeMhsSuggestions');
    if (inp) inp.value = label;
    if (box) box.classList.add('hidden');
  }

  document.addEventListener('click', (e) => {
    if (!e.target.closest('#adminFreeMhsWrap')) {
      const box = document.getElementById('adminFreeMhsSuggestions');
      if (box) box.classList.add('hidden');
    }
  });

  function openKelompokEditModal(d) {
    document.getElementById('kelModalHeading').textContent = `Kelola Tim: ${d.namaKelompok}`;
    document.getElementById('formUpdateKel').action = `<?= base_url($panelPrefix . '/kelompok/update') ?>/${d.idKelompok}`;
    document.getElementById('formAddMemberKel').action = `<?= base_url($panelPrefix . '/kelompok/tambah-anggota') ?>/${d.idKelompok}`;
    document.getElementById('kelEditNama').value = d.namaKelompok;
    document.getElementById('kelEditTahun').value = d.tahunPeriode;
    document.getElementById('kelEditPembimbing').value = d.idPembimbing;
    const freeInp = document.getElementById('adminFreeMhsInput');
    const freeBox = document.getElementById('adminFreeMhsSuggestions');
    if (freeInp) freeInp.value = '';
    if (freeBox) { freeBox.classList.add('hidden'); freeBox.innerHTML = ''; }

    const listEl = document.getElementById('kelMemberListContainer');
    listEl.innerHTML = '';
    (d.anggotaList || []).forEach((m) => {
      const isKetua = m.role === 'Ketua';
      const row = document.createElement('div');
      row.className = 'flex flex-wrap items-center justify-between gap-2 p-3 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs';
      row.innerHTML = `
        <div>
          <span class="px-2 py-0.5 rounded-full text-[10px] font-bold ${isKetua ? 'bg-[#112250] text-[#E0C58F]' : 'bg-slate-200 text-slate-700'}">${isKetua ? 'Ketua Kelompok' : 'Anggota'}</span>
          <span class="ml-1.5 font-bold text-[#112250]">${m.namaLengkap}</span>
          <span class="text-slate-500 font-mono">(${m.nim} · ${m.programStudi || '-'})</span>
        </div>
        <div class="flex items-center gap-1.5">
          ${!isKetua ? `
            <form method="post" action="<?= base_url($panelPrefix . '/kelompok/jadikan-ketua') ?>/${d.idKelompok}/${m.idUser}">
              <input type="hidden" name="${CSRF_NAME}" value="${CSRF_HASH}">
              <button type="submit" class="px-2.5 py-1 rounded-lg bg-[#E0C58F]/40 text-[#112250] font-bold hover:bg-[#E0C58F]">Jadikan Ketua</button>
            </form>
            <form method="post" action="<?= base_url($panelPrefix . '/kelompok/hapus-anggota') ?>/${d.idKelompok}/${m.idUser}" onsubmit="return confirm('Keluarkan mahasiswa ini dari kelompok?')">
              <input type="hidden" name="${CSRF_NAME}" value="${CSRF_HASH}">
              <button type="submit" class="px-2.5 py-1 rounded-lg bg-rose-100 text-rose-700 font-bold hover:bg-rose-200">Keluarkan</button>
            </form>
          ` : '<span class="text-[11px] font-semibold text-slate-400">Ketua aktif</span>'}
        </div>
      `;
      listEl.appendChild(row);
    });

    document.getElementById('modalKelompok').classList.remove('hidden');
  }
</script>
<?= $this->endSection() ?>
