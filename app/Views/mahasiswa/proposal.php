<?= $this->extend('layouts/app_layout') ?>

<?= $this->section('content') ?>
<?php
$isEn               = \App\Libraries\SipkmHelper::getLang() === 'en';
$prop               = $ctx['proposal'];
$isKetua            = $ctx['isKetua'];
$approvedBimbingan  = $approvedBimbingan ?? null;
$hasApprovedLogbook = ! empty($approvedBimbingan);
$canSubmitNew       = $prop !== null || $hasApprovedLogbook;
$editable           = $isKetua && $canSubmitNew && (! $prop || $prop['statusProposal'] === 'Diunggah');
$defaultDriveUrl    = $prop['tautanGoogleDocs']
    ?? old('tautanGoogleDocs')
    ?? ($approvedBimbingan['tautanDraftDocs'] ?? '');

$statusPropRaw = (string) ($prop['statusProposal'] ?? '');
$statusPropDisplay = $isEn ? match ($statusPropRaw) {
    'Diunggah'              => 'Uploaded',
    'Sedang Ditinjau'       => 'Under Review',
    'Revisi'                => 'Needs Revision',
    'Revisi Final Terkirim' => 'Final Revision Sent',
    'Layak'                 => 'Eligible',
    'Tidak Layak'           => 'Not Eligible',
    default                 => $statusPropRaw,
} : $statusPropRaw;
?>

