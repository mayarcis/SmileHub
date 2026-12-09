<?php
require_once __DIR__ . '/../includes/bootstrap.php';
redirect_if_logged_in();
$pageTitle = tr('title_register');
$loadGoogle = true;
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-section"><div class="container"><div class="auth-card">
  <div class="auth-aside register-aside"><span class="eyebrow"><?= t('register_eyebrow') ?></span><h2><?= th('register_aside_title') ?></h2><p><?= t('register_aside_text') ?></p><div class="auth-aside-note"><i class="bi bi-calendar2-check"></i> <?= t('register_aside_note') ?></div></div>
  <div class="auth-form-wrap">
    <h2><?= t('create_account_h') ?></h2>
    <p class="text-muted"><?= t('create_account_sub') ?></p>
    <form id="registerForm" novalidate>
      <label class="form-label" for="regName"><?= t('full_name') ?></label>
      <input class="form-control mb-3" id="regName" name="full_name" required minlength="2" maxlength="120" autocomplete="name">
      <label class="form-label" for="regEmail"><?= t('email') ?></label>
      <input class="form-control mb-3" id="regEmail" name="email" type="email" required autocomplete="email">
      <label class="form-label" for="regPhone"><?= t('phone') ?></label>
      <input class="form-control mb-3" id="regPhone" name="phone" type="tel" required autocomplete="tel" placeholder="+962 7X XXX XXXX" dir="ltr">
      <label class="form-label" for="regPassword"><?= t('password') ?> <small class="text-muted">(<?= t('min_8') ?>)</small></label>
      <div class="password-field mb-3">
        <input class="form-control" id="regPassword" name="password" type="password" required minlength="8" autocomplete="new-password">
        <button type="button" class="password-toggle" data-toggle-password="regPassword" aria-label="<?= t('show_password') ?>"><i class="bi bi-eye"></i></button>
      </div>
      <label class="form-label" for="regConfirm"><?= t('confirm_password') ?></label>
      <input class="form-control mb-4" id="regConfirm" name="confirm_password" type="password" required minlength="8" autocomplete="new-password">
      <button class="btn btn-dark w-100" type="submit"><?= t('create_account_btn') ?></button>
    </form>
    
    
  </div>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
