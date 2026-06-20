<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Programs';
$active_nav = 'programs';
$programs   = db_fetch_all("SELECT * FROM programs WHERE status='published' ORDER BY created_at DESC");
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Programs &amp; Initiatives</span>
    <h1>Programs that build leaders</h1>
    <p>From youth leadership to social entrepreneurship, every program is built around a measurable outcome.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($programs as $p): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-c">
          <div class="c-img">
            <img src="<?= upload_url('programs', $p['image']) ?>"
                 alt="<?= clean($p['title']) ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&q=80'">
          </div>
          <div class="c-body">
            <div class="c-tag">Program</div>
            <h3><?= clean($p['title']) ?></h3>
            <p><?= clean(truncate($p['summary'], 120)) ?></p>
            <div class="mt-auto pt-2 d-flex align-items-center justify-content-between flex-wrap gap-2">
              <a href="<?= base_url('program-detail.php?slug='.urlencode($p['slug'])) ?>" class="c-link">View details <i class="fas fa-arrow-right"></i></a>
              <?php if ($p['registration_open']): ?>
                <span style="font-size:.78rem;background:rgba(31,64,53,.09);color:var(--pine);border-radius:20px;padding:3px 10px;font-weight:600">Open</span>
              <?php else: ?>
                <span style="font-size:.78rem;background:#f1f1f1;color:var(--muted);border-radius:20px;padding:3px 10px;">Closed</span>
              <?php endif; ?>
            </div>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$programs): ?>
        <p class="text-muted">No programs published yet.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section section-alt">
  <div class="container text-center">
    <h2 class="sec-title">Not sure which program fits?</h2>
    <p class="sec-sub mx-auto mb-4">Tell us about yourself and we'll help you find the right path.</p>
    <a href="<?= base_url('get-involved.php') ?>" class="btn-clay">Get Involved</a>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
