<?php
session_start();
$base = '';
$page_title = 'Contact Us | REALTY';
require_once __DIR__ . '/connection.php';

$contact_success = false;
$contact_error = '';

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact_messages (message_id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL, phone VARCHAR(30) NOT NULL, subject VARCHAR(255) NULL, message TEXT NULL, status VARCHAR(30) NOT NULL DEFAULT 'new', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_contact'])) {
  $contact_name = trim($_POST['name'] ?? '');
  $contact_email = trim($_POST['email'] ?? '');
  $contact_phone = trim($_POST['phone'] ?? '');
  $contact_subject = trim($_POST['subject'] ?? '');
  $contact_message = trim($_POST['message'] ?? '');
  if ($contact_name === '' || !filter_var($contact_email, FILTER_VALIDATE_EMAIL) || $contact_phone === '') {
    $contact_error = 'Please enter your name, valid email, and phone number.';
  } else {
    $contact_stmt = mysqli_prepare($conn, 'INSERT INTO contact_messages (name, email, phone, subject, message) VALUES (?, ?, ?, ?, ?)');
    mysqli_stmt_bind_param($contact_stmt, 'sssss', $contact_name, $contact_email, $contact_phone, $contact_subject, $contact_message);
    $contact_success = mysqli_stmt_execute($contact_stmt);
    mysqli_stmt_close($contact_stmt);
    if (!$contact_success) {
      $contact_error = 'Your message could not be sent. Please try again.';
    }
  }
}

$property_id = (int) ($_GET['property_id'] ?? 0);
$property_name = trim($_GET['property'] ?? '');
$purchase_subject = $property_id > 0
  ? 'Purchase request for ' . ($property_name !== '' ? $property_name : 'Property #' . $property_id)
  : '';

if ($property_id > 0 && !isset($_SESSION['user_id'])) {
  $return_url = 'contact.php?property_id=' . $property_id . '&property=' . urlencode($property_name);
  header('Location: login.php?redirect=' . urlencode($return_url));
  exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/partials/head.php'; ?>
<style>
  .contact-map-wrap{max-width:1176px;margin:0 auto;padding:0 32px 90px}.contact-map{overflow:hidden;border:1px solid #dfeae8;border-radius:18px;background:#e8f1ef;box-shadow:0 16px 34px rgba(16,42,67,.08)}.contact-map iframe{display:block;width:100%;height:330px;border:0;filter:saturate(.82)}.contact-map-caption{display:flex;align-items:center;gap:10px;padding:15px 18px;background:#fff;color:#193247;font-size:13px;font-weight:700}.contact-map-caption i{color:#c1843d;font-size:16px}.contact-map-caption span{color:#718492;font-weight:500}@media(max-width:600px){.contact-map-wrap{padding:0 20px 65px}.contact-map iframe{height:260px}.contact-map-caption{align-items:flex-start;flex-direction:column;gap:4px}}
</style>
</head>
<body class="contact-page">
<?php include __DIR__ . '/partials/nav.php'; ?>

<section class="page-hero contact-hero">
  <div class="container">
    <h1>Get in Touch</h1>
    <ul class="breadcrumb"><li><a href="index.php">Home</a></li><li>Contact</li></ul>
  </div>
</section>

<section class="section">
  <div class="container">
    <div class="contact-grid">
      <div>
        <div class="eyebrow" style="margin-bottom:14px;">Contact Information</div>
        <h2 style="margin-bottom:20px;font-size:26px;">We'd love to hear from you</h2>
        <p style="color:var(--muted);line-height:1.8;margin-bottom:32px;">Whether you're buying, selling or renting — our team is here to help you every step of the way.</p>

        <div class="contact-info-card">
          <i class="fa-solid fa-location-dot"></i>
          <div><h4>Office Address</h4><p>Ahmedabad, Gujarat, India</p></div>
        </div>
        <div class="contact-info-card">
          <i class="fa-solid fa-phone"></i>
          <div><h4>Phone</h4><p>+91 98765 43210</p></div>
        </div>
        <div class="contact-info-card">
          <i class="fa-solid fa-envelope"></i>
          <div><h4>Email</h4><p>hello@realty.com</p></div>
        </div>
        <div class="contact-info-card">
          <i class="fa-solid fa-clock"></i>
          <div><h4>Working Hours</h4><p>Mon – Sat, 9:00 AM – 7:00 PM</p></div>
        </div>
      </div>

      <div class="auth-card contact-form-card">
        <?php if ($contact_success): ?><div class="form-msg success">Thanks, your message has been sent. Our team will contact you soon.</div><?php elseif ($contact_error): ?><div class="form-msg error"><?php echo htmlspecialchars($contact_error, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
        <form method="POST" action="contact.php">
          <?php if ($property_id > 0): ?>
            <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
          <?php endif; ?>
          <div class="form-group">
            <label for="c_name">Full Name</label>
            <input type="text" id="c_name" name="name" required placeholder="Your full name">
          </div>
          <div class="form-group">
            <label for="c_email">Email</label>
            <input type="email" id="c_email" name="email" required placeholder="you@example.com">
          </div>
          <div class="form-group">
            <label for="c_phone">Phone</label>
            <input type="text" id="c_phone" name="phone" required placeholder="Your phone number">
          </div>
          <div class="form-group">
            <label for="c_subject">Subject</label>
            <input type="text" id="c_subject" name="subject" value="<?php echo htmlspecialchars($purchase_subject, ENT_QUOTES, 'UTF-8'); ?>" placeholder="How can we help?">
          </div>
          <div class="form-group">
            <label for="c_message">Message</label>
            <textarea id="c_message" name="message" rows="5" placeholder="Tell us more..."></textarea>
          </div>
          <button type="submit" name="send_contact" class="btn btn-primary contact-submit"><i class="fa-solid fa-paper-plane"></i> Send Message</button>
        </form>
      </div>
    </div>
  </div>
</section>

<section class="contact-map-wrap" aria-label="Office location map">
  <div class="contact-map">
    <iframe title="REALTY office location in Ahmedabad" src="https://www.google.com/maps?q=Ahmedabad%2C%20Gujarat%2C%20India&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
    <div class="contact-map-caption"><i class="fa-solid fa-location-dot"></i><strong>REALTY Office</strong><span>Ahmedabad, Gujarat, India</span></div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
