<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = tr('title_about');
$doctorCount = (int)$pdo->query('SELECT COUNT(*) FROM doctors WHERE is_active = 1')->fetchColumn();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow"><?= t('about_eyebrow') ?></span><h1><?= th('about_title') ?></h1><p><?= t('about_intro') ?></p></div></section>
<section class="section-padding"><div class="container"><div class="row align-items-center g-5">
  <div class="col-lg-6"><img class="feature-image" src="https://images.unsplash.com/photo-1629909613654-28e377c37b09?auto=format&fit=crop&w=1100&q=85" alt="<?= t('alt_clinic') ?>" onerror="this.onerror=null;this.src='assets/images/placeholder.svg'"></div>
  <div class="col-lg-6">
    <span class="eyebrow"><?= t('approach_eyebrow') ?></span><h2><?= th('approach_title') ?></h2><p><?= t('approach_text') ?></p>
    <div class="mini-stat-row">
      <div><strong><?= str_pad((string)$doctorCount, 2, '0', STR_PAD_LEFT) ?></strong><span><?= t('stat_pros') ?></span></div>
      <div><strong>01</strong><span><?= t('stat_patient') ?></span></div>
      <div><strong>24/7</strong><span><?= t('stat_online') ?></span></div>
    </div>
  </div>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
