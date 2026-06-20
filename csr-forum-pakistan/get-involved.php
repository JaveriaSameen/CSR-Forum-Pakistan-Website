<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Get Involved';
$active_nav = 'get-involved';

$valid = ['volunteer','youth_program','internship','partnership','donation'];
$selected = $_GET['interest'] ?? 'volunteer';
if (!in_array($selected, $valid, true)) { $selected = 'volunteer'; }

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_involve'])) {
    verify_csrf();
    $name  = trim($_POST['full_name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $area  = $_POST['interest_area'] ?? 'volunteer';
    $msg   = trim($_POST['message'] ?? '');
    if (!in_array($area, $valid, true)) { $area = 'volunteer'; }

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash('error', 'Please enter a valid name and email address.');
    } else {
        db_execute(
            'INSERT INTO get_involved_submissions (full_name,email,phone,interest_area,message) VALUES (?,?,?,?,?)',
            'sssss', [$name, $email, $phone, $area, $msg]
        );
        set_flash('success', 'Thank you! Your interest has been recorded — our team will reach out shortly.');
    }
    redirect(base_url('get-involved.php'));
}

require_once __DIR__ . '/includes/header.php';

$options = [
    'volunteer'     => ['fa-hand-holding-heart',  'Volunteer',        'Join hands-on community service and field projects.'],
    'youth_program' => ['fa-graduation-cap',       'Youth Programs',   'Build leadership skills through LeadSIP, CSLP, and more.'],
    'internship'    => ['fa-briefcase',            'Internships',      'Gain hands-on experience working on real CSR projects.'],
    'partnership'   => ['fa-handshake',            'Partnerships',     'Partner your organization with our network and programs.'],
    'donation'      => ['fa-hand-holding-dollar',  'Donate / Sponsor', 'Support programs financially or through in-kind sponsorship.'],
];
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Get Involved</span>
    <h1>There's a place for you in this forum</h1>
    <p>Volunteer, intern, partner, or support our work — tell us how you'd like to get involved.</p>
  </div>
</section>

<section class="section">
  <div class="container">

    <div class="row g-3 mb-5">
      <?php foreach ($options as $key => $opt): $active = $selected === $key; ?>
      <div class="col-6 col-md-4 col-lg">
        <a href="<?= base_url('get-involved.php?interest='.$key) ?>" style="text-decoration:none">
          <div class="info-card text-center h-100" style="<?= $active ? 'border-color:var(--pine);box-shadow:0 12px 32px rgba(26,36,32,.09)' : '' ?>">
            <i class="fas <?= $opt[0] ?> mb-2" style="font-size:1.5rem;color:var(--clay)"></i>
            <h3 style="font-size:.96rem;margin-bottom:4px"><?= $opt[1] ?></h3>
            <p style="font-size:.8rem;color:var(--muted);margin:0"><?= $opt[2] ?></p>
          </div>
        </a>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="row justify-content-center">
      <div class="col-lg-7">
        <div class="info-card">
          <h3 class="mb-1">Tell us how you'd like to help</h3>
          <p style="color:var(--muted);font-size:.9rem;margin-bottom:24px">
            Selected interest: <strong style="color:var(--pine)"><?= clean($options[$selected][1]) ?></strong>
          </p>
          <form method="post" data-loading="Submitting…">
            <?= csrf_field() ?>
            <input type="hidden" name="submit_involve" value="1">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Phone</label>
                <input type="text" name="phone" class="form-control">
              </div>
              <div class="col-md-6">
                <label class="form-label">I'm interested in</label>
                <select name="interest_area" class="form-select">
                  <?php foreach ($options as $key => $opt): ?>
                  <option value="<?= $key ?>" <?= $selected === $key ? 'selected' : '' ?>><?= clean($opt[1]) ?></option>
                  <?php endforeach; ?>
                </select>
              </div>
              <div class="col-12">
                <label class="form-label">Message</label>
                <textarea name="message" rows="4" class="form-control" placeholder="Tell us a bit about yourself and how you'd like to contribute..."></textarea>
              </div>
            </div>
            <button type="submit" class="btn-clay mt-4" style="width:100%;text-align:center">Submit</button>
          </form>
        </div>
      </div>
    </div>

  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
