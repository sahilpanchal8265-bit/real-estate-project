<?php
require_once __DIR__ . '/config.php';
property_manager_required();
$property_id = (int) ($_GET['property_id'] ?? $_POST['property_id'] ?? 0);
if ($property_id > 0) {
    property_owner_required($conn, $property_id);
}
$message = '';
$type = '';
$pq = mysqli_prepare($conn, "SELECT property_id,title FROM properties WHERE property_id=?");
if ($pq) {
    mysqli_stmt_bind_param($pq, 'i', $property_id);
    mysqli_stmt_execute($pq);
    $pr = mysqli_stmt_get_result($pq);
    $property = mysqli_fetch_assoc($pr);
    mysqli_stmt_close($pq);
} else
    $property = null;
if (!$property) {
    $message = 'Invalid property ID.';
    $type = 'danger';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $property) {
    csrf_verify();
    $sq = (float) ($_POST['sq_ft'] ?? 0);
    $rera = trim($_POST['rera_number'] ?? '');
    $bed = (int) ($_POST['bedrooms'] ?? 0);
    $bath = (int) ($_POST['bathrooms'] ?? 0);
    $room = (float) ($_POST['room_sq_ft'] ?? 0);
    $bal = (int) ($_POST['balconies'] ?? 0);
    $floor = ($_POST['floor_number'] ?? '') === '' ? null : (int) $_POST['floor_number'];
    $total = ($_POST['total_floors'] ?? '') === '' ? null : (int) $_POST['total_floors'];
    $park = (int) ($_POST['parking_spaces'] ?? 0);
    $furn = trim($_POST['furnished_status'] ?? '');
    $age = ($_POST['property_age'] ?? '') === '' ? null : (int) $_POST['property_age'];
    $stmt = mysqli_prepare($conn, "INSERT INTO property_specifications(property_id,sq_ft,rera_number,bedrooms,bathrooms,room_sq_ft,balconies,floor_number,total_floors,parking_spaces,furnished_status,property_age) VALUES(?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE sq_ft=VALUES(sq_ft),rera_number=VALUES(rera_number),bedrooms=VALUES(bedrooms),bathrooms=VALUES(bathrooms),room_sq_ft=VALUES(room_sq_ft),balconies=VALUES(balconies),floor_number=VALUES(floor_number),total_floors=VALUES(total_floors),parking_spaces=VALUES(parking_spaces),furnished_status=VALUES(furnished_status),property_age=VALUES(property_age)");
    if ($stmt) {
        mysqli_stmt_bind_param($stmt, 'idsiidiiissi', $property_id, $sq, $rera, $bed, $bath, $room, $bal, $floor, $total, $park, $furn, $age);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: propertyimages.php?property_id=' . $property_id);
            exit;
        }
        $message = mysqli_stmt_error($stmt);
        $type = 'danger';
        mysqli_stmt_close($stmt);
    } else {
        $message = mysqli_error($conn);
        $type = 'danger';
    }
}
// Load saved specification values for edit mode
$spec = [];
if ($property) {
    $sqry = mysqli_prepare($conn, "SELECT * FROM property_specifications WHERE property_id=?");
    mysqli_stmt_bind_param($sqry, 'i', $property_id);
    mysqli_stmt_execute($sqry);
    $spec = mysqli_fetch_assoc(mysqli_stmt_get_result($sqry)) ?: [];
    mysqli_stmt_close($sqry);
}
$page_title = 'Property Specifications';
$current_page = 'propertyspecifications.php';
$current_step = 2;
require 'header.php';
?>
<div class="mb-3">
    <div class="eyebrow">Step 2 of 5</div>
    <h1 class="page-title">Property Specifications</h1>
    <div class="muted">Property #<?= e($property_id) ?> — <?= e($property['title'] ?? '') ?></div>
