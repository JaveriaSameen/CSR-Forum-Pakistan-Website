<?php
/**
 * Before including, set:
 *   $page_title  (string)
 *   $active_nav  (string)  e.g. 'home','about','programs','initiatives',
 *                          'impact','news','partners','resources','contact','get-involved'
 */
if (!isset($conn)) {
    require_once __DIR__ . '/../config/db.php';
    require_once __DIR__ . '/functions.php';
}
$active_nav = $active_nav ?? '';
$flash = get_flash();
$site_name = get_setting('site_name', SITE_NAME);

function is_active($key) {
    global $active_nav;
    return $active_nav === $key ? 'active-link' : '';
}
function in_active(array $keys) {
    global $active_nav;
    return in_array($active_nav, $keys, true) ? 'active-link' : '';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= clean($page_title ?? '') . ($page_title ? ' | ' : '') . clean($site_name) ?></title>
  <meta name="description" content="<?= clean($page_description ?? get_setting('site_tagline')) ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>

<nav class="navbar navbar-expand-lg site-nav">
  <div class="container">
    <a class="navbar-brand" href="<?= base_url('index.php') ?>">
      <span class="brand-mark"><i class="fas fa-seedling"></i></span>
      <?= clean($site_name) ?>
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#siteNav" aria-controls="siteNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="siteNav">
      <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
        <li class="nav-item"><a class="nav-link <?= is_active('home') ?>" href="<?= base_url('index.php') ?>">Home</a></li>
        <li class="nav-item"><a class="nav-link <?= is_active('about') ?>" href="<?= base_url('about.php') ?>">About</a></li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= in_active(['programs','initiatives']) ?>" href="#" data-bs-toggle="dropdown">Programs</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= base_url('programs.php') ?>">Programs</a></li>
            <li><a class="dropdown-item" href="<?= base_url('csr-initiatives.php') ?>">CSR Initiatives</a></li>
          </ul>
        </li>

        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle <?= in_active(['impact','news']) ?>" href="#" data-bs-toggle="dropdown">Impact</a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="<?= base_url('impact-stories.php') ?>">Impact Stories</a></li>
            <li><a class="dropdown-item" href="<?= base_url('news.php') ?>">News &amp; Updates</a></li>
          </ul>
        </li>

        <li class="nav-item"><a class="nav-link <?= is_active('partners') ?>" href="<?= base_url('partners.php') ?>">Partners</a></li>
        <li class="nav-item"><a class="nav-link <?= is_active('resources') ?>" href="<?= base_url('resources.php') ?>">Resources</a></li>
        <li class="nav-item"><a class="nav-link <?= is_active('contact') ?>" href="<?= base_url('contact.php') ?>">Contact</a></li>
        <li class="nav-item ms-lg-2 mt-2 mt-lg-0">
          <a class="nav-link btn-cta-nav <?= is_active('get-involved') ?>" href="<?= base_url('get-involved.php') ?>">Get Involved</a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<?php if ($flash): ?>
<div class="container mt-3">
  <div class="alert alert-<?= $flash['type'] === 'error' ? 'danger' : clean($flash['type']) ?> alert-dismissible fade show alert-flash" role="alert">
    <?= clean($flash['message']) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  </div>
</div>
<?php endif; ?>
