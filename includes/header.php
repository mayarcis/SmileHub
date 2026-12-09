<?php
require_once __DIR__ . '/bootstrap.php';

$user = current_user($pdo);
$lang = current_lang();
$isAr = $lang === 'ar';
$pageTitle = $pageTitle ?? tr('title_home');
$pageScripts = $pageScripts ?? [];
$currentPage = basename($_SERVER['SCRIPT_NAME'] ?? '');
$googleClientId = (require __DIR__ . '/../config/config.php')['google_client_id'];

if (!function_exists('nav_active')) {
    function nav_active(string $page): string {
        return basename($_SERVER['SCRIPT_NAME'] ?? '') === $page ? ' active' : '';
    }
}
?>
<!doctype html>
<html lang="<?= e($lang) ?>" dir="<?= $isAr ? 'rtl' : 'ltr' ?>">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="<?= t('meta_description') ?>">
  <meta name="theme-color" content="#202d3b">
  <title><?= e($pageTitle) ?></title>
  <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Ccircle cx='32' cy='32' r='32' fill='%23c6a878'/%3E%3Cpath d='M32 16v32M16 32h32' stroke='white' stroke-width='7' stroke-linecap='round'/%3E%3C/svg%3E">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/<?= $isAr ? 'bootstrap.rtl.min.css' : 'bootstrap.min.css' ?>" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="assets/css/style.css" rel="stylesheet">
  <link href="assets/css/app.css" rel="stylesheet">
  <script>
    window.SMILEHUB = {
      apiBase: '../api',
      lang: <?= json_encode($lang) ?>,
      csrf: <?= json_encode($_SESSION['csrf_token']) ?>,
      user: <?= json_encode($user, JSON_UNESCAPED_UNICODE) ?>,
      googleClientId: <?= json_encode($googleClientId) ?>,
      i18n: <?= json_encode(js_dictionary(), JSON_UNESCAPED_UNICODE) ?>
    };
  </script>
</head>
<body class="<?= $isAr ? 'rtl' : '' ?>">
<a class="skip-link" href="#main"><?= t('skip_to_content') ?></a>
<div class="announcement-bar"><span><?= t('announcement') ?></span> <span class="announcement-dot">•</span> <span dir="ltr">+962 7 9000 0000</span></div>
<nav class="navbar navbar-expand-lg navbar-light site-nav sticky-top">
  <div class="container">
    <a class="navbar-brand" href="index.php"><span class="brand-mark"><i class="bi bi-plus-lg"></i></span> Smile<span>Hub</span></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Menu"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="mainNav">
      <ul class="navbar-nav mx-auto">
        <li class="nav-item"><a class="nav-link<?= nav_active('index.php') ?>" href="index.php"><?= t('nav_home') ?></a></li>
        <li class="nav-item"><a class="nav-link<?= nav_active('about.php') ?>" href="about.php"><?= t('nav_about') ?></a></li>
        <li class="nav-item"><a class="nav-link<?= nav_active('services.php') ?>" href="services.php"><?= t('nav_services') ?></a></li>
        <li class="nav-item"><a class="nav-link<?= nav_active('doctors.php') ?>" href="doctors.php"><?= t('nav_doctors') ?></a></li>
        <li class="nav-item"><a class="nav-link<?= nav_active('contact.php') ?>" href="contact.php"><?= t('nav_contact') ?></a></li>
      </ul>
      <div class="nav-actions d-flex align-items-center gap-2 flex-wrap">
        <button class="btn btn-language" id="languageToggle" type="button" data-lang="<?= $isAr ? 'en' : 'ar' ?>"><i class="bi bi-translate"></i> <?= t('lang_switch') ?></button>
        <?php if ($user): ?>
          <div class="dropdown">
            <button class="btn btn-outline-dark btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false"><i class="bi bi-person-circle"></i> <?= e(mb_strimwidth($user['full_name'], 0, 18, '…')) ?></button>
            <ul class="dropdown-menu dropdown-menu-end">
              <li><a class="dropdown-item" href="<?= e(dashboard_url($user['role'])) ?>"><i class="bi bi-speedometer2"></i> <?= t('nav_dashboard') ?></a></li>
              <?php if ($user['role'] === 'patient'): ?>
                <li><a class="dropdown-item" href="book.php"><i class="bi bi-calendar-plus"></i> <?= t('nav_book') ?></a></li>
                <li><a class="dropdown-item" href="appointments.php"><i class="bi bi-calendar-check"></i> <?= t('nav_appointments') ?></a></li>
              <?php endif; ?>
              <?php if (in_array($user['role'], ['patient', 'admin', 'doctor'], true)): ?>
                <li><a class="dropdown-item" href="profile.php"><i class="bi bi-person-gear"></i> <?= t('nav_profile') ?></a></li>
              <?php endif; ?>
              <li><hr class="dropdown-divider"></li>
              <li><button class="dropdown-item" id="logoutButton" type="button"><i class="bi bi-box-arrow-right"></i> <?= t('nav_logout') ?></button></li>
            </ul>
          </div>
        <?php else: ?>
          <a class="btn btn-link nav-login" href="login.php"><?= t('nav_login') ?></a>
          <a class="btn btn-gold btn-sm" href="register.php"><?= t('nav_book') ?></a>
        <?php endif; ?>
      </div>
    </div>
  </div>
</nav>
<main id="main">
