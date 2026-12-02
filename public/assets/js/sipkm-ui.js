/**
 * SIPKM-DKKA Clean Interactive UI Script
 * - Collapsible Mobile Sidebar Drawer
 * - Show / Hide Password Toggle
 * - Real-time Inline Form Validation & Password Strength Meter
 * - Anti Double-Submit Loading Spinner
 * - HTML5 Signature Pad Canvas (Mouse & Touch)
 * - Landing Page Search & Category Filter
 */

document.addEventListener('DOMContentLoaded', () => {
  initSidebarDrawer();
  initPasswordToggles();
  initInlineValidation();
  initPasswordStrength();
  initFormLoadingState();
  initConfirmActions();
  initSignaturePad();
  initLandingFilter();
  initSkeletonAndTabTransitions();
  initAutoFlashToasts();
});

/* --------------------------------------------------------------------------
 * Helper Fetch Aman dengan X-CSRF-TOKEN Otomatis
 * -------------------------------------------------------------------------- */
async function sipkmFetch(url, options = {}) {
  const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
  const headers   = Object.assign(
    {
      'X-Requested-With': 'XMLHttpRequest',
      'X-CSRF-TOKEN': csrfToken,
    },
    options.headers || {}
  );

  return fetch(url, Object.assign({}, options, { headers }));
}

/* --------------------------------------------------------------------------
 * 1. Mobile Collapsible Sidebar Drawer
 * -------------------------------------------------------------------------- */
function initSidebarDrawer() {
  const toggleBtn = document.getElementById('sidebarToggleBtn');
  const backdrop  = document.getElementById('sidebarBackdrop');

  if (toggleBtn) {
    toggleBtn.addEventListener('click', () => {
      document.body.classList.toggle('sidebar-open');
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', () => {
      document.body.classList.remove('sidebar-open');
    });
  }

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      document.body.classList.remove('sidebar-open');
    }
  });
}

/* --------------------------------------------------------------------------
 * 2. Show / Hide Password Eye Button
 * -------------------------------------------------------------------------- */
function initPasswordToggles() {
  document.querySelectorAll('.btn-toggle-password').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-target');
      const input    = targetId ? document.getElementById(targetId) : btn.closest('.sipkm-input-wrap')?.querySelector('input');
      if (!input) return;

      const isHidden = input.type === 'password';
      input.type     = isHidden ? 'text' : 'password';
      const icon     = btn.querySelector('i');
      if (icon) {
        icon.className = isHidden ? 'bi bi-eye-slash' : 'bi bi-eye';
      }
    });
  });
}

/* --------------------------------------------------------------------------
 * 3. Real-Time Inline Validation (tanpa pop-up mengganggu)
 * -------------------------------------------------------------------------- */
