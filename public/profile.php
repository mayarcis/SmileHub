<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$me = page_guard(['patient', 'doctor', 'admin']);
$pageTitle = tr('title_profile');
$pageScripts = ['profile.js'];
require __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-section"><div class="container">
  <div class="dashboard-heading"><div><span class="eyebrow"><?= t('account_settings') ?></span><h1><?= t('my_profile') ?></h1><p><?= t('profile_sub') ?></p></div></div>
  <div class="row g-4">
    <div class="col-lg-6"><div class="form-panel h-100">
      <h3><?= t('personal_details') ?></h3>
      <form id="profileForm" novalidate>
        <div class="mb-3"><label class="form-label" for="profileName"><?= t('full_name') ?></label><input class="form-control" id="profileName" required minlength="2" maxlength="120" value="<?= e($me['full_name']) ?>"></div>
        <div class="mb-3"><label class="form-label" for="profileEmail"><?= t('email') ?></label><input class="form-control" id="profileEmail" disabled value="<?= e($me['email']) ?>"></div>
        <div class="mb-4"><label class="form-label" for="profilePhone"><?= t('phone') ?></label><input class="form-control" id="profilePhone" type="tel" dir="ltr" value="<?= e($me['phone'] ?? '') ?>"></div>
        <button class="btn btn-dark" type="submit"><?= t('save_changes') ?></button>
      </form>
    </div></div>
    <div class="col-lg-6"><div class="form-panel h-100">
      <h3><?= t('change_password') ?></h3>
      <form id="passwordForm" novalidate>
        <div class="mb-3"><label class="form-label" for="curPw"><?= t('current_password') ?></label><input class="form-control" id="curPw" type="password" autocomplete="current-password"></div>
        <div class="mb-3"><label class="form-label" for="newPw"><?= t('new_password') ?> <small class="text-muted">(<?= t('min_8') ?>)</small></label><input class="form-control" id="newPw" type="password" minlength="8" required autocomplete="new-password"></div>
        <div class="mb-4"><label class="form-label" for="confPw"><?= t('confirm_password') ?></label><input class="form-control" id="confPw" type="password" minlength="8" required autocomplete="new-password"></div>
        <button class="btn btn-dark" type="submit"><?= t('update_password') ?></button>
      </form>
    </div></div>
  </div>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
