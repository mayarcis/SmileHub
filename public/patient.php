<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$me = page_guard(['patient']);
$pageTitle = tr('title_patient');
$pageScripts = ['patient.js'];
require __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-section"><div class="container">
  <div class="dashboard-heading"><div><span class="eyebrow"><?= t('portal_patient') ?></span><h1><?= t('good_to_see') ?>, <?= e($me['full_name']) ?></h1><p><?= t('patient_overview') ?></p></div><a href="book.php" class="btn btn-gold"><?= t('book_appt') ?> <i class="bi bi-plus-lg ms-2"></i></a></div>
  <div class="row g-3 dashboard-stats">
    <div class="col-md-4"><div class="stat-card"><span><?= t('upcoming') ?></span><strong id="upcomingCount">—</strong><i class="bi bi-calendar2-week"></i></div></div>
    <div class="col-md-4"><div class="stat-card"><span><?= t('pending_req') ?></span><strong id="pendingCount">—</strong><i class="bi bi-hourglass-split"></i></div></div>
    <div class="col-md-4"><div class="stat-card"><span><?= t('completed_visits') ?></span><strong id="completedCount">—</strong><i class="bi bi-check-circle"></i></div></div>
  </div>
  <div class="dashboard-panel mt-4">
    <div class="panel-heading"><div><h3><?= t('my_appts') ?></h3><p><?= t('my_appts_sub') ?></p></div><a href="appointments.php" class="text-link"><?= t('view_all') ?></a></div>
    <div class="table-responsive"><table class="table align-middle"><thead><tr><th><?= t('th_service') ?></th><th><?= t('th_doctor') ?></th><th><?= t('th_datetime') ?></th><th><?= t('th_status') ?></th></tr></thead>
    <tbody id="patientAppointments"><tr><td colspan="4" class="text-center text-muted py-4"><?= t('loading') ?></td></tr></tbody></table></div>
  </div>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
