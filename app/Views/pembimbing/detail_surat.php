<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$stTtd      = (string) ($prop['statusPengajuanTtd'] ?? 'Belum Diajukan');
$isSigned   = ($stTtd === 'Disetujui & Ber-TTD' && ! empty($prop['ttdPembimbing']));
$isRejected = ($stTtd === 'Ditolak Pembimbing');
$isPending  = ($stTtd === 'Diajukan ke Pembimbing');
$stBadgeCls = match ($stTtd) {
  'Disetujui & Ber-TTD'    => 'bg-emerald-100 text-emerald-700 border-emerald-200',
  'Ditolak Pembimbing'     => 'bg-rose-100 text-rose-700 border-rose-200',
  'Diajukan ke Pembimbing' => 'bg-sky-100 text-sky-800 border-sky-200',
  default                  => 'bg-slate-100 text-slate-600 border-slate-200',
};
?>

<div class="flex flex-wrap items-center justify-between gap-3">
  <a href="<?= base_url('pembimbing/pengesahan') ?>" class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-bold text-[#112250] hover:border-[#112250] transition">&larr; Kembali ke Daftar Pengesahan</a>
  <span class="px-3.5 py-1.5 rounded-full border text-xs font-extrabold <?= $stBadgeCls ?>"><?= esc($stTtd) ?></span>
</div>

<div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-7 shadow-xs space-y-5">
  <!-- HEADER TIM & PROPOSAL -->
  <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-3">
    <div>
      <h2 class="text-base sm:text-lg font-extrabold text-[#112250] leading-snug">
        <?= esc($prop['namaKelompok']) ?> &mdash; <?= esc($prop['judulProposal']) ?>
      </h2>
      <p class="text-xs text-slate-500 mt-1">
        Skema <strong class="text-[#112250]"><?= esc($prop['jenisPKM']) ?></strong> · Ketua: <?= esc($prop['namaKetua'] ?? '-') ?> (<?= esc($prop['nimKetua'] ?? '-') ?>)
      </p>
    </div>
  </div>

  <!-- BARIS TAUTAN FOLDER GOOGLE DRIVE LAMPIRAN + PRATINJAU SURAT PENGAJUAN -->
  <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 flex flex-col lg:flex-row lg:items-center justify-between gap-3">
    <div class="min-w-0 space-y-0.5 text-xs">
      <p class="font-extrabold text-[#112250]">Tautan Folder Google Drive Lampiran Revisi (Proposal Revisi + PDF Surat Hasil Peninjauan):</p>
      <?php if (! empty($prop['tautanDriveLampiran'])): ?>
        <p class="text-slate-600 font-mono text-[11px] truncate"><?= esc($prop['tautanDriveLampiran']) ?></p>
      <?php else: ?>
        <p class="text-amber-700 font-semibold text-[11px]">Mahasiswa belum mengunggah tautan Folder Google Drive lampiran revisi.</p>
      <?php endif; ?>
    </div>
    <div class="flex flex-wrap items-center gap-2 shrink-0">
      <?php if (! empty($prop['tautanDriveLampiran'])): ?>
        <a href="<?= esc($prop['tautanDriveLampiran']) ?>" target="_blank" rel="noopener noreferrer"
           class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-[#112250] hover:border-[#112250] transition whitespace-nowrap">
          Buka Folder Drive &#8599;
        </a>
      <?php endif; ?>
      <a href="<?= base_url('pembimbing/surat-revisi/cetak/' . (int) $prop['idProposal']) ?>" target="_blank"
         class="px-4 py-2 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition whitespace-nowrap">
        Pratinjau Surat Pengajuan Resmi
      </a>
    </div>
  </div>

  <!-- PRATINJAU SURAT PENGAJUAN TTD DOSEN PEMBIMBING (MENGGANTIKAN KARTU 1 & KARTU 2 PENINJAU) -->
  <div class="rounded-2xl border border-slate-300 bg-[#FAF8F5]/50 p-5 sm:p-7 space-y-5 text-xs">
    <div class="flex items-center gap-4 pb-3 border-b-2 border-[#112250]">
      <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="Logo UBL" class="w-12 h-12 object-contain shrink-0">
      <div class="flex-1 text-center">
        <p class="font-bold uppercase text-[11px] text-slate-600">Universitas Budi Luhur</p>
        <p class="font-extrabold uppercase text-sm text-[#112250]">Surat Pengajuan Tanda Tangan Dosen Pembimbing PKM</p>
        <p class="text-[11px] text-slate-500">Tahun Periode <?= esc($prop['tahunPeriode'] ?? date('Y')) ?></p>
      </div>
    </div>

    <div class="grid sm:grid-cols-2 gap-3 bg-white p-4 rounded-xl border border-slate-200">
      <div>
        <span class="text-slate-400 font-bold block text-[10px] uppercase">Kelompok &amp; Skema</span>
        <strong class="text-[#112250]"><?= esc($prop['namaKelompok'] ?? '-') ?> · <?= esc($prop['jenisPKM']) ?></strong>
      </div>
      <div>
        <span class="text-slate-400 font-bold block text-[10px] uppercase">Dosen Pembimbing</span>
        <strong class="text-[#112250]"><?= esc($prop['namaPembimbing'] ?? '-') ?></strong>
        <span class="text-slate-500">(NIP <?= esc($prop['nipPembimbing'] ?? '-') ?>)</span>
      </div>
      <div class="sm:col-span-2">
        <span class="text-slate-400 font-bold block text-[10px] uppercase">Judul Proposal</span>
        <strong class="text-[#112250]"><?= esc($prop['judulProposal']) ?></strong>
      </div>
    </div>

    <div class="overflow-x-auto bg-white rounded-xl border border-slate-200">
      <table class="w-full text-left border-collapse text-xs">
        <thead>
          <tr class="bg-slate-50 border-b border-slate-200 text-[10px] uppercase text-slate-500">
            <th class="py-2 px-3">No</th>
            <th class="py-2 px-3">Nama Lengkap</th>
            <th class="py-2 px-3">NIM</th>
            <th class="py-2 px-3">Program Studi</th>
            <th class="py-2 px-3">Peran</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
          <?php foreach ($anggota as $idx => $m): ?>
            <tr>
              <td class="py-2 px-3"><?= $idx + 1 ?></td>
              <td class="py-2 px-3 font-bold text-[#112250]"><?= esc($m['namaLengkap']) ?></td>
              <td class="py-2 px-3 font-mono text-slate-600"><?= esc($m['nim']) ?></td>
              <td class="py-2 px-3 text-slate-600"><?= esc($m['programStudi']) ?></td>
              <td class="py-2 px-3 font-bold"><?= $m['role'] === 'Ketua' ? 'Ketua' : 'Anggota' ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>

    <div class="space-y-1.5">
      <p class="font-extrabold uppercase tracking-wider text-[#112250] text-[11px]">Rincian Perbaikan / Revisi yang Telah Dilakukan Tim</p>
      <div class="p-4 rounded-xl bg-white border border-slate-200 text-slate-700 whitespace-pre-line leading-relaxed min-h-[72px]">
        <?= trim((string) ($prop['rincianRevisiKetua'] ?? '')) !== '' ? esc($prop['rincianRevisiKetua']) : '<span class="text-slate-400 italic">Ketua tim belum mengisi rincian perbaikan.</span>' ?>
      </div>
    </div>

    <div class="flex justify-end pt-3 border-t border-slate-200">
      <div class="w-64 text-center space-y-1.5">
        <p class="text-[11px] text-slate-500">Jakarta, <?= esc($prop['tglTtdPembimbing'] ?? date('Y-m-d')) ?></p>
        <p class="font-extrabold text-[#112250]">Dosen Pembimbing PKM</p>
        <div class="h-20 flex items-center justify-center">
          <?php if ($isSigned): ?>
            <img src="<?= base_url($prop['ttdPembimbing']) ?>" alt="TTD Pembimbing" class="max-h-16 object-contain">
          <?php else: ?>
            <span class="px-3 py-1 rounded-lg border border-dashed border-amber-400 bg-amber-50 text-amber-700 text-[11px] font-bold">Menunggu TTD Pembimbing</span>
          <?php endif; ?>
        </div>
        <p class="font-bold text-[#112250] underline"><?= esc($prop['namaPembimbing'] ?? '-') ?></p>
        <p class="text-[10px] text-slate-500">NIP <?= esc($prop['nipPembimbing'] ?? '-') ?></p>
      </div>
    </div>
  </div>

  <!-- AREA TINDAKAN BERDASARKAN STATUS (MERAH BILA DITOLAK, HIJAU BILA DISETUJUI, 2 KARTU AKSI BILA DIAJUKAN) -->
  <?php if ($isSigned): ?>
    <!-- STATUS DISETUJUI & BER-TTD (HIJAU) -->
    <div class="p-6 rounded-2xl bg-emerald-50 border-2 border-emerald-300 text-emerald-950 flex flex-col sm:flex-row items-center justify-between gap-5">
      <div class="space-y-1.5 text-xs">
        <span class="inline-block px-3 py-1 rounded-full bg-emerald-600 text-white text-[11px] font-extrabold">✓ Disetujui &amp; Ber-TTD Digital</span>
        <p class="text-sm font-extrabold text-emerald-900 mt-1">Surat Pengajuan TTD Telah Anda Sahkan</p>
        <p class="text-emerald-800">Disahkan pada tanggal <strong><?= esc($prop['tglTtdPembimbing']) ?></strong>. Mahasiswa kini dapat mengunduh PDF Surat Pengajuan ber-TTD Anda.</p>
        <a href="<?= base_url('pembimbing/surat-revisi/cetak/' . (int) $prop['idProposal']) ?>" target="_blank"
           class="inline-flex items-center gap-1.5 mt-2 px-4 py-2 rounded-xl bg-emerald-700 text-white text-xs font-extrabold hover:bg-emerald-800">
          Unduh / Cetak PDF Ber-TTD &rarr;
        </a>
      </div>
      <div class="bg-white p-3 rounded-2xl border border-emerald-200 shrink-0 text-center">
        <img src="<?= base_url($prop['ttdPembimbing']) ?>" alt="TTD Pembimbing" class="h-20 mx-auto object-contain">
        <p class="text-[10px] font-bold text-emerald-700 mt-1">TTD Pembimbing Sah</p>
      </div>
    </div>

  <?php elseif ($isRejected): ?>
    <!-- STATUS DITOLAK (MERAH — TIDAK BISA TTD SEBELUM MAHASISWA AJUKAN ULANG) -->
    <div class="p-5 rounded-2xl bg-rose-50 border-2 border-rose-200 text-rose-900 space-y-1.5 text-xs">
      <p class="text-sm font-extrabold text-rose-800">Pengajuan TTD Ditolak &mdash; Menunggu Mahasiswa Mengirim Ulang Pengajuan &amp; Link Revisi</p>
      <p><strong>Catatan Penolakan Anda:</strong> <?= esc($prop['catatanPenolakanPembimbing'] ?: '-') ?></p>
      <p class="text-[11px] text-rose-700/80 pt-1">Aksi tanda tangan digital terkunci sampai Ketua Kelompok memperbarui rincian/lampiran revisi dan mengajukan ulang surat ini.</p>
    </div>

  <?php elseif (! $isPending): ?>
    <!-- BELUM DIAJUKAN -->
    <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1">
      <p class="font-extrabold text-sm">Belum Diajukan oleh Ketua Kelompok</p>
      <p>Tombol persetujuan &amp; TTD Digital akan terbuka otomatis setelah Ketua Kelompok mengisi rincian revisi dan mengajukan Surat Pengajuan TTD.</p>
    </div>

  <?php else: ?>
    <!-- STATUS DIAJUKAN KE PEMBIMBING: 2 KARTU AKSI BERDAMPINGAN (TOLAK KIRI | SETUJUI & TTD KANAN) -->
    <div class="grid lg:grid-cols-2 gap-5 items-stretch pt-1">
      <!-- KIRI: TOLAK & KEMBALIKAN -->
      <form action="<?= base_url('pembimbing/surat-revisi/tolak/' . (int) $prop['idProposal']) ?>" method="post"
            onsubmit="return confirm('Tolak pengajuan TTD ini dan kembalikan ke mahasiswa untuk diperbaiki?')"
            class="p-5 rounded-2xl bg-rose-50/50 border border-rose-200 flex flex-col justify-between space-y-3">
        <?= csrf_field() ?>
        <div class="space-y-2">
          <h3 class="text-sm font-extrabold text-rose-800">Masih Ada Kekurangan? Tolak &amp; Kembalikan</h3>
          <p class="text-[11px] text-rose-700/90">Mahasiswa wajib memperbaiki berkas/rincian revisi lalu mengajukan ulang sebelum Anda dapat membubuhkan TTD.</p>
          <textarea name="catatanPenolakanPembimbing" rows="5" required
                    placeholder="Tuliskan catatan alasan penolakan TTD (cth. format anggaran Bab 4 belum sesuai revisi Administrasi)..."
                    class="w-full px-3.5 py-2.5 rounded-xl bg-white border border-rose-200 text-xs text-slate-800 outline-none focus:ring-2 focus:ring-rose-500"></textarea>
        </div>
        <button type="submit" class="w-full py-3 rounded-xl bg-rose-600 text-white text-xs font-extrabold hover:bg-rose-700 transition shadow-xs">
          Tolak TTD &amp; Kembalikan ke Mahasiswa
        </button>
      </form>

      <!-- KANAN: SETUJUI & BUBUHKAN TTD DIGITAL -->
      <form id="formTtdPembimbing" action="<?= base_url('pembimbing/surat-revisi/ttd/' . (int) $prop['idProposal']) ?>" method="post"
            onsubmit="return validatePembimbingSign()"
            class="p-5 rounded-2xl bg-white border border-slate-200 flex flex-col justify-between space-y-3">
        <?= csrf_field() ?>
        <div class="space-y-2.5">
          <div class="flex items-center justify-between gap-2">
            <h3 class="text-sm font-extrabold text-[#112250]">Setujui &amp; Bubuhkan TTD Digital</h3>
            <button type="button" id="btnClearTtdPemb" class="text-xs font-bold text-rose-600 hover:underline">Bersihkan</button>
          </div>

          <div class="rounded-2xl border-2 border-dashed border-[#3C507D]/35 bg-[#FAF8F5] p-2">
            <canvas id="canvasTtdPemb" width="460" height="150" class="w-full h-36 bg-white rounded-xl cursor-crosshair touch-none"></canvas>
          </div>
          <input type="hidden" id="inputTtdPemb" name="ttd_canvas">

          <label class="flex items-start gap-2 text-xs text-slate-600 cursor-pointer pt-1">
            <input type="checkbox" id="chkSetujuTtd" required class="mt-0.5 rounded border-slate-300">
            <span>Saya menyetujui revisi proposal &amp; mengesahkan Surat Pengajuan TTD Pembimbing.</span>
          </label>
        </div>
        <button type="submit" class="w-full py-3 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition shadow-sm">
          Setujui &amp; Kirim Surat Ber-TTD
        </button>
      </form>
    </div>
  <?php endif; ?>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  const sigPemb = initSignatureCanvas('canvasTtdPemb', 'inputTtdPemb', 'btnClearTtdPemb');
  function validatePembimbingSign() {
    if (!sigPemb || sigPemb.isEmpty()) {
      alert('Silakan bubuhkan Tanda Tangan Digital pada area kanvas terlebih dahulu.');
      return false;
    }
    const chk = document.getElementById('chkSetujuTtd');
    if (chk && !chk.checked) {
      alert('Harap centang pernyataan persetujuan terlebih dahulu.');
      return false;
    }
    document.getElementById('inputTtdPemb').value = sigPemb.exportPng();
    return true;
  }
</script>
<?= $this->endSection() ?>
