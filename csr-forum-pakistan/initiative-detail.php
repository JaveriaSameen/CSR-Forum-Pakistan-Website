<?php
require_once __DIR__ . '/includes/functions.php';

$slug = $_GET['slug'] ?? '';
$item = db_fetch_one("SELECT * FROM csr_initiatives WHERE slug=? AND status='published' LIMIT 1", 's', [$slug]);

if (!$item) {
    http_response_code(404);
    $page_title = 'Not Found'; $active_nav = 'initiatives';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container section text-center"><h2>Initiative not found</h2>
          <a href="'.base_url('csr-initiatives.php').'" class="btn-pine mt-3">Back to CSR Initiatives</a></div>';
    require_once __DIR__ . '/includes/footer.php'; exit;
}

$page_title = $item['title'];
$active_nav = 'initiatives';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow"><?= clean($item['category']) ?></span>
    <h1><?= clean($item['title']) ?></h1>
    <p>By <?= clean($item['organization']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-9">
        <div style="border-radius:14px;overflow:hidden;height:340px;margin-bottom:32px">
          <img src="<?= upload_url('initiatives', $item['image']) ?>"
               alt="<?= clean($item['title']) ?>"
               style="width:100%;height:100%;object-fit:cover"
               onerror="this.src='https://images.unsplash.com/photo-1497435334941-8c899ee9e8e9?w=900&q=80'">
        </div>
        <p class="lead" style="color:var(--muted);font-size:1.08rem"><?= clean($item['summary']) ?></p>
        <p style="margin-top:14px"><?= nl2br(clean($item['description'])) ?></p>
        <a href="<?= base_url('csr-initiatives.php') ?>" class="c-link mt-3 d-inline-flex"><i class="fas fa-arrow-left"></i> Back to all initiatives</a>
      </div>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
