<?php
require_once __DIR__ . '/../includes/bootstrap.php';
redirect_if_logged_in();
$pageTitle = tr('title_login');
$loadGoogle = true;
require __DIR__ . '/../includes/header.php';
?>
<section class="auth-section"><div class="container"><div class="auth-card">
  <div class="auth-aside"><span class="eyebrow"><?= t('login_eyebrow') ?></span><h2><?= th('login_aside_title') ?></h2><p><?= t('login_aside_text') ?></p><div class="auth-aside-note"><i class="bi bi-shield-check"></i> <?= t('login_aside_note') ?></div></div>
  <div class="auth-form-wrap">
    <h2><?= t('welcome_back') ?></h2>
    <p class="text-muted"><?= t('login_sub') ?></p>
    <form id="loginForm" novalidate>
      <label class="form-label" for="loginEmail"><?= t('email') ?></label>
      <input class="form-control mb-3" id="loginEmail" type="email" name="email" required autocomplete="email">
      <label class="form-label" for="loginPassword"><?= t('password') ?></label>
      <div class="password-field mb-2">
        <input class="form-control" id="loginPassword" type="password" name="password" required autocomplete="current-password">
        <button type="button" class="password-toggle" data-toggle-password="loginPassword" aria-label="<?= t('show_password') ?>"><i class="bi bi-eye"></i></button>
      </div>
      <div class="text-end mb-4"><a class="small text-link" href="#" id="forgotPassword"><?= t('forgot_password') ?></a></div>
      <button class="btn btn-dark w-100" type="submit"><?= t('login_btn') ?></button>
    </form>
    <div class="auth-divider"><span><?= t('or_continue') ?></span></div>
    <div id="googleButton" class="google-button-wrap"></div>
    <p class="text-center small mt-4 mb-0"><?= t('new_here') ?> <a href="register.php" class="text-link"><?= t('create_account') ?></a></p>
  </div>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
