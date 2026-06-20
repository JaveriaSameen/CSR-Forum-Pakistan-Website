<?php
require_once __DIR__ . '/includes/functions.php';

$slug    = $_GET['slug'] ?? '';
$program = db_fetch_one("SELECT * FROM programs WHERE slug=? AND status='published' LIMIT 1", 's', [$slug]);

if (!$program) {
    http_response_code(404);
    $page_title = 'Not Found'; $active_nav = 'programs';
    require_once __DIR__ . '/includes/header.php';
    echo '<div class="container section text-center"><h2>Program not found</h2>
          <p class="text-muted-c">It may have been removed or unpublished.</p>
          <a href="'.base_url('programs.php').'" class="btn-pine mt-3">Back to Programs</a></div>';
    require_once __DIR__ . '/includes/footer.php'; exit;
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    verify_csrf();
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $msg   = trim($_POST['message'] ?? '');
    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Please enter a valid name and email address.');
    } else {
        db_execute(
            'INSERT INTO program_registrations (program_id,full_name,email,phone,message) VALUES (?,?,?,?,?)',
            'issss', [$program['id'], $name, $email, $phone, $msg]
        );
        set_flash('success', 'Registration submitted! Our team will contact you soon.');
    }
    redirect(base_url('program-detail.php?slug='.urlencode($slug)));
}

$page_title = $program['title'];
$active_nav = 'programs';
require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Program</span>
    <h1><?= clean($program['title']) ?></h1>
    <p><?= clean($program['summary']) ?></p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5">

      <!-- Left: content -->
      <div class="col-lg-7">
        <div style="border-radius:12px;overflow:hidden;height:280px;margin-bottom:32px">
          <img src="<?= upload_url('programs', $program['image']) ?>"
               alt="<?= clean($program['title']) ?>"
               style="width:100%;height:100%;object-fit:cover"
               onerror="this.src='https://images.unsplash.com/photo-1523050854058-8df90110c9f1?w=900&q=80'">
        </div>

        <h3>Overview</h3>
        <p style="margin-top:10px"><?= nl2br(clean($program['overview'])) ?></p>

        <h3 class="mt-4">Objectives</h3>
        <ul class="mt-2" style="padding-left:20px;color:var(--muted)">
          <?php foreach (explode("\n", $program['objectives']) as $obj):
            $obj = trim($obj); if (!$obj) continue; ?>
          <li class="mb-1"><?= clean($obj) ?></li>
          <?php endforeach; ?>
        </ul>

        <?php if ($program['target_audience']): ?>
        <div class="mt-4">
          <h3>Who is this for?</h3>
          <span class="chip mt-2"><i class="fas fa-users me-1"></i><?= clean($program['target_audience']) ?></span>
        </div>
        <?php endif; ?>

        <?php if ($program['impact']): ?>
        <div class="info-card mt-4" style="border-left:3px solid var(--clay)">
          <h4 class="mb-2" style="font-size:.95rem">Impact so far</h4>
          <p class="mb-0"><?= nl2br(clean($program['impact'])) ?></p>
        </div>
        <?php endif; ?>
      </div>

      <!-- Right: registration -->
      <div class="col-lg-5">
        <div class="info-card" style="position:sticky;top:90px">
          <?php if ($program['registration_open']): ?>
            <h3 class="mb-1">Join this Program</h3>
            <p style="color:var(--muted);font-size:.88rem;margin-bottom:20px">Fill in your details and our team will follow up within 48 hours.</p>
            <form method="post" data-loading="Submitting…">
              <?= csrf_field() ?>
              <input type="hidden" name="register" value="1">
              <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="mb-3">
                <label class="form-label">Phone <span style="font-weight:400;color:var(--muted)">(optional)</span></label>
                <input type="text" name="phone" class="form-control">
              </div>
              <div class="mb-3">
                <label class="form-label">Why do you want to join?</label>
                <textarea name="message" rows="3" class="form-control"></textarea>
              </div>
              <button type="submit" class="btn-clay w-100" style="width:100%;text-align:center">Submit Registration</button>
            </form>
          <?php else: ?>
            <h3 class="mb-2">Registration Closed</h3>
            <p style="color:var(--muted)">This program isn't currently accepting applications. Explore other open programs or get in touch.</p>
            <a href="<?= base_url('programs.php') ?>" class="btn-ol-pine" style="display:block;text-align:center;margin-top:12px">Other Programs</a>
            <a href="<?= base_url('contact.php') ?>" class="btn-pine" style="display:block;text-align:center;margin-top:10px">Contact Us</a>
          <?php endif; ?>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
