/* SmileHub – profile and password forms. */
(() => {
  'use strict';
  const { $, api, t, toast, withBusy } = SH;

  const profileForm = document.getElementById('profileForm');
  profileForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!profileForm.reportValidity()) return;
    await withBusy($('button[type=submit]', profileForm), async () => {
      const r = await api('profile/update.php', { method: 'POST', body: { full_name: $('#profileName').value, phone: $('#profilePhone').value } });
      toast(r.message, 'success');
    });
  });

  const passwordForm = document.getElementById('passwordForm');
  passwordForm?.addEventListener('submit', async (e) => {
    e.preventDefault();
    if (!passwordForm.reportValidity()) return;
    if ($('#newPw').value !== $('#confPw').value) { toast(t('js_pw_mismatch'), 'error'); return; }
    await withBusy($('button[type=submit]', passwordForm), async () => {
      const r = await api('profile/password.php', { method: 'POST', body: { current_password: $('#curPw').value, new_password: $('#newPw').value, confirm_password: $('#confPw').value } });
      toast(r.message, 'success');
      passwordForm.reset();
    });
  });
})();
