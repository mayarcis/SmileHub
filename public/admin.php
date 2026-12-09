<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$me = page_guard(['admin']);
$pageTitle = tr('title_admin');
$pageScripts = ['admin.js'];
$days = [7, 1, 2, 3, 4, 5, 6]; // Sunday first
$icons = ['bi-stars', 'bi-shield-check', 'bi-emoji-smile', 'bi-heart-pulse', 'bi-search-heart', 'bi-bandaid', 'bi-gem', 'bi-clipboard2-pulse'];
require __DIR__ . '/../includes/header.php';
?>
<section class="dashboard-section"><div class="container">
  <div class="dashboard-heading"><div><span class="eyebrow"><?= t('clinic_mgmt') ?></span><h1><?= t('admin_dash') ?></h1><p><?= t('admin_sub') ?></p></div></div>

  <?php if ($me['email'] === 'admin@smilehub.example'): ?>
  <div class="alert alert-warning d-flex align-items-start gap-2" role="alert"><i class="bi bi-exclamation-triangle-fill"></i><div><?= t('admin_default_pw') ?> <a href="profile.php" class="alert-link"><?= t('change_password') ?></a></div></div>
  <?php endif; ?>

  <div class="row g-3 dashboard-stats">
    <div class="col-6 col-lg-2"><div class="stat-card"><span><?= t('stat_total') ?></span><strong id="stTotal">—</strong><i class="bi bi-calendar3"></i></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span><?= t('stat_pending') ?></span><strong id="stPending">—</strong><i class="bi bi-hourglass"></i></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span><?= t('today') ?></span><strong id="stToday">—</strong><i class="bi bi-calendar-day"></i></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span><?= t('tab_doctors') ?></span><strong id="stDoctors">—</strong><i class="bi bi-person-badge"></i></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span><?= t('tab_services') ?></span><strong id="stServices">—</strong><i class="bi bi-clipboard2-pulse"></i></div></div>
    <div class="col-6 col-lg-2"><div class="stat-card"><span><?= t('tab_patients') ?></span><strong id="stPatients">—</strong><i class="bi bi-people"></i></div></div>
  </div>

  <ul class="nav nav-pills admin-tabs mt-4" role="tablist">
    <li class="nav-item"><button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tabAppointments" type="button"><i class="bi bi-calendar3"></i> <?= t('tab_appointments') ?></button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabDoctors" type="button"><i class="bi bi-person-badge"></i> <?= t('tab_doctors') ?></button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabServices" type="button"><i class="bi bi-clipboard2-pulse"></i> <?= t('tab_services') ?></button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabPatients" type="button"><i class="bi bi-people"></i> <?= t('tab_patients') ?></button></li>
    <li class="nav-item"><button class="nav-link" data-bs-toggle="pill" data-bs-target="#tabMessages" type="button"><i class="bi bi-envelope"></i> <?= t('tab_messages') ?> <span class="badge rounded-pill bg-danger d-none" id="msgBadge">0</span></button></li>
  </ul>

  <div class="tab-content mt-3">
    <div class="tab-pane fade show active" id="tabAppointments">
      <div class="dashboard-panel">
        <div class="panel-heading flex-wrap"><div><h3><?= t('appt_mgmt') ?></h3><p><?= t('appt_mgmt_sub') ?></p></div>
          <div class="d-flex gap-2 flex-wrap"><input type="search" id="adminSearch" class="form-control" style="max-width:220px" placeholder="<?= t('search_ph') ?>"><select id="adminStatusFilter" class="form-select" style="max-width:170px"><option value=""><?= t('all_statuses') ?></option><option value="pending"><?= t('js_status_pending') ?></option><option value="confirmed"><?= t('js_status_confirmed') ?></option><option value="completed"><?= t('js_status_completed') ?></option><option value="cancelled"><?= t('js_status_cancelled') ?></option></select></div></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th><?= t('th_patient') ?></th><th><?= t('th_service') ?></th><th><?= t('th_doctor') ?></th><th><?= t('th_datetime') ?></th><th><?= t('th_status') ?></th><th><?= t('th_actions') ?></th></tr></thead><tbody id="adminAppointments"><tr><td colspan="6" class="text-center py-4"><?= t('loading') ?></td></tr></tbody></table></div>
      </div>
    </div>

    <div class="tab-pane fade" id="tabDoctors">
      <div class="dashboard-panel">
        <div class="panel-heading"><div><h3><?= t('tab_doctors') ?></h3><p><?= t('doctors_sub') ?></p></div><button class="btn btn-gold btn-sm" id="addDoctorBtn"><i class="bi bi-plus-lg"></i> <?= t('add_doctor') ?></button></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th><?= t('th_name') ?></th><th><?= t('specialty') ?></th><th><?= t('working_days') ?></th><th><?= t('login_account') ?></th><th><?= t('th_status') ?></th><th></th></tr></thead><tbody id="adminDoctors"></tbody></table></div>
      </div>
    </div>

    <div class="tab-pane fade" id="tabServices">
      <div class="dashboard-panel">
        <div class="panel-heading"><div><h3><?= t('tab_services') ?></h3><p><?= t('services_sub') ?></p></div><button class="btn btn-gold btn-sm" id="addServiceBtn"><i class="bi bi-plus-lg"></i> <?= t('add_service') ?></button></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th><?= t('th_name') ?></th><th><?= t('price') ?></th><th><?= t('duration') ?></th><th><?= t('th_status') ?></th><th></th></tr></thead><tbody id="adminServices"></tbody></table></div>
      </div>
    </div>

    <div class="tab-pane fade" id="tabPatients">
      <div class="dashboard-panel">
        <div class="panel-heading"><div><h3><?= t('tab_patients') ?></h3><p><?= t('patients_sub') ?></p></div></div>
        <div class="table-responsive"><table class="table align-middle"><thead><tr><th><?= t('th_name') ?></th><th><?= t('email') ?></th><th><?= t('phone') ?></th><th><?= t('th_appts') ?></th><th><?= t('th_status') ?></th><th></th></tr></thead><tbody id="adminPatients"></tbody></table></div>
      </div>
    </div>

    <div class="tab-pane fade" id="tabMessages">
      <div class="dashboard-panel">
        <div class="panel-heading"><div><h3><?= t('tab_messages') ?></h3><p><?= t('messages_sub') ?></p></div></div>
        <div id="adminMessages"></div>
      </div>
    </div>
  </div>
