<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= esc($title) ?></title>
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="bg-slate-100 p-4 sm:p-8 text-slate-900">
  <div class="no-print max-w-4xl mx-auto mb-4 flex flex-wrap items-center justify-between gap-3 bg-white p-4 rounded-2xl border border-slate-200 shadow-xs">
    <div>
      <p class="text-xs font-extrabold text-[#112250]">Pratinjau Resmi Surat Hasil Revisi Proposal PKM</p>
      <?php if (empty($peninjauan['ttdPembimbing'])): ?>
        <p class="text-[11px] font-bold text-amber-700 mt-0.5">Catatan: TTD Dosen Pembimbing belum disahkan. Proposal berisiko berstatus Tidak Layak jika TTD Pembimbing belum lengkap.</p>
      <?php endif; ?>
    </div>
    <button type="button" onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">Cetak / Simpan sebagai PDF</button>
  </div>

  <div class="print-sheet max-w-4xl mx-auto bg-white p-8 sm:p-10 rounded-xl shadow-md border border-slate-200 space-y-6 text-xs leading-relaxed">
    <!-- KOP SURAT UNIVERSITAS BUDI LUHUR -->
    <div class="flex items-center gap-5 pb-4 border-b-4 border-double border-[#112250] font-serif-kop">
      <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="Logo Universitas Budi Luhur" class="w-16 h-16 object-contain shrink-0">
      <div class="flex-1 text-center">
        <p class="text-sm font-bold tracking-wider uppercase">Universitas Budi Luhur</p>
        <p class="text-base font-extrabold uppercase text-[#112250]">Direktorat Kemahasiswaan dan Karir Alumni (DKKA)</p>
        <p class="text-[11px] text-slate-600">Jl. Raya Ciledug, Petukangan Utara, Pesanggrahan, Jakarta Selatan 12260 · Telp. (021) 585-3753</p>
      </div>
    </div>

    <div class="text-center space-y-1">
      <h1 class="text-sm font-extrabold uppercase underline">Surat Hasil Peninjauan & Revisi Proposal PKM Tahun <?= esc($peninjauan['tahunPeriode']) ?></h1>
      <p class="text-[11px] text-slate-500">Status Pengesahan Surat: <strong><?= esc($peninjauan['statusSuratRevisi']) ?></strong></p>
    </div>

    <!-- IDENTITAS KELOMPOK & ANGGOTA (KETERANGAN: KETUA / ANGGOTA) -->
    <table class="w-full border border-slate-400 border-collapse">
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50 w-44">Nama Kelompok / Skema</td>
        <td class="border border-slate-400 p-2"><?= esc($peninjauan['namaKelompok']) ?> · <strong><?= esc($peninjauan['jenisPKM']) ?></strong></td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50">Judul Proposal</td>
        <td class="border border-slate-400 p-2 font-semibold"><?= esc($peninjauan['judulProposal']) ?></td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50">Dosen Pembimbing</td>
        <td class="border border-slate-400 p-2"><?= esc($peninjauan['namaPembimbing'] ?? '-') ?> (NIP: <?= esc($peninjauan['nipPembimbing'] ?? '-') ?>)</td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50">Dosen Peninjau</td>
        <td class="border border-slate-400 p-2"><?= esc($peninjauan['namaPeninjau'] ?? '-') ?> (NIP: <?= esc($peninjauan['nipPeninjau'] ?? '-') ?>)</td>
      </tr>
      <tr>
        <td class="border border-slate-400 p-2 font-bold bg-slate-50 align-top">Susunan Tim Pengusul</td>
        <td class="border border-slate-400 p-2">
          <ol class="list-decimal pl-4 space-y-0.5">
            <?php foreach ($anggota as $m): ?>
              <li>
                <strong><?= $m['role'] === 'Ketua' ? 'Ketua' : 'Anggota' ?>:</strong>
                <?= esc($m['namaLengkap']) ?> (<?= esc($m['nim']) ?> — <?= esc($m['programStudi']) ?>)
              </li>
            <?php endforeach; ?>
          </ol>
        </td>
      </tr>
    </table>

    <!-- TABEL HASIL PENILAIAN ADMINISTRASI -->
    <div class="space-y-2">
      <h2 class="font-extrabold uppercase text-[#112250]">A. Hasil Pemeriksaan Aspek Administrasi</h2>
      <table class="w-full border border-slate-400 border-collapse">
        <thead>
          <tr class="bg-slate-100">
            <th class="border border-slate-400 p-2 w-12 text-center">No</th>
            <th class="border border-slate-400 p-2 text-left">Aspek Temuan Administrasi</th>
            <th class="border border-slate-400 p-2 text-left">Catatan Peninjau</th>
          </tr>
        </thead>
        <tbody>
          <?php if (! empty($parsedAdmin['semua_sesuai']) || empty($parsedAdmin['items'])): ?>
            <tr><td colspan="3" class="border border-slate-400 p-2 text-center font-semibold text-emerald-700">Seluruh aspek administrasi proposal dinyatakan sesuai.</td></tr>
          <?php else: ?>
            <?php foreach ($parsedAdmin['items'] as $it): ?>
              <tr>
                <td class="border border-slate-400 p-2 text-center font-bold"><?= (int) $it['no'] ?></td>
                <td class="border border-slate-400 p-2"><?= esc($it['aspek']) ?></td>
                <td class="border border-slate-400 p-2"><?= esc($it['note'] ?: '-') ?></td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
      <?php if (! empty($parsedAdmin['catatan_tambahan'])): ?>
        <p><strong>Catatan Tambahan Administrasi:</strong> <?= esc($parsedAdmin['catatan_tambahan']) ?></p>
      <?php endif; ?>
    </div>

    <!-- TABEL HASIL PENILAIAN SUBSTANSI -->
    <div class="space-y-2">
      <h2 class="font-extrabold uppercase text-[#112250]">B. Hasil Penilaian Substansi (<?= esc($peninjauan['jenisPKM']) ?>)</h2>
      <table class="w-full border border-slate-400 border-collapse">
        <thead>
          <tr class="bg-slate-100">
            <th class="border border-slate-400 p-2 text-left">Kriteria Substansi</th>
            <th class="border border-slate-400 p-2 text-center w-16">Bobot</th>
            <th class="border border-slate-400 p-2 text-center w-16">Skor</th>
            <th class="border border-slate-400 p-2 text-center w-20">Nilai</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($parsedSubst['rows'] ?? [] as $r): ?>
            <tr>
              <td class="border border-slate-400 p-2"><?= esc($r['kriteria']) ?><?= ! empty($r['note']) ? '<br><span class="text-slate-500">Catatan: ' . esc($r['note']) . '</span>' : '' ?></td>
              <td class="border border-slate-400 p-2 text-center"><?= (int) $r['bobot'] ?>%</td>
              <td class="border border-slate-400 p-2 text-center"><?= (int) $r['skor'] ?></td>
              <td class="border border-slate-400 p-2 text-center font-bold"><?= (int) $r['nilai'] ?></td>
            </tr>
          <?php endforeach; ?>
          <tr class="bg-slate-50 font-extrabold">
            <td colspan="3" class="border border-slate-400 p-2 text-right">Total Nilai Substansi</td>
            <td class="border border-slate-400 p-2 text-center"><?= (int) ($parsedSubst['total_nilai'] ?? 0) ?> / 700</td>
          </tr>
        </tbody>
      </table>
      <?php if (! empty($parsedSubst['komentar'])): ?>
        <p><strong>Masukan Umum Substansi:</strong> <?= esc($parsedSubst['komentar']) ?></p>
      <?php endif; ?>
    </div>

    <!-- BLOK TANDA TANGAN DIGITAL (PEMBIMBING KIRI & PENINJAU KANAN) -->
    <div class="grid grid-cols-2 gap-8 pt-6 text-center">
      <div class="space-y-2">
        <p>Menyetujui,<br><strong>Dosen Pembimbing PKM</strong></p>
        <div class="h-24 flex items-center justify-center">
          <?php if (! empty($peninjauan['ttdPembimbing'])): ?>
            <img src="<?= base_url($peninjauan['ttdPembimbing']) ?>" alt="TTD Pembimbing" class="max-h-20 object-contain">
          <?php else: ?>
            <span class="px-3 py-1.5 rounded border border-dashed border-amber-400 text-amber-700 font-bold text-[11px]">[Menunggu Pengesahan TTD Pembimbing]</span>
          <?php endif; ?>
        </div>
        <p class="font-bold underline"><?= esc($peninjauan['namaPembimbing'] ?? '-') ?></p>
        <p class="text-[11px] text-slate-500">NIP. <?= esc($peninjauan['nipPembimbing'] ?? '-') ?></p>
      </div>

      <div class="space-y-2">
        <p>Jakarta, <?= esc($peninjauan['tglSelesaiTinjau'] ?? date('d M Y')) ?><br><strong>Dosen Peninjau DKKA</strong></p>
        <div class="h-24 flex items-center justify-center">
          <?php if (! empty($peninjauan['ttdPeninjau'])): ?>
            <img src="<?= base_url($peninjauan['ttdPeninjau']) ?>" alt="TTD Peninjau" class="max-h-20 object-contain">
          <?php endif; ?>
        </div>
        <p class="font-bold underline"><?= esc($peninjauan['namaPeninjau'] ?? '-') ?></p>
        <p class="text-[11px] text-slate-500">NIP. <?= esc($peninjauan['nipPeninjau'] ?? '-') ?></p>
      </div>
    </div>
  </div>
</body>
</html>
