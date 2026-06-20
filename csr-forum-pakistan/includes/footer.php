<?php if (!isset($conn)) { require_once __DIR__ . '/../config/db.php'; require_once __DIR__ . '/functions.php'; } ?>
<footer class="site-footer">
  <div class="container">
    <div class="row g-5">
      <div class="col-lg-4">
        <div class="foot-brand mb-3">
          <span class="brand-mark"><i class="fas fa-seedling"></i></span>
          <?= clean(get_setting('site_name', SITE_NAME)) ?>
        </div>
        <p class="mb-4" style="font-size:.92rem"><?= clean(get_setting('site_tagline')) ?></p>
        <div class="soc-row">
          <?php if (get_setting('social_facebook')): ?><a href="<?= clean(get_setting('social_facebook')) ?>" target="_blank" rel="noopener" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a><?php endif; ?>
          <?php if (get_setting('social_twitter')):  ?><a href="<?= clean(get_setting('social_twitter'))  ?>" target="_blank" rel="noopener" aria-label="X/Twitter"><i class="fab fa-x-twitter"></i></a><?php endif; ?>
          <?php if (get_setting('social_linkedin')): ?><a href="<?= clean(get_setting('social_linkedin')) ?>" target="_blank" rel="noopener" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a><?php endif; ?>
          <?php if (get_setting('social_instagram')): ?><a href="<?= clean(get_setting('social_instagram'))?>" target="_blank" rel="noopener" aria-label="Instagram"><i class="fab fa-instagram"></i></a><?php endif; ?>
        </div>
      </div>
      <div class="col-6 col-lg-2">
        <h5>Explore</h5>
        <ul class="list-unstyled" style="font-size:.9rem">
          <li class="mb-2"><a href="<?= base_url('about.php') ?>">About Us</a></li>
          <li class="mb-2"><a href="<?= base_url('programs.php') ?>">Programs</a></li>
          <li class="mb-2"><a href="<?= base_url('csr-initiatives.php') ?>">CSR Initiatives</a></li>
          <li class="mb-2"><a href="<?= base_url('impact-stories.php') ?>">Impact Stories</a></li>
          <li class="mb-2"><a href="<?= base_url('news.php') ?>">News &amp; Updates</a></li>
        </ul>
      </div>
      <div class="col-6 col-lg-2">
        <h5>Get Involved</h5>
        <ul class="list-unstyled" style="font-size:.9rem">
          <li class="mb-2"><a href="<?= base_url('get-involved.php') ?>">Volunteer</a></li>
          <li class="mb-2"><a href="<?= base_url('get-involved.php?interest=internship') ?>">Internships</a></li>
          <li class="mb-2"><a href="<?= base_url('get-involved.php?interest=partnership') ?>">Partner With Us</a></li>
          <li class="mb-2"><a href="<?= base_url('partners.php') ?>">Partners</a></li>
          <li class="mb-2"><a href="<?= base_url('resources.php') ?>">Resources</a></li>
        </ul>
      </div>
      <div class="col-lg-4">
        <h5>Contact</h5>
        <ul class="list-unstyled" style="font-size:.9rem">
          <li class="mb-2"><i class="fas fa-envelope me-2 text-clay"></i><a href="mailto:<?= clean(get_setting('contact_email')) ?>"><?= clean(get_setting('contact_email')) ?></a></li>
          <li class="mb-2"><i class="fas fa-phone me-2 text-clay"></i><?= clean(get_setting('contact_phone')) ?></li>
          <li class="mb-2"><i class="fas fa-location-dot me-2 text-clay"></i><?= clean(get_setting('contact_address')) ?></li>
        </ul>
        <a href="<?= base_url('contact.php') ?>" class="btn-ol-white mt-2" style="font-size:.88rem;padding:8px 18px">Send a message</a>
      </div>
    </div>
    <div class="foot-divider d-flex flex-wrap justify-content-between gap-2">
      <span>&copy; <?= date('Y') ?> <?= clean(get_setting('site_name', SITE_NAME)) ?>. All rights reserved.</span>
      <span>Founded <?= clean(get_setting('founded_year')) ?> &middot; Karachi, Pakistan</span>
    </div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>
</html>