</div><?php require 'property_progress.php'; ?><?php if ($message): ?>
<div class="alert alert-<?= $type ?>"><?= e($message) ?></div><?php endif; ?>
<?php if ($property): ?>
<div class="specifications-layout">
    <aside class="specifications-visual">
        <div class="specifications-visual-content">
            <span class="specifications-kicker"><i class="bi bi-sliders2"></i> Listing details</span>
            <h2>Make the property easy to understand.</h2>
            <p>Accurate specifications help buyers compare listings quickly and make stronger enquiries.</p>
            <div class="specifications-note"><i class="bi bi-lightbulb"></i><span>Include precise measurements and complete room details for a stronger listing.</span></div>
        </div>
    </aside>
    <div class="panel specifications-form">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="property_id" value="<?= $property_id ?>">
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label">Area (sq ft)</label><input type="number" step="0.01"
                    name="sq_ft" class="form-control" value="<?= e($spec['sq_ft'] ?? '') ?>" required></div>
            <div class="col-md-4"><label class="form-label">RERA Number</label><input name="rera_number"
                    class="form-control" value="<?= e($spec['rera_number'] ?? '') ?>"></div>
            <div class="col-md-4"><label class="form-label">Room Area (sq ft)</label><input type="number" step="0.01"
                    name="room_sq_ft" class="form-control" value="<?= e($spec['room_sq_ft'] ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Bedrooms</label><input type="number" min="0" name="bedrooms"
                    class="form-control" value="<?= e($spec['bedrooms'] ?? 0) ?>"></div>
            <div class="col-md-3"><label class="form-label">Bathrooms</label><input type="number" min="0"
                    name="bathrooms" class="form-control" value="<?= e($spec['bathrooms'] ?? 0) ?>"></div>
            <div class="col-md-3"><label class="form-label">Balconies</label><input type="number" min="0"
                    name="balconies" class="form-control" value="<?= e($spec['balconies'] ?? 0) ?>"></div>
            <div class="col-md-3"><label class="form-label">Parking Spaces</label><input type="number" min="0"
                    name="parking_spaces" class="form-control" value="<?= e($spec['parking_spaces'] ?? 0) ?>"></div>
            <div class="col-md-3"><label class="form-label">Floor Number</label><input type="number" name="floor_number"
                    class="form-control" value="<?= e($spec['floor_number'] ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Total Floors</label><input type="number" name="total_floors"
                    class="form-control" value="<?= e($spec['total_floors'] ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Property Age</label><input type="number" name="property_age"
                    class="form-control" value="<?= e($spec['property_age'] ?? '') ?>"></div>
            <div class="col-md-3"><label class="form-label">Furniture</label><select name="furnished_status"
                    class="form-select">
                    <option value="">Select</option>
                    <option value="Unfurnished"
                        <?= ($spec['furnished_status'] ?? '') === 'Unfurnished' ? 'selected' : '' ?>>
                        Unfurnished</option>
                    <option value="Semi-Furnished"
                        <?= ($spec['furnished_status'] ?? '') === 'Semi-Furnished' ? 'selected' : '' ?>>Semi-Furnished
                    </option>
                    <option value="Fully Furnished"
                        <?= ($spec['furnished_status'] ?? '') === 'Fully Furnished' ? 'selected' : '' ?>>Fully Furnished
                    </option>
                </select></div>
        </div>
        <div class="sticky-actions"><a href="addproperty.php?property_id=<?= $property_id ?>"
                class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a><button
                class="btn btn-dark ms-2">Save & Next <i class="bi bi-arrow-right"></i></button></div>
    </form>
</div>
</div>
<?php else: ?>
<div class="panel empty-state specifications-empty">
    <div class="empty-icon"><i class="bi bi-link-45deg"></i></div>
    <h3 class="fw-bold">Property not selected</h3>
    <p class="muted mb-4">Choose a property before adding its specifications.</p>
    <a href="properties.php" class="btn btn-premium"><i class="bi bi-buildings me-1"></i>View Properties</a>
</div>
<?php endif; ?>
<?php require 'footer.php';