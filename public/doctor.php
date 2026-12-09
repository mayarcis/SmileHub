<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$me = page_guard(['doctor']);
$pageTitle = tr('title_doctor_dash');
$pageScripts = ['doctor.js'];
require __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-section"><div class="container">
  <div class="dashboard-heading"><div><span class="eyebrow"><?= t('portal_doctor') ?></span><h1><?= t('my_schedule') ?></h1><p><?= t('doctor_sub') ?></p></div></div>
  <div class="row g-3 dashboard-stats">
    <div class="col-md-4"><div class="stat-card"><span><?= t('today') ?></span><strong id="docToday">—</strong><i class="bi bi-calendar-day"></i></div></div>
    <div class="col-md-4"><div class="stat-card"><span><?= t('upcoming') ?></span><strong id="docUpcoming">—</strong><i class="bi bi-calendar2-week"></i></div></div>
    <div class="col-md-4"><div class="stat-card"><span><?= t('completed_visits') ?></span><strong id="docCompleted">—</strong><i class="bi bi-check-circle"></i></div></div>
  </div>
  <div class="dashboard-panel mt-4"><div class="table-responsive"><table class="table align-middle"><thead><tr><th><?= t('th_patient') ?></th><th><?= t('th_service') ?></th><th><?= t('th_datetime') ?></th><th><?= t('th_status') ?></th><th></th></tr></thead>
  <tbody id="doctorAppointments"><tr><td colspan="5" class="text-center py-4"><?= t('loading') ?></td></tr></tbody></table></div></div>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
