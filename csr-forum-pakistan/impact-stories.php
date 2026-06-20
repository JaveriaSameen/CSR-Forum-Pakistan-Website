<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Impact Stories';
$active_nav = 'impact';
$stories    = db_fetch_all("SELECT * FROM impact_stories WHERE status='published' ORDER BY created_at DESC");
$stats      = db_fetch_all('SELECT * FROM impact_stats ORDER BY display_order');
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Impact Stories</span>
    <h1>Real stories of change</h1>
    <p>Community impact, youth achievements, and environmental projects — told by the people who lived them.</p>
  </div>
</section>

<section class="section-sm">
  <div class="container">
    <div class="ledger">
      <div class="ledger-row">
        <?php foreach ($stats as $i => $s): ?>
        <div class="ledger-cell">
          <span class="ledger-idx">§ <?= str_pad($i+1,2,'0',STR_PAD_LEFT) ?></span>
          <div class="ledger-val" data-count="<?= clean($s['value']) ?>"><?= clean($s['value']) ?></div>
          <div class="ledger-lbl"><?= clean($s['label']) ?></div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>

<section class="section" style="padding-top:20px">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($stories as $s): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-c">
          <div class="c-img">
            <img src="<?= upload_url('stories', $s['image']) ?>"
                 alt="<?= clean($s['title']) ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=600&q=80'">
          </div>
          <div class="c-body">
            <div class="c-tag"><?= clean($s['category']) ?></div>
            <h3><?= clean($s['title']) ?></h3>
            <p><?= clean(truncate($s['summary'], 120)) ?></p>
            <a href="<?= base_url('story-detail.php?slug='.urlencode($s['slug'])) ?>" class="c-link">Read story <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$stories): ?><p class="text-muted">No impact stories published yet.</p><?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
