<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$isKetua            = $ctx['isKetua'];
$bimbinganList      = $ctx['bimbingan'];
$kel                = $ctx['kelompok'];
$anggotaList        = $ctx['anggota'];
$prop               = $ctx['proposal'];
$statusPengajuanTtd = (string) ($prop['statusPengajuanTtd'] ?? 'Belum Diajukan');
$hasTtdPembimbing   = $prop && ! empty($prop['ttdPembimbing']) && $statusPengajuanTtd === 'Disetujui & Ber-TTD';
$isWaitingPembimbing = $statusPengajuanTtd === 'Diajukan ke Pembimbing';
?>

<?php if ($activeTab !== 'pra_final'): ?>
  <?php if ($isKetua): ?>
    <!-- FORM CATAT SESI LOGBOOK BARU -->
    <form action="<?= base_url('mahasiswa/bimbingan/tambah') ?>" method="post" class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-4">
      <?= csrf_field() ?>
      <h2 class="text-sm font-extrabold text-[#112250]">Catat Sesi Logbook Bimbingan Baru</h2>
      <div class="grid sm:grid-cols-3 gap-4">
        <div>
          <label class="block text-xs font-bold text-slate-600 mb-1">Tanggal Bimbingan</label>
          <input type="date" name="tglBimbingan" value="<?= date('Y-m-d') ?>" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
        </div>
        <div class="sm:col-span-2">
          <label class="block text-xs font-bold text-slate-600 mb-1">Topik Bimbingan</label>
          <input type="text" name="topikBimbingan" required maxlength="100" placeholder="Cth. Finalisasi Bab 2 Tinjauan Pustaka & RAB" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Tautan Draft Google Drive (Akses Terbuka untuk Semua Orang)</label>
        <div class="flex flex-col sm:flex-row gap-2">
          <input type="url" id="logbookDriveUrl" name="tautanDraftDocs" value="<?= esc(old('tautanDraftDocs')) ?>" required
                 placeholder="https://drive.google.com/file/d/... atau https://drive.google.com/drive/folders/..."
                 class="flex-1 px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
          <button type="button" onclick="cekDriveLink('logbookDriveUrl', 'logbookDriveMsg')"
                  class="px-4 py-2.5 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F] whitespace-nowrap">
            Cek Akses Tautan
          </button>
        </div>
        <div class="mt-2 p-3 rounded-xl bg-amber-50/90 border border-amber-200 text-[11px] text-amber-900 flex items-start gap-2">
          <span class="w-4 h-4 rounded-full bg-amber-500 text-white text-[10px] font-extrabold flex items-center justify-center shrink-0 mt-0.5">!</span>
          <p>Gunakan tautan <strong>Google Drive</strong> (<code>https://drive.google.com/...</code>) dan pastikan akses berbagi sudah dibuka: <strong>Siapa saja yang memiliki link (Anyone with the link) &rarr; Pelihat (Viewer)</strong> agar tidak terkunci.</p>
        </div>
        <p id="logbookDriveMsg" class="mt-1.5 text-xs font-semibold text-slate-500"></p>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-600 mb-1">Ringkasan Progres Mahasiswa</label>
        <textarea name="progresMahasiswa" rows="2" required placeholder="Jelaskan bagian yang telah disusun atau diperbaiki..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs"></textarea>
      </div>
      <div class="flex justify-end">
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">Simpan Logbook Bimbingan</button>
      </div>
    </form>
  <?php else: ?>
    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
      Anda login sebagai <strong>Anggota</strong> (Mode Pantau). Penambahan atau pengiriman ulang logbook bimbingan dilakukan oleh Ketua Kelompok.
    </div>
  <?php endif; ?>

  <!-- DAFTAR SESI LOGBOOK TERSTRUKTUR -->
  <div class="space-y-5">
    <?php if (empty($bimbinganList)): ?>
      <div class="bg-white rounded-3xl border border-slate-200 p-8 text-center text-xs text-slate-500">Belum ada catatan sesi bimbingan.</div>
    <?php else: ?>
      <?php
      $totalLogbook = count($bimbinganList);
      foreach ($bimbinganList as $idx => $b):
        $logbookNo = $totalLogbook - $idx;
        $parsed    = \App\Models\BimbinganModel::parseRiwayat($b);
        $riwayat   = $parsed['riwayat'];
        $revCount  = $parsed['jumlahRevisi'];
        $nextRev   = $revCount + 1;
        $isFinal   = ($b['statusBimbingan'] === 'Disetujui');
        $badgeCls  = match ($b['statusBimbingan']) {
          'Disetujui'       => 'bg-emerald-100 text-emerald-700 border-emerald-200',
          'Perlu Perbaikan' => 'bg-rose-100 text-rose-700 border-rose-200',
          default           => 'bg-amber-100 text-amber-800 border-amber-200',
        };
      ?>
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xs overflow-hidden">
          <!-- HEADER LOGBOOK -->
          <div class="px-5 sm:px-6 py-4 bg-[#FAF8F5] border-b border-slate-100 flex flex-wrap items-center justify-between gap-3">
            <div class="flex items-center gap-3 min-w-0">
              <span class="px-3 py-1 rounded-xl bg-[#112250] text-[#E0C58F] text-xs font-extrabold whitespace-nowrap shrink-0">
                Logbook #<?= $logbookNo ?>
              </span>
              <div class="min-w-0">
                <h3 class="text-sm font-extrabold text-[#112250] truncate"><?= esc($b['topikBimbingan']) ?></h3>
                <p class="text-[11px] text-slate-500">
                  Update terakhir: <?= esc($b['tglBimbingan']) ?>
                  <?php if ($revCount > 0): ?>
                    · <span class="font-bold text-[#3C507D]"><?= $revCount ?>x Revisi</span>
                  <?php endif; ?>
                </p>
              </div>
            </div>
            <span class="px-3 py-1 rounded-full border text-[11px] font-extrabold whitespace-nowrap <?= $badgeCls ?>">
              <?= $isFinal ? '✓ Disetujui (Final)' : esc($b['statusBimbingan']) ?>
            </span>
          </div>

          <!-- TIMELINE RIWAYAT LOGBOOK (PENGISIAN AWAL -> EVALUASI -> REVISI -> FINAL) -->
          <div class="p-5 sm:p-6">
            <div class="relative pl-7 space-y-4 before:content-[''] before:absolute before:left-[11px] before:top-2 before:bottom-2 before:w-0.5 before:bg-slate-200">
              <?php foreach ($riwayat as $stepIdx => $item):
                $aktor    = (string) ($item['aktor'] ?? 'Mahasiswa');
                $tahap    = (string) ($item['tahap'] ?? 'Pengisian Awal');
                $stItem   = (string) ($item['status'] ?? '');
                $isPemb   = ($aktor === 'Pembimbing');
                $isStepOk = ($stItem === 'Disetujui');
                $isStepRej = ($stItem === 'Perlu Perbaikan');

                $dotCls = $isStepOk
                  ? 'bg-emerald-600 text-white'
                  : ($isStepRej ? 'bg-rose-500 text-white' : ($isPemb ? 'bg-amber-500 text-white' : 'bg-[#112250] text-[#E0C58F]'));
                $boxCls = $isStepOk
                  ? 'bg-emerald-50/70 border-emerald-200'
                  : ($isStepRej ? 'bg-rose-50/60 border-rose-200' : ($isPemb ? 'bg-amber-50/60 border-amber-200' : 'bg-[#FAF8F5] border-slate-200/80'));
              ?>
                <div class="relative">
                  <span class="absolute -left-7 top-2.5 w-6 h-6 rounded-full flex items-center justify-center text-[10px] font-extrabold ring-4 ring-white <?= $dotCls ?>">
                    <?= $isStepOk ? '✓' : ($isStepRej ? '!' : ($stepIdx + 1)) ?>
                  </span>
                  <div class="p-3.5 rounded-2xl border <?= $boxCls ?> space-y-1.5">
                    <div class="flex flex-wrap items-center justify-between gap-2">
                      <div class="flex items-center gap-2">
                        <span class="text-xs font-extrabold text-[#112250]"><?= esc($tahap) ?></span>
                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold <?= $isPemb ? 'bg-white text-[#3C507D] border border-slate-200' : 'bg-[#112250]/10 text-[#112250]' ?>">
                          <?= $isPemb ? 'Dosen Pembimbing' : 'Mahasiswa' ?>
                        </span>
                      </div>
                      <span class="text-[10px] font-semibold text-slate-400"><?= esc($item['tanggal'] ?? '') ?></span>
                    </div>

                    <p class="text-xs text-slate-700 leading-relaxed whitespace-pre-line"><?= esc($item['isi'] ?? '-') ?></p>

                    <?php if (! empty($item['tautan'])): ?>
                      <div class="pt-1">
                        <a href="<?= esc($item['tautan']) ?>" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-white border border-slate-200 text-[11px] font-bold text-[#3C507D] hover:border-[#112250] hover:text-[#112250] transition">
                          <span>Buka File Google Drive (<?= esc($tahap) ?>)</span>
                          <span>&#8599;</span>
                        </a>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <?php if ($isKetua && $isFinal && ! $prop): ?>
              <div class="mt-4 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div class="text-xs text-emerald-900">
                  <p class="font-extrabold text-emerald-800">✓ Draft Sudah Disetujui (Final) oleh Dosen Pembimbing</p>
                  <p class="text-[11px] mt-0.5">Tautan Google Drive final ini siap diteruskan ke Admin DKKA melalui menu Proposal Awal.</p>
                </div>
                <a href="<?= base_url('mahasiswa/proposal') ?>"
                   class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold hover:bg-emerald-700 transition whitespace-nowrap shrink-0">
                  Lanjut Kirim Proposal Awal &rarr;
                </a>
              </div>
            <?php endif; ?>

            <!-- INLINE FORM REVISI #N (HANYA MUNCUL JIKA PERLU PERBAIKAN) -->
            <?php if ($isKetua && $b['statusBimbingan'] === 'Perlu Perbaikan'): ?>
              <form action="<?= base_url('mahasiswa/bimbingan/perbaikan/' . (int) $b['idBimbingan']) ?>" method="post"
                    class="mt-5 p-4 sm:p-5 rounded-2xl bg-rose-50/60 border border-rose-200 space-y-3">
                <?= csrf_field() ?>
                <div class="flex flex-wrap items-center justify-between gap-2">
                  <p class="text-xs font-extrabold text-rose-800">Kirim Revisi #<?= $nextRev ?> untuk Logbook #<?= $logbookNo ?></p>
                  <span class="text-[10px] font-bold text-rose-600">Riwayat sebelumnya tetap tersimpan</span>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Tautan Google Drive Revisi #<?= $nextRev ?> (Wajib Tempel Link Terbaru · Akses Terbuka)</label>
                  <div class="flex flex-col sm:flex-row gap-2">
                    <input type="url" id="revDriveUrl_<?= (int) $b['idBimbingan'] ?>" name="tautanDraftDocs" value="" required
                           placeholder="Tempel tautan Google Drive hasil revisi terbaru (https://drive.google.com/...)"
                           class="flex-1 px-3.5 py-2 rounded-xl border border-rose-200 bg-white text-xs font-semibold text-[#112250]">
                    <button type="button" onclick="cekDriveLink('revDriveUrl_<?= (int) $b['idBimbingan'] ?>', 'revDriveMsg_<?= (int) $b['idBimbingan'] ?>')"
                            class="px-3.5 py-2 rounded-xl bg-[#E0C58F]/50 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F] whitespace-nowrap">
                      Cek Akses Tautan
                    </button>
                  </div>
                  <p id="revDriveMsg_<?= (int) $b['idBimbingan'] ?>" class="mt-1 text-[11px] font-semibold text-slate-500"></p>
                </div>
                <div>
                  <label class="block text-[11px] font-bold text-slate-600 mb-1">Catatan Perbaikan Mahasiswa</label>
                  <textarea name="progresMahasiswa" rows="2" required placeholder="Jelaskan poin perbaikan yang sudah dikerjakan sesuai masukan pembimbing..."
                            class="w-full px-3.5 py-2 rounded-xl border border-rose-200 bg-white text-xs"></textarea>
                </div>
                <div class="flex justify-end">
                  <button type="submit" class="px-4 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] shadow-xs">
                    Kirim Revisi #<?= $nextRev ?> ke Pembimbing
                  </button>
                </div>
              </form>
            <?php endif; ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>
  </div>

<?php else: ?>
  <!-- TAB 2: PENGAJUAN TTD PEMBIMBING (KARTU 1: SURAT PENGAJUAN TTD + KARTU 2: TAUTAN DRIVE LAMPIRAN) -->
  <?php if (! $prop): ?>
    <div class="bg-white rounded-3xl border border-slate-200/80 p-8 text-center space-y-2 shadow-xs">
      <h2 class="text-base font-extrabold text-[#112250]">Proposal Awal Belum Diunggah</h2>
      <p class="text-xs text-slate-500 max-w-lg mx-auto">Unggah Proposal Awal terlebih dahulu pada menu <strong>Proposal Awal</strong> agar Surat Pengajuan TTD Pembimbing otomatis terisi dengan data tim dan judul proposal Anda.</p>
    </div>
  <?php else: ?>
    <div class="space-y-6">
      <!-- KARTU 1: SURAT PENGAJUAN TTD PEMBIMBING (FORMAT BAKU OTOMATIS SISTEM, 1 TTD PEMBIMBING) -->
      <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
          <div>
            <span class="px-2.5 py-0.5 rounded-full bg-[#112250]/10 text-[#112250] text-[10px] font-extrabold">Kartu 1 · Format Baku Otomatis Sistem</span>
            <h2 class="text-base font-extrabold text-[#112250] mt-1">Surat Pengajuan TTD Dosen Pembimbing</h2>
            <p class="text-xs text-slate-500">Identitas kelompok, judul, dosen pembimbing, dan susunan tim ditarik otomatis dari database.</p>
          </div>
          <div class="flex flex-wrap items-center gap-2">
            <?php
            $stTtdBadge = match ($statusPengajuanTtd) {
              'Disetujui & Ber-TTD'    => 'bg-emerald-100 text-emerald-700',
              'Diajukan ke Pembimbing' => 'bg-sky-100 text-sky-800',
              'Ditolak Pembimbing'     => 'bg-rose-100 text-rose-700',
              default                  => 'bg-slate-100 text-slate-600',
            };
            ?>
            <span class="px-3 py-1.5 rounded-full text-xs font-extrabold <?= $stTtdBadge ?>">
              <?= esc($statusPengajuanTtd) ?>
            </span>
            <a href="<?= base_url('mahasiswa/bimbingan/cetak-surat-ttd') ?>" target="_blank"
               class="px-4 py-2 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F] transition whitespace-nowrap">
              Pratinjau / Unduh PDF
            </a>
          </div>
        </div>

        <?php if ($statusPengajuanTtd === 'Ditolak Pembimbing' && ! empty($prop['catatanPenolakanPembimbing'])): ?>
          <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
            <p class="font-extrabold text-rose-800">Pengajuan TTD Ditolak Pembimbing — Harap Perbaiki Rincian / Bukti Revisi</p>
            <p>Catatan Pembimbing: <strong><?= esc($prop['catatanPenolakanPembimbing']) ?></strong></p>
          </div>
        <?php endif; ?>

        <!-- PRATINJAU SURAT BAKU INTERAKTIF -->
        <form id="formAjukanTtdPembimbing" action="<?= base_url('mahasiswa/bimbingan/ajukan-ttd') ?>" method="post" class="space-y-5">
          <?= csrf_field() ?>
          <div class="rounded-2xl border border-slate-300 bg-[#FAF8F5]/50 p-5 sm:p-7 space-y-5 text-xs">
            <!-- KOP MINI -->
            <div class="flex items-center gap-4 pb-3 border-b-2 border-[#112250]">
              <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="Logo UBL" class="w-12 h-12 object-contain shrink-0">
              <div class="flex-1 text-center">
                <p class="font-bold uppercase text-[11px] text-slate-600">Universitas Budi Luhur</p>
                <p class="font-extrabold uppercase text-sm text-[#112250]">Surat Pengajuan Tanda Tangan Dosen Pembimbing PKM</p>
                <p class="text-[11px] text-slate-500">Tahun Periode <?= esc($kel['tahunPeriode'] ?? date('Y')) ?></p>
              </div>
            </div>

            <!-- IDENTITAS OTOMATIS -->
            <div class="grid sm:grid-cols-2 gap-3 bg-white p-4 rounded-xl border border-slate-200">
              <div><span class="text-slate-400 font-bold block text-[10px] uppercase">Kelompok &amp; Skema</span><strong class="text-[#112250]"><?= esc($kel['namaKelompok'] ?? '-') ?> · <?= esc($prop['jenisPKM']) ?></strong></div>
              <div><span class="text-slate-400 font-bold block text-[10px] uppercase">Dosen Pembimbing</span><strong class="text-[#112250]"><?= esc($kel['namaPembimbing'] ?? '-') ?></strong> <span class="text-slate-500">(NIP <?= esc($kel['nipPembimbing'] ?? '-') ?>)</span></div>
              <div class="sm:col-span-2"><span class="text-slate-400 font-bold block text-[10px] uppercase">Judul Proposal</span><strong class="text-[#112250]"><?= esc($prop['judulProposal']) ?></strong></div>
            </div>

            <!-- TABEL SUSUNAN TIM -->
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
                  <?php foreach ($anggotaList as $idx => $m): ?>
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

            <!-- KOLOM TEKS INTERAKTIF RINCIAN PERBAIKAN KETUA -->
            <div class="space-y-1.5">
              <label for="rincianRevisiKetua" class="block text-xs font-extrabold uppercase tracking-wider text-[#112250]">
                Rincian Perbaikan / Revisi yang Telah Dilakukan Tim
              </label>
              <textarea id="rincianRevisiKetua" name="rincianRevisiKetua" rows="5" required
                        <?= (! $isKetua || $isWaitingPembimbing || $hasTtdPembimbing) ? 'readonly' : '' ?>
                        placeholder="Tuliskan poin-poin perbaikan Administrasi & Substansi yang telah dilakukan tim sesuai masukan Dosen Peninjau..."
                        class="w-full px-4 py-3 rounded-xl border border-slate-300 text-xs font-medium text-slate-800 outline-none focus:ring-2 focus:ring-[#112250] <?= (! $isKetua || $isWaitingPembimbing || $hasTtdPembimbing) ? 'bg-slate-100 cursor-not-allowed' : 'bg-white' ?>"><?= esc(old('rincianRevisiKetua', $prop['rincianRevisiKetua'] ?? '')) ?></textarea>
            </div>

            <!-- 1 BLOK TTD SAJA: DOSEN PEMBIMBING (TANPA BLOK PERNYATAAN & TANPA TTD MAHASISWA) -->
            <div class="flex justify-end pt-3 border-t border-slate-200">
              <div class="w-64 text-center space-y-1.5">
                <p class="text-[11px] text-slate-500">Jakarta, <?= esc($prop['tglTtdPembimbing'] ?? date('Y-m-d')) ?></p>
                <p class="font-extrabold text-[#112250]">Dosen Pembimbing PKM</p>
                <div class="h-20 flex items-center justify-center">
                  <?php if ($hasTtdPembimbing): ?>
                    <img src="<?= base_url($prop['ttdPembimbing']) ?>" alt="TTD Pembimbing" class="max-h-16 object-contain">
                  <?php else: ?>
                    <span class="px-3 py-1 rounded-lg border border-dashed border-amber-400 bg-amber-50 text-amber-700 text-[11px] font-bold">Menunggu TTD Pembimbing</span>
                  <?php endif; ?>
                </div>
                <p class="font-bold text-[#112250] underline"><?= esc($kel['namaPembimbing'] ?? '-') ?></p>
                <p class="text-[10px] text-slate-500">NIP <?= esc($kel['nipPembimbing'] ?? '-') ?></p>
              </div>
            </div>
          </div>

          <!-- AKSI TEPAT DI BAWAH SURAT -->
          <?php if ($hasTtdPembimbing): ?>
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div class="text-xs text-emerald-900">
                <p class="font-extrabold text-emerald-800">✓ Surat Pengajuan TTD Telah Disetujui &amp; Ber-TTD Dosen Pembimbing</p>
                <p class="text-[11px] mt-0.5">Disahkan pada <?= esc($prop['tglTtdPembimbing']) ?>. Unduh PDF surat ini dan sertakan di Folder Revisi Final DKKA.</p>
              </div>
              <a href="<?= base_url('mahasiswa/bimbingan/cetak-surat-ttd') ?>" target="_blank"
                 class="px-4 py-2.5 rounded-xl bg-emerald-600 text-white text-xs font-extrabold hover:bg-emerald-700 whitespace-nowrap shrink-0">
                Unduh PDF Ber-TTD &rarr;
              </a>
            </div>
          <?php elseif ($isWaitingPembimbing): ?>
            <div class="p-4 sm:p-5 rounded-2xl bg-sky-50/80 border border-sky-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
              <div>
                <p class="text-xs sm:text-sm font-extrabold text-[#112250]">Surat Pengajuan TTD Sedang Menunggu TTD Dosen Pembimbing</p>
                <p class="text-[11px] text-slate-600 mt-0.5">Dosen Pembimbing kini dapat langsung mempratinjau surat ini dan membubuhkan tanda tangan digital.</p>
              </div>
              <?php if ($isKetua): ?>
                <button type="submit" form="formTarikTtdPembimbing"
                        class="px-4 py-2 rounded-xl bg-white border border-slate-200 text-xs font-extrabold text-[#112250] hover:border-[#112250] transition whitespace-nowrap shrink-0 shadow-xs">
                  Tarik &amp; Edit Ulang
                </button>
              <?php endif; ?>
            </div>
          <?php elseif ($isKetua): ?>
            <div class="flex justify-end">
              <button type="submit" class="px-6 py-3 rounded-xl bg-[#112250] text-white text-xs sm:text-sm font-extrabold hover:bg-[#3C507D] shadow-md transition">
                <?= $statusPengajuanTtd === 'Ditolak Pembimbing' ? 'Ajukan Ulang Surat Pengajuan TTD ke Pembimbing' : 'Ajukan Surat Pengajuan TTD ke Pembimbing' ?>
              </button>
            </div>
          <?php endif; ?>
        </form>

        <?php if ($isKetua && $isWaitingPembimbing): ?>
          <form id="formTarikTtdPembimbing" action="<?= base_url('mahasiswa/bimbingan/tarik-ttd') ?>" method="post" class="hidden">
            <?= csrf_field() ?>
          </form>
        <?php endif; ?>
      </div>

      <!-- KARTU 2 (TERPISAH DI BAWAH KARTU 1): TAUTAN FOLDER GOOGLE DRIVE LAMPIRAN BUKTI REVISI -->
      <div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-4">
        <div>
          <span class="px-2.5 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[10px] font-extrabold">Kartu 2 · Lampiran Bukti Revisi untuk Pembimbing</span>
          <h2 class="text-base font-extrabold text-[#112250] mt-1">Tautan Folder Google Drive Lampiran Revisi</h2>
          <p class="text-xs text-slate-500 mt-0.5">
            Simpan 1 tautan Folder Google Drive berisi: <strong>(1) Draft Proposal Hasil Revisi</strong> dan <strong>(2) PDF Surat Hasil Peninjauan (2 TTD Peninjau)</strong> agar Dosen Pembimbing dapat memeriksa bukti revisi sebelum membubuhkan TTD.
          </p>
        </div>

        <?php if (! empty($prop['tautanDriveLampiran'])): ?>
          <div class="p-3.5 rounded-2xl bg-emerald-50/70 border border-emerald-200 flex flex-wrap items-center justify-between gap-2 text-xs">
            <div class="min-w-0">
              <p class="font-extrabold text-emerald-800">Tautan Folder Google Drive Tersimpan:</p>
              <a href="<?= esc($prop['tautanDriveLampiran']) ?>" target="_blank" rel="noopener noreferrer" class="text-emerald-700 font-bold hover:underline break-all">
                <?= esc($prop['tautanDriveLampiran']) ?> &#8599;
              </a>
            </div>
            <span class="px-2.5 py-1 rounded-full bg-emerald-100 text-emerald-700 text-[10px] font-extrabold shrink-0">Tampil di Dasbor Pembimbing</span>
          </div>
        <?php endif; ?>

        <?php if ($isKetua): ?>
          <form action="<?= base_url('mahasiswa/bimbingan/simpan-lampiran-drive') ?>" method="post" class="space-y-3">
            <?= csrf_field() ?>
            <div class="flex flex-col sm:flex-row gap-2">
              <input type="url" id="lampiranDriveUrl" name="tautanDriveLampiran" value="<?= esc(old('tautanDriveLampiran', $prop['tautanDriveLampiran'] ?? '')) ?>" required
                     placeholder="https://drive.google.com/drive/folders/..."
                     class="flex-1 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250]">
              <button type="button" onclick="cekDriveLink('lampiranDriveUrl', 'lampiranDriveMsg')"
                      class="px-4 py-2.5 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F] whitespace-nowrap">
                Cek Akses Tautan
              </button>
              <button type="submit" class="px-5 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] whitespace-nowrap">
                Simpan Tautan Drive
              </button>
            </div>
            <p id="lampiranDriveMsg" class="text-xs font-semibold text-slate-500"></p>
          </form>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
<?php endif; ?>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  async function cekDriveLink(inputId, msgId) {
    const url = (document.getElementById(inputId)?.value || '').trim();
    const msg = document.getElementById(msgId);
    if (!msg) return;
    if (!url) {
      msg.textContent = 'Masukkan tautan Google Drive terlebih dahulu.';
      msg.className = 'mt-1.5 text-xs font-bold text-rose-600';
      return;
    }
    msg.textContent = 'Memeriksa keterbukaan hak akses Google Drive...';
    msg.className = 'mt-1.5 text-xs font-semibold text-slate-500';
    try {
      const endpoint = '<?= base_url('mahasiswa/proposal/cek-akses-drive') ?>?url=' + encodeURIComponent(url);
      const res = await fetch(endpoint, {
        method: 'GET',
        headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
      });
      const data = await res.json();
      msg.textContent = data.message || '';
      msg.className = data.ok ? 'mt-1.5 text-xs font-bold text-emerald-600' : 'mt-1.5 text-xs font-bold text-rose-600';
    } catch (e) {
      msg.textContent = 'Gagal melakukan pengecekan koneksi. Pastikan server aktif lalu coba lagi.';
      msg.className = 'mt-1.5 text-xs font-bold text-rose-600';
    }
  }
</script>
<?= $this->endSection() ?>