function initInlineValidation() {
  document.querySelectorAll('input[data-inline-validate], textarea[data-inline-validate], select[data-inline-validate]').forEach((field) => {
    const validateField = () => {
      const rules = (field.getAttribute('data-inline-validate') || '').split('|');
      const val   = field.value.trim();
      let errorMsg = '';

      for (const rule of rules) {
        if (rule === 'required' && val === '') {
          errorMsg = field.getAttribute('data-msg-required') || 'Kolom ini wajib diisi.';
          break;
        }
        if (rule === 'email' && val !== '' && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(val)) {
          errorMsg = 'Format alamat email tidak valid.';
          break;
        }
        if (rule === 'min6' && val !== '' && val.length < 6) {
          errorMsg = 'Minimal terdiri dari 6 karakter.';
          break;
        }
        if (rule === 'min10' && val !== '' && val.length < 10) {
          errorMsg = 'Minimal terdiri dari 10 karakter.';
          break;
        }
        if (rule === 'nim' && val !== '' && !/^[0-9]{6,20}$/.test(val)) {
          errorMsg = 'NIM harus berupa angka (6-20 digit).';
          break;
        }
        if (rule === 'docs' && val !== '' && !/^https:\/\/(docs|drive)\.google\.com\/.+/.test(val)) {
          errorMsg = 'Wajib diawali https://docs.google.com/ atau https://drive.google.com/.';
          break;
        }
        if (rule === 'drive' && val !== '' && !/^https:\/\/drive\.google\.com\/.+/.test(val)) {
          errorMsg = 'Wajib berupa tautan resmi Google Drive (https://drive.google.com/...).';
          break;
        }
        if (rule === 'match') {
          const targetId = field.getAttribute('data-match-target');
          const targetEl = targetId ? document.getElementById(targetId) : null;
          if (targetEl && val !== targetEl.value.trim()) {
            errorMsg = 'Konfirmasi password tidak cocok.';
            break;
          }
        }
      }

      const feedbackId = field.getAttribute('data-feedback-id');
      const feedbackEl = feedbackId ? document.getElementById(feedbackId) : null;

      if (errorMsg !== '') {
        field.classList.remove('is-valid');
        field.classList.add('is-invalid');
        if (feedbackEl) {
          feedbackEl.textContent = errorMsg;
          feedbackEl.className   = 'inline-field-feedback error';
        }
      } else if (val !== '') {
        field.classList.remove('is-invalid');
        field.classList.add('is-valid');
        if (feedbackEl) {
          feedbackEl.textContent = field.getAttribute('data-msg-valid') || '';
          feedbackEl.className   = feedbackEl.textContent ? 'inline-field-feedback valid' : 'inline-field-feedback';
        }
      } else {
        field.classList.remove('is-valid', 'is-invalid');
        if (feedbackEl) {
          feedbackEl.textContent = '';
          feedbackEl.className   = 'inline-field-feedback';
        }
      }
    };

    field.addEventListener('blur', validateField);
    field.addEventListener('change', validateField);
    field.addEventListener('input', () => {
      if (field.classList.contains('is-invalid') || field.value.trim().length > 0) {
        validateField();
      }
    });
  });
}

/* --------------------------------------------------------------------------
 * 4. Password Strength Indicator Sederhana (Register / Reset)
 * -------------------------------------------------------------------------- */
function initPasswordStrength() {
  const pwInput = document.querySelector('input[data-strength-bar]');
  if (!pwInput) return;

  const barId   = pwInput.getAttribute('data-strength-bar');
  const labelId = pwInput.getAttribute('data-strength-label');
  const barEl   = barId ? document.getElementById(barId) : null;
  const labelEl = labelId ? document.getElementById(labelId) : null;

  pwInput.addEventListener('input', () => {
    const val = pwInput.value;
    let score = 0;
    if (val.length >= 6) score++;
    if (val.length >= 8) score++;
    if (/[A-Z]/.test(val) || /[0-9]/.test(val)) score++;
    if (/[^A-Za-z0-9]/.test(val)) score++;

    const states = [
      { pct: '0%',   cls: 'bg-secondary', text: '' },
      { pct: '25%',  cls: 'bg-danger',    text: 'Lemah (min. 6 karakter)' },
      { pct: '55%',  cls: 'bg-warning',   text: 'Cukup kuat' },
      { pct: '80%',  cls: 'bg-info',      text: 'Kuat' },
      { pct: '100%', cls: 'bg-success',   text: 'Sangat kuat' },
    ];
    const st = val.length === 0 ? states[0] : (states[score] || states[1]);

    if (barEl) {
      barEl.style.width = st.pct;
      barEl.className   = `progress-bar ${st.cls}`;
    }
    if (labelEl) {
      labelEl.textContent = st.text;
    }
  });
}

/* --------------------------------------------------------------------------
 * 5. Anti Double-Submit & Loading Spinner pada Form
 * -------------------------------------------------------------------------- */
