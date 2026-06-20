<?php
require_once __DIR__ . '/includes/functions.php';

$slug  = $_GET['slug'] ?? '';
$story = db_fetch_one("SELECT * FROM impact_stories WHERE slug=? AND status='published' LIMIT 1", 's', [$slug]);

if (!$story) {
    http_response_code(404);
    $page_title = 'Not Found'; $active_nav = 'impact';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container section text-center"><h2>Story not found</h2>
          <a href="'.base_url('impact-stories.php').'" class="btn-pine mt-3">Back to Impact Stories</a></div>';
    require_once __DIR__ . '/includes/footer.php'; exit;
}

$page_title = $story['title'];
$active_nav = 'impact';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?= clean($story['category']) ?></span>
    <h1><?= clean($story['title']) ?></h1>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div style="border-radius:14px;overflow:hidden;height:340px;margin-bottom:32px">
          <img src="<?= upload_url('stories', $story['image']) ?>"
               alt="<?= clean($story['title']) ?>"
               style="width:100%;height:100%;object-fit:cover"
               onerror="this.src='https://images.unsplash.com/photo-1488521787991-ed7bbaae773c?w=900&q=80'">
        </div>
        <p class="lead" style="color:var(--muted);font-size:1.08rem"><?= clean($story['summary']) ?></p>
        <p style="margin-top:14px"><?= nl2br(clean($story['content'])) ?></p>
        <a href="<?= base_url('impact-stories.php') ?>" class="c-link mt-3 d-inline-flex"><i class="fas fa-arrow-left"></i> Back to all stories</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
