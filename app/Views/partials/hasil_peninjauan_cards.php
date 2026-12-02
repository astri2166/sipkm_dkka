<?php
use App\Models\PeninjauanProposalModel;

$uid          = $prefixId ?? 'rev';
$skema        = (string) ($jenisPkm ?? 'PKM-RE');
$tabMode      = (bool) ($tabMode ?? false);
$adminRaw     = (string) ($catatanAdminRaw ?? '');
$subsRaw      = (string) ($catatanSubsRaw ?? '');

$parsedAdmin  = PeninjauanProposalModel::parseCatatanAdministrasi($adminRaw);
$parsedSubs   = PeninjauanProposalModel::parseCatatanSubstansi($subsRaw, $skema);
$aspekLabels  = PeninjauanProposalModel::ASPEK_ADMINISTRASI;
$rubrikSubs   = PeninjauanProposalModel::getSubstansiRubrikBySkema($skema);
$skorLabels   = PeninjauanProposalModel::SKOR_SUBSTANSI;

$errCount     = count($parsedAdmin['checked'] ?? []);
$totalNilai   = (int) ($parsedSubs['total_nilai'] ?? 0);
if ($totalNilai === 0 && ! empty($parsedSubs['scores'])) {
    foreach ($rubrikSubs as $rb) {
        $totalNilai += ((int) $rb['bobot']) * ((int) ($parsedSubs['scores'][$rb['key']] ?? 0));
    }
}
$nilaiPct     = min(100, (int) round(($totalNilai / 700) * 100));
$nilaiBarCls  = $totalNilai >= 500 ? 'bg-success' : ($totalNilai >= 350 ? 'bg-primary' : 'bg-warning');
?>

<?php if ($tabMode): ?>
  <ul class="nav nav-pills nav-fill gap-2 p-1 bg-light rounded-pill border mb-3" role="tablist">
    <li class="nav-item" role="presentation">
      <button
        class="nav-link active rounded-pill py-2 small fw-semibold d-flex align-items-center justify-content-center gap-2"
        data-bs-toggle="pill"
        data-bs-target="#<?= esc($uid) ?>AdminPane"
        type="button"
      >
        <span>Card 1: Administrasi</span>
        <?php if ($parsedAdmin['is_structured']): ?>
          <span class="badge rounded-pill <?= $errCount > 0 ? 'bg-warning text-dark' : 'bg-success' ?>">
            <?= $errCount > 0 ? $errCount . ' Temuan' : 'Sesuai' ?>
          </span>
        <?php endif; ?>
      </button>
    </li>
    <li class="nav-item" role="presentation">
      <button
        class="nav-link rounded-pill py-2 small fw-semibold d-flex align-items-center justify-content-center gap-2"
        data-bs-toggle="pill"
        data-bs-target="#<?= esc($uid) ?>SubsPane"
        type="button"
      >
        <span>Card 2: Substansi</span>
        <?php if ($parsedSubs['is_structured']): ?>
          <span class="badge rounded-pill bg-primary"><?= $totalNilai ?> / 700</span>
        <?php endif; ?>
      </button>
    </li>
  </ul>
<?php endif; ?>