<div class="bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-xs space-y-6">
  <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100">
    <div>
      <h2 class="text-base font-extrabold text-[#112250]"><?= $isEn ? 'Initial PKM Proposal Submission' : 'Pengajuan Proposal Awal PKM' ?></h2>
      <p class="text-xs text-slate-500">
        <?= $isEn
          ? 'Make sure your <strong>Google Drive</strong> link is publicly accessible: <strong>Anyone with the link &rarr; Viewer</strong>.'
          : 'Pastikan tautan <strong>Google Drive</strong> telah dibuka aksesnya ke semua orang: <strong>Siapa saja yang memiliki link &rarr; Pelihat (Viewer)</strong>.' ?>
      </p>
    </div>
    <?php if ($prop): ?>
      <span class="px-3 py-1 rounded-full bg-[#112250]/10 text-[#112250] text-xs font-extrabold">Status: <?= esc($statusPropDisplay) ?></span>
    <?php endif; ?>
  </div>

  <?php if (! $isKetua): ?>
    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600">
      <?= $isEn
        ? 'Monitoring Mode (Member): Only the Team Leader is authorized to submit or update the initial proposal.'
        : 'Mode Pantau (Anggota): Hanya Ketua Kelompok yang berhak mengisi atau memperbarui formulir pengajuan proposal.' ?>
    </div>
  <?php elseif (! $prop && ! $hasApprovedLogbook): ?>
    <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div class="space-y-1">
        <p class="text-sm font-extrabold text-[#112250]"><?= $isEn ? 'Advisor Logbook Approval Required First' : 'Wajib Mendapat ACC Dosen Pembimbing di Logbook Terlebih Dahulu' ?></p>
        <p class="leading-relaxed">
          <?= $isEn
            ? 'Before submitting your <strong>Initial Proposal</strong> to DKKA Admin, your team must complete mentoring (and any revisions) in <strong>Mentoring Logbook</strong> until at least 1 session is <strong>Approved (Final)</strong> by your Advisor.'
            : 'Sebelum mengirim <strong>Proposal Awal</strong> ke Admin DKKA, tim wajib melakukan bimbingan (dan revisi jika ada) di menu <strong>Catatan Bimbingan</strong> hingga minimal 1 sesi berstatus <strong>Disetujui (Final)</strong> oleh Dosen Pembimbing.' ?>
        </p>
      </div>
      <a href="<?= base_url('mahasiswa/bimbingan?tab=logbook') ?>"
         class="inline-flex items-center justify-center px-4 py-2.5 rounded-xl bg-[#112250] text-white text-xs font-extrabold hover:bg-[#3C507D] transition whitespace-nowrap shrink-0">
        <?= $isEn ? 'Open Mentoring Logbook' : 'Buka Logbook Bimbingan' ?> &rarr;
      </a>
    </div>
  <?php elseif (! $prop && $hasApprovedLogbook): ?>
    <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-xs text-emerald-900 flex items-start gap-2.5">
      <span class="w-5 h-5 rounded-full bg-emerald-600 text-white text-[10px] font-extrabold flex items-center justify-center shrink-0 mt-0.5">✓</span>
      <div class="space-y-0.5">
        <p class="font-extrabold text-emerald-800"><?= $isEn ? 'Advisor-Approved Final Draft Ready for DKKA Submission' : 'Draft Final ACC Dosen Pembimbing Siap Diajukan ke Admin DKKA' ?></p>
        <p>
          <?= $isEn
            ? 'The Google Drive link below is auto-filled from your <strong>Approved (Final)</strong> logbook session: <strong>' . esc($approvedBimbingan['topikBimbingan']) . '</strong> (' . esc($approvedBimbingan['tglBimbingan']) . '). Complete the Scheme &amp; Title then submit to DKKA Admin.'
            : 'Tautan Google Drive di bawah otomatis diisi dari Logbook yang telah <strong>Disetujui (Final)</strong>: <strong>' . esc($approvedBimbingan['topikBimbingan']) . '</strong> (' . esc($approvedBimbingan['tglBimbingan']) . '). Lengkapi Skema &amp; Judul lalu kirim ke Admin DKKA.' ?>
        </p>
      </div>
    </div>
  <?php elseif ($prop && ! $editable): ?>
    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-xs text-amber-900 space-y-1">
      <p>
        <?= $isEn
          ? 'Your proposal status is <strong>' . esc($statusPropDisplay) . '</strong>, so the initial draft is locked from editing.'
          : 'Proposal Anda berstatus <strong>' . esc($statusPropDisplay) . '</strong> sehingga draft awal terkunci dari pengubahan.' ?>
      </p>
      <p class="text-[11px] text-amber-800">
        <?= $isEn
          ? 'For routine revisions with your advisor, use <strong>Mentoring Logbook</strong>; for official final revision submission after reviewer evaluation, use <strong>Revision Letter &amp; Final</strong>.'
          : 'Untuk perbaikan rutin bersama pembimbing gunakan menu <strong>Catatan Bimbingan</strong>; untuk pengumpulan revisi resmi setelah penilaian Dosen Peninjau gunakan menu <strong>Surat &amp; Revisi Final</strong>.' ?>
      </p>
    </div>
  <?php endif; ?>

  <form action="<?= base_url('mahasiswa/proposal/simpan') ?>" method="post" class="space-y-5">
    <?= csrf_field() ?>
    <div>
      <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= $isEn ? 'PKM Scheme / Category' : 'Skema / Jenis PKM' ?></label>
      <select name="jenisPKM" <?= $editable ? '' : 'disabled' ?> required class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-bold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
        <option value=""><?= $isEn ? '-- Select PKM Scheme --' : '-- Pilih Jenis PKM --' ?></option>
        <?php foreach ($pkmList as $pkm): ?>
          <option value="<?= esc($pkm) ?>" <?= (($prop['jenisPKM'] ?? old('jenisPKM')) === $pkm) ? 'selected' : '' ?>><?= esc($pkm) ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div>
      <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= $isEn ? 'PKM Proposal Title' : 'Judul Proposal PKM' ?></label>
      <textarea name="judulProposal" rows="3" maxlength="150" <?= $editable ? '' : 'readonly' ?> required
                placeholder="<?= esc($isEn ? 'Maximum 20 words, without non-standard acronyms...' : 'Maksimal 20 kata dan bebas akronim tidak baku...') ?>"
                class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]"><?= esc($prop['judulProposal'] ?? old('judulProposal')) ?></textarea>
    </div>

    <div>
      <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= $isEn ? 'Proposal Google Drive Link' : 'Tautan Google Drive Proposal' ?></label>
      <div class="flex flex-col sm:flex-row gap-2">
        <input type="url" id="propDriveUrl" name="tautanGoogleDocs" value="<?= esc($defaultDriveUrl) ?>" <?= $editable ? '' : 'readonly' ?> required
               placeholder="<?= esc($isEn ? 'https://drive.google.com/file/d/... or https://drive.google.com/drive/folders/...' : 'https://drive.google.com/file/d/... atau https://drive.google.com/drive/folders/...') ?>"
               class="flex-1 px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-xs sm:text-sm font-semibold text-[#112250] outline-none focus:ring-2 focus:ring-[#112250]">
        <button type="button" onclick="cekAksesGoogleDrive()" class="px-4 py-2.5 rounded-xl bg-[#E0C58F]/40 text-[#112250] text-xs font-extrabold hover:bg-[#E0C58F] whitespace-nowrap">
          <?= $isEn ? 'Check Link Access' : 'Cek Akses Tautan' ?>
        </button>
      </div>
      <div class="mt-2.5 p-3.5 rounded-2xl bg-amber-50/90 border border-amber-200 text-[11px] text-amber-900 flex items-start gap-2.5">
        <span class="w-5 h-5 rounded-full bg-amber-500 text-white text-[10px] font-extrabold flex items-center justify-center shrink-0 mt-0.5">!</span>
        <div class="space-y-0.5 leading-relaxed">
          <p class="font-extrabold text-[#112250]"><?= $isEn ? 'Public Google Drive Access Required (Do Not Leave Restricted / Private)' : 'Wajib Buka Akses Google Drive ke Semua Orang (Jangan Terkunci / Privat)' ?></p>
          <p>
            <?= $isEn
              ? 'Use a <strong>Google Drive</strong> link (<code>https://drive.google.com/...</code>), not Google Docs. In Google Drive <strong>Share</strong> settings, set General Access to <strong>Anyone with the link &rarr; Viewer</strong> so Reviewers &amp; DKKA Admin can open it.'
              : 'Gunakan tautan <strong>Google Drive</strong> (<code>https://drive.google.com/...</code>), bukan Google Docs. Di pengaturan <strong>Bagikan (Share)</strong> Google Drive, ubah Akses Umum menjadi <strong>Siapa saja yang memiliki link (Anyone with the link) &rarr; Pelihat (Viewer)</strong> agar dapat dibuka oleh Dosen Peninjau &amp; Admin DKKA.' ?>
          </p>
        </div>
      </div>
      <p id="driveCheckMsg" class="mt-1.5 text-xs font-semibold text-slate-500"></p>
    </div>

    <?php if ($editable): ?>
      <div class="p-4 rounded-2xl bg-[#FAF8F5] border border-slate-200">
        <label class="flex items-start gap-3 cursor-pointer text-xs text-slate-700 leading-relaxed">
          <input type="checkbox" name="pernyataan_proposal" value="1" <?= old('pernyataan_proposal') === '1' ? 'checked' : '' ?> required
                 class="mt-0.5 w-4 h-4 rounded border-slate-300 text-[#112250] focus:ring-[#112250] shrink-0">
          <span>
            <?php if ($isEn): ?>
              <strong class="text-[#112250]">Proposal Submission Statement:</strong>
              I declare that this PKM proposal is our team's original work, the Google Drive link has public <strong>Viewer</strong> access enabled, and we are ready to proceed with DKKA review.
            <?php else: ?>
              <strong class="text-[#112250]">Pernyataan Pengajuan Proposal:</strong>
              Saya menyatakan bahwa proposal PKM yang diajukan adalah karya orisinal tim kami, tautan Google Drive telah dibuka akses <strong>Pelihat (Viewer)</strong> untuk semua orang, dan siap mengikuti proses peninjauan DKKA.
            <?php endif; ?>
          </span>
        </label>
      </div>

      <div class="flex justify-end pt-2">
        <button type="submit" class="px-6 py-3 rounded-xl bg-[#112250] text-white text-sm font-extrabold hover:bg-[#3C507D] shadow-md">
          <?= $prop ? ($isEn ? 'Update Initial Proposal' : 'Perbarui Proposal Awal') : ($isEn ? 'Submit Initial PKM Proposal' : 'Kirim Proposal Awal PKM') ?>
        </button>
      </div>
    <?php endif; ?>
  </form>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  const DRIVE_IS_EN = <?= $isEn ? 'true' : 'false' ?>;
  async function cekAksesGoogleDrive() {
    const url = (document.getElementById('propDriveUrl')?.value || '').trim();
    const msg = document.getElementById('driveCheckMsg');
    if (!msg) return;
    if (!url) {
      msg.textContent = DRIVE_IS_EN ? 'Please enter a Google Drive link first.' : 'Masukkan tautan Google Drive terlebih dahulu.';
      msg.className = 'mt-1.5 text-xs font-bold text-rose-600';
      return;
    }
    msg.textContent = DRIVE_IS_EN ? 'Checking Google Drive public access...' : 'Memeriksa keterbukaan hak akses tautan...';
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
      msg.textContent = DRIVE_IS_EN ? 'Failed to check link connection. Please ensure the server is running.' : 'Gagal melakukan pengecekan koneksi. Pastikan server aktif lalu coba lagi.';
      msg.className = 'mt-1.5 text-xs font-bold text-rose-600';
    }
  }
</script>
<?= $this->endSection() ?>
