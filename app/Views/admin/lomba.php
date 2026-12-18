<?php use App\Models\InformasiLombaModel; ?>
<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-2xl border border-slate-200/80 shadow-xs overflow-hidden">
  <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
    <form method="get" action="<?= base_url($panelPrefix . '/lomba') ?>" class="flex items-center gap-2 w-full sm:w-auto">
      <input type="text" name="search" value="<?= esc($keyword) ?>" placeholder="Cari judul atau kategori lomba..." class="w-full sm:w-72 px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
      <button type="submit" class="px-3.5 py-2 rounded-xl bg-slate-100 text-xs font-bold text-slate-700">Cari</button>
    </form>
    <button type="button" onclick="openLombaModal()" class="px-4 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">
      + Publikasi Lomba Baru
    </button>
  </div>

  <div class="overflow-x-auto">
    <table class="w-full min-w-[760px] text-left border-collapse text-xs sm:text-sm">
      <thead>
        <tr class="bg-[#FAF8F5] text-[11px] font-extrabold uppercase tracking-wider text-slate-500 border-b border-slate-200">
          <th class="py-3.5 px-5 w-[42%]">Judul Lomba & Poster</th>
          <th class="py-3.5 px-4 whitespace-nowrap">Kategori</th>
          <th class="py-3.5 px-4 whitespace-nowrap">Periode & Status</th>
          <th class="py-3.5 px-4 whitespace-nowrap">Tautan</th>
          <th class="py-3.5 px-5 text-right whitespace-nowrap">Aksi</th>
        </tr>
      </thead>
      <tbody class="divide-y divide-slate-100">
        <?php if (empty($daftarLomba)): ?>
          <tr>
            <td colspan="5" class="py-10 px-5 text-center text-xs font-semibold text-slate-400">
              Belum ada informasi lomba yang sesuai pencarian.
            </td>
          </tr>
        <?php endif; ?>
        <?php foreach ($daftarLomba as $l):
          $parsed   = InformasiLombaModel::parseDeskripsiDanSyarat((string) $l['deskripsiLomba']);
          $expired  = $l['timelineSelesai'] < date('Y-m-d');
          $sisaHari = max(0, (int) floor((strtotime($l['timelineSelesai']) - strtotime(date('Y-m-d'))) / 86400));
          $tglMulai = date('d M Y', strtotime($l['timelineMulai']));
          $tglAkhir = date('d M Y', strtotime($l['timelineSelesai']));
        ?>
          <tr class="hover:bg-slate-50/70 transition">
            <td class="py-4 px-5 align-middle">
              <div class="flex items-center gap-3.5">
                <?php if (! empty($l['posterBanner'])): ?>
                  <img src="<?= base_url($l['posterBanner']) ?>" alt="Poster" class="w-12 h-12 rounded-xl object-cover border border-slate-200 shadow-xs shrink-0">
                <?php else: ?>
                  <div class="w-12 h-12 rounded-xl bg-[#112250] text-[#E0C58F] flex items-center justify-center text-xs font-extrabold shadow-xs shrink-0">PKM</div>
                <?php endif; ?>
                <div class="min-w-0">
                  <p class="font-extrabold text-[#112250] leading-snug line-clamp-2"><?= esc($l['judulLomba']) ?></p>
                  <p class="text-[11px] text-slate-500 mt-0.5 line-clamp-1"><?= esc($parsed['ringkasan']) ?></p>
                </div>
              </div>
            </td>
            <td class="py-4 px-4 align-middle whitespace-nowrap">
              <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#F3EFEA] border border-slate-200/80 text-[#112250] text-[11px] font-bold">
                <?= esc($l['kategoriLomba']) ?>
              </span>
            </td>
            <td class="py-4 px-4 align-middle whitespace-nowrap text-xs">
              <p class="font-bold text-slate-700"><?= esc($tglMulai) ?> &ndash; <?= esc($tglAkhir) ?></p>
              <div class="mt-1.5 flex items-center gap-1.5">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-extrabold <?= $expired ? 'bg-slate-200 text-slate-600' : 'bg-emerald-100 text-emerald-700' ?>">
                  <?= $expired ? 'Kedaluwarsa' : 'Aktif Publik' ?>
                </span>
                <?php if (! $expired): ?>
                  <span class="text-[10px] font-semibold text-slate-400">Sisa <?= $sisaHari ?> hari</span>
                <?php endif; ?>
              </div>
            </td>
            <td class="py-4 px-4 align-middle whitespace-nowrap text-xs">
              <?php if (! empty($l['tautanPendaftaran'])): ?>
                <a href="<?= esc($l['tautanPendaftaran']) ?>" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#112250]/5 text-[#3C507D] font-bold hover:bg-[#112250]/10 hover:text-[#112250] transition">
                  <span>Tautan &amp; QR</span>
                  <span>&#8599;</span>
                </a>
              <?php else: ?>
                <span class="inline-flex items-center px-2.5 py-1 rounded-lg bg-slate-100 text-slate-500 text-[11px] font-semibold">Internal UBL</span>
              <?php endif; ?>
            </td>
            <td class="py-4 px-5 align-middle text-right whitespace-nowrap">
              <div class="inline-flex items-center gap-1.5">
                <button type="button" title="Ubah Lomba" onclick='openEditLombaModal(<?= json_encode([
                  "idLomba" => (int) $l["idLomba"],
                  "judulLomba" => $l["judulLomba"],
                  "kategoriLomba" => $l["kategoriLomba"],
                  "ringkasan" => $parsed["ringkasan"],
                  "syarat" => implode("\n", $parsed["syarat"]),
                  "tautanPendaftaran" => $l["tautanPendaftaran"] ?? "",
                  "timelineMulai" => $l["timelineMulai"],
                  "timelineSelesai" => $l["timelineSelesai"],
                ]) ?>)' class="p-2 rounded-lg bg-slate-100 text-[#112250] hover:bg-[#E0C58F]/40 transition">
                  <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M12 20h9"/><path d="M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4Z"/></svg>
                </button>
                <form action="<?= base_url($panelPrefix . '/lomba/hapus/' . (int) $l['idLomba']) ?>" method="post" onsubmit="return confirm('Hapus informasi lomba ini?')" class="inline">
                  <?= csrf_field() ?>
                  <button type="submit" title="Hapus Lomba" class="p-2 rounded-lg bg-rose-50 text-rose-600 hover:bg-rose-100 transition">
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
</div>

