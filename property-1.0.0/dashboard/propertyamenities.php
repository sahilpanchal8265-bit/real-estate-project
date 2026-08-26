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
$fields = ['furniture', 'garden', 'parking', 'swimming_pool', 'lift', 'security', 'power_backup', 'gym', 'cctv', 'wifi', 'water_supply', 'air_conditioning', 'fire_safety'];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $property) {
    csrf_verify();
    $vals = [];
    foreach ($fields as $f)
        $vals[] = (int) isset($_POST[$f]);
    $sql = "INSERT INTO property_amenities(property_id," . implode(',', $fields) . ") VALUES(?," . rtrim(str_repeat('?,', count($fields)), ',') . ") ON DUPLICATE KEY UPDATE " . implode(',', array_map(fn($f) => "$f=VALUES($f)", $fields));
    $stmt = mysqli_prepare($conn, $sql);
    $types = 'i' . str_repeat('i', count($fields));
    $bind = [$property_id, ...$vals];
    $refs = [];
    foreach ($bind as $k => $v) {
        $refs[$k] = $v;
    }
    mysqli_stmt_bind_param($stmt, $types, ...$refs);
    if (mysqli_stmt_execute($stmt)) {
        header('Location: propertyprices.php?property_id=' . $property_id);
        exit;
    }
    $message = mysqli_stmt_error($stmt);
    $type = 'danger';
    mysqli_stmt_close($stmt);
}
$amenity = [];
if ($property) {
    $aq = mysqli_prepare($conn, "SELECT * FROM property_amenities WHERE property_id=?");
    mysqli_stmt_bind_param($aq, 'i', $property_id);
    mysqli_stmt_execute($aq);
    $amenity = mysqli_fetch_assoc(mysqli_stmt_get_result($aq)) ?: [];
    mysqli_stmt_close($aq);
}
$page_title = 'Property Amenities';
$current_page = 'propertyamenities.php';
$current_step = 4;
require 'header.php';
?>
<div class="mb-3">
    <div class="eyebrow">Step 4 of 5</div>
    <h1 class="page-title">Property Amenities</h1>
    <div class="muted">Select all amenities available for <?= e($property['title'] ?? 'property') ?>.</div>
</div><?php require 'property_progress.php'; ?><?php if ($message): ?>
    <div class="alert alert-<?= $type ?>"><?= e($message) ?>
    </div><?php endif; ?>
<?php if ($property): ?>
<div class="amenities-layout">
    <aside class="amenities-visual">
        <div class="amenities-visual-content">
            <span class="amenities-kicker"><i class="bi bi-stars"></i> The finishing details</span>
            <h2>Help buyers picture life here.</h2>
            <p>Highlight the everyday comforts that make this property more useful, liveable and memorable.</p>
            <div class="amenities-tip"><i class="bi bi-check2-circle"></i><span>Select every feature that has been verified for this property.</span></div>
        </div>
    </aside>
    <div class="panel amenities-form">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="property_id" value="<?= $property_id ?>">
        <div class="row g-3"><?php foreach ($fields as $f):
            $label = ucwords(str_replace('_', ' ', $f)); ?>
                <div class="col-6 col-md-4 col-lg-3"><label
                        class="amenity-choice border rounded-3 p-3 d-flex gap-2 align-items-center"><input type="checkbox" name="<?= $f ?>"
                            value="1" class="form-check-input"
                            <?= !empty($amenity[$f]) ? 'checked' : '' ?>><span><?= e($label) ?></span></label></div>
            <?php endforeach; ?>
        </div>
        <div class="sticky-actions amenities-actions"><a href="propertyimages.php?property_id=<?= $property_id ?>"
            class="btn amenities-back"><i class="bi bi-arrow-left"></i><span>Back</span></a><button
            class="btn amenities-next">Save & Next <i class="bi bi-arrow-right"></i></button></div>
    </form>
</div>
</div>
<?php else: ?>
<div class="panel empty-state amenities-empty">
    <div class="empty-icon"><i class="bi bi-link-45deg"></i></div>
    <h3 class="fw-bold">Property not selected</h3>
    <p class="muted mb-4">Choose a property before adding amenities.</p>
    <a href="properties.php" class="btn btn-premium"><i class="bi bi-buildings me-1"></i>View Properties</a>
</div>
<?php endif; ?>
<?php require 'footer.php';