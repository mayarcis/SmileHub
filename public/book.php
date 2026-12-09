<?php
require_once __DIR__ . '/../includes/bootstrap.php';
page_guard(['patient']);
$pageTitle = tr('title_book');
$services = $pdo->query('SELECT service_id, service_name, service_name_ar, price, duration_minutes FROM services WHERE is_active = 1 ORDER BY service_id')->fetchAll();
$doctors = $pdo->query('SELECT doctor_id, full_name, full_name_ar, specialty, specialty_ar FROM doctors WHERE is_active = 1 ORDER BY doctor_id')->fetchAll();
$preDoctor = (int)($_GET['doctor'] ?? 0);
$preService = (int)($_GET['service'] ?? 0);
$minDate = date('Y-m-d');
$maxDate = date('Y-m-d', strtotime('+90 days'));
$pageScripts = ['booking.js'];
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero compact-hero"><div class="container"><span class="eyebrow"><?= t('book_eyebrow') ?></span><h1><?= th('book_title') ?></h1><p><?= t('book_text') ?></p></div></section>
<section class="section-padding"><div class="container"><div class="booking-layout">
  <div class="booking-form-panel">
    <div class="booking-step"><span>01</span><div><h4><?= t('step1_t') ?></h4><p><?= t('step1_d') ?></p></div></div>
    <select class="form-select form-select-lg mb-4" id="bookingService" aria-label="<?= t('step1_t') ?>">
      <option value=""><?= t('select_service') ?></option>
      <?php foreach ($services as $s): ?>
        <option value="<?= (int)$s['service_id'] ?>"<?= $preService === (int)$s['service_id'] ? ' selected' : '' ?>><?= e(loc($s, 'service_name')) ?> — <?= e(money($s['price'])) ?> · <?= (int)$s['duration_minutes'] ?> <?= t('min') ?></option>
      <?php endforeach; ?>
    </select>

    <div class="booking-step"><span>02</span><div><h4><?= t('step2_t') ?></h4><p><?= t('step2_d') ?></p></div></div>
    <div class="row g-3 mb-4" id="bookingDoctors">
      <?php foreach ($doctors as $d): ?>
        <div class="col-md-4"><button type="button" class="doctor-choice<?= $preDoctor === (int)$d['doctor_id'] ? ' active' : '' ?>" data-doctor="<?= (int)$d['doctor_id'] ?>"><span class="doctor-choice-icon"><i class="bi bi-person-badge"></i></span><strong><?= e(loc($d, 'full_name')) ?></strong><small><?= e(loc($d, 'specialty')) ?></small></button></div>
      <?php endforeach; ?>
    </div>

    <div class="booking-step"><span>03</span><div><h4><?= t('step3_t') ?></h4><p><?= t('step3_d') ?></p></div></div>
    <input type="date" class="form-control form-control-lg mb-4" id="bookingDate" min="<?= e($minDate) ?>" max="<?= e($maxDate) ?>" aria-label="<?= t('step3_t') ?>">

    <div class="booking-step"><span>04</span><div><h4><?= t('step4_t') ?></h4><p><?= t('step4_d') ?></p></div></div>
    <div id="availabilityMessage" class="availability-message" aria-live="polite"><?= t('avail_hint') ?></div>
    <div class="time-slots" id="timeSlots"></div>

    <label class="form-label mt-4" for="patientNotes"><?= t('notes_label') ?></label>
    <textarea class="form-control" id="patientNotes" rows="3" maxlength="1000" placeholder="<?= t('notes_ph') ?>"></textarea>
    <button class="btn btn-dark btn-lg w-100 mt-4" id="submitBooking" disabled><?= t('request_btn') ?> <i class="bi bi-arrow-right ms-2"></i></button>
  </div>
  <aside class="booking-aside">
    <span class="eyebrow"><?= t('aside_eyebrow') ?></span><h3><?= th('aside_title') ?></h3><p><?= t('aside_text') ?></p>
    <div class="booking-assurance"><i class="bi bi-calendar-check"></i><div><strong><?= t('assure1_t') ?></strong><small><?= t('assure1_d') ?></small></div></div>
    <div class="booking-assurance"><i class="bi bi-bell"></i><div><strong><?= t('assure2_t') ?></strong><small><?= t('assure2_d') ?></small></div></div>
    <div class="booking-assurance"><i class="bi bi-arrow-repeat"></i><div><strong><?= t('assure3_t') ?></strong><small><?= t('assure3_d') ?></small></div></div>
  </aside>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
