<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = '';
$active_nav = 'home';

$stats    = db_fetch_all('SELECT * FROM impact_stats ORDER BY display_order');
$programs = db_fetch_all("SELECT * FROM programs WHERE status='published' ORDER BY created_at DESC LIMIT 4");
$stories  = db_fetch_all("SELECT * FROM impact_stories WHERE status='published' ORDER BY created_at DESC LIMIT 3");
$news     = db_fetch_all("SELECT * FROM news WHERE status='published' ORDER BY published_at DESC LIMIT 3");

require_once __DIR__ . '/includes/header.php';
?>

<!-- HERO -->
<section class="hero">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">
        <span class="eyebrow">CSR Forum Pakistan &middot; Est. <?= clean(get_setting('founded_year')) ?></span>
        <h1 class="mt-3"><?= clean(get_setting('site_tagline')) ?></h1>
        <p class="lead"><?= clean(truncate(get_setting('about_intro'), 170)) ?></p>
        <div class="d-flex flex-wrap gap-3 mt-4">
          <a href="<?= base_url('get-involved.php') ?>" class="btn-clay">Join a Program</a>
          <a href="<?= base_url('get-involved.php?interest=partnership') ?>" class="btn-ol-pine">Partner With Us</a>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="hero-img">
          <img
            src="https://images.unsplash.com/photo-1559027615-cd4628902d4a?w=900&q=80"
            alt="Volunteers working on a community project in Pakistan">
        </div>
      </div>
    </div>

    <!-- Ledger -->
    <div class="ledger mt-5">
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

<!-- WHO WE ARE -->
<section class="section">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-7">
        <span class="eyebrow">Who we are</span>
        <h2 class="sec-title mt-3">A national platform for purposeful CSR</h2>
        <p class="sec-sub"><?= clean(get_setting('about_intro')) ?></p>
        <a href="<?= base_url('about.php') ?>" class="c-link mt-3 d-inline-flex">Read our story <i class="fas fa-arrow-right"></i></a>
      </div>
      <div class="col-lg-5">
        <div class="info-card">
          <p class="eyebrow mb-2">Mission</p>
          <p class="mb-4"><?= clean(truncate(get_setting('about_mission'), 160)) ?></p>
          <p class="eyebrow mb-2">Vision</p>
          <p class="mb-0"><?= clean(truncate(get_setting('about_vision'), 160)) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- PROGRAMS -->
<section class="section section-alt">
  <div class="container">
    <div class="sec-head d-flex flex-wrap justify-content-between align-items-end gap-3">
      <div>
        <span class="eyebrow">What we run</span>
        <h2 class="sec-title mt-3 mb-1">Our Programs</h2>
        <p class="sec-sub">Youth leadership, community service, entrepreneurship, and our annual conference.</p>
      </div>
      <a href="<?= base_url('programs.php') ?>" class="c-link">All programs <i class="fas fa-arrow-right"></i></a>
    </div>
    <div class="row g-4">
      <?php foreach ($programs as $p): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="card-c">
          <div class="c-img">
            <img src="<?= upload_url('programs', $p['image']) ?>"
                 alt="<?= clean($p['title']) ?>"
                 onerror="this.src='https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=600&q=80'">
          </div>
          <div class="c-body">
            <div class="c-tag">Program</div>
            <h3><?= clean($p['title']) ?></h3>
            <p><?= clean(truncate($p['summary'],100)) ?></p>
            <a href="<?= base_url('program-detail.php?slug='.urlencode($p['slug'])) ?>" class="c-link">Explore <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- IMPACT STORIES -->
<section class="section">
  <div class="container">
    <div class="sec-head d-flex flex-wrap justify-content-between align-items-end gap-3">
      <div>
        <span class="eyebrow">Real change</span>
        <h2 class="sec-title mt-3 mb-1">Impact Stories</h2>
      </div>
      <a href="<?= base_url('impact-stories.php') ?>" class="c-link">All stories <i class="fas fa-arrow-right"></i></a>
    </div>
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
            <p><?= clean(truncate($s['summary'],110)) ?></p>
            <a href="<?= base_url('story-detail.php?slug='.urlencode($s['slug'])) ?>" class="c-link">Read <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- NEWS -->
<section class="section section-alt">
  <div class="container">
    <div class="sec-head d-flex flex-wrap justify-content-between align-items-end gap-3">
      <div>
        <span class="eyebrow">Stay current</span>
        <h2 class="sec-title mt-3 mb-1">Latest News &amp; Updates</h2>
      </div>
      <a href="<?= base_url('news.php') ?>" class="c-link">All news <i class="fas fa-arrow-right"></i></a>
    </div>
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
            <div class="c-tag"><?= format_date($n['published_at']) ?></div>
            <h3><?= clean($n['title']) ?></h3>
            <p><?= clean(truncate($n['excerpt'],110)) ?></p>
            <a href="<?= base_url('news-detail.php?slug='.urlencode($n['slug'])) ?>" class="c-link">Read more <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- CTA BAND -->
<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Ready to create impact with us?</h2>
        <p>Volunteer, intern, partner, or bring your corporation's CSR strategy to life through our forum.</p>
      </div>
      <div class="d-flex flex-wrap gap-3">
        <a href="<?= base_url('get-involved.php') ?>" class="btn-clay">Get Involved</a>
        <a href="<?= base_url('contact.php') ?>" class="btn-ol-white">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
