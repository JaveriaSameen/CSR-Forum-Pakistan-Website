<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'News & Updates';
$active_nav = 'news';
$news       = db_fetch_all("SELECT * FROM news WHERE status='published' ORDER BY published_at DESC");
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">News &amp; Updates</span>
    <h1>CSR Forum News</h1>
    <p>Announcements, program updates, and reports from across the forum.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($news as $n): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-c">
          <div class="c-img">
            <img src="<?= upload_url('news', $n['image']) ?>"
                 alt="<?= clean($n['title']) ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1504711434969-e33886168f5c?w=600&q=80'">
          </div>
          <div class="c-body">
            <div class="c-tag"><?= format_date($n['published_at']) ?> &middot; <?= clean($n['category']) ?></div>
            <h3><?= clean($n['title']) ?></h3>
            <p><?= clean(truncate($n['excerpt'], 120)) ?></p>
            <a href="<?= base_url('news-detail.php?slug='.urlencode($n['slug'])) ?>" class="c-link">Read more <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$news): ?><p class="text-muted">No news posts published yet.</p><?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
