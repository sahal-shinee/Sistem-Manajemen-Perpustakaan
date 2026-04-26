/* ===== PERPUSTAKAAN - MAIN JS ===== */

// Page Loader
document.addEventListener('DOMContentLoaded', () => {
  const loader = document.getElementById('pageLoader');
  if (loader) {
    setTimeout(() => loader.classList.add('hide'), 600);
  }
  initSidebar();
  initToasts();
  initModals();
  initTableSearch();
  updateClock();
  setInterval(updateClock, 1000);
});

// ===== TOAST SYSTEM =====
function showToast(message, type = 'info', duration = 4000) {
  const container = document.getElementById('toastContainer');
  if (!container) return;

  const icons = { success: '✓', error: '✕', warning: '⚠', info: 'ℹ' };
  const toast = document.createElement('div');
  toast.className = `toast ${type}`;
  toast.innerHTML = `
    <span class="toast-icon">${icons[type] || icons.info}</span>
    <span class="toast-msg">${message}</span>
    <button class="toast-close" onclick="removeToast(this.parentElement)">✕</button>
  `;
  container.appendChild(toast);

  setTimeout(() => removeToast(toast), duration);
}

function removeToast(toast) {
  toast.style.animation = 'slideOutRight 0.3s ease forwards';
  setTimeout(() => toast.remove(), 300);
}

function initToasts() {
  // Auto-show toasts from PHP flash messages
  const flashMessages = document.querySelectorAll('[data-toast]');
  flashMessages.forEach(el => {
    const type = el.dataset.toast || 'info';
    const msg  = el.dataset.message || el.textContent.trim();
    if (msg) showToast(msg, type);
    el.remove();
  });
}

// ===== SIDEBAR =====
function initSidebar() {
  const toggle  = document.getElementById('sidebarToggle');
  const overlay = document.getElementById('sidebarOverlay');
  const sidebar = document.getElementById('sidebar');

  if (!sidebar) return;

  toggle?.addEventListener('click', () => {
    sidebar.classList.toggle('open');
    overlay.classList.toggle('show');
  });
  overlay?.addEventListener('click', () => {
    sidebar.classList.remove('open');
    overlay.classList.remove('show');
  });

  // Active state
  const path = window.location.pathname.split('/').pop();
  document.querySelectorAll('.nav-item').forEach(item => {
    const href = item.getAttribute('href') || '';
    if (href && href.includes(path)) item.classList.add('active');
  });
}

// ===== MODALS =====
function initModals() {
  document.querySelectorAll('[data-modal]').forEach(btn => {
    btn.addEventListener('click', () => {
      const id = btn.dataset.modal;
      openModal(id);
    });
  });
  document.querySelectorAll('.modal-overlay').forEach(overlay => {
    overlay.addEventListener('click', e => {
      if (e.target === overlay) closeModal(overlay.id);
    });
  });
}

function openModal(id) {
  const modal = document.getElementById(id);
  if (modal) {
    modal.classList.add('active');
    document.body.style.overflow = 'hidden';
  }
}

function closeModal(id) {
  const modal = document.getElementById(id);
  if (modal) {
    modal.classList.remove('active');
    document.body.style.overflow = '';
  }
}

// Close with Escape
document.addEventListener('keydown', e => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.active').forEach(m => {
      m.classList.remove('active');
      document.body.style.overflow = '';
    });
  }
});

// ===== TABLE SEARCH & FILTER =====
function initTableSearch() {
  document.querySelectorAll('[data-search-table]').forEach(input => {
    const tableId = input.dataset.searchTable;
    const tbody   = document.querySelector(`#${tableId} tbody`);
    if (!tbody) return;

    input.addEventListener('input', () => {
      const q = input.value.toLowerCase().trim();
      tbody.querySelectorAll('tr').forEach(row => {
        const text = row.textContent.toLowerCase();
        row.style.display = !q || text.includes(q) ? '' : 'none';
      });
      updatePaginationCount(tableId);
    });
  });
}

