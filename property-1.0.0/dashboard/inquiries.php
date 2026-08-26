<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

require_once __DIR__ . '/config.php';
?>

<?php
$page_title = "Inquiries";
$current_page = basename(__FILE__);

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_action'])) {
    $booking_id = (int) ($_POST['booking_id'] ?? 0);
    $booking_action = $_POST['booking_action'];
    $new_status = $booking_action === 'accept' ? 'accepted' : ($booking_action === 'reject' ? 'rejected' : ($booking_action === 'bought' ? 'bought' : ($booking_action === 'not_bought' ? 'not_bought' : '')));

    if ($booking_id > 0 && $booking_action === 'delete') {
        $delete_stmt = mysqli_prepare($conn, "DELETE FROM property_bookings WHERE booking_id = ?");
        mysqli_stmt_bind_param($delete_stmt, 'i', $booking_id);
        mysqli_stmt_execute($delete_stmt);
        mysqli_stmt_close($delete_stmt);
        header('Location: inquiries.php?updated=deleted');
        exit();
    }

    if ($booking_id > 0 && $new_status !== '') {
        $allowed_previous_status = in_array($booking_action, ['bought', 'not_bought'], true) ? 'accepted' : 'pending';
        $status_stmt = mysqli_prepare($conn, "UPDATE property_bookings SET booking_status = ? WHERE booking_id = ? AND booking_status = ?");
        mysqli_stmt_bind_param($status_stmt, 'sis', $new_status, $booking_id, $allowed_previous_status);
        mysqli_stmt_execute($status_stmt);
        mysqli_stmt_close($status_stmt);
    }

    header('Location: inquiries.php?updated=' . urlencode($new_status));
    exit();
}

require "header.php";
$q = mysqli_query($conn, "SELECT * FROM property_bookings ORDER BY booking_id DESC LIMIT 100");
?>
<style>
.inquiry-actions{display:flex;align-items:center;gap:6px;min-width:142px}.inquiry-actions form{margin:0}.inquiry-actions .btn{display:inline-flex;align-items:center;justify-content:center;gap:5px;min-height:31px;border-radius:8px;padding:6px 9px;font-size:11px;font-weight:700;white-space:nowrap}.inquiry-accept{background:linear-gradient(135deg,#16834b,#22a06b);color:#fff;box-shadow:0 5px 12px rgba(34,160,107,.18)}.inquiry-accept:hover{background:#126b3e;color:#fff;transform:translateY(-1px)}.inquiry-reject{background:#fff5f5;border:1px solid #f3b8be;color:#c93545}.inquiry-reject:hover{background:#ffecee;color:#a92332}.inquiry-delete{width:31px;border:1px solid #e4e9ef;background:#fff;color:#718492}.inquiry-delete:hover{border-color:#e4a9b0;background:#fff0f2;color:#c93545}.inquiry-actions:has(.inquiry-accept){flex-wrap:wrap}.inquiry-actions:has(.inquiry-accept) .inquiry-delete{margin-left:2px}
.inquiry-bought{background:#e7f7ee;border:1px solid #bce5cc;color:#14733f}.inquiry-bought:hover{background:#d2f0de;color:#0e5b31}.inquiry-not-bought{background:#f7f9fb;border:1px solid #dbe3ea;color:#5e7180}.inquiry-not-bought:hover{background:#eef2f5;color:#344b5c}
@media(max-width:1100px){.inquiry-actions{min-width:110px;flex-wrap:wrap}.inquiry-actions .btn{font-size:10px;padding:5px 7px}}
</style>
<div class="mb-4">
    <div class="eyebrow">Leads</div>
    <h1 class="page-title">Property Inquiries</h1>
    <div class="muted">Review property booking requests and scheduled visits from users.</div>
</div>
<?php if (isset($_GET['updated'])): ?><div class="alert alert-success">Visit <?php echo e($_GET['updated']); ?> successfully.</div><?php endif; ?>
<div class="panel">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Booking</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Property</th>
                    <th>Visit Day</th>
                    <th>Visit Date</th>
                    <th>Time</th>
                    <th>Status</th>
                    <th>Manage</th>
                    <th>Submitted</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($q && mysqli_num_rows($q)):
                    while ($r = mysqli_fetch_assoc($q)): ?>
                        <tr>
                            <td><strong>#<?= e($r['booking_id']) ?></strong></td>
                            <td><?= e($r['buyer_name']) ?></td>
                            <td><?= e($r['buyer_email']) ?></td>
                            <td><?= e($r['property_name']) ?><br><small class="muted">#<?= e($r['property_id']) ?></small></td>
                            <td><?= e($r['booking_day']) ?></td>
                            <td><?= e(date('d M Y', strtotime($r['booking_date']))) ?></td>
                            <td><?= e(date('h:i A', strtotime($r['booking_time']))) ?></td>
                            <td><span class="badge text-bg-<?= $r['booking_status'] === 'accepted' || $r['booking_status'] === 'bought' ? 'success' : ($r['booking_status'] === 'rejected' || $r['booking_status'] === 'cancelled' || $r['booking_status'] === 'not_bought' ? 'danger' : 'warning') ?>"><?= e($r['booking_status'] === 'not_bought' ? 'Not Bought' : ucfirst($r['booking_status'])) ?></span></td>
                            <td>
                                <div class="inquiry-actions">
                                    <?php if ($r['booking_status'] === 'pending'): ?>
                                        <form method="post"><input type="hidden" name="booking_id" value="<?= e($r['booking_id']) ?>"><button type="submit" name="booking_action" value="accept" class="btn inquiry-accept"><i class="bi bi-check-lg"></i> Accept</button></form>
                                        <form method="post"><input type="hidden" name="booking_id" value="<?= e($r['booking_id']) ?>"><button type="submit" name="booking_action" value="reject" class="btn inquiry-reject"><i class="bi bi-x-lg"></i> Reject</button></form>
                                    <?php elseif ($r['booking_status'] === 'accepted'): ?>
                                        <form method="post"><input type="hidden" name="booking_id" value="<?= e($r['booking_id']) ?>"><button type="submit" name="booking_action" value="bought" class="btn inquiry-bought"><i class="bi bi-bag-check"></i> Bought</button></form>
                                        <form method="post"><input type="hidden" name="booking_id" value="<?= e($r['booking_id']) ?>"><button type="submit" name="booking_action" value="not_bought" class="btn inquiry-not-bought"><i class="bi bi-arrow-counterclockwise"></i> Not Bought</button></form>
                                    <?php endif; ?>
                                    <form method="post" onsubmit="return confirm('Delete this visit request permanently?');"><input type="hidden" name="booking_id" value="<?= e($r['booking_id']) ?>"><button type="submit" name="booking_action" value="delete" class="btn inquiry-delete" aria-label="Delete booking <?= e($r['booking_id']) ?>" title="Delete booking"><i class="bi bi-trash3"></i></button></form>
                                </div>
                            </td>
                            <td><?= e(date('d M Y', strtotime($r['created_at']))) ?></td>
                        </tr><?php endwhile; else: ?>
                    <tr>
                        <td colspan="10" class="text-center py-5 muted">No booking inquiries found.</td>
                    </tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require "footer.php"; ?>