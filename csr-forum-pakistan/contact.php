<?php
require_once __DIR__ . '/includes/functions.php';

$page_title = 'Contact Us';
$active_nav = 'contact';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_message'])) {
    verify_csrf();
    $name    = trim($_POST['full_name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $msg     = trim($_POST['message'] ?? '');

    if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$msg) {
        set_flash('error', 'Please fill in your name, a valid email, and a message.');
    } else {
        db_execute(
            'INSERT INTO contact_messages (full_name,email,subject,message) VALUES (?,?,?,?)',
            'ssss', [$name, $email, $subject, $msg]
        );
        set_flash('success', 'Your message has been sent. We will get back to you soon!');
    }
    redirect(base_url('contact.php'));
}

require_once __DIR__ . '/includes/header.php';
?>

<section class="page-hero">
  <div class="container">
    <span class="eyebrow">Contact Us</span>
    <h1>Let's start a conversation</h1>
    <p>Questions about partnering, volunteering, or our programs? Reach out and we'll respond shortly.</p>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="row g-5">

      <div class="col-lg-7">
        <div class="info-card">
          <h3 class="mb-3">Send us a message</h3>
          <form method="post" data-loading="Sending…">
            <?= csrf_field() ?>
            <input type="hidden" name="send_message" value="1">
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label">Full Name</label>
                <input type="text" name="full_name" class="form-control" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" required>
              </div>
              <div class="col-12">
                <label class="form-label">Subject</label>
                <input type="text" name="subject" class="form-control">
              </div>
              <div class="col-12">
                <label class="form-label">Message</label>
                <textarea name="message" rows="5" class="form-control" required></textarea>
              </div>
            </div>
            <button type="submit" class="btn-clay mt-4">Send Message</button>
          </form>
        </div>
      </div>

      <div class="col-lg-5">
        <div class="info-card mb-4">
          <h3 class="mb-3">Get in Touch</h3>
          <p class="mb-2"><i class="fas fa-envelope me-2 text-clay"></i><a href="mailto:<?= clean(get_setting('contact_email')) ?>"><?= clean(get_setting('contact_email')) ?></a></p>
          <p class="mb-2"><i class="fas fa-phone me-2 text-clay"></i><?= clean(get_setting('contact_phone')) ?></p>
          <p class="mb-0"><i class="fas fa-location-dot me-2 text-clay"></i><?= clean(get_setting('contact_address')) ?></p>
        </div>
        <div style="border-radius:14px;overflow:hidden;height:260px">
          <iframe
            src="https://www.google.com/maps?q=<?= urlencode(get_setting('contact_address','Karachi, Pakistan')) ?>&output=embed"
            width="100%" height="100%" style="border:0" loading="lazy"
            referrerpolicy="no-referrer-when-downgrade"
            title="CSR Forum Pakistan location"></iframe>
        </div>
      </div>

    </div>
  </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
