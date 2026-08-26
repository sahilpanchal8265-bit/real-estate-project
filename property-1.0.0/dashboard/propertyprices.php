<?php
require_once __DIR__ . '/config.php';
property_manager_required();
$property_id = (int) ($_GET['property_id'] ?? $_POST['property_id'] ?? 0);
if ($property_id > 0) {
    property_owner_required($conn, $property_id);
}
$message = '';
$type = '';
$p = mysqli_prepare($conn, "SELECT property_id,title FROM properties WHERE property_id=?");
mysqli_stmt_bind_param($p, 'i', $property_id);
mysqli_stmt_execute($p);
$property = mysqli_fetch_assoc(mysqli_stmt_get_result($p));
mysqli_stmt_close($p);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $property) {
    csrf_verify();
    $area = (float) ($_POST['area_sq_ft'] ?? 0);
    $pps = (float) ($_POST['price_per_sq_ft'] ?? 0);
    if ($area <= 0 || $pps < 0) {
        $message = 'Enter a valid area and price per sq ft.';
        $type = 'danger';
    } else {
        $s = mysqli_prepare($conn, "INSERT INTO property_prices(property_id,area_sq_ft,price_per_sq_ft) VALUES(?,?,?) ON DUPLICATE KEY UPDATE area_sq_ft=VALUES(area_sq_ft),price_per_sq_ft=VALUES(price_per_sq_ft)");
        mysqli_stmt_bind_param($s, 'idd', $property_id, $area, $pps);
        if (mysqli_stmt_execute($s)) {
            header('Location: properties.php?saved=1');
            exit;
        }
        $message = mysqli_stmt_error($s);
        $type = 'danger';
        mysqli_stmt_close($s);
    }
}
$price = [];
if ($property) {
    $pq = mysqli_prepare($conn, "SELECT * FROM property_prices WHERE property_id=?");
    mysqli_stmt_bind_param($pq, 'i', $property_id);
    mysqli_stmt_execute($pq);
    $price = mysqli_fetch_assoc(mysqli_stmt_get_result($pq)) ?: [];
    mysqli_stmt_close($pq);
}
$page_title = 'Property Prices';
$current_page = 'propertyprices.php';
$current_step = 5;
require 'header.php';
?>
<div class="mb-3">
    <div class="eyebrow">Step 5 of 5</div>
    <h1 class="page-title">Property Prices</h1>
    <div class="muted">Final pricing details for <?= e($property['title'] ?? 'property') ?>.</div>
</div><?php require 'property_progress.php'; ?><?php if ($message): ?>
<div class="alert alert-<?= $type ?>"><?= e($message) ?></div><?php endif; ?>
<div class="panel" style="max-width:850px">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="property_id" value="<?= $property_id ?>">
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label">Area (sq ft)</label><input type="number" step="0.01"
                    min="0.01" name="area_sq_ft" class="form-control" value="<?= e($price['area_sq_ft'] ?? '') ?>"
                    required>
            </div>
            <div class="col-md-6"><label class="form-label">Price per sq ft</label><input type="number" step="0.01"
                    min="0" name="price_per_sq_ft" class="form-control"
                    value="<?= e($price['price_per_sq_ft'] ?? '') ?>" required></div>
        </div>
        <div class="sticky-actions"><a href="propertyamenities.php?property_id=<?= $property_id ?>"
                class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a><button
                class="btn btn-success ms-2">Save Property <i class="bi bi-check2-circle"></i></button><a
                href="properties.php" class="btn btn-outline-secondary ms-2">Cancel</a></div>
    </form>
</div>
<?php require 'footer.php';