function initFormLoadingState() {
  document.querySelectorAll('form.sipkm-form').forEach((form) => {
    form.addEventListener('submit', (e) => {
      if (!form.checkValidity()) {
        e.preventDefault();
        form.querySelectorAll(':invalid').forEach((el) => {
          el.classList.add('is-invalid', 'input-shake');
          setTimeout(() => el.classList.remove('input-shake'), 320);
        });
        showSipkmToast('Mohon lengkapi seluruh kolom wajib dengan format yang benar.', 'warning');
        return;
      }

      const submitBtn = form.querySelector('button[type="submit"]');
      if (submitBtn && !submitBtn.disabled) {
        const loadingText = submitBtn.getAttribute('data-loading-text') || 'Memproses...';
        submitBtn.disabled = true;
        submitBtn.innerHTML = `<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>${loadingText}`;
      }
    });
  });
}

/* --------------------------------------------------------------------------
 * 6. Konfirmasi Aksi Penting via Modal / Prompt Aman
 * -------------------------------------------------------------------------- */
function initConfirmActions() {
  document.querySelectorAll('form[data-confirm]').forEach((form) => {
    form.addEventListener('submit', (e) => {
      const msg = form.getAttribute('data-confirm');
      if (msg && !window.confirm(msg)) {
        e.preventDefault();
        const btn = form.querySelector('button[type="submit"]');
        if (btn && btn.disabled) {
          btn.disabled = false;
        }
      }
    });
  });

  document.querySelectorAll('a[data-confirm]').forEach((link) => {
    link.addEventListener('click', (e) => {
      const msg = link.getAttribute('data-confirm');
      if (msg && !window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });
}

/* --------------------------------------------------------------------------
 * 7. HTML5 Signature Pad Canvas (Mouse & Layar Sentuh untuk Pembimbing)
 * -------------------------------------------------------------------------- */
function initSignaturePad() {
  const canvas      = document.getElementById('signatureCanvas');
  const hiddenInput = document.getElementById('ttdPembimbingInput');
  const clearBtn    = document.getElementById('clearSignatureBtn');
  const fileInput   = document.getElementById('ttdFileInput');
  const formTtd     = document.getElementById('formTtdDigital');

  if (!canvas || !hiddenInput) return;

  const ctx = canvas.getContext('2d');
  let isDrawing = false;
  let hasStroke = false;

  const resizeCanvas = () => {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    const rect  = canvas.getBoundingClientRect();
    canvas.width  = rect.width * ratio;
    canvas.height = rect.height * ratio;
    ctx.setTransform(ratio, 0, 0, ratio, 0, 0);
    ctx.lineWidth   = 2.4;
    ctx.lineCap     = 'round';
    ctx.lineJoin    = 'round';
    ctx.strokeStyle = '#0D2448';
  };

  resizeCanvas();

  const getPoint = (e) => {
    const rect   = canvas.getBoundingClientRect();
    const client = e.touches && e.touches[0] ? e.touches[0] : e;
    return {
      x: client.clientX - rect.left,
      y: client.clientY - rect.top,
    };
  };

  const startDraw = (e) => {
    e.preventDefault();
    isDrawing = true;
    const pt = getPoint(e);
    ctx.beginPath();
    ctx.moveTo(pt.x, pt.y);
  };

  const moveDraw = (e) => {
    if (!isDrawing) return;
    e.preventDefault();
    const pt = getPoint(e);
    ctx.lineTo(pt.x, pt.y);
    ctx.stroke();
    hasStroke = true;
    hiddenInput.value = canvas.toDataURL('image/png');
  };

  const endDraw = () => {
    if (!isDrawing) return;
    isDrawing = false;
    if (hasStroke) {
      hiddenInput.value = canvas.toDataURL('image/png');
    }
  };

  canvas.addEventListener('mousedown', startDraw);
  canvas.addEventListener('mousemove', moveDraw);
  window.addEventListener('mouseup', endDraw);

  canvas.addEventListener('touchstart', startDraw, { passive: false });
  canvas.addEventListener('touchmove', moveDraw, { passive: false });
  window.addEventListener('touchend', endDraw);

  if (clearBtn) {
    clearBtn.addEventListener('click', () => {
      ctx.clearRect(0, 0, canvas.width, canvas.height);
      hasStroke = false;
      hiddenInput.value = '';
    });
  }

  if (formTtd) {
    formTtd.addEventListener('submit', (e) => {
      const hasFile = fileInput && fileInput.files && fileInput.files.length > 0;
      if (!hasStroke && !hasFile) {
        e.preventDefault();
        showSipkmToast('Silakan coretkan TTD Digital pada canvas atau unggah file TTD PNG terlebih dahulu.', 'warning');
        const submitBtn = formTtd.querySelector('button[type="submit"]');
        if (submitBtn) {
          submitBtn.disabled = false;
          submitBtn.innerHTML = '<i class="bi bi-patch-check-fill me-1"></i> Sahkan & Kirim ke Mahasiswa';
        }
      }
    });
  }
}

/* --------------------------------------------------------------------------
 * 8. Landing Page Filter Kategori & Search Live
 * -------------------------------------------------------------------------- */
function initLandingFilter() {
  const searchInput = document.getElementById('landingSearchInput');
  const filterBtns  = document.querySelectorAll('.pill-filter-btn[data-kategori]');
  const cards       = document.querySelectorAll('.lomba-grid-item');
  const emptyBox    = document.getElementById('lombaEmptyState');

  if (!cards.length) return;

  let activeKategori = '';

  const applyFilter = () => {
    const q = (searchInput ? searchInput.value : '').trim().toLowerCase();
    let visibleCount = 0;

    cards.forEach((item) => {
      const kat   = (item.getAttribute('data-kategori') || '').toLowerCase();
      const title = (item.getAttribute('data-title') || '').toLowerCase();
      const matchKat = activeKategori === '' || kat === activeKategori.toLowerCase();
      const matchQ   = q === '' || title.includes(q) || kat.includes(q);

      if (matchKat && matchQ) {
        item.classList.remove('d-none');
        visibleCount++;
      } else {
        item.classList.add('d-none');
      }
    });

    if (emptyBox) {
      emptyBox.classList.toggle('d-none', visibleCount > 0);
    }
  };

  if (searchInput) {
    searchInput.addEventListener('input', applyFilter);
  }

  filterBtns.forEach((btn) => {
    btn.addEventListener('click', () => {
      filterBtns.forEach((b) => b.classList.remove('active'));
      btn.classList.add('active');
      activeKategori = btn.getAttribute('data-kategori') || '';
      triggerSkeletonTransition('lombaSkeletonGrid', 'lombaGrid', 240, applyFilter);
    });
  });
}

/* --------------------------------------------------------------------------
 * 8B. Skeleton Shimmer & Smooth Tab / Filter Transitions
 * -------------------------------------------------------------------------- */
function triggerSkeletonTransition(skeletonId, contentId, delay = 260, callback = null) {
  const skel = document.getElementById(skeletonId);
  const cont = document.getElementById(contentId);

  if (!skel || !cont) {
    if (typeof callback === 'function') callback();
    return;
  }

  cont.classList.add('d-none');
  skel.classList.remove('d-none');

  setTimeout(() => {
    if (typeof callback === 'function') callback();
    skel.classList.add('d-none');
    cont.classList.remove('d-none');
    cont.classList.add('fade-slide-up');
  }, delay);
}

function initSkeletonAndTabTransitions() {
  // Smooth skeleton shimmer on image load in landing page
  document.querySelectorAll('.lomba-poster-wrap img').forEach((img) => {
    const wrap = img.closest('.lomba-poster-wrap');
    if (wrap && !img.complete) {
      wrap.classList.add('skeleton-shimmer');
      img.addEventListener('load', () => wrap.classList.remove('skeleton-shimmer'));
      img.addEventListener('error', () => wrap.classList.remove('skeleton-shimmer'));
    }
  });

  // Skeleton transition when switching 3 Admin Proposal tabs
  document.querySelectorAll('#proposalTabs button[data-bs-toggle="pill"]').forEach((tabBtn) => {
    tabBtn.addEventListener('shown.bs.tab', () => {
      const targetId = tabBtn.getAttribute('data-bs-target')?.replace('#', '');
      const pane     = targetId ? document.getElementById(targetId) : null;
      const skel     = document.getElementById('adminTabSkeleton');
      if (pane && skel) {
        pane.classList.add('d-none');
        skel.classList.remove('d-none');
        setTimeout(() => {
          skel.classList.add('d-none');
          pane.classList.remove('d-none');
          pane.classList.add('fade-slide-up');
        }, 200);
      }
    });
  });

  // Skeleton transition on Admin/Dosen table filter forms
  document.querySelectorAll('form[data-skeleton-target]').forEach((form) => {
    form.addEventListener('submit', () => {
      const targetTableId = form.getAttribute('data-skeleton-target');
      const skelId        = form.getAttribute('data-skeleton-box');
      if (targetTableId && skelId) {
        document.getElementById(targetTableId)?.classList.add('d-none');
        document.getElementById(skelId)?.classList.remove('d-none');
      }
    });
  });
}

/* --------------------------------------------------------------------------
 * 9. Auto Floating Toast Notifications (Pojok Kanan Atas, Hilang 3 Detik)
 * -------------------------------------------------------------------------- */
function initAutoFlashToasts() {
  document.querySelectorAll('[data-flash-toast]').forEach((el) => {
    const msg  = el.getAttribute('data-flash-toast');
    const type = el.getAttribute('data-flash-type') || 'primary';
    if (msg) {
      showSipkmToast(msg, type);
    }
    el.remove();
  });
}

function showSipkmToast(message, type = 'primary') {
  let container = document.getElementById('sipkm-toast-container');
  if (!container) {
    container = document.createElement('div');
    container.id = 'sipkm-toast-container';
    document.body.appendChild(container);
  }

  const bgMap = {
    success: 'bg-success text-white',
    warning: 'bg-warning text-dark',
    danger:  'bg-danger text-white',
    primary: 'bg-dark text-white',
  };

  const iconMap = {
    success: 'bi-check-circle-fill',
    warning: 'bi-exclamation-triangle-fill',
    danger:  'bi-exclamation-octagon-fill',
    primary: 'bi-info-circle-fill',
  };

  const toastEl = document.createElement('div');
  toastEl.className = `toast align-items-center ${bgMap[type] || bgMap.primary} border-0 shadow-lg mb-2 show fade-slide-up`;
  toastEl.setAttribute('role', 'alert');

  const wrap = document.createElement('div');
  wrap.className = 'd-flex align-items-center';

  const body = document.createElement('div');
  body.className = 'toast-body fw-medium d-flex align-items-center gap-2';
  const icon = document.createElement('i');
  icon.className = `bi ${iconMap[type] || iconMap.primary}`;
  const span = document.createElement('span');
  span.textContent = message;
  body.appendChild(icon);
  body.appendChild(span);

  const closeBtn = document.createElement('button');
  closeBtn.type = 'button';
  closeBtn.className = `btn-close ${type === 'warning' ? '' : 'btn-close-white'} me-2 m-auto`;
  closeBtn.addEventListener('click', () => toastEl.remove());

  wrap.appendChild(body);
  wrap.appendChild(closeBtn);
  toastEl.appendChild(wrap);
  container.appendChild(toastEl);

  setTimeout(() => toastEl.remove(), 3000);
}

function copySipkmText(btnElement, textToCopy) {
  if (!textToCopy) {
    showSipkmToast('Teks kosong, tidak ada yang disalin.', 'warning');
    return;
  }

  navigator.clipboard.writeText(textToCopy).then(() => {
    const orig = btnElement.innerHTML;
    btnElement.innerHTML = '<i class="bi bi-check-lg me-1"></i> Tersalin';
    showSipkmToast('Teks berhasil disalin ke clipboard.', 'success');
    setTimeout(() => { btnElement.innerHTML = orig; }, 1800);
  });
}
