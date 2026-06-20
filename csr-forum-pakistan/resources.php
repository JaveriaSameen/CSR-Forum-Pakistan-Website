<?php
require_once __DIR__ . '/includes/functions.php';
$page_title = 'Resources';
$active_nav = 'resources';
$resources  = db_fetch_all('SELECT * FROM resources ORDER BY created_at DESC');

$icons = [
    'pdf' => 'fa-file-pdf', 'doc' => 'fa-file-word', 'docx' => 'fa-file-word',
    'xls' => 'fa-file-excel', 'xlsx' => 'fa-file-excel', 'ppt' => 'fa-file-powerpoint', 'pptx' => 'fa-file-powerpoint',
];
require_once __DIR__ . '/includes/header.php';
?>
<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Resources</span>
    <h1>Reports, guides &amp; downloads</h1>
    <p>CSR reports, toolkits, and reference material published by CSR Forum Pakistan.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-4">
      <?php foreach ($resources as $r): ?>
      <div class="col-md-6 col-lg-4">
        <div class="card-c">
          <div class="c-body">
            <i class="fas <?= $icons[$r['file_type']] ?? 'fa-file' ?> mb-3" style="font-size:1.7rem;color:var(--pine)"></i>
            <div class="c-tag"><?= clean($r['category']) ?></div>
            <h3><?= clean($r['title']) ?></h3>
            <p><?= clean($r['description']) ?></p>
            <a href="<?= upload_url('resources', $r['file_path']) ?>" target="_blank" class="c-link">Download <i class="fas fa-download"></i></a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
      <?php if (!$resources): ?>
        <p class="text-muted">No resources published yet. Add rows to the <code>resources</code> table (and drop matching files in <code>assets/uploads/resources/</code>) to populate this page.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
