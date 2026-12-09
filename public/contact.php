<?php
require_once __DIR__ . '/../includes/bootstrap.php';
$pageTitle = tr('title_contact');
require __DIR__ . '/../includes/header.php';
?>
<section class="page-hero"><div class="container"><span class="eyebrow"><?= t('contact_eyebrow') ?></span><h1><?= th('contact_title') ?></h1><p><?= t('contact_text') ?></p></div></section>
<section class="section-padding"><div class="container"><div class="row g-5">
  <div class="col-lg-5">
    <div class="contact-detail"><i class="bi bi-geo-alt"></i><div><h5><?= t('visit_us') ?></h5><p><?= t('address') ?></p></div></div>
    <div class="contact-detail"><i class="bi bi-telephone"></i><div><h5><?= t('call_us') ?></h5><p dir="ltr" class="text-start-force">+962 7 9000 0000</p></div></div>
    <div class="contact-detail"><i class="bi bi-envelope"></i><div><h5><?= t('email_us') ?></h5><p>hello@smilehub.example</p></div></div>
    <div class="contact-detail"><i class="bi bi-clock"></i><div><h5><?= t('opening_hours') ?></h5><p><?= t('hours_line') ?></p></div></div>
  </div>
  <div class="col-lg-7">
    <form class="form-panel" id="contactForm" novalidate>
      <h3><?= t('send_message') ?></h3>
      <div class="row g-3">
        <div class="col-md-6"><label class="form-label" for="cName"><?= t('your_name') ?></label><input class="form-control" id="cName" name="name" required minlength="2" maxlength="120"></div>
        <div class="col-md-6"><label class="form-label" for="cEmail"><?= t('email') ?></label><input type="email" class="form-control" id="cEmail" name="email" required maxlength="190"></div>
        <div class="col-12"><label class="form-label" for="cSubject"><?= t('subject') ?></label><input class="form-control" id="cSubject" name="subject" required minlength="2" maxlength="190"></div>
        <div class="col-12"><label class="form-label" for="cMessage"><?= t('message') ?></label><textarea class="form-control" id="cMessage" name="message" rows="5" required minlength="5" maxlength="4000"></textarea></div>
        <div class="col-12"><button class="btn btn-dark" type="submit"><?= t('send') ?> <i class="bi bi-arrow-up-right ms-2"></i></button></div>
      </div>
    </form>
  </div>
</div></div></section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
