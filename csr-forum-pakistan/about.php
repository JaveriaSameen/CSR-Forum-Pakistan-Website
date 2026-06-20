<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'About Us';
$active_nav = 'about';
$partners   = db_fetch_all("SELECT * FROM partners WHERE status='active' ORDER BY display_order LIMIT 6");
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">About</span>
    <h1>About CSR Forum Pakistan</h1>
    <p><?= clean(truncate(get_setting('about_intro'), 200)) ?></p>
  </div>
</section>

<!-- MISSION / VISION -->
<section class="section">
  <div class="container">
    <div class="row g-4">
      <div class="col-lg-6">
        <div class="info-card h-100">
          <span class="eyebrow mb-3 d-block">Mission</span>
          <h3 class="mb-3">What drives our work</h3>
          <p class="mb-0"><?= clean(get_setting('about_mission')) ?></p>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="info-card h-100">
          <span class="eyebrow mb-3 d-block">Vision</span>
          <h3 class="mb-3">Where we're headed</h3>
          <p class="mb-0"><?= clean(get_setting('about_vision')) ?></p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- STORY + KEY FACTS -->
<section class="section section-alt">
  <div class="container">
    <div class="row align-items-center gy-5">
      <div class="col-lg-6">
        <div style="border-radius:14px;overflow:hidden;box-shadow:0 20px 48px rgba(26,36,32,.15);height:360px">
          <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?w=900&q=80"
               alt="CSR Forum Pakistan team" style="width:100%;height:100%;object-fit:cover">
        </div>
      </div>
      <div class="col-lg-6">
        <span class="eyebrow">Our Story</span>
        <h2 class="sec-title mt-3">Founded in <?= clean(get_setting('founded_year')) ?></h2>
        <p><?= clean(get_setting('about_intro')) ?></p>
        <div class="mt-3 d-flex flex-wrap gap-2">
          <span class="chip"><i class="fas fa-bullseye me-1"></i>CSR Initiatives</span>
          <span class="chip"><i class="fas fa-leaf me-1"></i>Sustainability</span>
          <span class="chip"><i class="fas fa-people-group me-1"></i>Social Impact</span>
          <span class="chip"><i class="fas fa-graduation-cap me-1"></i>Youth Empowerment</span>
          <span class="chip"><i class="fas fa-bullhorn me-1"></i>Advocacy</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- FOCUS AREAS -->
<section class="section">
  <div class="container">
    <div class="sec-head text-center">
      <span class="eyebrow d-inline-flex">Focus Areas</span>
      <h2 class="sec-title mt-3">What we focus on</h2>
    </div>
    <div class="row g-4 justify-content-center">
      <?php
      $areas = [
        ['fa-hand-holding-heart','Youth Empowerment','Equipping young Pakistanis with leadership skills and civic awareness through structured programs.'],
        ['fa-leaf','Sustainability','Advancing environmental responsibility and climate action across Pakistan\'s corporate sector.'],
        ['fa-handshake','Partnerships','Bridging corporations, NGOs, and government to co-design and fund meaningful CSR initiatives.'],
        ['fa-chart-line','Impact Measurement','Helping organizations track, report, and improve the social and environmental outcomes of their CSR work.'],
      ];
      foreach ($areas as $a): ?>
      <div class="col-sm-6 col-lg-3">
        <div class="info-card text-center h-100">
          <div style="width:52px;height:52px;border-radius:10px;background:rgba(31,64,53,.08);display:flex;align-items:center;justify-content:center;margin:0 auto 16px">
            <i class="fas <?= $a[0] ?>" style="font-size:1.3rem;color:var(--pine)"></i>
          </div>
          <h3 style="font-size:1rem" class="mb-2"><?= $a[1] ?></h3>
          <p style="font-size:.88rem;margin:0"><?= $a[2] ?></p>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<?php if ($partners): ?>
<section class="section section-alt">
  <div class="container">
    <div class="sec-head text-center">
      <span class="eyebrow d-inline-flex">Collaborators</span>
      <h2 class="sec-title mt-3">Organizations we work with</h2>
    </div>
    <div class="row g-4 justify-content-center">
      <?php foreach ($partners as $p): ?>
      <div class="col-6 col-md-4 col-lg-2">
        <div class="info-card text-center">
          <div class="fw-semibold" style="font-size:.9rem"><?= clean($p['name']) ?></div>
          <div style="font-size:.78rem;color:var(--muted)"><?= clean($p['partner_type']) ?></div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div class="text-center mt-4">
      <a href="<?= base_url('partners.php') ?>" class="c-link">View all partners <i class="fas fa-arrow-right"></i></a>
    </div>
  </div>
</section>
<?php endif; ?>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta-band">
      <div>
        <h2>Want to be part of this?</h2>
        <p>Whether you're a corporation, NGO, or passionate individual — there's a role for you.</p>
      </div>
      <div class="d-flex gap-3 flex-wrap">
        <a href="<?= base_url('get-involved.php') ?>" class="btn-clay">Get Involved</a>
        <a href="<?= base_url('contact.php') ?>" class="btn-ol-white">Contact Us</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
