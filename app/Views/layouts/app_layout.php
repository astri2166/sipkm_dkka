<?php

use App\Libraries\SipkmHelper;

$session           = session();
$role              = (string) ($session->get('role') ?? 'Member');
$namaLengkap       = (string) ($session->get('namaLengkap') ?? 'Pengguna');
$idKelompokSession = $session->get('idKelompok');
$lang              = SipkmHelper::getLang();
$uriPath           = trim(uri_string(), '/');
$isSplitScreen     = $isSplitScreen ?? false;
$isEmptyOnboarding = $isEmptyOnboarding ?? false;
$rightSummary      = $rightSummary ?? [];

$roleLabel = SipkmHelper::roleDisplayLabel($role, false, $lang);
$parts     = preg_split('/\s+/', trim($namaLengkap));
$initials  = strtoupper(substr($parts[0] ?? 'U', 0, 1) . substr($parts[1] ?? '', 0, 1));

$sidebarPkmSchemes = [];
if (in_array($role, ['SuperAdmin', 'Admin'], true)) {
    $sidebarPkmSchemes = (new \App\Models\TemplatePenilaianModel())->getAvailableJenisPkm();
}

$buildTemplateMenu = static function (string $prefix, string $lang, array $pkmSchemes): array {
    $subChildren = [];
    foreach ($pkmSchemes as $pkm) {
        $subChildren[] = [
            'label' => $pkm,
            'url'   => $prefix . '/template?tab=substansi&pkm=' . urlencode($pkm),
            'pkm'   => strtoupper($pkm),
        ];
    }

    return [
        'label'    => SipkmHelper::t('menu_template', $lang),
        'url'      => $prefix . '/template',
        'icon'     => 'sliders',
        'id'       => 'sub-' . $prefix . '-template',
        'children' => [
            [
                'label' => $lang === 'en' ? 'Administration Template' : 'Template Administrasi',
                'url'   => $prefix . '/template?tab=administrasi',
                'tab'   => 'administrasi',
            ],
            [
                'label'          => $lang === 'en' ? 'Substance Template' : 'Template Substansi',
                'url'            => $prefix . '/template?tab=substansi',
                'tab'            => 'substansi',
                'id'             => 'sub-' . $prefix . '-substansi',
                'allowAddScheme' => true,
                'children'       => $subChildren,
            ],
        ],
    ];
};

$buildProposalMenu = static function (string $prefix, string $lang): array {
    return [
        'label'    => SipkmHelper::t('menu_proposal', $lang),
        'url'      => $prefix . '/proposal',
        'icon'     => 'file-text',
        'id'       => 'sub-' . $prefix . '-proposal',
        'children' => [
            [
                'label' => $lang === 'en' ? 'Initial Proposal & Plotting' : 'Proposal Awal & Plotting',
                'url'   => $prefix . '/proposal?tab=tab1',
                'tab'   => 'tab1',
            ],
            [
                'label' => $lang === 'en' ? 'Final Revision & Eligibility' : 'Revisi Final & Kelayakan',
                'url'   => $prefix . '/proposal?tab=tab2',
                'tab'   => 'tab2',
            ],
        ],
    ];
};

