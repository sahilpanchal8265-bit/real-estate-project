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
?>

<?php
$page_title = "Agents";
$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_agent'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($name === '' || $email === '' || $mobile === '' || strlen($password) < 6) {
        $message = 'Enter all agent details. Password must be at least 6 characters.';
        $message_type = 'danger';
    } else {
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, mobile, password, role) VALUES (?, ?, ?, ?, 'agent')");
        mysqli_stmt_bind_param($stmt, 'ssss', $name, $email, $mobile, $hashed_password);
        if (mysqli_stmt_execute($stmt)) {
            $message = 'Agent account created successfully.';
            $message_type = 'success';
        } else {
            $message = mysqli_errno($conn) === 1062
                ? 'That email or mobile number is already registered.'
                : 'Unable to create the agent account.';
            $message_type = 'danger';
        }
        mysqli_stmt_close($stmt);
    }
}

require "header.php";
$q = mysqli_query($conn, "SELECT u.user_id, u.name, u.email, u.mobile, COUNT(p.property_id) AS property_count
    FROM users u
    LEFT JOIN properties p ON p.user_id = u.user_id
    WHERE u.role = 'agent'
    GROUP BY u.user_id, u.name, u.email, u.mobile
    ORDER BY u.user_id DESC
    LIMIT 100");
?>
<div class="mb-4">
    <div class="eyebrow">Team</div>
    <h1 class="page-title">Property Agents</h1>
    <div class="muted">Manage the people representing your property listings.</div>
</div>
<?php if ($message): ?><div class="alert alert-<?= e($message_type) ?>"><?= e($message) ?></div><?php endif; ?>
<div class="panel mb-4">
    <div class="panel-title mb-3">Add an agent</div>
    <form method="post" class="row g-3">
        <div class="col-md-3"><label class="form-label">Full name</label><input class="form-control" type="text" name="name" required></div>
        <div class="col-md-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" required></div>
        <div class="col-md-2"><label class="form-label">Mobile</label><input class="form-control" type="text" name="mobile" required></div>
        <div class="col-md-2"><label class="form-label">Password</label><input class="form-control" type="password" name="password" minlength="6" required></div>
        <div class="col-md-2 d-flex align-items-end"><button type="submit" name="add_agent" class="btn btn-dark w-100"><i class="bi bi-person-plus-fill me-1"></i>Add Agent</button></div>
    </form>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Agent</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Properties</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if ($q && mysqli_num_rows($q)):
                    while ($r = mysqli_fetch_assoc($q)): ?>
                        <tr>
                            <td><strong><?= e($r['name'] ?? '-') ?></strong></td>
                            <td><?= e($r['email'] ?? '-') ?></td>
                            <td><?= e($r['mobile'] ?? $r['phone'] ?? '-') ?></td>
                            <td><?= e($r['property_count'] ?? 0) ?></td>
                            <td><span class="badge-status active-b">Active</span></td>
                        </tr><?php endwhile; else: ?>
                    <tr>
                        <td colspan="5" class="text-center py-5 muted">No agents found.</td>
                    </tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php require "footer.php"; ?>