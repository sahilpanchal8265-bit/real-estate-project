<?php
require_once __DIR__ . '/config.php';
admin_required();
$id = (int) ($_POST['property_id'] ?? $_GET['property_id'] ?? 0);
if ($id <= 0) {
    header('Location: properties.php');
    exit;
}
$files = [];
$q = mysqli_prepare($conn, "SELECT image FROM property_images WHERE property_id=?");
mysqli_stmt_bind_param($q, 'i', $id);
mysqli_stmt_execute($q);
$r = mysqli_stmt_get_result($q);
while ($x = mysqli_fetch_assoc($r))
    $files[] = $x['image'];
mysqli_stmt_close($q);
$s = mysqli_prepare($conn, "DELETE FROM properties WHERE property_id=?");
mysqli_stmt_bind_param($s, 'i', $id);
$ok = mysqli_stmt_execute($s);
$err = mysqli_stmt_error($s);
mysqli_stmt_close($s);
if ($ok)
    foreach ($files as $f) {
        $path = __DIR__ . '/' . $f;
        if (is_file($path))
            @unlink($path);
    }
header('Location: properties.php?deleted=' . ($ok ? '1' : '0') . '&error=' . urlencode($err));
exit;