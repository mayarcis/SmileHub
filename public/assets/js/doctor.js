/* SmileHub – doctor dashboard. */
(() => {
  'use strict';
  const { api, esc, loc, t, toast, parseDate, fmtDateTime, statusBadge } = SH;

  const body = document.getElementById('doctorAppointments');
  if (!body) return;
  const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
  const sameDay = (a, b) => a.toDateString() === b.toDateString();

  async function load() {
    try {
      const { appointments } = await api('doctor/appointments.php');
      const now = new Date();
      set('docToday', appointments.filter((a) => a.status !== 'cancelled' && sameDay(parseDate(a.start_at), now)).length);
      set('docUpcoming', appointments.filter((a) => ['pending', 'confirmed'].includes(a.status) && parseDate(a.start_at) > now).length);
      set('docCompleted', appointments.filter((a) => a.status === 'completed').length);

      if (!appointments.length) {
        body.innerHTML = `<tr><td colspan="5" class="text-center py-4 text-muted">${esc(t('js_no_assigned'))}</td></tr>`;
        return;
      }
      body.innerHTML = appointments.map((a) => `<tr>
        <td><strong>${esc(a.patient_name)}</strong>${a.patient_phone ? `<small class="d-block text-muted" dir="ltr">${esc(a.patient_phone)}</small>` : ''}${a.patient_notes ? `<small class="d-block text-muted">${esc(a.patient_notes)}</small>` : ''}</td>
        <td>${esc(loc(a, 'service_name'))}</td>
        <td>${esc(fmtDateTime(a.start_at))}</td>
        <td>${statusBadge(a.status)}</td>
        <td class="text-end">${a.status === 'confirmed' ? `<button class="btn btn-sm btn-outline-dark" data-complete="${esc(a.appointment_id)}">${esc(t('js_mark_completed'))}</button>` : ''}</td>
      </tr>`).join('');
    } catch (e) {
      body.innerHTML = `<tr><td colspan="5" class="text-center text-danger py-4">${esc(e.message)}</td></tr>`;
    }
  }

  body.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-complete]');
    if (!btn) return;
    btn.disabled = true;
    try {
      const r = await api('doctor/update.php', { method: 'POST', body: { appointment_id: btn.dataset.complete } });
      toast(r.message, 'success');
      load();
    } catch (err) { toast(err.message, 'error'); btn.disabled = false; }
  });

  load();
})();
