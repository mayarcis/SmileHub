<?php
require_once __DIR__ . '/../includes/bootstrap.php';
page_guard(['patient']);
$pageTitle = tr('title_appointments');
$pageScripts = ['patient.js'];
require __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-section"><div class="container">
  <div class="dashboard-heading"><div><span class="eyebrow"><?= t('portal_patient') ?></span><h1><?= t('my_appts_h1') ?></h1><p><?= t('my_appts_sub2') ?></p></div><a href="book.php" class="btn btn-gold"><?= t('new_appt') ?></a></div>
  <div class="dashboard-panel"><div class="table-responsive"><table class="table align-middle"><thead><tr><th><?= t('th_service') ?></th><th><?= t('th_doctor') ?></th><th><?= t('th_date') ?></th><th><?= t('th_time') ?></th><th><?= t('th_status') ?></th><th></th></tr></thead>
  <tbody id="allAppointments"><tr><td colspan="6" class="text-center py-4"><?= t('loading') ?></td></tr></tbody></table></div></div>
</div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
