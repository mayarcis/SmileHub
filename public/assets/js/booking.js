/* SmileHub – appointment booking page. */
(() => {
  'use strict';
  const { $, $$, api, esc, t, toast, locale, withBusy, flash } = SH;

  const service = $('#bookingService');
  const dateInput = $('#bookingDate');
  const message = $('#availabilityMessage');
  const slotsEl = $('#timeSlots');
  const submit = $('#submitBooking');
  if (!service || !dateInput) return;

  let doctor = $('.doctor-choice.active')?.dataset.doctor || null;
  let slot = null;

  const slotLabel = (time) => new Date('2000-01-01T' + time).toLocaleTimeString(locale, { hour: 'numeric', minute: '2-digit' });

  async function checkAvailability() {
    slot = null;
    submit.disabled = true;
    slotsEl.innerHTML = '';
    if (!service.value || !doctor || !dateInput.value) {
      message.textContent = t('js_avail_hint');
      return;
    }
    message.textContent = t('js_checking');
    try {
      const q = new URLSearchParams({ doctor_id: doctor, service_id: service.value, date: dateInput.value });
      const r = await api(`appointments/availability.php?${q}`);
      message.textContent = r.message;
      slotsEl.innerHTML = r.slots.map((s) => `<button type="button" class="time-slot" data-time="${esc(s.start)}">${esc(slotLabel(s.start))}</button>`).join('');
    } catch (e) {
      message.textContent = e.message;
    }
  }

  slotsEl.addEventListener('click', (e) => {
    const btn = e.target.closest('.time-slot');
    if (!btn) return;
    $$('.time-slot', slotsEl).forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');
    slot = btn.dataset.time;
    submit.disabled = false;
  });

  $$('[data-doctor]').forEach((btn) => btn.addEventListener('click', () => {
    $$('.doctor-choice').forEach((b) => b.classList.remove('active'));
    btn.classList.add('active');
    doctor = btn.dataset.doctor;
    checkAvailability();
  }));

  service.addEventListener('change', checkAvailability);
  dateInput.addEventListener('change', checkAvailability);

  submit.addEventListener('click', () => {
    if (!slot) return;
    withBusy(submit, async () => {
      const r = await api('appointments/create.php', {
        method: 'POST',
        body: { doctor_id: doctor, service_id: service.value, date: dateInput.value, time: slot, notes: $('#patientNotes').value },
      });
      flash(r.message);
      location.href = 'appointments.php';
    }).then(() => { if (!location.href.includes('appointments.php')) checkAvailability(); });
  });

  checkAvailability();
})();
