/* SmileHub – patient dashboard and "my appointments" page. */
(() => {
  'use strict';
  const { $, $$, api, esc, loc, t, toast, parseDate, fmtDate, fmtTime, fmtDateTime, statusBadge } = SH;

  const body = document.getElementById('patientAppointments') || document.getElementById('allAppointments');
  if (!body) return;
  const full = body.id === 'allAppointments';
  const cols = full ? 6 : 4;

  const isFuture = (a) => parseDate(a.start_at) > new Date();
  const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };

  async function load() {
    try {
      const { appointments } = await api('appointments/mine.php');
      set('upcomingCount', appointments.filter((a) => ['pending', 'confirmed'].includes(a.status) && isFuture(a)).length);
      set('pendingCount', appointments.filter((a) => a.status === 'pending').length);
      set('completedCount', appointments.filter((a) => a.status === 'completed').length);

      const rows = full ? appointments : appointments.slice(0, 5);
      if (!rows.length) {
        body.innerHTML = `<tr><td colspan="${cols}" class="text-center py-4 text-muted">${esc(t('js_no_appts'))} <a class="text-link" href="book.php">${esc(t('js_book_first'))}</a></td></tr>`;
        return;
      }
      body.innerHTML = rows.map((a) => {
        const canCancel = ['pending', 'confirmed'].includes(a.status) && isFuture(a);
        if (!full) {
          return `<tr><td>${esc(loc(a, 'service_name'))}</td><td>${esc(loc(a, 'doctor_name'))}</td><td>${esc(fmtDateTime(a.start_at))}</td><td>${statusBadge(a.status)}</td></tr>`;
        }
        return `<tr><td>${esc(loc(a, 'service_name'))}${a.patient_notes ? `<small class="d-block text-muted">${esc(a.patient_notes)}</small>` : ''}</td><td>${esc(loc(a, 'doctor_name'))}</td><td>${esc(fmtDate(a.start_at))}</td><td>${esc(fmtTime(a.start_at))}</td><td>${statusBadge(a.status)}</td><td class="text-end">${canCancel ? `<button class="btn btn-sm btn-outline-danger" data-cancel="${esc(a.appointment_id)}">${esc(t('js_cancel'))}</button>` : ''}</td></tr>`;
      }).join('');
    } catch (e) {
      body.innerHTML = `<tr><td colspan="${cols}" class="text-center text-danger py-4">${esc(e.message)}</td></tr>`;
    }
  }

  body.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-cancel]');
    if (!btn || !confirm(t('js_cancel_confirm'))) return;
    btn.disabled = true;
    try {
      const r = await api('appointments/cancel.php', { method: 'POST', body: { appointment_id: btn.dataset.cancel } });
      toast(r.message, 'success');
      load();
    } catch (err) { toast(err.message, 'error'); btn.disabled = false; }
  });

  load();
})();