</div></section>

<!-- Doctor modal -->
<div class="modal fade" id="doctorModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-scrollable"><form class="modal-content" id="doctorForm" novalidate>
  <div class="modal-header"><h5 class="modal-title" id="doctorModalTitle"><?= t('add_doctor') ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><input type="hidden" id="dId">
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label" for="dName"><?= t('name_en') ?></label><input class="form-control" id="dName" required maxlength="120"></div>
      <div class="col-md-6"><label class="form-label" for="dNameAr"><?= t('name_ar') ?></label><input class="form-control" id="dNameAr" maxlength="120" dir="rtl"></div>
      <div class="col-md-6"><label class="form-label" for="dSpec"><?= t('specialty_en') ?></label><input class="form-control" id="dSpec" required maxlength="120"></div>
      <div class="col-md-6"><label class="form-label" for="dSpecAr"><?= t('specialty_ar') ?></label><input class="form-control" id="dSpecAr" maxlength="120" dir="rtl"></div>
      <div class="col-md-6"><label class="form-label" for="dBio"><?= t('bio_en') ?></label><textarea class="form-control" id="dBio" rows="2" maxlength="1000"></textarea></div>
      <div class="col-md-6"><label class="form-label" for="dBioAr"><?= t('bio_ar') ?></label><textarea class="form-control" id="dBioAr" rows="2" maxlength="1000" dir="rtl"></textarea></div>
      <div class="col-12"><label class="form-label" for="dPhoto"><?= t('photo_url') ?></label><input class="form-control" id="dPhoto" maxlength="500" dir="ltr" placeholder="https://..."></div>
      <div class="col-12"><label class="form-label"><?= t('working_days') ?></label>
        <div class="d-flex flex-wrap gap-2" id="dDays">
          <?php foreach ($days as $n): ?><label class="day-chip"><input type="checkbox" name="days" value="<?= $n ?>"><span><?= t('js_day_' . $n) ?></span></label><?php endforeach; ?>
        </div></div>
      <div class="col-6"><label class="form-label" for="dStart"><?= t('from_time') ?></label><input type="time" class="form-control" id="dStart" value="09:00" required></div>
      <div class="col-6"><label class="form-label" for="dEnd"><?= t('to_time') ?></label><input type="time" class="form-control" id="dEnd" value="17:00" required></div>
      <div class="col-12"><hr class="my-1"><h6 class="mt-3"><?= t('login_account') ?></h6><p class="small text-muted mb-2"><?= t('doctor_account_hint') ?></p></div>
      <div class="col-md-6"><label class="form-label" for="dEmail"><?= t('email') ?></label><input type="email" class="form-control" id="dEmail" dir="ltr" autocomplete="off"></div>
      <div class="col-md-6"><label class="form-label" for="dPassword"><?= t('password') ?></label><input type="password" class="form-control" id="dPassword" minlength="8" autocomplete="new-password"></div>
      <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="dActive" checked><label class="form-check-label" for="dActive"><?= t('active') ?></label></div></div>
    </div></div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal"><?= t('close') ?></button><button type="submit" class="btn btn-dark"><?= t('save') ?></button></div>