$menuItems = match ($role) {
    'SuperAdmin' => [
        ['label' => SipkmHelper::t('menu_dashboard', $lang), 'url' => 'superadmin/dashboard', 'icon' => 'home'],
        ['label' => SipkmHelper::t('menu_kelola_admin', $lang), 'url' => 'superadmin/kelola-admin', 'icon' => 'shield'],
        ['label' => SipkmHelper::t('menu_peninjau', $lang), 'url' => 'superadmin/dosen', 'icon' => 'users'],
        ['label' => SipkmHelper::t('menu_pembimbing', $lang), 'url' => 'superadmin/kelola-pembimbing', 'icon' => 'user-check'],
        ['label' => SipkmHelper::t('menu_kelompok', $lang), 'url' => 'superadmin/kelompok', 'icon' => 'layers'],
        $buildTemplateMenu('superadmin', $lang, $sidebarPkmSchemes),
        $buildProposalMenu('superadmin', $lang),
        ['label' => SipkmHelper::t('menu_lomba', $lang), 'url' => 'superadmin/lomba', 'icon' => 'award'],
        ['label' => SipkmHelper::t('menu_laporan', $lang), 'url' => 'superadmin/laporan', 'icon' => 'printer'],
    ],
    'Admin' => [
        ['label' => SipkmHelper::t('menu_dashboard', $lang), 'url' => 'admin/dashboard', 'icon' => 'home'],
        ['label' => SipkmHelper::t('menu_peninjau', $lang), 'url' => 'admin/dosen', 'icon' => 'users'],
        ['label' => SipkmHelper::t('menu_pembimbing', $lang), 'url' => 'admin/pembimbing', 'icon' => 'user-check'],
        ['label' => SipkmHelper::t('menu_kelompok', $lang), 'url' => 'admin/kelompok', 'icon' => 'layers'],
        $buildTemplateMenu('admin', $lang, $sidebarPkmSchemes),
        $buildProposalMenu('admin', $lang),
        ['label' => SipkmHelper::t('menu_lomba', $lang), 'url' => 'admin/lomba', 'icon' => 'award'],
        ['label' => SipkmHelper::t('menu_laporan', $lang), 'url' => 'admin/laporan', 'icon' => 'printer'],
    ],
    'Dosen' => [
        ['label' => SipkmHelper::t('menu_dashboard', $lang), 'url' => 'dosen/dashboard', 'icon' => 'home'],
        ['label' => SipkmHelper::t('menu_review_prop', $lang), 'url' => 'dosen/peninjauan', 'icon' => 'file-check'],
    ],
    'Pembimbing' => [
        ['label' => SipkmHelper::t('menu_dashboard', $lang), 'url' => 'pembimbing/dashboard', 'icon' => 'home'],
        ['label' => SipkmHelper::t('menu_logbook', $lang), 'url' => 'pembimbing/bimbingan', 'icon' => 'book-open'],
        ['label' => SipkmHelper::t('menu_pengesahan', $lang), 'url' => 'pembimbing/pengesahan', 'icon' => 'pen-tool'],
    ],
    default => [
        ['label' => SipkmHelper::t('menu_dashboard', $lang), 'url' => 'mahasiswa/dashboard', 'icon' => 'home'],
        ['label' => SipkmHelper::t('menu_data_kelompok', $lang), 'url' => 'mahasiswa/kelompok', 'icon' => 'users'],
        [
            'label'    => SipkmHelper::t('menu_bimbingan', $lang),
            'url'      => 'mahasiswa/bimbingan',
            'icon'     => 'book-open',
            'id'       => 'sub-mhs-bimbingan',
            'children' => [
                [
                    'label' => $lang === 'en' ? 'Routine Logbook' : 'Logbook Bimbingan Rutin',
                    'url'   => 'mahasiswa/bimbingan?tab=logbook',
                    'tab'   => 'logbook',
                ],
                [
                    'label' => $lang === 'en' ? 'Advisor TTD Request' : 'Pengajuan TTD Pembimbing',
                    'url'   => 'mahasiswa/bimbingan?tab=pra_final',
                    'tab'   => 'pra_final',
                ],
            ],
        ],
        ['label' => SipkmHelper::t('menu_proposal_awal', $lang), 'url' => 'mahasiswa/proposal', 'icon' => 'file-text'],
        ['label' => SipkmHelper::t('menu_surat_revisi', $lang), 'url' => 'mahasiswa/revisi', 'icon' => 'file-check'],
    ],
};