<div class="<?= $tabMode ? 'tab-content' : 'd-flex flex-column gap-3' ?>">
  <!-- PANEL CARD 1: ADMINISTRASI -->
  <div class="<?= $tabMode ? 'tab-pane fade show active' : '' ?>" id="<?= esc($uid) ?>AdminPane">
    <div class="p-3 bg-light rounded-4 border border-start border-4 border-primary">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 pb-2 border-bottom">
        <div>
          <div class="fw-bold small text-primary">Card 1 — Evaluasi Administrasi</div>
          <?php if ($parsedAdmin['is_structured']): ?>
            <div class="text-muted" style="font-size: 12px;">
              Reviewer: <strong><?= esc($parsedAdmin['reviewer'] ?: '-') ?></strong>
              <?php if ($parsedAdmin['tanggal'] !== ''): ?>&bull; <?= esc($parsedAdmin['tanggal']) ?><?php endif; ?>
              <?php if ($parsedAdmin['bidang_ilmu'] !== ''): ?>&bull; Bidang Ilmu: <?= esc($parsedAdmin['bidang_ilmu']) ?><?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
        <?php if ($parsedAdmin['is_structured']): ?>
          <span class="badge-pastel <?= $errCount > 0 ? 'badge-pastel-yellow' : 'badge-pastel-green' ?>">
            <?= $errCount > 0 ? $errCount . ' Poin Perlu Diperbaiki' : '✓ 29 Aspek Sesuai' ?>
          </span>
        <?php endif; ?>
      </div>

      <?php if ($adminRaw === ''): ?>
        <div class="small text-muted py-2">Belum ada catatan administrasi.</div>

      <?php elseif (! $parsedAdmin['is_structured']): ?>
        <div class="small text-dark" style="white-space: pre-line;"><?= esc($adminRaw) ?></div>

      <?php else: ?>
        <?php if ($errCount > 0): ?>
          <div class="d-flex flex-column gap-2 mb-3" style="max-height: 255px; overflow-y: auto;">
            <?php foreach ($parsedAdmin['checked'] as $no => $isOn): ?>
              <?php
                $label = $aspekLabels[$no] ?? "Aspek #{$no}";
                $note  = trim((string) ($parsedAdmin['notes'][$no] ?? ''));
              ?>
              <div class="bg-white rounded-3 p-3 border">
                <div class="d-flex align-items-start gap-2">
                  <span class="badge bg-warning text-dark rounded-pill flex-shrink-0">#<?= (int) $no ?></span>
                  <div class="min-w-0 flex-grow-1">
                    <div class="small fw-semibold text-dark lh-sm"><?= esc($label) ?></div>
                    <?php if ($note !== ''): ?>
                      <div class="mt-1 px-2 py-1 rounded bg-warning bg-opacity-10 text-dark small">
                        <i class="bi bi-chat-left-text text-warning-emphasis me-1"></i>
                        <strong>Catatan:</strong> <?= esc($note) ?>
                      </div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <div class="p-3 bg-success bg-opacity-10 border border-success border-opacity-25 rounded-3 small text-success fw-semibold mb-2">
            <i class="bi bi-check-circle-fill me-1"></i> Tidak ada temuan kesalahan administrasi pada 29 aspek penilaian.
          </div>
        <?php endif; ?>

        <?php if ($parsedAdmin['catatan_tambahan'] !== ''): ?>
          <div class="bg-white rounded-3 p-3 border">
            <div class="text-muted fw-semibold mb-1" style="font-size: 12px;">
              <i class="bi bi-sticky me-1 text-primary"></i> Catatan Tambahan Administrasi
            </div>
            <div class="small text-dark" style="white-space: pre-line;"><?= esc($parsedAdmin['catatan_tambahan']) ?></div>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- PANEL CARD 2: SUBSTANSI -->
  <div class="<?= $tabMode ? 'tab-pane fade' : '' ?>" id="<?= esc($uid) ?>SubsPane">
    <div class="p-3 bg-light rounded-4 border border-start border-4 border-warning">
      <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2 pb-2 border-bottom">
        <div>
          <div class="fw-bold small text-warning-emphasis">Card 2 — Evaluasi Substansi (<?= esc($skema) ?>)</div>
          <?php if ($parsedSubs['is_structured']): ?>
            <div class="text-muted" style="font-size: 12px;">
              Reviewer: <strong><?= esc($parsedSubs['reviewer'] ?: '-') ?></strong>
              <?php if ($parsedSubs['tanggal'] !== ''): ?>&bull; <?= esc($parsedSubs['tanggal']) ?><?php endif; ?>
            </div>
          <?php endif; ?>
        </div>
        <?php if ($parsedSubs['is_structured']): ?>
          <span class="badge-pastel badge-pastel-blue">Total Nilai: <?= $totalNilai ?> / 700</span>
        <?php endif; ?>
      </div>

      <?php if ($subsRaw === ''): ?>
        <div class="small text-muted py-2">Belum ada catatan substansi.</div>

      <?php elseif (! $parsedSubs['is_structured']): ?>
        <div class="small text-dark" style="white-space: pre-line;"><?= esc($subsRaw) ?></div>

      <?php else: ?>
        <!-- Score Summary Bar -->
        <div class="bg-white rounded-3 p-3 border mb-3">
          <div class="d-flex justify-content-between align-items-center small mb-1">
            <span class="text-muted fw-semibold">Capaian Skor Substansi</span>
            <strong class="text-dark"><?= $totalNilai ?> / 700 (<?= $nilaiPct ?>%)</strong>
          </div>
          <div class="progress" style="height: 8px; background: #E2E8F0;">
            <div class="progress-bar rounded-pill <?= $nilaiBarCls ?>" style="width: <?= $nilaiPct ?>%;"></div>
          </div>
        </div>

        <!-- Tabel Skor & Catatan Rubrik -->
        <div class="table-responsive bg-white rounded-3 border mb-3" style="max-height: 245px; overflow-y: auto;">
          <table class="table table-sm align-middle mb-0 small">
            <thead class="table-light sticky-top">
              <tr>
                <th>Kriteria Penilaian</th>
                <th class="text-center">Bobot</th>
                <th class="text-center">Skor</th>
                <th class="text-center">Nilai</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rubrikSubs as $rb): ?>
                <?php
                  $k     = $rb['key'];
                  $bobot = (int) $rb['bobot'];
                  $skor  = (int) ($parsedSubs['scores'][$k] ?? 0);
                  $nilai = $bobot * $skor;
                  $note  = trim((string) ($parsedSubs['notes'][$k] ?? ''));
                  $skorCls = match (true) {
                      $skor >= 6 => 'badge-pastel-green',
                      $skor === 5 => 'badge-pastel-blue',
                      $skor > 0 => 'badge-pastel-red',
                      default => 'badge-pastel-slate',
                  };
                  $skorText = $skor > 0 ? ($skor . ' - ' . ($skorLabels[$skor] ?? '')) : '-';
                ?>
                <tr>
                  <td class="py-2">
                    <div class="fw-medium text-dark lh-sm"><?= esc($rb['kriteria']) ?></div>
                    <?php if ($note !== ''): ?>
                      <div class="text-muted mt-1" style="font-size: 12px;">
                        <i class="bi bi-chat-dots me-1 text-primary"></i><?= esc($note) ?>
                      </div>
                    <?php endif; ?>
                  </td>
                  <td class="text-center text-muted"><?= $bobot ?></td>
                  <td class="text-center"><span class="badge-pastel <?= $skorCls ?>"><?= esc($skorText) ?></span></td>
                  <td class="text-center fw-bold text-dark"><?= $nilai ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
          </table>
        </div>

        <?php if ($parsedSubs['komentar'] !== ''): ?>
          <div class="bg-white rounded-3 p-3 border">
            <div class="text-muted fw-semibold mb-1" style="font-size: 12px;">
              <i class="bi bi-chat-square-quote me-1 text-warning-emphasis"></i> Komentar Reviewer Substansi
            </div>
            <div class="small text-dark" style="white-space: pre-line;"><?= esc($parsedSubs['komentar']) ?></div>
          </div>
        <?php endif; ?>
      <?php endif; ?>
    </div>
  </div>
</div>
