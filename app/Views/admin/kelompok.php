<?php use App\Libraries\SipkmHelper; ?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <input type="text" id="searchKelompokTbl" placeholder="Cari kelompok, ketua, pembimbing, atau skema..." class="w-full sm:w-80 px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
    <span class="text-xs font-bold text-slate-500">Total <?= count($daftarKelompok) ?> Kelompok</span>
  </div>

  <?php if (empty($daftarKelompok)): ?>
    <div class="p-10 text-center text-xs font-semibold text-slate-500">Belum ada kelompok PKM terdaftar.</div>
  <?php else: ?>
    <div class="overflow-x-auto">
      <table class="w-full min-w-[820px] text-left border-collapse">
        <thead>
          <tr class="bg-[#FAF8F5] text-[11px] font-extrabold uppercase tracking-wider text-slate-500 border-b border-slate-200">
            <th class="py-3.5 px-5 whitespace-nowrap">Kelompok & Periode</th>
            <th class="py-3.5 px-5">Ketua & Anggota</th>
            <th class="py-3.5 px-4 whitespace-nowrap">Dosen Pembimbing</th>
            <th class="py-3.5 px-4 whitespace-nowrap">Proposal</th>
            <th class="py-3.5 px-5 text-right whitespace-nowrap">Kelola</th>
          </tr>
        </thead>
        <tbody id="tbodyKelompok" class="divide-y divide-slate-100 text-xs sm:text-sm">
          <?php foreach ($daftarKelompok as $kel):
            $payload = [
              'idKelompok'   => (int) $kel['idKelompok'],
              'namaKelompok' => $kel['namaKelompok'],
              'tahunPeriode' => $kel['tahunPeriode'],
              'idPembimbing' => (int) $kel['idPembimbing'],
              'anggotaList'  => $kel['anggotaList'] ?? [],
            ];
          ?>
            <tr data-row class="hover:bg-slate-50/70 transition">
              <td class="py-4 px-5 align-middle whitespace-nowrap">
                <p class="font-extrabold text-[#112250] leading-snug"><?= esc($kel['namaKelompok']) ?></p>
                <div class="mt-1.5 flex items-center gap-1.5 text-[11px] font-semibold text-slate-500">
                  <span class="px-2 py-0.5 rounded-md bg-[#F3EFEA] text-[#112250] font-bold"><?= esc($kel['tahunPeriode']) ?></span>
                  <span><?= (int) $kel['jumlahAnggota'] ?>/5 Orang · <?= (int) $kel['jumlahProdi'] ?> Prodi</span>
                </div>
              </td>
              <td class="py-4 px-5 align-middle">
                <div class="space-y-1.5">
                  <?php foreach ($kel['anggotaList'] as $a): ?>
                    <div class="flex items-center gap-2 text-xs whitespace-nowrap">
                      <span class="w-16 text-center shrink-0 px-2 py-0.5 rounded-full text-[10px] font-bold <?= $a['role'] === 'Ketua' ? 'bg-[#112250] text-[#E0C58F]' : 'bg-slate-100 text-slate-600' ?>">
                        <?= $a['role'] === 'Ketua' ? 'Ketua' : 'Anggota' ?>
                      </span>
                      <span class="font-bold text-slate-700"><?= esc($a['namaLengkap']) ?></span>
                      <span class="text-[11px] text-slate-400 font-mono">(<?= esc($a['nim']) ?>)</span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </td>
              <td class="py-4 px-4 align-middle whitespace-nowrap text-xs">
                <p class="font-bold text-[#112250]"><?= esc($kel['namaPembimbing'] ?? '-') ?></p>
                <p class="text-[11px] text-slate-400 font-mono mt-0.5">NIP <?= esc($kel['nipPembimbing'] ?? '-') ?></p>
              </td>
              <td class="py-4 px-4 align-middle whitespace-nowrap text-xs">
                <?php if (! empty($kel['idProposal'])): ?>
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] font-extrabold text-[11px] whitespace-nowrap">
                    <?= esc($kel['jenisPKM']) ?>
                  </span>
                  <p class="font-semibold text-slate-600 mt-1 text-[11px]"><?= esc($kel['statusProposal']) ?></p>
                <?php else: ?>
                  <span class="text-slate-400 italic text-[11px]">Belum mengajukan</span>
                <?php endif; ?>
              </td>
              <td class="py-4 px-5 align-middle text-right whitespace-nowrap">
                <div class="inline-flex items-center gap-1.5">
                  <button type="button" onclick='openKelompokEditModal(<?= json_encode($payload) ?>)' class="px-3.5 py-2 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] whitespace-nowrap transition">
                    Kelola Tim
                  </button>
                  <form action="<?= base_url($panelPrefix . '/kelompok/hapus/' . (int) $kel['idKelompok']) ?>" method="post" onsubmit="return confirm('Bubarkan kelompok ini? Seluruh anggota akan dilepas dan bisa mendaftar kembali.')" class="inline">
                    <?= csrf_field() ?>
                    <button type="submit" title="Bubarkan Kelompok" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition">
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

    <!-- Form 2: Tambah Anggota Bebas -->
    <form id="formAddMemberKel" method="post" class="pt-4 border-t border-slate-100 space-y-3">
      <?= csrf_field() ?>
      <h4 class="text-xs font-extrabold uppercase tracking-wider text-slate-500">Tambah Mahasiswa Belum Berkelompok</h4>
      <div class="flex flex-col sm:flex-row gap-2">
        <select name="member_identity" required class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
          <option value="">-- Pilih Mahasiswa Bebas --</option>
          <?php foreach ($mahasiswaBebas as $fm): ?>
            <option value="<?= esc($fm['nim']) ?>"><?= esc($fm['namaLengkap']) ?> (<?= esc($fm['nim']) ?> · <?= esc($fm['programStudi']) ?>)</option>
          <?php endforeach; ?>
        </select>
        <button type="submit" class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-bold hover:bg-emerald-700">+ Tambah Anggota</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  initTablePagination({ tbodyId: 'tbodyKelompok', pagerId: 'pagerKelompok', searchId: 'searchKelompokTbl', perPage: 20 });
  const CSRF_NAME = '<?= csrf_token() ?>';
  const CSRF_HASH = '<?= csrf_hash() ?>';

  function openKelompokEditModal(d) {
    document.getElementById('kelModalHeading').textContent = `Kelola Tim: ${d.namaKelompok}`;
    document.getElementById('formUpdateKel').action = `<?= base_url($panelPrefix . '/kelompok/update') ?>/${d.idKelompok}`;
    document.getElementById('formAddMemberKel').action = `<?= base_url($panelPrefix . '/kelompok/tambah-anggota') ?>/${d.idKelompok}`;
    document.getElementById('kelEditNama').value = d.namaKelompok;
    document.getElementById('kelEditTahun').value = d.tahunPeriode;
    document.getElementById('kelEditPembimbing').value = d.idPembimbing;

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
