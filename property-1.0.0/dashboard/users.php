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
$page_title="Users";
$current_page = basename(__FILE__);
require "header.php";
$q = mysqli_query($conn, "SELECT * FROM users WHERE role != 'admin'");
?>
<div class="mb-4">
    <div class="eyebrow">Management</div>
    <h1 class="page-title">Users</h1>
    <div class="muted">View and manage registered property platform users.</div>
</div>
<div class="panel">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Mobile</th>
                    <th>Joined</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if($q && mysqli_num_rows($q)): while($r=mysqli_fetch_assoc($q)): ?><tr>
                    <td><strong><?=e($r['name'])?></strong></td>
                    <td><?=e($r['email'])?></td>
                    <td><?=e($r['mobile'])?></td>
                    <td><?=e(date('d M Y',strtotime($r['signup_at'])))?></td>
                    <td><span class="badge-status active-b">Active</span></td>
                </tr><?php endwhile; else: ?><tr>
                    <td colspan="5" class="text-center py-5 muted">No users found.</td>
                </tr><?php endif; ?></tbody>
        </table>
    </div>
</div>
<?php require "footer.php"; ?>