function updatePaginationCount(tableId) {
  const table   = document.getElementById(tableId);
  const counter = document.querySelector(`[data-count="${tableId}"]`);
  if (!table || !counter) return;
  const visible = table.querySelectorAll('tbody tr:not([style*="none"])').length;
  counter.textContent = visible;
}

// ===== CLOCK =====
function updateClock() {
  const el = document.getElementById('liveClock');
  if (!el) return;
  const now = new Date();
  const opts = { weekday: 'short', day: 'numeric', month: 'short', year: 'numeric' };
  el.textContent = now.toLocaleDateString('id-ID', opts);
}

// ===== CONFIRM DELETE =====
function confirmDelete(url, itemName = 'data ini') {
  openModal('confirmModal');
  const descEl = document.getElementById('confirmDesc');
  const confirmBtn = document.getElementById('confirmDeleteBtn');
  if (descEl) descEl.textContent = `Apakah Anda yakin ingin menghapus "${itemName}"? Tindakan ini tidak dapat dibatalkan.`;
  if (confirmBtn) confirmBtn.onclick = () => { window.location.href = url; };
}

// ===== PASSWORD TOGGLE =====
function togglePassword(inputId, btn) {
  const input = document.getElementById(inputId);
  if (!input) return;
  const isPass = input.type === 'password';
  input.type = isPass ? 'text' : 'password';
  btn.innerHTML = isPass ? '🙈' : '👁️';
}

// ===== FORM VALIDATION =====
function validateForm(formId) {
  const form = document.getElementById(formId);
  if (!form) return true;
  let valid = true;
  form.querySelectorAll('[required]').forEach(el => {
    const val = el.value.trim();
    const group = el.closest('.form-group');
    if (!val) {
      el.classList.add('error');
      group?.querySelector('.form-hint')?.classList.add('error-hint');
      valid = false;
    } else {
      el.classList.remove('error');
      group?.querySelector('.form-hint')?.classList.remove('error-hint');
    }
  });
  return valid;
}

// ===== AUTO DISMISS ALERTS =====
document.querySelectorAll('.alert[data-auto-dismiss]').forEach(alert => {
  const delay = parseInt(alert.dataset.autoDismiss) || 5000;
  setTimeout(() => {
    alert.style.opacity = '0';
    alert.style.transform = 'translateY(-10px)';
    alert.style.transition = 'all 0.3s ease';
    setTimeout(() => alert.remove(), 300);
  }, delay);
});

// ===== FILTER SELECT =====
function filterBySelect(selectEl, tableId, colIndex) {
  const val   = selectEl.value.toLowerCase();
  const tbody = document.querySelector(`#${tableId} tbody`);
  if (!tbody) return;
  tbody.querySelectorAll('tr').forEach(row => {
    const cell = row.cells[colIndex];
    if (!cell) return;
    const text = cell.textContent.toLowerCase();
    row.style.display = !val || text.includes(val) ? '' : 'none';
  });
}

// ===== PRINT =====
function printTable(tableId) {
  const table = document.getElementById(tableId);
  if (!table) return;
  const win = window.open('', '_blank');
  win.document.write(`
    <html><head><title>Print</title>
    <style>
      body { font-family: 'DM Sans', sans-serif; padding: 20px; }
      table { width: 100%; border-collapse: collapse; }
      th, td { padding: 8px 12px; border: 1px solid #ddd; font-size: 12px; }
      th { background: #0D1B2A; color: #E8C96F; }
    </style></head><body>
    ${table.outerHTML}
    </body></html>
  `);
  win.print(); win.close();
}

// ===== ANIMATE NUMBERS =====
function animateNumber(el, target, duration = 1200) {
  let start = 0;
  const step = target / (duration / 16);
  const timer = setInterval(() => {
    start = Math.min(start + step, target);
    el.textContent = Math.round(start).toLocaleString('id-ID');
    if (start >= target) clearInterval(timer);
  }, 16);
}

// Run number animations on dashboard
document.querySelectorAll('[data-count-animate]').forEach(el => {
  const target = parseInt(el.dataset.countAnimate) || 0;
  animateNumber(el, target);
});
