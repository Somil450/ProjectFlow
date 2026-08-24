/* ============================================================
   ProjectFlow — Global JS
   ============================================================ */

// ── Toast System ─────────────────────────────────────────────
const Toast = {
  container: null,

  init() {
    this.container = document.getElementById('toast-container');
    if (!this.container) {
      this.container = document.createElement('div');
      this.container.className = 'toast-container';
      this.container.id = 'toast-container';
      document.body.appendChild(this.container);
    }
  },

  show(type, title, message = '', duration = 4000) {
    const icons = { success:'bi-check-circle-fill', error:'bi-x-circle-fill', warning:'bi-exclamation-triangle-fill', info:'bi-info-circle-fill' };
    const toast = document.createElement('div');
    toast.className = `toast toast-${type}`;
    toast.innerHTML = `
      <i class="bi ${icons[type] || icons.info} toast-icon"></i>
      <div class="toast-content">
        <div class="toast-title">${escHtml(title)}</div>
        ${message ? `<div class="toast-message">${escHtml(message)}</div>` : ''}
      </div>
      <button onclick="this.parentElement.remove()" style="background:none;border:none;color:var(--text-faint);cursor:pointer;padding:0 4px;font-size:1rem;line-height:1;">×</button>
    `;
    this.container.appendChild(toast);
    if (duration > 0) {
      setTimeout(() => {
        toast.style.animation = 'slideOut .3s ease forwards';
        setTimeout(() => toast.remove(), 300);
      }, duration);
    }
    return toast;
  },

  success(title, msg)  { return this.show('success', title, msg); },
  error(title, msg)    { return this.show('error',   title, msg); },
  warning(title, msg)  { return this.show('warning', title, msg); },
  info(title, msg)     { return this.show('info',    title, msg); },
};

// ── HTML Escape ───────────────────────────────────────────────
function escHtml(str) {
  const div = document.createElement('div');
  div.appendChild(document.createTextNode(String(str)));
  return div.innerHTML;
}

// ── CSRF token ────────────────────────────────────────────────
function getCsrfToken() {
  const meta = document.querySelector('meta[name="csrf-token"]');
  return meta ? meta.getAttribute('content') : '';
}

// ── Fetch API wrapper ─────────────────────────────────────────
async function apiFetch(url, options = {}) {
  const defaults = {
    headers: {
      'X-CSRF-Token': getCsrfToken(),
      'X-Requested-With': 'XMLHttpRequest',
      'Accept': 'application/json',
    },
  };

  if (options.body && typeof options.body === 'object' && !(options.body instanceof FormData)) {
    options.body = JSON.stringify(options.body);
    defaults.headers['Content-Type'] = 'application/json';
  }

  const config = { ...defaults, ...options };
  config.headers = { ...defaults.headers, ...(options.headers || {}) };

  try {
    const res = await fetch(url, config);
    const data = await res.json().catch(() => ({}));
    if (!res.ok) throw { status: res.status, data };
    return data;
  } catch (err) {
    console.error('apiFetch error:', err);
    throw err;
  }
}

// ── Modal helpers ─────────────────────────────────────────────
function openModal(id) {
  const overlay = document.getElementById(id);
  if (overlay) { overlay.classList.add('show'); document.body.style.overflow = 'hidden'; }
}

function closeModal(id) {
  const overlay = document.getElementById(id);
  if (overlay) { overlay.classList.remove('show'); document.body.style.overflow = ''; }
}

// Close modal on overlay click
document.addEventListener('click', (e) => {
  if (e.target.classList.contains('modal-overlay')) {
    e.target.classList.remove('show');
    document.body.style.overflow = '';
  }
});

// Close modal on ESC
document.addEventListener('keydown', (e) => {
  if (e.key === 'Escape') {
    document.querySelectorAll('.modal-overlay.show').forEach(m => {
      m.classList.remove('show');
      document.body.style.overflow = '';
    });
  }
});

// ── Dropdowns ────────────────────────────────────────────────
document.addEventListener('click', (e) => {
  // Close all dropdowns if click is outside
  if (!e.target.closest('[data-dropdown-trigger]') && !e.target.closest('.dropdown-menu')) {
    document.querySelectorAll('.dropdown-menu.show').forEach(d => d.classList.remove('show'));
  }
  if (!e.target.closest('[data-notif-trigger]') && !e.target.closest('.notif-dropdown')) {
    document.querySelectorAll('.notif-dropdown.show').forEach(d => d.classList.remove('show'));
  }
  if (!e.target.closest('[data-user-trigger]') && !e.target.closest('.user-dropdown')) {
    document.querySelectorAll('.user-dropdown.show').forEach(d => d.classList.remove('show'));
  }
});

