<?php
require_once __DIR__ . '/config.php';
dashboard_access_required();
$page_title = 'User Feedback';
$current_page = basename(__FILE__);
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_feedback (feedback_id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, rating TINYINT NOT NULL, message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$q = mysqli_query($conn, "SELECT f.*, u.name, u.email FROM user_feedback f LEFT JOIN users u ON u.user_id = f.user_id ORDER BY f.feedback_id DESC LIMIT 100");
require 'header.php';
?>
<style>
.feedback-inbox{display:grid;gap:14px}.feedback-item{display:grid;grid-template-columns:190px 1fr auto;gap:22px;align-items:center;padding:21px;border:1px solid #e1ebe9;border-radius:14px;background:#fff;box-shadow:0 8px 20px rgba(16,42,67,.045)}.feedback-user strong{display:block;color:#193247;font-size:14px}.feedback-user span,.feedback-date{display:block;margin-top:4px;color:#718492;font-size:12px}.feedback-stars{color:#d9a441;letter-spacing:2px;font-size:15px}.feedback-message{margin:0;color:#465d6b;font-size:14px;line-height:1.6}.feedback-date{text-align:right;white-space:nowrap}@media(max-width:700px){.feedback-item{grid-template-columns:1fr;gap:10px}.feedback-date{text-align:left}}
</style>
<div class="mb-4"><div class="eyebrow">Customer voice</div><h1 class="page-title">User Feedback</h1><div class="muted">Review ratings and comments shared by REALTY users.</div></div>
<div class="feedback-inbox">
<?php if ($q && mysqli_num_rows($q)): while ($row = mysqli_fetch_assoc($q)): ?>
    <article class="feedback-item">
        <div class="feedback-user"><strong><?= e($row['name'] ?: 'Unknown user') ?></strong><span><?= e($row['email'] ?: '-') ?></span></div>
        <div><div class="feedback-stars" aria-label="<?= e($row['rating']) ?> out of 5 stars"><?php echo str_repeat('★', (int) $row['rating']) . str_repeat('☆', 5 - (int) $row['rating']); ?></div><p class="feedback-message"><?= e($row['message']) ?></p></div>
        <div class="feedback-date"><?= e(date('d M Y, h:i A', strtotime($row['created_at']))) ?></div>
    </article>
<?php endwhile; else: ?>
    <div class="panel text-center py-5 muted">No user feedback received yet.</div>
<?php endif; ?>
</div>
<?php require 'footer.php'; ?>
