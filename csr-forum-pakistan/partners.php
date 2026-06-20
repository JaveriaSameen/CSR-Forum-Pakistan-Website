<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Partners';
$active_nav = 'partners';
$partners   = db_fetch_all("SELECT * FROM partners WHERE status='active' ORDER BY display_order");
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Partners</span>
    <h1>Organizations driving CSR forward with us</h1>
    <p>Corporate partners, NGOs, and government bodies collaborating across our programs and initiatives.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($partners as $p): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-c">
          <div class="c-body">
            <div class="c-tag"><?= clean($p['partner_type']) ?></div>
            <h3><?= clean($p['name']) ?></h3>
            <p><?= clean($p['description']) ?></p>
            <?php if ($p['website']): ?>
            <a href="<?= clean($p['website']) ?>" target="_blank" rel="noopener" class="c-link">Visit website <i class="fas fa-arrow-up-right-from-square"></i></a>
            <?php endif; ?>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$partners): ?><p class="text-muted">No partners listed yet.</p><?php endif; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container text-center">
    <h2 class="sec-title">Interested in partnering with us?</h2>
    <p class="sec-sub mx-auto mb-4">We work with corporations, NGOs, and government bodies on CSR strategy, program delivery, and impact reporting.</p>
    <a href="<?= base_url('get-involved.php?interest=partnership') ?>" class="btn-clay">Start a Partnership</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
