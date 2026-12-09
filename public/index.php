<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = tr('title_home');
$services = $pdo->query('SELECT service_id, service_name, service_name_ar, description, description_ar, icon FROM services WHERE is_active = 1 ORDER BY service_id LIMIT 4')->fetchAll();
require __DIR__ . '/../includes/header.php';
$img = "this.onerror=null;this.src='assets/images/placeholder.svg'";
?>
<section class="hero-section">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6 hero-content">
        <span class="eyebrow"><span class="eyebrow-line"></span><span><?= t('hero_eyebrow') ?></span></span>
        <h1><?= th('hero_title') ?></h1>
        <p class="hero-lead"><?= t('hero_text') ?></p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="<?= $user ? 'book.php' : 'register.php' ?>" class="btn btn-gold btn-lg"><?= t('hero_cta') ?> <i class="bi bi-arrow-up-right ms-2"></i></a>
          <a href="services.php" class="btn btn-outline-dark btn-lg"><?= t('explore_services') ?></a>
        </div>
        <div class="hero-proof">
          <div class="avatar-stack"><span>DR</span><span>SH</span><span>AK</span></div>
          <div><strong><?= t('trusted_care') ?></strong><small><?= t('trusted_sub') ?></small></div>
          <div class="proof-stars" aria-hidden="true">★★★★★</div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-image-wrap">
          <img src="../public/hero.jpg" alt="<?= t('alt_clinic') ?>" class="hero-image" onerror="<?= e($img) ?>">
          <div class="hero-floating-card"><span class="floating-icon"><i class="bi bi-heart-pulse"></i></span><div><strong><?= t('gentle_care') ?></strong><small><?= t('gentle_sub') ?></small></div></div>
          <div class="hero-image-caption"><span><?= t('hero_caption') ?></span></div>
        </div>
      </div>
    </div>
  </div>
</section>
<section class="trust-strip"><div class="container"><div class="row g-3 text-center">
  <div class="col-6 col-lg-3"><strong>01</strong><span><?= t('trust_1') ?></span></div>
  <div class="col-6 col-lg-3"><strong>02</strong><span><?= t('trust_2') ?></span></div>
  <div class="col-6 col-lg-3"><strong>03</strong><span><?= t('trust_3') ?></span></div>
  <div class="col-6 col-lg-3"><strong>04</strong><span><?= t('trust_4') ?></span></div>
</div></div></section>
<section class="section-padding"><div class="container">
  <div class="section-heading text-center"><span class="eyebrow justify-content-center"><?= t('services_eyebrow') ?></span><h2><?= th('services_title') ?></h2><p><?= t('services_text') ?></p></div>
  <div class="row g-4">
    <?php foreach ($services as $s): ?>
    <div class="col-md-6 col-lg-3"><div class="service-card"><div class="service-icon"><i class="bi <?= e($s['icon']) ?>"></i></div><h5><?= e(loc($s, 'service_name')) ?></h5><p><?= e(loc($s, 'description')) ?></p><a href="services.php"><?= t('discover') ?> <i class="bi bi-arrow-up-right"></i></a></div></div>
    <?php endforeach; ?>
  </div>
</div></section>
<section class="split-feature"><div class="container"><div class="row align-items-center g-5">
  <div class="col-lg-6"><img class="feature-image" src="https://images.unsplash.com/photo-1609840114035-3c981b782dfe?auto=format&fit=crop&w=1100&q=85" alt="<?= t('alt_dentist') ?>" onerror="<?= e($img) ?>"></div>
  <div class="col-lg-6">
    <span class="eyebrow"><?= t('why_eyebrow') ?></span><h2><?= th('why_title') ?></h2><p><?= t('why_text') ?></p>
    <ul class="check-list">
      <li><i class="bi bi-check-circle-fill"></i><span><?= t('why_1') ?></span></li>
      <li><i class="bi bi-check-circle-fill"></i><span><?= t('why_2') ?></span></li>
      <li><i class="bi bi-check-circle-fill"></i><span><?= t('why_3') ?></span></li>
    </ul>
    <a href="about.php" class="text-link"><?= t('learn_more') ?> <i class="bi bi-arrow-up-right"></i></a>
  </div>
</div></div></section>
<section class="cta-section"><div class="container"><div class="cta-panel">
  <div><span class="eyebrow"><?= t('cta_eyebrow') ?></span><h2><?= th('cta_title') ?></h2><p><?= t('cta_text') ?></p></div>
  <a class="btn btn-dark btn-lg" href="<?= $user ? 'book.php' : 'register.php' ?>"><?= t('cta_button') ?> <i class="bi bi-arrow-up-right ms-2"></i></a>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