function renderSidebarIcon(string $name): string
{
    return match ($name) {
        'home'       => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m3 9 9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/></svg>',
        'shield'     => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>',
        'users'      => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'user-check' => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>',
        'layers'     => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polygon points="12 2 2 7 12 12 22 7 12 2"/><polyline points="2 17 12 22 22 17"/><polyline points="2 12 12 17 22 12"/></svg>',
        'sliders'    => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="4" y1="21" x2="4" y2="14"/><line x1="4" y1="10" x2="4" y2="3"/><line x1="12" y1="21" x2="12" y2="12"/><line x1="12" y1="8" x2="12" y2="3"/><line x1="20" y1="21" x2="20" y2="16"/><line x1="20" y1="12" x2="20" y2="3"/></svg>',
        'file-text'  => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>',
        'file-check' => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><polyline points="9 15 11 17 15 13"/></svg>',
        'book-open'  => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"/><path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"/></svg>',
        'pen-tool'   => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="m12 19 7-7 3 3-7 7-3-3z"/><path d="m18 13-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"/><path d="m2 2 7.586 7.586"/><circle cx="11" cy="11" r="2"/></svg>',
        'award'      => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="6"/><path d="M15.477 12.89 17 22l-5-3-5 3 1.523-9.11"/></svg>',
        'printer'    => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>',
        default      => '<svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><polyline points="22 12 18 12 15 21 9 3 6 12 2 12"/></svg>',
    };
}
?>
<!DOCTYPE html>
<html lang="<?= esc($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= esc($title ?? 'SIPKM-DKKA | Universitas Budi Luhur') ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            royal: '#112250',
            sapphire: '#3C507D',
            quicksand: '#E0C58F',
            swan: '#FAF8F5',
            shell: '#F3EFEA',
          }
        }
      }
    };
  </script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <link rel="stylesheet" href="<?= base_url('assets/css/sipkm-ui.css') ?>">