</form></div></div>

<!-- Service modal -->
<div class="modal fade" id="serviceModal" tabindex="-1" aria-hidden="true"><div class="modal-dialog modal-lg modal-dialog-scrollable"><form class="modal-content" id="serviceForm" novalidate>
  <div class="modal-header"><h5 class="modal-title" id="serviceModalTitle"><?= t('add_service') ?></h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
  <div class="modal-body"><input type="hidden" id="sId">
    <div class="row g-3">
      <div class="col-md-6"><label class="form-label" for="sName"><?= t('name_en') ?></label><input class="form-control" id="sName" required maxlength="120"></div>
      <div class="col-md-6"><label class="form-label" for="sNameAr"><?= t('name_ar') ?></label><input class="form-control" id="sNameAr" maxlength="120" dir="rtl"></div>
      <div class="col-md-6"><label class="form-label" for="sDesc"><?= t('desc_en') ?></label><textarea class="form-control" id="sDesc" rows="2" maxlength="1000"></textarea></div>
      <div class="col-md-6"><label class="form-label" for="sDescAr"><?= t('desc_ar') ?></label><textarea class="form-control" id="sDescAr" rows="2" maxlength="1000" dir="rtl"></textarea></div>
      <div class="col-md-4"><label class="form-label" for="sPrice"><?= t('price') ?> (<?= t('jod') ?>)</label><input type="number" class="form-control" id="sPrice" min="0" step="0.5" required value="0"></div>
      <div class="col-md-4"><label class="form-label" for="sDuration"><?= t('duration') ?> (<?= t('min') ?>)</label><input type="number" class="form-control" id="sDuration" min="10" max="480" step="5" required value="30"></div>
      <div class="col-md-4"><label class="form-label" for="sIcon"><?= t('icon') ?></label><select class="form-select" id="sIcon"><?php foreach ($icons as $ic): ?><option value="<?= e($ic) ?>"><?= e(substr($ic, 3)) ?></option><?php endforeach; ?></select></div>
      <div class="col-12"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" id="sActive" checked><label class="form-check-label" for="sActive"><?= t('active') ?></label></div></div>
    </div></div>
  <div class="modal-footer"><button type="button" class="btn btn-outline-dark" data-bs-dismiss="modal"><?= t('close') ?></button><button type="submit" class="btn btn-dark"><?= t('save') ?></button></div>
</form></div></div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
