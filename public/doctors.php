<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = tr('title_doctors');
$doctors = $pdo->query('SELECT doctor_id, full_name, full_name_ar, specialty, specialty_ar, bio, bio_ar, photo_url FROM doctors WHERE is_active = 1 ORDER BY doctor_id')->fetchAll();
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow"><?= t('team_eyebrow') ?></span><h1><?= th('team_title') ?></h1><p><?= t('team_text') ?></p></div></section>
<section class="section-padding"><div class="container"><div class="row g-4">
  <?php foreach ($doctors as $d): ?>
  <div class="col-md-6 col-lg-4"><article class="doctor-card">
    <img src="<?= e($d['photo_url'] ?: 'assets/images/placeholder.svg') ?>" alt="<?= e(loc($d, 'full_name')) ?>" loading="lazy" onerror="this.onerror=null;this.src='assets/images/placeholder.svg'">
    <div class="doctor-info">
      <span><?= e(mb_strtoupper(loc($d, 'specialty'))) ?></span>
      <h4><?= e(loc($d, 'full_name')) ?></h4>
      <p><?= e(loc($d, 'bio')) ?></p>
      <a href="<?= $user ? 'book.php?doctor=' . (int)$d['doctor_id'] : 'register.php' ?>" class="text-link"><?= t('book_with') ?> <i class="bi bi-arrow-up-right"></i></a>
    </div>
  </article></div>
  <?php endforeach; ?>
  <?php if (!$doctors): ?><p class="text-muted"><?= t('no_doctors') ?></p><?php endif; ?>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
