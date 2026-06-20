<?php
require_once __DIR__ . '/includes/functions.php';
$page_title  = 'CSR Initiatives';
$active_nav  = 'initiatives';
$initiatives = db_fetch_all("SELECT * FROM csr_initiatives WHERE status='published' ORDER BY created_at DESC");
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">CSR Initiatives</span>
    <h1>CSR Initiatives across Pakistan</h1>
    <p>Case studies and corporate-led projects in sustainability, community development, and climate action.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($initiatives as $item): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-c">
          <div class="c-img">
            <img src="<?= upload_url('initiatives', $item['image']) ?>"
                 alt="<?= clean($item['title']) ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1497435334941-8c899ee9e8e9?w=600&q=80'">
          </div>
          <div class="c-body">
            <div class="c-tag"><?= clean($item['category']) ?></div>
            <h3><?= clean($item['title']) ?></h3>
            <p><?= clean(truncate($item['summary'], 110)) ?></p>
            <a href="<?= base_url('initiative-detail.php?slug='.urlencode($item['slug'])) ?>" class="c-link">Read case study <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$initiatives): ?><p class="text-muted">No CSR initiatives published yet.</p><?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
