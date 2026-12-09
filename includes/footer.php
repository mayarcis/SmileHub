</main>
<footer class="site-footer">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-4">
        <a class="navbar-brand footer-brand" href="index.php"><span class="brand-mark"><i class="bi bi-plus-lg"></i></span> Smile<span>Hub</span></a>
        <p class="footer-copy"><?= t('footer_desc') ?></p>
      </div>
      <div class="col-6 col-lg-2"><h6><?= t('quick_links') ?></h6><a href="about.php"><?= t('nav_about') ?></a><a href="services.php"><?= t('nav_services') ?></a><a href="doctors.php"><?= t('nav_doctors') ?></a><a href="contact.php"><?= t('nav_contact') ?></a></div>
      <div class="col-6 col-lg-3"><h6><?= t('contact_info') ?></h6><p><?= t('address') ?></p><p dir="ltr" class="text-start-force">+962 7 9000 0000</p><p>hello@smilehub.example</p></div>
      <div class="col-lg-3"><h6><?= t('opening_hours') ?></h6><p><?= th('hours') ?></p></div>
    </div>
    <div class="footer-bottom"><span>© <?= date('Y') ?> SmileHub. <?= t('rights') ?></span><span><?= t('made_with_care') ?></span></div>
  </div>
</footer>
<div class="toast-container position-fixed bottom-0 end-0 p-3"><div id="appToast" class="toast align-items-center" role="status" aria-live="polite"><div class="toast-body"></div></div></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<?php if (!empty($loadGoogle)): ?><script src="https://accounts.google.com/gsi/client" async defer></script><?php endif; ?>
<script src="assets/js/app.js"></script>
<?php foreach ($pageScripts as $script): ?><script src="assets/js/<?= e($script) ?>"></script><?php endforeach; ?>
</body></html>