document.querySelectorAll('[data-dropdown-trigger]').forEach(trigger => {
  trigger.addEventListener('click', (e) => {
    e.stopPropagation();
    const target = document.querySelector(trigger.dataset.dropdownTarget);
    if (target) target.classList.toggle('show');
  });
});

// ── Sidebar toggle (mobile) ───────────────────────────────────
function toggleSidebar() {
  const sidebar = document.querySelector('.sidebar');
  if (sidebar) sidebar.classList.toggle('open');
}

// ── Notification bell ─────────────────────────────────────────
const notifBell = document.getElementById('notif-bell');
const notifDropdown = document.getElementById('notif-dropdown');

if (notifBell && notifDropdown) {
  notifBell.addEventListener('click', (e) => {
    e.stopPropagation();
    notifDropdown.classList.toggle('show');
  });
}

// ── User dropdown ─────────────────────────────────────────────
const userTrigger = document.getElementById('user-trigger');
const userDropdown = document.getElementById('user-dropdown');

if (userTrigger && userDropdown) {
  userTrigger.addEventListener('click', (e) => {
    e.stopPropagation();
    userDropdown.classList.toggle('show');
  });
}

// ── Mark notification read ────────────────────────────────────
async function markNotifRead(id, link) {
  try {
    const data = await apiFetch(`/api/notifications/${id}/read`, { method: 'POST' });
    if (data.unread !== undefined) {
      const badge = document.querySelector('.notif-badge');
      if (badge) {
        badge.textContent = data.unread || '';
        badge.style.display = data.unread ? '' : 'none';
      }
    }
    if (link) window.location.href = link;
  } catch(e) {
    if (link) window.location.href = link;
  }
}

async function markAllNotifsRead() {
  try {
    await apiFetch('/api/notifications/read-all', { method: 'POST' });
    document.querySelectorAll('.notif-item.unread').forEach(el => el.classList.remove('unread'));
    const badge = document.querySelector('.notif-badge');
    if (badge) { badge.textContent = ''; badge.style.display = 'none'; }
    Toast.success('Notifications', 'All marked as read');
  } catch(e) {
    Toast.error('Error', 'Could not mark notifications as read');
  }
}

// ── Confirm dialogs ───────────────────────────────────────────
function confirmAction(message, callback) {
  // Create inline confirm modal
  const overlay = document.createElement('div');
  overlay.className = 'modal-overlay show';
  overlay.style.zIndex = '600';
  overlay.innerHTML = `
    <div class="modal" style="max-width:400px;">
      <div class="modal-header">
        <span class="modal-title">Confirm Action</span>
      </div>
      <div class="modal-body">
        <p style="color:var(--text-muted);">${escHtml(message)}</p>
      </div>
      <div class="modal-footer">
        <button class="btn btn-secondary" id="confirm-cancel">Cancel</button>
        <button class="btn btn-danger" id="confirm-ok">Confirm</button>
      </div>
    </div>
  `;
  document.body.appendChild(overlay);
  document.body.style.overflow = 'hidden';

  overlay.querySelector('#confirm-cancel').addEventListener('click', () => {
    overlay.remove();
    document.body.style.overflow = '';
  });
  overlay.querySelector('#confirm-ok').addEventListener('click', () => {
    overlay.remove();
    document.body.style.overflow = '';
    callback();
  });
  overlay.addEventListener('click', e => {
    if (e.target === overlay) { overlay.remove(); document.body.style.overflow = ''; }
  });
}

// Delete form with confirmation
document.querySelectorAll('[data-confirm]').forEach(el => {
  el.addEventListener('click', (e) => {
    e.preventDefault();
    const msg = el.dataset.confirm || 'Are you sure?';
    const form = el.closest('form') || document.querySelector(el.dataset.form);
    confirmAction(msg, () => {
      if (form) form.submit();
    });
  });
});

// ── Flash message auto-dismiss ────────────────────────────────
const flashEl = document.getElementById('flash-message');
if (flashEl) {
  setTimeout(() => {
    flashEl.style.animation = 'slideOut .3s ease forwards';
    setTimeout(() => flashEl.remove(), 300);
  }, 5000);
}

// ── Search shortcut ───────────────────────────────────────────
document.addEventListener('keydown', (e) => {
  if ((e.ctrlKey || e.metaKey) && e.key === 'k') {
    e.preventDefault();
    const searchInput = document.querySelector('.topnav-search input');
    if (searchInput) searchInput.focus();
  }
});

// ── Initialize ────────────────────────────────────────────────
document.addEventListener('DOMContentLoaded', () => {
  Toast.init();

  // Show server-set flash message
  const serverFlash = window.__flash__;
  if (serverFlash) {
    Toast.show(serverFlash.type === 'error' ? 'error' : serverFlash.type, serverFlash.message);
  }
});
