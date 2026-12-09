/* SmileHub – shared front-end helpers (language, API, auth forms, contact form). */
(() => {
  'use strict';

  const cfg = window.SMILEHUB || {};
  const lang = cfg.lang === 'ar' ? 'ar' : 'en';
  const dict = cfg.i18n || {};
  const API = cfg.apiBase || '../api';
  const locale = lang === 'ar' ? 'ar-u-nu-latn' : 'en-GB';

  const $ = (sel, root = document) => root.querySelector(sel);
  const $$ = (sel, root = document) => Array.from(root.querySelectorAll(sel));
  const t = (key, fallback) => (dict[key] !== undefined ? dict[key] : (fallback !== undefined ? fallback : key));

  const esc = (value) => String(value ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[c]));
  const loc = (obj, field) => (lang === 'ar' && obj && obj[field + '_ar']) ? obj[field + '_ar'] : ((obj && obj[field]) || '');

  const parseDate = (s) => new Date(String(s).replace(' ', 'T'));
  const fmtDate = (s) => parseDate(s).toLocaleDateString(locale, { year: 'numeric', month: 'short', day: 'numeric' });
  const fmtTime = (s) => parseDate(s).toLocaleTimeString(locale, { hour: 'numeric', minute: '2-digit' });
  const fmtDateTime = (s) => `${fmtDate(s)} · ${fmtTime(s)}`;
  const statusLabel = (st) => t('js_status_' + st, st);
  const statusBadge = (st) => `<span class="status-badge status-${esc(st)}">${esc(statusLabel(st))}</span>`;

  function toast(message, type) {
    const el = document.getElementById('appToast');
    if (!el || !window.bootstrap) { alert(message); return; }
    el.classList.remove('text-bg-success', 'text-bg-danger', 'text-bg-dark', 'border-0');
    el.classList.add(type === 'error' ? 'text-bg-danger' : (type === 'success' ? 'text-bg-success' : 'text-bg-dark'), 'border-0');
    $('.toast-body', el).textContent = message;
    bootstrap.Toast.getOrCreateInstance(el, { delay: 4000 }).show();
  }

  // Show a message after a redirect (e.g. "Welcome back").
  function flash(message) { try { sessionStorage.setItem('sh_flash', message); } catch (e) { /* ignore */ } }
  function showFlash() {
    try {
      const m = sessionStorage.getItem('sh_flash');
      if (m) { sessionStorage.removeItem('sh_flash'); toast(m, 'success'); }
    } catch (e) { /* ignore */ }
  }

  async function api(path, options = {}) {
    const opts = { method: options.method || 'GET', credentials: 'same-origin', headers: { 'X-CSRF-Token': cfg.csrf || '' } };
    if (options.body !== undefined) {
      opts.headers['Content-Type'] = 'application/json';
      opts.body = JSON.stringify(options.body);
    }
    let res;
    try { res = await fetch(`${API}/${path}`, opts); } catch (e) { throw new Error(t('js_network_error')); }
    let data;
    try { data = await res.json(); } catch (e) { data = { success: false, message: t('js_unexpected') }; }
    if (!res.ok || data.success === false) {
      const err = new Error(data.message || t('js_unexpected'));
      err.status = res.status;
      throw err;
    }
    return data;
  }

  // Run an async action while the button is disabled; show errors as toasts.
  async function withBusy(button, action) {
    if (button) { button.disabled = true; button.dataset.busy = '1'; }
    try { return await action(); }
    catch (e) { toast(e.message, 'error'); }
    finally { if (button) { button.disabled = false; delete button.dataset.busy; } }
  }

  window.SH = { cfg, lang, locale, $, $$, t, esc, loc, parseDate, fmtDate, fmtTime, fmtDateTime, statusLabel, statusBadge, toast, flash, api, withBusy };

  /* ---------- Language switch ---------- */
  document.getElementById('languageToggle')?.addEventListener('click', (e) => {
    const target = e.currentTarget.dataset.lang === 'ar' ? 'ar' : 'en';
    document.cookie = `smilehub_lang=${target};path=/;max-age=31536000;SameSite=Lax`;
    location.reload();
  });

  /* ---------- Logout ---------- */
  document.getElementById('logoutButton')?.addEventListener('click', async () => {
    try { await api('auth/logout.php', { method: 'POST', body: {} }); location.href = 'index.php'; }
    catch (e) { toast(e.message, 'error'); }
  });

  /* ---------- Show / hide password ---------- */
  $$('[data-toggle-password]').forEach((btn) => btn.addEventListener('click', () => {
    const input = document.getElementById(btn.dataset.togglePassword);
    if (!input) return;
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    btn.innerHTML = `<i class="bi ${show ? 'bi-eye-slash' : 'bi-eye'}"></i>`;
  }));

  /* ---------- Login / Register ---------- */
  const loginForm = document.getElementById('loginForm');
  loginForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!loginForm.reportValidity()) return;
    const f = new FormData(loginForm);
    await withBusy($('button[type=submit]', loginForm), async () => {
      const r = await api('auth/login.php', { method: 'POST', body: { email: f.get('email'), password: f.get('password') } });
      flash(r.message);
      location.href = r.redirect;
    });
  });

  document.getElementById('forgotPassword')?.addEventListener('click', (e) => { e.preventDefault(); toast(t('js_forgot')); });

  const registerForm = document.getElementById('registerForm');
  registerForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!registerForm.reportValidity()) return;
    const f = new FormData(registerForm);
    if (f.get('password') !== f.get('confirm_password')) { toast(t('js_pw_mismatch'), 'error'); return; }
    await withBusy($('button[type=submit]', registerForm), async () => {
      const r = await api('auth/register.php', { method: 'POST', body: Object.fromEntries(f.entries()) });
      flash(r.message);
      location.href = r.redirect;
    });
  });

  /* ---------- Google sign-in ---------- */
  (function initGoogle() {
    const container = document.getElementById('googleButton');
    if (!container) return;
    const clientId = cfg.googleClientId || '';
    if (!clientId || clientId.includes('YOUR_GOOGLE')) {
      container.innerHTML = `<p class="small text-muted text-center mb-0">${esc(t('js_google_off'))}</p>`;
      return;
    }
    let tries = 0;
    const wait = () => {
      if (!(window.google && google.accounts && google.accounts.id)) {
        if (++tries < 40) setTimeout(wait, 300);
        return;
      }
      google.accounts.id.initialize({
        client_id: clientId,
        callback: async (response) => {
          try {
            const r = await api('auth/google.php', { method: 'POST', body: { credential: response.credential } });
            flash(r.message);
            location.href = r.redirect;
          } catch (err) { toast(err.message, 'error'); }
        },
      });
      google.accounts.id.renderButton(container, { theme: 'outline', size: 'large', shape: 'rectangular', width: 320, text: 'continue_with' });
    };
    wait();
  })();

  /* ---------- Contact form ---------- */
  const contactForm = document.getElementById('contactForm');
  contactForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!contactForm.reportValidity()) return;
    const f = new FormData(contactForm);
    await withBusy($('button[type=submit]', contactForm), async () => {
      const r = await api('contact/send.php', { method: 'POST', body: Object.fromEntries(f.entries()) });
      toast(r.message, 'success');
      contactForm.reset();
    });
  });

  document.addEventListener('DOMContentLoaded', showFlash);
})();
