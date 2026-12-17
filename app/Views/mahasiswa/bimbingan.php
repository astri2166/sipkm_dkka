<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$isKetua          = $ctx['isKetua'];
$bimbinganList    = $ctx['bimbingan'];
$pen              = $ctx['peninjauan'];
$prop             = $ctx['proposal'];
$hasTtdPeninjau   = $pen && ! empty($pen['ttdPeninjau']) && $pen['statusSuratRevisi'] !== 'Belum Terbit';
$hasTtdPembimbing = $pen && ! empty($pen['ttdPembimbing']) && $pen['statusSuratRevisi'] === 'Disetujui & Ber-TTD';
?>

<!-- 2 TAB BIMBINGAN -->
<div class="flex flex-wrap items-center gap-2">
  <a href="<?= base_url('mahasiswa/bimbingan?tab=logbook') ?>"
     class="px-5 py-2.5 rounded-full text-xs font-extrabold transition <?= $activeTab !== 'pra_final' ? 'bg-[#112250] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#112250]' ?>">
    1. Logbook Bimbingan Rutin (<?= count($bimbinganList) ?>)
  </a>
  <a href="<?= base_url('mahasiswa/bimbingan?tab=pra_final') ?>"
     class="px-5 py-2.5 rounded-full text-xs font-extrabold transition <?= $activeTab === 'pra_final' ? 'bg-[#112250] text-white shadow-sm' : 'bg-white border border-slate-200 text-slate-600 hover:border-[#112250]' ?>">
    2. Pengajuan Draft Pra-Final ke Pembimbing
  </a>
</div>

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
          <input type="text" name="topikBimbingan" required maxlength="100" placeholder="Mis. Finalisasi Bab 2 Tinjauan Pustaka & RAB" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold">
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
  <!-- TAB 2: PENGAJUAN DRAFT PRA-FINAL KE PEMBIMBING (TTD SURAT REVISI) -->
  <div class="bg-white rounded-3xl border border-slate-200/80 p-6 shadow-xs space-y-5">
    <h2 class="text-base font-extrabold text-[#112250]">Pengajuan Draft Pra-Final untuk Pengesahan TTD Pembimbing</h2>

    <?php if (! $hasTtdPeninjau): ?>
      <div class="p-6 rounded-2xl bg-[#FAF8F5] border border-slate-200 text-xs text-slate-600 space-y-1">
        <p class="font-bold text-[#112250]">Menunggu Surat Hasil Revisi dari Dosen Peninjau</p>
        <p>Pengajuan pengesahan TTD ke Dosen Pembimbing baru aktif setelah proposal Anda ditinjau dan ditandatangani oleh Dosen Peninjau DKKA.</p>
      </div>
    <?php elseif ($hasTtdPembimbing): ?>
      <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 space-y-2">
        <p class="font-extrabold text-sm text-emerald-800">Surat Revisi Sudah Disetujui & Ber-TTD Pembimbing</p>
        <p>Dosen Pembimbing telah mengesahkan Surat Revisi pada tanggal <?= esc($pen['tglTtdPembimbing']) ?>. Lanjutkan unduh PDF & unggah Folder Drive Final pada menu Surat & Revisi Final.</p>
        <a href="<?= base_url('mahasiswa/revisi') ?>" class="inline-block mt-1 px-4 py-2 rounded-xl bg-emerald-700 text-white font-bold">Ke Menu Surat & Revisi Final &rarr;</a>
      </div>
    <?php else: ?>
      <?php if ($pen['statusSuratRevisi'] === 'Ditolak Pembimbing'): ?>
        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-xs text-rose-900 space-y-1">
          <p class="font-extrabold text-rose-800">Pengajuan TTD Ditolak Pembimbing — Harap Perbaiki Draft Pra-Final</p>
          <p>Alasan Pembimbing: <strong><?= esc($pen['catatanPenolakanPembimbing']) ?></strong></p>
        </div>
      <?php endif; ?>

      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200 text-xs">
        Status Saat Ini: <strong class="text-[#112250]"><?= esc($pen['statusSuratRevisi']) ?></strong>
      </div>

      <?php if ($isKetua): ?>
        <form action="<?= base_url('mahasiswa/bimbingan/ajukan-pra-final') ?>" method="post" class="space-y-4">
          <?= csrf_field() ?>
          <div>
            <label class="block text-xs font-bold text-slate-700 mb-1.5">Tautan Google Drive Draft Pra-Final (Sudah Direvisi sesuai Surat Peninjau)</label>
            <div class="flex flex-col sm:flex-row gap-2">
              <input type="url" id="praFinalDriveUrl" name="tautanGoogleDocs" value="<?= esc($prop['tautanGoogleDocs'] ?? '') ?>" required
                     placeholder="https://drive.google.com/file/d/... atau https://drive.google.com/drive/folders/..."
                     class="flex-1 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
              <button type="button" onclick="cekDriveLink('praFinalDriveUrl', 'praFinalDriveMsg')"
                      class="px-4 py-2.5 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F] whitespace-nowrap">
                Cek Akses Tautan
              </button>
            </div>
            <div class="mt-2 p-3 rounded-xl bg-amber-50/90 border border-amber-200 text-[11px] text-amber-900 flex items-start gap-2">
              <span class="w-4 h-4 rounded-full bg-amber-500 text-white text-[10px] font-extrabold flex items-center justify-center shrink-0 mt-0.5">!</span>
              <p>Pastikan tautan <strong>Google Drive</strong> sudah diatur ke <strong>Siapa saja yang memiliki link (Anyone with the link) &rarr; Pelihat (Viewer)</strong> agar dapat dibuka oleh Dosen Pembimbing.</p>
            </div>
            <p id="praFinalDriveMsg" class="mt-1.5 text-xs font-semibold text-slate-500"></p>
          </div>
          <button type="submit" class="px-6 py-3 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D]">
            <?= $pen['statusSuratRevisi'] === 'Ditolak Pembimbing' ? 'Ajukan Ulang Pra-Final ke Pembimbing' : 'Ajukan Draft Pra-Final untuk TTD Pembimbing' ?>
          </button>
        </form>
      <?php endif; ?>
    <?php endif; ?>
  </div>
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