<!-- MODAL TAMBAH / EDIT LOMBA -->
<div id="modalLomba" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#112250]/60 p-4 flex">
  <div class="bg-white rounded-3xl max-w-xl w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto space-y-4">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 id="modalLombaTitle" class="text-base font-extrabold text-[#112250]">Publikasi Lomba Baru</h3>
      <button type="button" onclick="document.getElementById('modalLomba').classList.add('hidden')" class="text-slate-400 text-lg">&times;</button>
    </div>
    <form id="formLomba" action="<?= base_url($panelPrefix . '/lomba/tambah') ?>" method="post" enctype="multipart/form-data" class="space-y-4">
      <?= csrf_field() ?>
      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Judul Lomba</label>
          <input type="text" id="lmbJudul" name="judulLomba" required maxlength="100" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Kategori Lomba</label>
          <input type="text" id="lmbKat" name="kategoriLomba" required maxlength="30" placeholder="Cth. Teknologi & IT" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:ring-2 focus:ring-[#112250]">
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi Lomba</label>
        <textarea id="lmbRingkas" name="ringkasan" rows="3" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-[#112250]"></textarea>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1">Syarat Pendaftaran (1 poin per baris)</label>
        <textarea id="lmbSyarat" name="syarat" rows="3" placeholder="Mahasiswa aktif S1/D3&#10;Tim 3-5 orang lintas prodi" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:ring-2 focus:ring-[#112250]"></textarea>
      </div>
      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Mulai</label>
          <input type="date" id="lmbMulai" name="timelineMulai" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Tanggal Selesai</label>
          <input type="date" id="lmbSelesai" name="timelineSelesai" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
        </div>
      </div>
      <div class="grid sm:grid-cols-2 gap-3">
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Tautan Pendaftaran Eksternal (Opsional)</label>
          <input type="url" id="lmbUrl" name="tautanPendaftaran" placeholder="https://..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs">
        </div>
        <div>
          <label class="block text-xs font-bold text-slate-700 mb-1">Poster Banner (JPG/PNG/WEBP)</label>
          <input type="file" name="posterBanner" accept=".jpg,.jpeg,.png,.webp" class="w-full text-xs text-slate-500">
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="document.getElementById('modalLomba').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600">Batal</button>
        <button type="submit" class="px-5 py-2 rounded-xl text-xs font-bold bg-[#112250] text-white hover:bg-[#3C507D]">Simpan</button>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function openLombaModal() {
    document.getElementById('modalLombaTitle').textContent = 'Publikasi Lomba Baru';
    document.getElementById('formLomba').action = '<?= base_url($panelPrefix . '/lomba/tambah') ?>';
    ['lmbJudul', 'lmbKat', 'lmbRingkas', 'lmbSyarat', 'lmbUrl', 'lmbMulai', 'lmbSelesai'].forEach((id) => {
      document.getElementById(id).value = '';
    });
    document.getElementById('modalLomba').classList.remove('hidden');
  }
  function openEditLombaModal(d) {
    document.getElementById('modalLombaTitle').textContent = 'Ubah Informasi Lomba';
    document.getElementById('formLomba').action = `<?= base_url($panelPrefix . '/lomba/edit') ?>/${d.idLomba}`;
    document.getElementById('lmbJudul').value = d.judulLomba;
    document.getElementById('lmbKat').value = d.kategoriLomba;
    document.getElementById('lmbRingkas').value = d.ringkasan;
    document.getElementById('lmbSyarat').value = d.syarat;
    document.getElementById('lmbUrl').value = d.tautanPendaftaran;
    document.getElementById('lmbMulai').value = d.timelineMulai;
    document.getElementById('lmbSelesai').value = d.timelineSelesai;
    document.getElementById('modalLomba').classList.remove('hidden');
  }
</script>
<?= $this->endSection() ?>
