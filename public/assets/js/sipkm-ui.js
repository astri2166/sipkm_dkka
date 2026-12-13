/**
 * SIPKM-DKKA Shared UI Helpers (Chart.js 4.4.1 Glow Doughnut, 4-Rule Password, QR SVG, Canvas TTD, Pagination)
 */
(function (window) {
  'use strict';

  const EYE_OPEN_SVG = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>`;
  const EYE_SLASH_SVG = `<svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M9.88 9.88a3 3 0 1 0 4.24 4.24"/><path d="M10.73 5.08A10.43 10.43 0 0 1 12 5c6.5 0 10 7 10 7a13.16 13.16 0 0 1-1.67 2.68"/><path d="M6.61 6.61A13.526 13.526 0 0 0 2 12s3.5 7 10 7a9.74 9.74 0 0 0 5.39-1.61"/><line x1="2" y1="2" x2="22" y2="22"/></svg>`;

  window.togglePasswordVisibility = function (inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const toText = input.type === 'password';
    input.type = toText ? 'text' : 'password';
    if (btn) btn.innerHTML = toText ? EYE_SLASH_SVG : EYE_OPEN_SVG;
  };

  window.bindPasswordChecklist = function (inputId, prefixId) {
    const input = document.getElementById(inputId);
    if (!input) return;
    const rules = [
      { id: `${prefixId}-len`, test: (v) => v.length >= 8 },
      { id: `${prefixId}-upper`, test: (v) => /[A-Z]/.test(v) },
      { id: `${prefixId}-num`, test: (v) => /[0-9]/.test(v) },
      { id: `${prefixId}-sym`, test: (v) => /[^A-Za-z0-9]/.test(v) },
    ];

    const evaluate = () => {
      const val = input.value || '';
      let allOk = true;
      rules.forEach((r) => {
        const el = document.getElementById(r.id);
        const passed = r.test(val);
        if (!passed) allOk = false;
        if (el) {
          el.classList.toggle('text-emerald-600', passed);
          el.classList.toggle('font-semibold', passed);
          el.classList.toggle('text-slate-400', !passed);
          const dot = el.querySelector('[data-dot]');
          if (dot) {
            dot.textContent = passed ? '✓' : '○';
          }
        }
      });
      input.dataset.strong = allOk ? '1' : '0';
    };

    input.addEventListener('input', evaluate);
    evaluate();
  };

  /**
   * Chart.js 4.4.1 Glow Doughnut dengan center label TOTAL dan legenda kanan.
   */
  window.renderSipkmDoughnut = function (canvasId, labels, values, colors, centerTitle) {
    const canvas = document.getElementById(canvasId);
    if (!canvas || typeof Chart === 'undefined') return null;

    const total = values.reduce((a, b) => a + Number(b || 0), 0);
    const hasData = total > 0;
    const displayValues = hasData ? values : [1];
    const displayColors = hasData ? colors : ['#E2E8F0'];
    const displayLabels = hasData ? labels : ['Belum ada data'];

    const glowPlugin = {
      id: 'sipkmGlowDoughnut',
      beforeDatasetsDraw(chart) {
        const { ctx } = chart;
        ctx.save();
        ctx.shadowColor = 'rgba(17, 34, 80, 0.14)';
        ctx.shadowBlur = 14;
        ctx.shadowOffsetY = 4;
      },
      afterDatasetsDraw(chart) {
        chart.ctx.restore();
      },
      afterDraw(chart) {
        const { ctx, chartArea } = chart;
        if (!chartArea) return;
        const cx = (chartArea.left + chartArea.right) / 2;
        const cy = (chartArea.top + chartArea.bottom) / 2;
        ctx.save();
        ctx.textAlign = 'center';
        ctx.textBaseline = 'middle';
        ctx.font = '800 22px Plus Jakarta Sans, sans-serif';
        ctx.fillStyle = '#112250';
        ctx.fillText(String(total), cx, cy - 8);
        ctx.font = '700 10px Plus Jakarta Sans, sans-serif';
        ctx.fillStyle = '#64748B';
        ctx.fillText(centerTitle || 'TOTAL', cx, cy + 12);
        ctx.restore();
      },
    };

    return new Chart(canvas, {
      type: 'doughnut',
      data: {
        labels: displayLabels,
        datasets: [{
          data: displayValues,
          backgroundColor: displayColors,
          borderWidth: 2,
          borderColor: '#FFFFFF',
          hoverOffset: 6,
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '62%',
        plugins: {
          legend: {
            position: 'right',
            labels: {
              usePointStyle: true,
              pointStyle: 'circle',
              boxWidth: 8,
              padding: 12,
              font: { size: 11, weight: '600', family: 'Plus Jakarta Sans, sans-serif' },
              color: '#334155',
            },
          },
          tooltip: {
            backgroundColor: '#112250',
            padding: 10,
            cornerRadius: 10,
          },
        },
      },
      plugins: [glowPlugin],
    });
  };

  /**
   * Canvas Tanda Tangan Digital (Mouse + Touch support)
   */
  window.initSignatureCanvas = function (canvasId, hiddenInputId, clearBtnId) {
    const canvas = document.getElementById(canvasId);
    const hidden = document.getElementById(hiddenInputId);
    const clearBtn = document.getElementById(clearBtnId);
    if (!canvas || !hidden) return null;

    const ctx = canvas.getContext('2d');
    ctx.strokeStyle = '#112250';
    ctx.lineWidth = 2.6;
    ctx.lineCap = 'round';
    ctx.lineJoin = 'round';

    let drawing = false;
    let hasStroke = false;

    const getPos = (e) => {
      const rect = canvas.getBoundingClientRect();
      const touch = e.touches && e.touches[0];
      const clientX = touch ? touch.clientX : e.clientX;
      const clientY = touch ? touch.clientY : e.clientY;
      return {
        x: (clientX - rect.left) * (canvas.width / rect.width),
        y: (clientY - rect.top) * (canvas.height / rect.height),
      };
    };

    const start = (e) => {
      drawing = true;
      const p = getPos(e);
      ctx.beginPath();
      ctx.moveTo(p.x, p.y);
      if (e.cancelable) e.preventDefault();
    };

    const move = (e) => {
      if (!drawing) return;
      const p = getPos(e);
      ctx.lineTo(p.x, p.y);
      ctx.stroke();
      hasStroke = true;
      if (e.cancelable) e.preventDefault();
    };

    const end = () => {
      if (!drawing) return;
      drawing = false;
      ctx.closePath();
      if (hasStroke) {
        hidden.value = canvas.toDataURL('image/png');
      }
    };

    canvas.addEventListener('mousedown', start);
    canvas.addEventListener('mousemove', move);
    window.addEventListener('mouseup', end);
    canvas.addEventListener('touchstart', start, { passive: false });
    canvas.addEventListener('touchmove', move, { passive: false });
    canvas.addEventListener('touchend', end);

    if (clearBtn) {
      clearBtn.addEventListener('click', () => {
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        hasStroke = false;
        hidden.value = '';
      });
    }

    return {
      isEmpty: () => !hasStroke && !hidden.value,
      exportPng: () => (hasStroke ? canvas.toDataURL('image/png') : hidden.value),
    };
  };

  /**
   * Client-side 20 baris per halaman + Search dengan tombol Pill.
   */
  window.initTablePagination = function (config) {
    const tbody = document.getElementById(config.tbodyId);
    const pager = document.getElementById(config.pagerId);
    const searchInput = config.searchId ? document.getElementById(config.searchId) : null;
    if (!tbody || !pager) return;

    const perPage = config.perPage || 20;
    const rows = Array.from(tbody.querySelectorAll('tr[data-row]'));
    let currentPage = 1;

    const render = () => {
      const q = searchInput ? searchInput.value.trim().toLowerCase() : '';
      const filtered = rows.filter((tr) => {
        if (!q) return true;
        return (tr.textContent || '').toLowerCase().includes(q);
      });

      const totalPages = Math.max(1, Math.ceil(filtered.length / perPage));
      if (currentPage > totalPages) currentPage = totalPages;
      const start = (currentPage - 1) * perPage;
      const end = start + perPage;

      rows.forEach((tr) => { tr.style.display = 'none'; });
      filtered.slice(start, end).forEach((tr) => { tr.style.display = ''; });

      pager.innerHTML = '';
      const info = document.createElement('span');
      info.className = 'text-xs text-slate-500';
      info.textContent = filtered.length === 0
        ? 'Tidak ada data yang cocok'
        : `Menampilkan ${start + 1}–${Math.min(end, filtered.length)} dari ${filtered.length} data`;
      pager.appendChild(info);

      if (totalPages > 1) {
        const nav = document.createElement('div');
        nav.className = 'flex flex-wrap items-center gap-1.5';
        for (let p = 1; p <= totalPages; p++) {
          const btn = document.createElement('button');
          btn.type = 'button';
          btn.textContent = String(p);
          btn.className = p === currentPage
            ? 'px-3 py-1 rounded-full text-xs font-bold bg-[#112250] text-white shadow-sm'
            : 'px-3 py-1 rounded-full text-xs font-semibold bg-white border border-slate-200 text-slate-600 hover:bg-slate-50';
          btn.addEventListener('click', () => {
            currentPage = p;
            render();
          });
          nav.appendChild(btn);
        }
        pager.appendChild(nav);
      }
    };

    if (searchInput) {
      searchInput.addEventListener('input', () => {
        currentPage = 1;
        render();
      });
    }

    render();
  };

  /**
   * QR Code deterministik visual + API fallback ringan untuk tautan lomba eksternal.
   * Menggunakan endpoint QR SVG/PNG atau pola matriks fallback jika offline.
   */
  window.buildQrCodeHtml = function (url) {
    if (!url) return '';
    const isEn = (document.documentElement.lang || '').toLowerCase() === 'en';
    const caption = isEn ? 'Scan QR Code to open link' : 'Pindai QR untuk membuka tautan';
    const encoded = encodeURIComponent(url);
    return `<div class="inline-flex flex-col items-center p-3 bg-white border border-slate-200 rounded-2xl shadow-sm">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=160x160&margin=6&color=112250&data=${encoded}"
           alt="QR Code"
           class="w-36 h-36 rounded-lg object-contain bg-white"
           onerror="this.replaceWith(document.createTextNode('${url.replace(/'/g, '')}'))" />
      <span class="mt-2 text-[11px] font-semibold text-slate-500">${caption}</span>
    </div>`;
  };

  /**
   * Sinkronisasi otomatis label antarmuka dasbor & operasional saat <html lang="en"> aktif.
   */
  const EN_UI_MAP = [
    ['Dasbor Super Admin DKKA', 'DKKA Super Admin Dashboard'],
    ['Dasbor Operasional Admin DKKA', 'DKKA Admin Operations Dashboard'],
    ['Dasbor Mahasiswa PKM', 'Student PKM Dashboard'],
    ['Dasbor Dosen Pembimbing PKM', 'Advisor Lecturer Dashboard'],
    ['Dasbor Dosen Peninjau Proposal PKM', 'Reviewer Lecturer Dashboard'],
    ['Dasbor Tim:', 'Team Dashboard:'],
    ['Daftarkan Kelompok PKM Baru', 'Register New PKM Team'],
    ['Form Pembentukan Kelompok PKM', 'PKM Team Registration Form'],
    ['Profil & Komposisi Kelompok PKM', 'PKM Team Profile & Composition'],
    ['Catatan Bimbingan & Pengajuan TTD Pembimbing', 'Mentoring Logbook & Advisor Signature Request'],
    ['Pengajuan Proposal Awal PKM', 'Initial PKM Proposal Submission'],
    ['Surat Hasil Revisi & Folder Drive Revisi Final', 'Revision Letter & Final Drive Folder'],
    ['Pelacakan Progres 2 Jalur', '2-Track Progress Tracking'],
    ['Kelola Akun Admin DKKA', 'Manage DKKA Admin Accounts'],
    ['Kelola Akun Dosen Peninjau', 'Manage Reviewer Lecturers'],
    ['Kelola Akun Dosen Pembimbing', 'Manage Advisor Lecturers'],
    ['Kelola Kelompok & Komposisi Anggota PKM', 'Manage PKM Teams & Members'],
    ['Kelola Template Penilaian PKM', 'Manage PKM Evaluation Templates'],
    ['Kelola Proposal PKM (2 Tahap)', 'Manage PKM Proposals (2 Stages)'],
    ['Kelola Papan Informasi Lomba', 'Manage Competition Board'],
    ['Laporan Rekapitulasi Proposal & Kelayakan PKM', 'PKM Proposal & Eligibility Recap Report'],
    ['Daftar Kelompok & Logbook Bimbingan', 'Teams & Mentoring Logbook'],
    ['Pengesahan TTD Digital Surat Revisi', 'Revision Letter Digital Signature Approval'],
    ['Daftar Tugas Peninjauan Proposal PKM', 'Assigned PKM Proposal Reviews'],
    ['Ringkasan Master Sistem', 'System Master Summary'],
    ['Antrean Tugas Admin DKKA', 'DKKA Admin Task Queue'],
    ['Distribusi Status Proposal PKM', 'PKM Proposal Status Distribution'],
    ['Sebaran Skema PKM Aktif', 'Active PKM Scheme Distribution'],
    ['Grafik Status Proposal PKM', 'PKM Proposal Status Chart'],
    ['Proposal per Jenis PKM', 'Proposals by PKM Scheme'],
    ['Kendali Master & Operasional', 'Master & Operational Controls'],
    ['Buka Pelacakan 2 Jalur', 'Open 2-Track Tracking'],
    ['Pelacakan Progres Tim', 'Team Progress Tracking'],
    ['Validasi Komposisi Tim (Live)', 'Live Team Composition Validator'],
    ['Daftarkan & Kunci Kelompok PKM', 'Register & Lock PKM Team'],
    ['Nama Kelompok / Tim', 'Team / Group Name'],
    ['Tahun Periode', 'Period Year'],
    ['Pilih Dosen Pembimbing (Tersedia Kuota)', 'Select Advisor Lecturer (Available Quota)'],
    ['Ketua Kelompok', 'Team Leader'],
    ['Anggota Kelompok', 'Team Members'],
    ['Dosen Pembimbing', 'Advisor Lecturer'],
    ['Dosen Peninjau', 'Reviewer Lecturer'],
    ['Logbook Bimbingan', 'Mentoring Logbook'],
    ['Proposal Awal', 'Initial Proposal'],
    ['Surat & Revisi Final', 'Revision Letter & Final'],
    ['Menunggu Plotting', 'Awaiting Plotting'],
    ['Revisi Final Masuk', 'Final Revisions Submitted'],
    ['Kelompok PKM', 'PKM Teams'],
    ['Total Proposal PKM', 'Total PKM Proposals'],
    ['Kuota Bimbingan', 'Mentoring Quota'],
    ['Menunggu Review', 'Awaiting Review'],
    ['Perlu Perbaikan', 'Needs Revision'],
    ['Disetujui', 'Approved'],
    ['Belum Ditinjau', 'Pending Review'],
    ['Simpan', 'Save'],
    ['Batal', 'Cancel'],
    ['Cari', 'Search'],
  ];

  function applyEnglishUiSync() {
    if ((document.documentElement.lang || '').toLowerCase() !== 'en') return;
    if (document.body && document.body.dataset.enSynced === '1') return;

    const walker = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT, null);
    let node;
    while ((node = walker.nextNode())) {
      const parentTag = node.parentElement ? node.parentElement.tagName : '';
      if (parentTag === 'SCRIPT' || parentTag === 'STYLE' || parentTag === 'CODE') continue;
      let txt = node.nodeValue;
      if (!txt || !txt.trim()) continue;
      let changed = false;
      for (const [idStr, enStr] of EN_UI_MAP) {
        if (txt.includes(idStr)) {
          txt = txt.split(idStr).join(enStr);
          changed = true;
        }
      }
      if (changed) node.nodeValue = txt;
    }

    if (document.body) document.body.dataset.enSynced = '1';
  }

  document.addEventListener('DOMContentLoaded', applyEnglishUiSync);
})(window);
