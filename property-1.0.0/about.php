<?php
session_start();
$base = '';
$page_title = 'About Us | REALTY';
require_once __DIR__ . '/connection.php';

function about_escape($value) {
  return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$feedback_result = @mysqli_query($conn, "SELECT f.rating, f.message, u.name FROM user_feedback f LEFT JOIN users u ON u.user_id = f.user_id ORDER BY f.created_at DESC LIMIT 6");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/partials/head.php'; ?>
<style>
.about-feedback-section{background:linear-gradient(135deg,#f3f9f7,#fffaf1)}.about-feedback-grid{display:grid;grid-template-columns:repeat(3,1fr);gap:20px}.about-feedback-card{padding:24px;border:1px solid #dfebe8;border-radius:15px;background:#fff;box-shadow:0 12px 28px rgba(16,42,67,.06)}.about-feedback-stars{margin-bottom:14px;color:#d9a441;letter-spacing:2px;font-size:14px}.about-feedback-card p{min-height:82px;margin:0 0 18px;color:#526878;font-size:14px;line-height:1.7}.about-feedback-card strong{color:#174a63;font-size:13px}.about-feedback-empty{display:flex;justify-content:center;align-items:center;gap:10px;padding:32px;border:1px dashed #cbdedb;border-radius:12px;color:#718492}.about-feedback-empty i{color:#c1843d;font-size:20px}@media(max-width:800px){.about-feedback-grid{grid-template-columns:1fr 1fr}}@media(max-width:560px){.about-feedback-grid{grid-template-columns:1fr}.about-feedback-card p{min-height:auto}}
</style>
</head>
<body>
<?php include __DIR__ . '/partials/nav.php'; ?>

<section class="page-hero">
  <div class="container">
    <h1>About REALTY</h1>
    <ul class="breadcrumb"><li><a href="index.php">Home</a></li><li>About</li></ul>
  </div>
</section>

<section class="section">
  <div class="container" style="max-width:900px;text-align:center;">
    <div class="eyebrow" style="margin-bottom:14px;">Our Story</div>
    <h2 style="font-size:30px;margin-bottom:20px;">Making property discovery simple, beautiful and trustworthy.</h2>
    <p style="color:var(--muted);font-size:15.5px;line-height:1.85;">REALTY was built to remove the guesswork from buying, renting and leasing property. Every listing on our platform is verified, every price is transparent, and every step — from search to site visit to closing — is designed around the way people actually shop for a home.</p>
  </div>
</section>

<section class="section" style="background:var(--bg-soft);">
  <div class="container">
    <div class="why-grid">
      <div class="why-card"><div class="why-icon"><i class="fa-solid fa-shield-halved"></i></div><h3>Verified Listings</h3><p>Every property is presented with trustworthy information.</p></div>
      <div class="why-card"><div class="why-icon"><i class="fa-solid fa-map-location-dot"></i></div><h3>Prime Locations</h3><p>Discover properties in desirable locations.</p></div>
      <div class="why-card"><div class="why-icon"><i class="fa-solid fa-user-tie"></i></div><h3>Trusted Agents</h3><p>Connect with professional property experts.</p></div>
      <div class="why-card"><div class="why-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div><h3>Simple Experience</h3><p>Search and explore properties without complexity.</p></div>
    </div>
  </div>
</section>

<section class="section about-feedback-section">
  <div class="container">
    <div class="section-head">
      <div class="eyebrow">User Feedback</div>
      <h2>Experiences that feel like home</h2>
      <p>See what people are saying about their REALTY journey.</p>
    </div>
    <?php if ($feedback_result && mysqli_num_rows($feedback_result) > 0): ?>
      <div class="about-feedback-grid">
        <?php while ($feedback = mysqli_fetch_assoc($feedback_result)): ?>
          <article class="about-feedback-card">
            <div class="about-feedback-stars" aria-label="<?= about_escape($feedback['rating']) ?> out of 5 stars"><?php echo str_repeat('★', (int) $feedback['rating']) . str_repeat('☆', 5 - (int) $feedback['rating']); ?></div>
            <p>“<?= about_escape($feedback['message']) ?>”</p>
            <strong><?= about_escape($feedback['name'] ?: 'REALTY user') ?></strong>
          </article>
        <?php endwhile; ?>
      </div>
    <?php else: ?>
      <div class="about-feedback-empty"><i class="fa-regular fa-comment-dots"></i><span>User experiences will appear here soon.</span></div>
    <?php endif; ?>
  </div>
</section>

<section class="container" style="padding-bottom:100px;">
  <div class="cta-band">
    <h2>Ready to Find Your Next Property?</h2>
    <p>Explore thousands of properties and discover a place that feels like home.</p>
    <div class="cta-btns">
      <a href="properties.php" class="btn btn-primary" style="background:var(--sky);">Explore Properties</a>
      <a href="contact.php" class="btn btn-outline">Talk to Us</a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