</head>
<body class="bg-[#FAF8F5] text-slate-800 antialiased selection:bg-[#E0C58F]/40">
<div class="min-h-screen flex flex-col lg:flex-row">

  <!-- Backdrop Mobile Sidebar -->
  <div id="mobileSidebarBackdrop" onclick="toggleMobileSidebar(false)" class="fixed inset-0 bg-[#112250]/50 z-40 hidden lg:hidden"></div>

  <!-- ZONA 1: SIDEBAR KIRI (ROYAL BLUE #112250) -->
  <aside id="appSidebar" class="no-print fixed lg:sticky top-0 left-0 z-50 h-screen w-64 shrink-0 bg-[#112250] text-white flex flex-col transform -translate-x-full lg:translate-x-0 transition-transform duration-200 shadow-xl lg:shadow-none">
    <!-- Brand -->
    <div class="px-5 py-5 border-b border-white/10 flex items-center justify-between">
      <a href="<?= base_url('/') ?>" class="flex items-center gap-3">
        <div class="w-10 h-10 rounded-xl bg-white p-1.5 flex items-center justify-center shadow-sm">
          <img src="<?= base_url('assets/img/logo-budiluhur.png') ?>" alt="Logo UBL" class="w-full h-full object-contain">
        </div>
        <div>
          <p class="text-sm font-extrabold tracking-tight text-white leading-tight">SIPKM-DKKA</p>
          <p class="text-[11px] text-[#E0C58F] font-semibold">Universitas Budi Luhur</p>
        </div>
      </a>
      <button type="button" onclick="toggleMobileSidebar(false)" class="lg:hidden text-white/70 hover:text-white p-1">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
      </button>
    </div>

    <!-- Menu Navigasi Utama -->
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1">
      <?php
        $defaultTabForUri = str_contains($uriPath, '/proposal')
          ? 'tab1'
          : (str_contains($uriPath, '/bimbingan') ? 'logbook' : 'administrasi');
        $currentTabQuery  = strtolower(trim((string) ($_GET['tab'] ?? $defaultTabForUri)));
        $currentPkmQuery  = strtoupper(trim((string) ($_GET['pkm'] ?? ($sidebarPkmSchemes[0] ?? 'PKM-RE'))));
      ?>
      <?php foreach ($menuItems as $item):
        $isActive    = str_starts_with($uriPath, $item['url']);
        $hasChildren = ! empty($item['children']) && is_array($item['children']);
        $linkCls     = $isActive
          ? 'bg-gradient-to-r from-[#3C507D] to-[#263868] text-white border-l-4 border-[#E0C58F] shadow-sm'
          : 'text-slate-300 hover:bg-white/10 hover:text-white border-l-4 border-transparent';
      ?>
        <?php if ($hasChildren):
          $subId = (string) ($item['id'] ?? 'sub-menu');
        ?>
          <div class="space-y-1">
            <button type="button" onclick="toggleSidebarSubmenu('<?= esc($subId) ?>', this)"
                    class="w-full flex items-center justify-between gap-2 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold transition <?= $linkCls ?>">
              <span class="flex items-center gap-3 min-w-0">
                <?= renderSidebarIcon($item['icon']) ?>
                <span class="truncate"><?= esc($item['label']) ?></span>
              </span>
              <svg class="w-3.5 h-3.5 shrink-0 transition-transform duration-200 <?= $isActive ? 'rotate-180' : '' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                <polyline points="6 9 12 15 18 9"/>
              </svg>
            </button>
            <div id="<?= esc($subId) ?>" class="<?= $isActive ? '' : 'hidden' ?> pl-4 space-y-1">
              <?php foreach ($item['children'] as $child):
                $childActive     = $isActive && ($currentTabQuery === ($child['tab'] ?? ''));
                $hasGrandKids    = (! empty($child['children']) && is_array($child['children'])) || ! empty($child['allowAddScheme']);
                $childCls        = $childActive
                  ? 'bg-white/15 text-[#E0C58F] font-bold'
                  : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium';
              ?>
                <?php if ($hasGrandKids):
                  $grandId = (string) ($child['id'] ?? 'sub-grand');
                ?>
                  <div class="space-y-1">
                    <button type="button" onclick="toggleSidebarSubmenu('<?= esc($grandId) ?>', this)"
                            class="w-full flex items-center justify-between gap-2 px-3 py-2 rounded-lg text-xs transition <?= $childCls ?>">
                      <span class="flex items-center gap-2.5 min-w-0">
                        <span class="w-1.5 h-1.5 rounded-full shrink-0 <?= $childActive ? 'bg-[#E0C58F]' : 'bg-slate-400' ?>"></span>
                        <span class="truncate"><?= esc($child['label']) ?></span>
                      </span>
                      <svg class="w-3 h-3 shrink-0 transition-transform duration-200 <?= $childActive ? 'rotate-180' : '' ?>" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <polyline points="6 9 12 15 18 9"/>
                      </svg>
                    </button>
                    <div id="<?= esc($grandId) ?>" class="<?= $childActive ? '' : 'hidden' ?> pl-5 space-y-0.5 border-l border-white/15 ml-3">
                      <?php if (! empty($child['allowAddScheme'])): ?>
                        <button type="button" onclick="openGlobalTambahSkemaModal()"
                                class="w-full text-left px-3 py-1.5 mb-1 rounded-lg text-[11px] font-extrabold border border-dashed border-[#E0C58F]/60 text-[#E0C58F] hover:bg-[#E0C58F] hover:text-[#112250] transition">
                          <?= $lang === 'en' ? '+ Add PKM Scheme' : '+ Tambah Skema PKM' ?>
                        </button>
                      <?php endif; ?>
                      <?php foreach (($child['children'] ?? []) as $gk):
                        $gkActive = $childActive && ($currentPkmQuery === ($gk['pkm'] ?? ''));
                        $gkCls    = $gkActive
                          ? 'bg-[#E0C58F] text-[#112250] font-extrabold shadow-xs'
                          : 'text-slate-300 hover:bg-white/10 hover:text-white font-medium';
                      ?>
                        <a href="<?= base_url($gk['url']) ?>"
                           class="block px-3 py-1.5 rounded-lg text-[11px] transition <?= $gkCls ?>">
                          <?= esc($gk['label']) ?>
                        </a>
                      <?php endforeach; ?>
                    </div>
                  </div>
                <?php else: ?>
                  <a href="<?= base_url($child['url']) ?>"
                     class="flex items-center gap-2.5 px-3 py-2 rounded-lg text-xs transition <?= $childCls ?>">
                    <span class="w-1.5 h-1.5 rounded-full <?= $childActive ? 'bg-[#E0C58F]' : 'bg-slate-400' ?>"></span>
                    <span class="truncate"><?= esc($child['label']) ?></span>
                  </a>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          </div>
        <?php else: ?>
          <a href="<?= base_url($item['url']) ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold transition <?= $linkCls ?>">
            <?= renderSidebarIcon($item['icon']) ?>
            <span class="truncate"><?= esc($item['label']) ?></span>
          </a>
        <?php endif; ?>
      <?php endforeach; ?>
    </nav>

    <!-- Footer Sidebar -->
    <div class="p-3 border-t border-white/10 space-y-1">
      <a href="<?= base_url('/') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-slate-300 hover:bg-white/10 hover:text-white transition">
        <?= renderSidebarIcon('award') ?>
        <span><?= esc(SipkmHelper::t('lomba_board', $lang)) ?></span>
      </a>
      <a href="<?= base_url('logout') ?>" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-[13px] font-semibold text-rose-300 hover:bg-rose-500/20 hover:text-rose-200 transition">
        <svg class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
        <span><?= esc(SipkmHelper::t('logout', $lang)) ?></span>
      </a>
    </div>
  </aside>

  <!-- KONTEN KANAN (HEADER + AREA UTAMA + PANEL KANAN) -->
  <div class="flex-1 min-w-0 flex flex-col">

    <!-- TOP HEADER BAR -->
    <header class="no-print sticky top-0 z-30 bg-[#FAF8F5]/95 backdrop-blur border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 py-3.5 flex items-center justify-between gap-4">
      <div class="flex items-center gap-3 min-w-0">
        <button type="button" onclick="toggleMobileSidebar(true)" class="lg:hidden p-2 rounded-xl bg-white border border-slate-200 text-[#112250] hover:bg-slate-50">
          <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <div class="min-w-0">
          <h1 class="text-base sm:text-lg font-extrabold text-[#112250] truncate"><?= esc($pageHeading ?? $title ?? 'Dasbor SIPKM-DKKA') ?></h1>
          <?php if (! empty($pageSubheading)): ?>
            <p class="text-xs text-slate-500 truncate"><?= esc($pageSubheading) ?></p>
          <?php endif; ?>
        </div>
      </div>

      <div class="flex items-center gap-2.5 shrink-0">
        <!-- Bilingual Toggle ID / EN -->
        <div class="hidden sm:inline-flex items-center bg-[#F3EFEA] p-0.5 rounded-full border border-slate-200 text-[11px] font-bold">
          <a href="<?= base_url('lang/id') ?>" class="px-2.5 py-1 rounded-full <?= $lang === 'id' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">ID</a>
          <a href="<?= base_url('lang/en') ?>" class="px-2.5 py-1 rounded-full <?= $lang === 'en' ? 'bg-[#112250] text-white' : 'text-slate-600' ?>">EN</a>
        </div>

        <!-- Tombol Ubah Kata Sandi -->
        <button type="button" onclick="document.getElementById('modalUbahSandi').classList.remove('hidden')" title="<?= esc(SipkmHelper::t('change_pw_title', $lang)) ?>" class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-700 hover:border-[#112250] transition">
          <svg class="w-3.5 h-3.5 text-[#3C507D]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
          <span><?= esc(SipkmHelper::t('change_pw_btn', $lang)) ?></span>
        </button>

        <!-- Badge Pengguna & Role -->
        <div class="flex items-center gap-2.5 pl-2.5 pr-3 py-1.5 rounded-full bg-white border border-slate-200/90 shadow-xs">
          <div class="w-8 h-8 rounded-full bg-[#112250] text-[#E0C58F] flex items-center justify-center text-xs font-extrabold">
            <?= esc($initials) ?>
          </div>
          <div class="hidden md:block leading-tight">
            <p class="text-xs font-bold text-[#112250] max-w-[150px] truncate"><?= esc($namaLengkap) ?></p>
            <p class="text-[11px] font-semibold text-[#3C507D]"><?= esc($roleLabel) ?></p>
          </div>
        </div>
      </div>
    </header>

    <!-- ZONA 2 & ZONA 3 -->
    <div class="flex-1 flex flex-col xl:flex-row min-w-0">

      <!-- ZONA 2: KONTEN UTAMA -->
      <main class="flex-1 min-w-0 p-4 sm:p-6 lg:p-8 space-y-6">
        <!-- Flash Messages -->
        <?php if (session()->getFlashdata('success')): ?>
          <div class="no-print flex items-start gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium shadow-xs">
            <svg class="w-5 h-5 text-emerald-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><polyline points="20 6 9 17 4 12"/></svg>
            <div class="flex-1"><?= session()->getFlashdata('success') ?></div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="no-print flex items-start gap-3 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-medium shadow-xs">
            <svg class="w-5 h-5 text-rose-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
            <div class="flex-1"><?= session()->getFlashdata('error') ?></div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('warning')): ?>
          <div class="no-print flex items-start gap-3 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm font-medium shadow-xs">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M10.29 3.86 1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            <div class="flex-1"><?= session()->getFlashdata('warning') ?></div>
          </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
      </main>

      <!-- ZONA 3: PANEL RINGKASAN KANAN (Ramping agar tidak memakan ruang konten utama) -->
      <?php if (! $isSplitScreen): ?>
        <aside class="no-print w-full xl:w-64 shrink-0 border-t xl:border-t-0 xl:border-l border-slate-200/80 bg-[#F3EFEA]/65 p-4 space-y-4">
          <?php if ($isEmptyOnboarding): ?>
            <!-- Aturan Prompt 4: Panel kanan hanya menampilkan judul "Pelacakan Progres Tim" dengan isi kosong -->
            <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs min-h-[200px]">
              <h2 class="text-xs font-extrabold text-[#112250] pb-2.5 border-b border-slate-100"><?= esc(SipkmHelper::t('team_tracking', $lang)) ?></h2>
            </div>
          <?php else: ?>
            <?= $this->renderSection('right_panel') ?>
            <?php if (empty($this->sections['right_panel'])): ?>
              <?php if (in_array($role, ['Ketua', 'Member'], true)): ?>
                <?= view('mahasiswa/_right_tracking', ['ctx' => $ctx ?? null]) ?>
              <?php else: ?>
                <div class="bg-white rounded-2xl border border-slate-200/80 p-4 shadow-xs space-y-3.5">
                  <h2 class="text-xs font-extrabold text-[#112250]"><?= esc($rightSummary['title'] ?? 'Ringkasan Portal DKKA') ?></h2>
                  <p class="text-[11px] text-slate-500 leading-relaxed"><?= esc($rightSummary['subtitle'] ?? 'Seluruh perubahan status proposal, bimbingan, dan tanda tangan digital tercatat secara real-time di SIPKM-DKKA.') ?></p>
                  <?php if (! empty($rightSummary['items']) && is_array($rightSummary['items'])): ?>
                    <div class="space-y-2 pt-2 border-t border-slate-100">
                      <?php foreach ($rightSummary['items'] as $rs): ?>
                        <div class="flex items-center justify-between text-[11px] gap-2">
                          <span class="text-slate-500 truncate"><?= esc($rs['label'] ?? '') ?></span>
                          <span class="font-bold text-[#112250] whitespace-nowrap"><?= esc($rs['value'] ?? '') ?></span>
                        </div>
                      <?php endforeach; ?>
                    </div>
                  <?php endif; ?>
                </div>
              <?php endif; ?>
            <?php endif; ?>
          <?php endif; ?>
        </aside>
      <?php endif; ?>

    </div>
  </div>
</div>

<!-- MODAL UBAH KATA SANDI PENGGUNA AKTIF -->
<?php if (in_array($role, ['SuperAdmin', 'Admin'], true)):
  $skemaPrefix = $role === 'SuperAdmin' ? 'superadmin' : 'admin';
?>
<!-- MODAL GLOBAL TAMBAH SKEMA PKM BARU (DARI DROPDOWN TEMPLATE SUBSTANSI SIDEBAR) -->
<div id="modalGlobalTambahSkemaPkm" onclick="if(event.target === this) this.classList.add('hidden')"
     class="fixed inset-0 z-50 hidden items-center justify-center bg-[#112250]/60 backdrop-blur-xs p-4 flex">
  <div class="bg-white rounded-3xl max-w-md w-full shadow-2xl border border-slate-200 overflow-hidden">
    <div class="px-6 py-4 bg-gradient-to-r from-[#112250] to-[#1E356E] text-white flex items-center justify-between gap-3">
      <div>
        <h3 class="text-sm sm:text-base font-extrabold"><?= $lang === 'en' ? 'Add New PKM Scheme' : 'Tambah Skema PKM Baru' ?></h3>
        <p class="text-[11px] text-slate-200/90 mt-0.5"><?= $lang === 'en' ? 'Automatically added to Substance Templates, Plotting & Student Portal' : 'Otomatis terdaftar di Template Substansi, Plotting & Mahasiswa' ?></p>
      </div>
      <button type="button" onclick="document.getElementById('modalGlobalTambahSkemaPkm').classList.add('hidden')"
              class="w-8 h-8 rounded-full bg-white/15 hover:bg-white/25 text-white font-bold flex items-center justify-center">&times;</button>
    </div>
    <form action="<?= base_url($skemaPrefix . '/proposal/tambah-skema') ?>" method="post" class="p-6 space-y-4">
      <?= csrf_field() ?>
      <input type="hidden" name="redirectTo" value="template">
      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= $lang === 'en' ? 'PKM Scheme Code' : 'Kode Skema PKM' ?></label>
        <input type="text" id="globalNewPkmCode" name="jenisPKM" required maxlength="20"
               placeholder="Cth. PKM-V atau PKM-KTI"
               oninput="this.value = this.value.toUpperCase().replace(/[^A-Z0-9\-]/g, '')"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-extrabold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250]">
        <p class="mt-1 text-[11px] text-slate-500"><?= $lang === 'en' ? 'Uppercase letters, numbers, and hyphens only (no spaces).' : 'Gunakan huruf kapital, angka, dan tanda hubung (tanpa spasi).' ?></p>
      </div>
      <div>
        <label class="block text-xs font-extrabold uppercase tracking-wider text-slate-600 mb-1.5"><?= $lang === 'en' ? 'Effective Year' : 'Tahun Berlaku' ?></label>
        <input type="tel" name="tahunBerlaku" value="<?= date('Y') ?>" maxlength="4" required
               oninput="this.value = this.value.replace(/\D/g, '')"
               class="w-full px-4 py-2.5 rounded-xl bg-[#FAF8F5] border border-slate-200 text-sm font-bold text-[#112250] outline-none focus:bg-white focus:ring-2 focus:ring-[#112250]">
      </div>
      <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-[11px] text-amber-900 leading-relaxed">
        <?= $lang === 'en'
          ? 'An initial Substance Rubric (total weight <strong>100%</strong>) will be created automatically and opened for editing.'
          : 'Rubrik Substansi awal (total bobot <strong>100%</strong>) otomatis dibuatkan dan langsung dibuka untuk Anda sesuaikan.' ?>
      </div>
      <div class="flex justify-end gap-2 pt-1">
        <button type="button" onclick="document.getElementById('modalGlobalTambahSkemaPkm').classList.add('hidden')"
                class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200"><?= $lang === 'en' ? 'Cancel' : 'Batal' ?></button>
        <button type="submit"
                class="px-5 py-2 rounded-xl text-xs font-extrabold bg-[#112250] text-white hover:bg-[#3C507D] shadow-sm"><?= $lang === 'en' ? 'Create PKM Scheme' : 'Simpan & Buat Rubrik' ?></button>
      </div>
    </form>
  </div>
