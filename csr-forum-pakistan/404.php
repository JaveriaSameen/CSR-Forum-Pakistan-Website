<?php
require_once __DIR__ . '/includes/functions.php';
http_response_code(404);
$page_title = 'Page Not Found';
$active_nav = '';
require_once __DIR__ . '/includes/header.php';
?>
<section class="section text-center">
  <div class="container">
    <h1 style="font-size:5rem;color:var(--clay)">404</h1>
    <h2 class="sec-title">Page not found</h2>
    <p class="sec-sub mx-auto mb-4">The page you're looking for doesn't exist or may have been moved.</p>
    <a href="<?= base_url('index.php') ?>" class="btn-pine">Back to Home</a>
  </div>
</section>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
