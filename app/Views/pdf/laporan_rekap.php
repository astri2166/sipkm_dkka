<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= esc($title) ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="bg-slate-100 p-6 text-slate-900">
  <!-- TOOLBAR CETAK & PANEL TTD DIGITAL (TERSEMBUNYI SAAT PRINT / PDF) -->
  <div class="no-print max-w-5xl mx-auto mb-4 space-y-3">
    <div class="flex flex-wrap justify-between items-center gap-3 bg-white p-4 rounded-2xl shadow-xs border border-slate-200">
      <div class="flex items-center gap-3">
        <a href="<?= base_url((session()->get('role') === 'SuperAdmin' ? 'superadmin' : 'admin') . '/laporan') ?>"
           class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-[#FAF8F5] border border-slate-200 text-[#112250] text-xs font-extrabold hover:border-[#112250] transition whitespace-nowrap">
          <span>&larr; Kembali</span>
        </a>
        <div>
          <p class="text-xs font-extrabold text-[#112250]">Pratinjau Cetak Laporan Rekapitulasi DKKA</p>
          <p class="text-[11px] text-slate-500">Bubuhkan Tanda Tangan Digital terlebih dahulu sebelum mencetak atau menyimpan sebagai PDF.</p>
        </div>
      </div>
      <div class="flex flex-wrap items-center gap-2">
        <button type="button" onclick="toggleTtdPanel()" id="btnToggleTtd"
                class="px-4 py-2 rounded-xl bg-[#E0C58F]/40 border border-[#E0C58F] text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F]/70 transition">
          ✎ Bubuhkan TTD Digital
        </button>
        <button type="button" onclick="window.print()"
                class="px-5 py-2 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition shadow-xs">
          Cetak / Simpan sebagai PDF
        </button>
      </div>
    </div>

    <!-- CANVAS TTD DIGITAL PENGELOLA DKKA -->
    <div id="panelTtdDigital" class="hidden bg-white p-5 rounded-2xl shadow-xs border border-slate-200 space-y-3">
      <div class="flex flex-wrap items-center justify-between gap-2">
        <div>
          <p class="text-xs font-extrabold text-[#112250]">Canvas Tanda Tangan Digital — <?= esc($dicetakOleh) ?></p>
          <p class="text-[11px] text-slate-500">Goreskan tanda tangan di kotak berikut menggunakan mouse atau layar sentuh, lalu klik <strong>Terapkan ke Laporan</strong>.</p>
        </div>
        <span id="ttdStatusBadge" class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold">Belum dibubuhkan</span>
      </div>

      <div class="flex flex-col sm:flex-row items-start sm:items-end gap-4">
        <canvas id="canvasTtdLaporan" width="380" height="140"
                class="w-full sm:w-[380px] h-[140px] rounded-xl border-2 border-dashed border-slate-300 bg-[#FAF8F5] cursor-crosshair touch-none"></canvas>

        <div class="flex flex-wrap sm:flex-col gap-2 w-full sm:w-auto">
          <button type="button" onclick="applyTtdToLaporan()"
                  class="px-4 py-2 rounded-xl bg-emerald-600 text-white text-xs font-extrabold hover:bg-emerald-700 transition">
            ✓ Terapkan ke Laporan
          </button>
          <button type="button" id="btnClearTtdCanvas"
                  class="px-4 py-2 rounded-xl bg-slate-100 text-slate-700 text-xs font-bold hover:bg-slate-200 transition">
            Bersihkan Canvas
          </button>
          <button type="button" onclick="removeTtdFromLaporan()"
                  class="px-4 py-2 rounded-xl bg-rose-50 text-rose-700 text-xs font-bold hover:bg-rose-100 transition">
            Hapus TTD dari Laporan
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- LEMBAR CETAK RESMI -->
  <div class="print-sheet max-w-5xl mx-auto bg-white p-10 rounded-xl shadow-md border border-slate-200 space-y-6">
    <div class="flex items-center gap-5 pb-4 border-b-4 border-double border-[#112250] font-serif-kop">
      <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="UBL" class="w-16 h-16 object-contain">
      <div class="flex-1 text-center">
        <p class="text-sm font-bold tracking-wider uppercase">Universitas Budi Luhur</p>
        <p class="text-base font-extrabold uppercase text-[#112250]">Direktorat Kemahasiswaan dan Karir Alumni (DKKA)</p>
        <p class="text-xs text-slate-600">Jl. Raya Ciledug, Petukangan Utara, Pesanggrahan, Jakarta Selatan 12260</p>
      </div>
    </div>

    <div class="text-center space-y-1">
      <h1 class="text-base font-extrabold uppercase underline">Laporan Rekapitulasi Proposal Program Kreativitas Mahasiswa (PKM)</h1>
      <p class="text-xs text-slate-600">Periode: <?= esc($filterTahun ?: 'Semua Tahun') ?> · Skema: <?= esc($filterPkm ?: 'Semua Skema') ?> · Status: <?= esc($filterStatus ?: 'Semua Status') ?></p>
    </div>

    <table class="w-full border border-slate-400 border-collapse text-xs">
      <thead>
        <tr class="bg-slate-100">
          <th class="border border-slate-400 p-2 text-center">No</th>
          <th class="border border-slate-400 p-2">Kelompok &amp; Ketua</th>
          <th class="border border-slate-400 p-2 whitespace-nowrap">Skema</th>
          <th class="border border-slate-400 p-2">Judul Proposal</th>
          <th class="border border-slate-400 p-2">Pembimbing</th>
          <th class="border border-slate-400 p-2">Peninjau</th>
          <th class="border border-slate-400 p-2 whitespace-nowrap">Status Proposal</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($daftarLaporan)): ?>
          <tr><td colspan="7" class="border border-slate-400 p-4 text-center">Tidak ada data proposal.</td></tr>
        <?php else: ?>
          <?php foreach ($daftarLaporan as $i => $row): ?>
            <tr>
              <td class="border border-slate-400 p-2 text-center"><?= $i + 1 ?></td>
              <td class="border border-slate-400 p-2 font-semibold"><?= esc($row['namaKelompok']) ?><br><span class="font-normal"><?= esc($row['namaKetua'] ?? '-') ?> (<?= esc($row['nimKetua'] ?? '-') ?>)</span></td>
              <td class="border border-slate-400 p-2 text-center font-bold whitespace-nowrap"><?= esc($row['jenisPKM']) ?></td>
              <td class="border border-slate-400 p-2"><?= esc($row['judulProposal']) ?></td>
              <td class="border border-slate-400 p-2"><?= esc($row['namaPembimbing'] ?? '-') ?></td>
              <td class="border border-slate-400 p-2">Adm: <?= esc($row['namaPeninjauAdm'] ?? '-') ?><br>Subst: <?= esc($row['namaPeninjauSub'] ?? '-') ?></td>
              <td class="border border-slate-400 p-2 font-bold text-center whitespace-nowrap"><?= esc($row['statusProposal']) ?></td>
            </tr>
          <?php endforeach; ?>
        <?php endif; ?>
      </tbody>
    </table>

    <div class="pt-6 flex justify-end text-xs">
      <div class="w-64 text-center space-y-2">
        <p>Jakarta, <?= date('d M Y') ?><br>Dicetak oleh Pengelola DKKA,</p>
        <div class="h-20 flex items-center justify-center">
          <img id="previewTtdLaporan" src="" alt="TTD Digital Pengelola DKKA" class="hidden max-h-20 max-w-full mx-auto object-contain">
          <button type="button" id="placeholderTtdBtn" onclick="toggleTtdPanel(true)"
                  class="no-print px-3 py-1.5 rounded-lg border border-dashed border-slate-300 text-[10px] font-semibold text-slate-400 hover:border-[#112250] hover:text-[#112250] transition">
            + Klik untuk bubuhkan TTD
          </button>
        </div>
        <p class="font-bold underline"><?= esc($dicetakOleh) ?></p>
      </div>
    </div>
  </div>

  <input type="hidden" id="hiddenTtdLaporan" value="">
  <script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
  <script>
    const TTD_STORAGE_KEY = 'sipkm_ttd_laporan_' + <?= json_encode(md5((string) $dicetakOleh)) ?>;
    const sigPad = initSignatureCanvas('canvasTtdLaporan', 'hiddenTtdLaporan', 'btnClearTtdCanvas');

    function toggleTtdPanel(forceOpen) {
      const panel = document.getElementById('panelTtdDigital');
      if (!panel) return;
      if (forceOpen === true) {
        panel.classList.remove('hidden');
        panel.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      } else {
        panel.classList.toggle('hidden');
      }
    }

    function renderTtdPreview(dataUrl) {
      const img = document.getElementById('previewTtdLaporan');
      const placeholder = document.getElementById('placeholderTtdBtn');
      const badge = document.getElementById('ttdStatusBadge');
      if (dataUrl) {
        img.src = dataUrl;
        img.classList.remove('hidden');
        if (placeholder) placeholder.classList.add('hidden');
        if (badge) {
          badge.textContent = '✓ TTD Terpasang';
          badge.className = 'px-2.5 py-0.5 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold';
        }
      } else {
        img.src = '';
        img.classList.add('hidden');
        if (placeholder) placeholder.classList.remove('hidden');
        if (badge) {
          badge.textContent = 'Belum dibubuhkan';
          badge.className = 'px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 text-[10px] font-bold';
        }
      }
    }

    function applyTtdToLaporan() {
      if (!sigPad || sigPad.isEmpty()) {
        alert('Silakan goreskan tanda tangan terlebih dahulu pada kotak canvas.');
        return;
      }
      const png = sigPad.exportPng();
      renderTtdPreview(png);
      try { localStorage.setItem(TTD_STORAGE_KEY, png); } catch (e) {}
      document.getElementById('panelTtdDigital')?.classList.add('hidden');
    }

    function removeTtdFromLaporan() {
      renderTtdPreview('');
      document.getElementById('btnClearTtdCanvas')?.click();
      try { localStorage.removeItem(TTD_STORAGE_KEY); } catch (e) {}
    }

    // Muat TTD tersimpan sebelumnya (jika ada) agar praktis saat cetak ulang
    try {
      const saved = localStorage.getItem(TTD_STORAGE_KEY);
      if (saved && saved.startsWith('data:image/png;base64,')) {
        renderTtdPreview(saved);
      }
    } catch (e) {}
  </script>
</body>
</html>