</div>
<script>
  function openGlobalTambahSkemaModal() {
    const m = document.getElementById('modalGlobalTambahSkemaPkm');
    if (m) {
      m.classList.remove('hidden');
      setTimeout(() => document.getElementById('globalNewPkmCode')?.focus(), 50);
    }
  }
</script>
<?php endif; ?>

<!-- MODAL UBAH KATA SANDI PENGGUNA AKTIF -->
<div id="modalUbahSandi" class="fixed inset-0 z-50 hidden items-center justify-center bg-[#112250]/60 backdrop-blur-xs p-4 flex">
  <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
    <div class="flex items-center justify-between pb-3 border-b border-slate-100">
      <h3 class="text-base font-extrabold text-[#112250]"><?= esc(SipkmHelper::t('change_pw_title', $lang)) ?></h3>
      <button type="button" onclick="document.getElementById('modalUbahSandi').classList.add('hidden')" class="text-slate-400 hover:text-slate-600 p-1">&times;</button>
    </div>
    <form action="<?= base_url('ubah-password') ?>" method="post" class="mt-4 space-y-4">
      <?= csrf_field() ?>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5"><?= esc(SipkmHelper::t('old_pw_label', $lang)) ?></label>
        <div class="relative">
          <input type="password" id="oldPwModal" name="password_lama" required class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#112250] outline-none">
          <button type="button" onclick="togglePasswordVisibility('oldPwModal', this)" class="absolute right-3 top-2.5 text-slate-400 hover:text-[#112250]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
      </div>
      <div>
        <label class="block text-xs font-bold text-slate-700 mb-1.5"><?= esc(SipkmHelper::t('rp_new_pw_label', $lang)) ?></label>
        <div class="relative">
          <input type="password" id="newPwModal" name="password_baru" required class="w-full px-3.5 py-2.5 pr-10 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#112250] outline-none">
          <button type="button" onclick="togglePasswordVisibility('newPwModal', this)" class="absolute right-3 top-2.5 text-slate-400 hover:text-[#112250]">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
          </button>
        </div>
        <div class="mt-2 grid grid-cols-2 gap-1 text-[11px] text-slate-400">
          <span id="modalpw-len"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_len', $lang)) ?></span>
          <span id="modalpw-upper"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_upper', $lang)) ?></span>
          <span id="modalpw-num"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_num', $lang)) ?></span>
          <span id="modalpw-sym"><span data-dot>○</span> <?= esc(SipkmHelper::t('pw_rule_sym', $lang)) ?></span>
        </div>
      </div>
      <div class="flex justify-end gap-2 pt-2">
        <button type="button" onclick="document.getElementById('modalUbahSandi').classList.add('hidden')" class="px-4 py-2 rounded-xl text-xs font-bold bg-slate-100 text-slate-600 hover:bg-slate-200"><?= esc(SipkmHelper::t('cancel_btn', $lang)) ?></button>
        <button type="submit" class="px-4 py-2 rounded-xl text-xs font-bold bg-[#112250] text-white hover:bg-[#3C507D]"><?= esc(SipkmHelper::t('save_pw_btn', $lang)) ?></button>
      </div>
    </form>
  </div>
</div>

<script src="<?= base_url('assets/js/sipkm-ui.js') ?>"></script>
<script>
  function toggleMobileSidebar(show) {
    const sb = document.getElementById('appSidebar');
    const bd = document.getElementById('mobileSidebarBackdrop');
    if (!sb || !bd) return;
    if (show) {
      sb.classList.remove('-translate-x-full');
      bd.classList.remove('hidden');
    } else {
      sb.classList.add('-translate-x-full');
      bd.classList.add('hidden');
    }
  }
  function toggleSidebarSubmenu(subId, btn) {
    const box = document.getElementById(subId);
    if (!box) return;
    box.classList.toggle('hidden');
    const chevron = btn ? btn.querySelector('svg:last-of-type') : null;
    if (chevron) chevron.classList.toggle('rotate-180');
  }
  bindPasswordChecklist('newPwModal', 'modalpw');
</script>
<?= $this->renderSection('scripts') ?>
</body>
</html>
