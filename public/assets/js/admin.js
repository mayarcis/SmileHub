/* SmileHub – admin dashboard (appointments, doctors, services, patients, messages). */
(() => {
  'use strict';
  const { $, $$, api, esc, loc, t, toast, fmtDateTime, fmtDate, statusBadge, withBusy } = SH;
  if (!document.getElementById('adminAppointments')) return;

  const DAYS = [7, 1, 2, 3, 4, 5, 6]; // Sunday first
  const dayName = (n) => t('js_day_' + n);
  const activeBadge = (on) => `<span class="status-badge ${on ? 'status-confirmed' : 'status-cancelled'}">${esc(on ? t('js_active') : t('js_inactive'))}</span>`;
  const empty = (cols, text) => `<tr><td colspan="${cols}" class="text-center py-4 text-muted">${esc(text)}</td></tr>`;
  const errorRow = (cols, e) => `<tr><td colspan="${cols}" class="text-center text-danger py-4">${esc(e.message)}</td></tr>`;
  const modal = (id) => bootstrap.Modal.getOrCreateInstance(document.getElementById(id));
  const post = (path, body) => api(path, { method: 'POST', body });

  let doctors = [];
  let services = [];

  /* ---------- Summary ---------- */
  async function loadSummary() {
    try {
      const { summary: s } = await api('admin/summary.php');
      const set = (id, v) => { const el = document.getElementById(id); if (el) el.textContent = v; };
      set('stTotal', s.appointments_total); set('stPending', s.appointments_pending); set('stToday', s.appointments_today);
      set('stDoctors', s.doctors); set('stServices', s.services); set('stPatients', s.patients);
      const badge = document.getElementById('msgBadge');
      badge.textContent = s.unread_messages;
      badge.classList.toggle('d-none', !Number(s.unread_messages));
    } catch (e) { /* stats are optional */ }
  }

  /* ---------- Appointments ---------- */
  const apptBody = document.getElementById('adminAppointments');
  async function loadAppointments() {
    try {
      const q = new URLSearchParams();
      if ($('#adminStatusFilter').value) q.set('status', $('#adminStatusFilter').value);
      if ($('#adminSearch').value.trim()) q.set('q', $('#adminSearch').value.trim());
      const { appointments } = await api('admin/appointments.php' + (q.toString() ? '?' + q : ''));
      if (!appointments.length) { apptBody.innerHTML = empty(6, t('js_no_results')); return; }
      apptBody.innerHTML = appointments.map((a) => {
        let actions = '';
        if (a.status === 'pending') {
          actions = `<button class="btn btn-sm btn-success" data-act="confirmed" data-id="${esc(a.appointment_id)}">${esc(t('js_confirm'))}</button> <button class="btn btn-sm btn-outline-danger" data-act="cancelled" data-id="${esc(a.appointment_id)}">${esc(t('js_cancel'))}</button>`;
        } else if (a.status === 'confirmed') {
          actions = `<button class="btn btn-sm btn-outline-dark" data-act="completed" data-id="${esc(a.appointment_id)}">${esc(t('js_complete'))}</button> <button class="btn btn-sm btn-outline-danger" data-act="cancelled" data-id="${esc(a.appointment_id)}">${esc(t('js_cancel'))}</button>`;
        }
        return `<tr><td><strong>${esc(a.patient_name)}</strong><small class="d-block text-muted">${esc(a.patient_email)}</small>${a.patient_phone ? `<small class="d-block text-muted" dir="ltr">${esc(a.patient_phone)}</small>` : ''}${a.patient_notes ? `<small class="d-block text-muted fst-italic">${esc(a.patient_notes)}</small>` : ''}</td><td>${esc(loc(a, 'service_name'))}</td><td>${esc(loc(a, 'doctor_name'))}</td><td>${esc(fmtDateTime(a.start_at))}</td><td>${statusBadge(a.status)}</td><td class="text-nowrap">${actions}</td></tr>`;
      }).join('');
    } catch (e) { apptBody.innerHTML = errorRow(6, e); }
  }

  apptBody.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-act]');
    if (!btn) return;
    if (btn.dataset.act === 'cancelled' && !confirm(t('js_cancel_confirm_admin'))) return;
    await withBusy(btn, async () => {
      const r = await post('admin/update_appointment.php', { appointment_id: btn.dataset.id, status: btn.dataset.act });
      toast(r.message, 'success');
      loadAppointments(); loadSummary();
    });
  });
  $('#adminStatusFilter').addEventListener('change', loadAppointments);
  let searchTimer;
  $('#adminSearch').addEventListener('input', () => { clearTimeout(searchTimer); searchTimer = setTimeout(loadAppointments, 300); });

  /* ---------- Doctors ---------- */
  const doctorsBody = document.getElementById('adminDoctors');
  async function loadDoctors() {
    try {
      ({ doctors } = await api('admin/doctors.php'));
      if (!doctors.length) { doctorsBody.innerHTML = empty(6, t('js_no_results')); return; }
      doctorsBody.innerHTML = doctors.map((d) => {
        const days = DAYS.filter((n) => d.days.includes(n)).map(dayName).join('، ');
        return `<tr><td><strong>${esc(loc(d, 'full_name'))}</strong></td><td>${esc(loc(d, 'specialty'))}</td><td><small>${esc(days || '—')}<span class="d-block text-muted" dir="ltr">${esc(d.start_time)} – ${esc(d.end_time)}</span></small></td><td><small dir="ltr">${esc(d.account_email || '—')}</small></td><td>${activeBadge(Number(d.is_active))}</td><td class="text-nowrap text-end"><button class="btn btn-sm btn-outline-dark" data-edit-doctor="${esc(d.doctor_id)}">${esc(t('js_edit'))}</button> <button class="btn btn-sm btn-outline-secondary" data-toggle-doctor="${esc(d.doctor_id)}">${esc(Number(d.is_active) ? t('js_deactivate') : t('js_activate'))}</button></td></tr>`;
      }).join('');
    } catch (e) { doctorsBody.innerHTML = errorRow(6, e); }
  }

  function openDoctor(d) {
    $('#doctorModalTitle').textContent = d ? t('js_edit_doctor') : t('js_add_doctor');
    $('#dId').value = d ? d.doctor_id : '';
    $('#dName').value = d?.full_name || ''; $('#dNameAr').value = d?.full_name_ar || '';
    $('#dSpec').value = d?.specialty || ''; $('#dSpecAr').value = d?.specialty_ar || '';
    $('#dBio').value = d?.bio || ''; $('#dBioAr').value = d?.bio_ar || '';
    $('#dPhoto').value = d?.photo_url || '';
    $('#dStart').value = d?.start_time || '09:00'; $('#dEnd').value = d?.end_time || '17:00';
    const days = d ? d.days : [7, 1, 2, 3, 4];
    $$('#dDays input').forEach((cb) => { cb.checked = days.includes(Number(cb.value)); });
    $('#dEmail').value = d?.account_email || ''; $('#dEmail').disabled = !!(d && d.account_email);
    $('#dPassword').value = '';
    $('#dActive').checked = d ? !!Number(d.is_active) : true;
    modal('doctorModal').show();
  }

  $('#addDoctorBtn').addEventListener('click', () => openDoctor(null));
  doctorsBody.addEventListener('click', async (e) => {
    const edit = e.target.closest('[data-edit-doctor]');
    if (edit) { openDoctor(doctors.find((d) => String(d.doctor_id) === edit.dataset.editDoctor)); return; }
    const tog = e.target.closest('[data-toggle-doctor]');
    if (tog) {
      await withBusy(tog, async () => {
        await post('admin/doctors.php', { action: 'toggle', doctor_id: tog.dataset.toggleDoctor });
        toast(t('js_saved'), 'success'); loadDoctors(); loadSummary();
      });
    }
  });
  $('#doctorForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!e.target.reportValidity()) return;
    await withBusy($('#doctorForm button[type=submit]'), async () => {
      await post('admin/doctors.php', {
        action: 'save', doctor_id: $('#dId').value || 0,
        full_name: $('#dName').value, full_name_ar: $('#dNameAr').value,
        specialty: $('#dSpec').value, specialty_ar: $('#dSpecAr').value,
        bio: $('#dBio').value, bio_ar: $('#dBioAr').value, photo_url: $('#dPhoto').value,
        days: $$('#dDays input:checked').map((cb) => Number(cb.value)),
        start_time: $('#dStart').value, end_time: $('#dEnd').value,
        account_email: $('#dEmail').value, account_password: $('#dPassword').value,
        is_active: $('#dActive').checked,
      });
      modal('doctorModal').hide();
      toast(t('js_saved'), 'success'); loadDoctors(); loadSummary();
    });
  });

  /* ---------- Services ---------- */
  const servicesBody = document.getElementById('adminServices');
  async function loadServices() {
    try {
      ({ services } = await api('admin/services.php'));
      if (!services.length) { servicesBody.innerHTML = empty(5, t('js_no_results')); return; }
      servicesBody.innerHTML = services.map((s) => `<tr><td><i class="bi ${esc(s.icon)} text-gold me-2"></i><strong>${esc(loc(s, 'service_name'))}</strong></td><td>${Number(s.price).toFixed(2)} ${esc(t('js_jod'))}</td><td>${esc(s.duration_minutes)} ${esc(t('js_min'))}</td><td>${activeBadge(Number(s.is_active))}</td><td class="text-nowrap text-end"><button class="btn btn-sm btn-outline-dark" data-edit-service="${esc(s.service_id)}">${esc(t('js_edit'))}</button> <button class="btn btn-sm btn-outline-secondary" data-toggle-service="${esc(s.service_id)}">${esc(Number(s.is_active) ? t('js_deactivate') : t('js_activate'))}</button></td></tr>`).join('');
    } catch (e) { servicesBody.innerHTML = errorRow(5, e); }
  }

  function openService(s) {
    $('#serviceModalTitle').textContent = s ? t('js_edit_service') : t('js_add_service');
    $('#sId').value = s ? s.service_id : '';
    $('#sName').value = s?.service_name || ''; $('#sNameAr').value = s?.service_name_ar || '';
    $('#sDesc').value = s?.description || ''; $('#sDescAr').value = s?.description_ar || '';
    $('#sPrice').value = s ? s.price : 0; $('#sDuration').value = s ? s.duration_minutes : 30;
    $('#sIcon').value = s?.icon || 'bi-stars';
    $('#sActive').checked = s ? !!Number(s.is_active) : true;
    modal('serviceModal').show();
  }

  $('#addServiceBtn').addEventListener('click', () => openService(null));
  servicesBody.addEventListener('click', async (e) => {
    const edit = e.target.closest('[data-edit-service]');
    if (edit) { openService(services.find((s) => String(s.service_id) === edit.dataset.editService)); return; }
    const tog = e.target.closest('[data-toggle-service]');
    if (tog) {
      await withBusy(tog, async () => {
        await post('admin/services.php', { action: 'toggle', service_id: tog.dataset.toggleService });
        toast(t('js_saved'), 'success'); loadServices(); loadSummary();
      });
    }
  });
  $('#serviceForm').addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!e.target.reportValidity()) return;
    await withBusy($('#serviceForm button[type=submit]'), async () => {
      await post('admin/services.php', {
        action: 'save', service_id: $('#sId').value || 0,
        service_name: $('#sName').value, service_name_ar: $('#sNameAr').value,
        description: $('#sDesc').value, description_ar: $('#sDescAr').value,
        price: $('#sPrice').value, duration_minutes: $('#sDuration').value,
        icon: $('#sIcon').value, is_active: $('#sActive').checked,
      });
      modal('serviceModal').hide();
      toast(t('js_saved'), 'success'); loadServices(); loadSummary();
    });
  });

  /* ---------- Patients ---------- */
  const patientsBody = document.getElementById('adminPatients');
  async function loadPatients() {
    try {
      const { patients } = await api('admin/patients.php');
      if (!patients.length) { patientsBody.innerHTML = empty(6, t('js_no_results')); return; }
      patientsBody.innerHTML = patients.map((p) => `<tr><td><strong>${esc(p.full_name)}</strong>${Number(p.via_google) ? ' <i class="bi bi-google text-muted" title="Google"></i>' : ''}<small class="d-block text-muted">${esc(fmtDate(p.created_at))}</small></td><td><small>${esc(p.email)}</small></td><td><small dir="ltr">${esc(p.phone || '—')}</small></td><td>${esc(p.appointments_count)}</td><td>${activeBadge(Number(p.is_active))}</td><td class="text-end"><button class="btn btn-sm btn-outline-secondary" data-toggle-patient="${esc(p.user_id)}">${esc(Number(p.is_active) ? t('js_deactivate') : t('js_activate'))}</button></td></tr>`).join('');
    } catch (e) { patientsBody.innerHTML = errorRow(6, e); }
  }
  patientsBody.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-toggle-patient]');
    if (!btn) return;
    await withBusy(btn, async () => {
      await post('admin/patient_status.php', { user_id: btn.dataset.togglePatient });
      toast(t('js_saved'), 'success'); loadPatients();
    });
  });

  /* ---------- Messages ---------- */
  const messagesBox = document.getElementById('adminMessages');
  async function loadMessages() {
    try {
      const { messages } = await api('admin/messages.php');
      if (!messages.length) { messagesBox.innerHTML = `<p class="text-muted text-center py-4 mb-0">${esc(t('js_no_messages'))}</p>`; return; }
      messagesBox.innerHTML = messages.map((m) => `<div class="message-card ${Number(m.is_read) ? '' : 'unread'}"><div class="d-flex justify-content-between gap-3 flex-wrap"><div><strong>${esc(m.subject)}</strong><small class="d-block text-muted">${esc(m.full_name)} · <a href="mailto:${esc(m.email)}">${esc(m.email)}</a> · ${esc(fmtDateTime(m.created_at))}</small></div><div class="text-nowrap">${Number(m.is_read) ? '' : `<button class="btn btn-sm btn-outline-dark" data-read="${esc(m.message_id)}">${esc(t('js_mark_read'))}</button>`}</div></div><p class="mb-0 mt-2">${esc(m.message)}</p></div>`).join('');
    } catch (e) { messagesBox.innerHTML = `<p class="text-danger text-center py-4 mb-0">${esc(e.message)}</p>`; }
  }
  messagesBox.addEventListener('click', async (e) => {
    const btn = e.target.closest('[data-read]');
    if (!btn) return;
    await withBusy(btn, async () => {
      await post('admin/messages.php', { message_id: btn.dataset.read });
      loadMessages(); loadSummary();
    });
  });

  loadSummary(); loadAppointments(); loadDoctors(); loadServices(); loadPatients(); loadMessages();
})();
