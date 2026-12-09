<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = tr('title_services');
$services = $pdo->query('SELECT service_id, service_name, service_name_ar, description, description_ar, icon, price, duration_minutes FROM services WHERE is_active = 1 ORDER BY service_id')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow"><?= t('services_page_eyebrow') ?></span><h1><?= th('services_page_title') ?></h1><p><?= t('services_page_text') ?></p></div></section>
<section class="section-padding"><div class="container"><div class="row g-4">
  <?php foreach ($services as $s): ?>
  <div class="col-md-6 col-lg-4"><article class="service-card service-card-large">
    <div class="service-icon"><i class="bi <?= e($s['icon']) ?>"></i></div>
    <h4><?= e(loc($s, 'service_name')) ?></h4>
    <p><?= e(loc($s, 'description')) ?></p>
    <span class="service-meta"><?= t('from') ?> <?= e(money($s['price'])) ?> · <?= (int)$s['duration_minutes'] ?> <?= t('min') ?></span>
    <a href="<?= $user ? 'book.php' : 'register.php' ?>" class="text-link"><?= t('book_service') ?> <i class="bi bi-arrow-up-right"></i></a>
  </article></div>
  <?php endforeach; ?>
  <?php if (!$services): ?><p class="text-muted"><?= t('no_services') ?></p><?php endif; ?>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
