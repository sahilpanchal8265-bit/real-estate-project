<?php
require_once __DIR__ . '/config.php';
admin_required();
$page_title = 'Contact Messages';
$current_page = basename(__FILE__);
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS contact_messages (message_id INT AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL, phone VARCHAR(30) NOT NULL, subject VARCHAR(255) NULL, message TEXT NULL, status VARCHAR(30) NOT NULL DEFAULT 'new', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
$q = mysqli_query($conn, 'SELECT * FROM contact_messages ORDER BY message_id DESC LIMIT 100');
require 'header.php';
?>
<div class="mb-4">
    <div class="eyebrow">Inbox</div>
    <h1 class="page-title">Contact Messages</h1>
    <div class="muted">Review messages sent from the public contact form.</div>
</div>
<div class="panel table-responsive">
    <table class="table align-middle">
        <thead><tr><th>Sender</th><th>Contact</th><th>Subject</th><th>Message</th><th>Received</th></tr></thead>
        <tbody>
        <?php if ($q && mysqli_num_rows($q)): while ($row = mysqli_fetch_assoc($q)): ?>
            <tr>
                <td><strong><?= e($row['name']) ?></strong></td>
                <td><?= e($row['email']) ?><br><small class="muted"><?= e($row['phone']) ?></small></td>
                <td><?= e($row['subject'] ?: 'General enquiry') ?></td>
                <td style="min-width:260px;white-space:normal;line-height:1.5"><?= e($row['message'] ?: '-') ?></td>
                <td><?= e(date('d M Y, h:i A', strtotime($row['created_at']))) ?></td>
            </tr>
        <?php endwhile; else: ?>
            <tr><td colspan="5" class="text-center py-5 muted">No contact messages found.</td></tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>
<?php require 'footer.php'; ?>
