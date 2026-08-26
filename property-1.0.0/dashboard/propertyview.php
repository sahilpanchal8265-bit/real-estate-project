<?php
require_once __DIR__ . '/config.php';
admin_required();
$property_id = (int) ($_GET['property_id'] ?? 0);
if ($property_id <= 0) {
    header('Location: properties.php');
    exit;
}
$sql = "SELECT p.*,ps.*,pr.area_sq_ft price_area,pr.price_per_sq_ft,pa.* FROM properties p LEFT JOIN property_specifications ps ON ps.property_id=p.property_id LEFT JOIN property_prices pr ON pr.property_id=p.property_id LEFT JOIN property_amenities pa ON pa.property_id=p.property_id WHERE p.property_id=? LIMIT 1";
$s = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($s, 'i', $property_id);
mysqli_stmt_execute($s);
$property = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
mysqli_stmt_close($s);
if (!$property) {
    header('Location: properties.php');
    exit;
}
$imgs = [];
$q = mysqli_prepare($conn, "SELECT image_id,image FROM property_images WHERE property_id=? ORDER BY image_id DESC");
mysqli_stmt_bind_param($q, 'i', $property_id);
mysqli_stmt_execute($q);
$res = mysqli_stmt_get_result($q);
while ($x = mysqli_fetch_assoc($res))
    $imgs[] = $x;
mysqli_stmt_close($q);
$hero = $imgs[0]['image'] ?? '';
$amenities = ['furniture' => 'Furniture', 'garden' => 'Garden', 'parking' => 'Parking', 'swimming_pool' => 'Swimming Pool', 'lift' => 'Lift', 'security' => 'Security', 'power_backup' => 'Power Backup', 'gym' => 'Gym', 'cctv' => 'CCTV', 'wifi' => 'WiFi', 'water_supply' => 'Water Supply', 'air_conditioning' => 'Air Conditioning', 'fire_safety' => 'Fire Safety'];
$page_title = 'Property View';
$current_page = 'properties.php';
require 'header.php';
$price = (float) ($property['price_per_sq_ft'] ?? 0);
$area = (float) ($property['price_area'] ?? $property['sq_ft'] ?? 0);
$total = $price * $area;
?>
<div class="d-flex justify-content-between align-items-center mb-3"><a href="properties.php" class="back-link"><i
            class="bi bi-arrow-left me-1"></i>Back to Properties</a>
    <div class="d-flex gap-2"><a href="addproperty.php?property_id=<?= $property_id ?>" class="btn btn-premium"><i
                class="bi bi-pencil me-1"></i>Edit Property</a>
        <form method="post" action="delete_property.php"
            onsubmit="return confirm('Delete this property and all related data?');"><input type="hidden"
                name="property_id" value="<?= $property_id ?>"><button class="btn btn-outline-danger"><i
                    class="bi bi-trash me-1"></i>Delete</button></form>
    </div>
</div>
<div class="detail-hero mb-4"><?php if ($hero): ?><img src="<?= e($hero) ?>" alt="<?= e($property['title']) ?>"><?php else: ?>
        <div class="w-100 h-100 d-grid place-items-center" style="min-height:460px"><i
                class="bi bi-buildings fs-1 text-secondary"></i></div><?php endif; ?>
    <div class="detail-hero-shade"></div>
    <div class="detail-hero-content">
        <div class="d-flex gap-2 flex-wrap"><span class="pill pill-gold"><?= e($property['purpose']) ?></span><span
                class="pill pill-dark"><?= e($property['status']) ?></span></div>
        <h1><?= e($property['title']) ?></h1>
        <div class="detail-location"><i class="bi bi-building me-1"></i>Property #<?= e($property_id) ?> · Added
            <?= date('d M Y', strtotime($property['created_at'])) ?>
        </div>
    </div>
</div>
<div class="detail-grid">
    <div class="d-flex flex-column gap-4">
        <section class="detail-section">
            <h3><i class="bi bi-bar-chart-steps me-2"></i>Property Overview</h3>
            <div class="fact-grid">
                <div class="fact"><i class="bi bi-bounding-box"></i><strong><?= number_format($area, 2) ?> sq
                        ft</strong><span>Area</span></div>
                <div class="fact"><i
                        class="bi bi-door-open"></i><strong><?= e($property['bedrooms'] ?? 0) ?></strong><span>Bedrooms</span>
                </div>
                <div class="fact"><i
                        class="bi bi-droplet"></i><strong><?= e($property['bathrooms'] ?? 0) ?></strong><span>Bathrooms</span>
                </div>
                <div class="fact"><i class="bi bi-layers"></i><strong><?= e($property['floor_number'] ?? '-') ?> /
                        <?= e($property['total_floors'] ?? '-') ?></strong><span>Floor</span></div>
                <div class="fact"><i
                        class="bi bi-car-front"></i><strong><?= e($property['parking_spaces'] ?? 0) ?></strong><span>Parking</span>
                </div>
                <div class="fact"><i
                        class="bi bi-house"></i><strong><?= e($property['furnished_status'] ?? 'Not set') ?></strong><span>Furniture</span>
                </div>
            </div>
        </section>
        <section class="detail-section">
            <h3><i class="bi bi-images me-2"></i>Property Gallery <span
                    class="muted fw-normal fs-6">(<?= count($imgs) ?>)</span></h3><?php if ($imgs): ?>
                <div class="gallery-strip"><?php foreach ($imgs as $im): ?><a href="<?= e($im['image']) ?>" target="_blank"><img
                                src="<?= e($im['image']) ?>" alt="Property image"></a><?php endforeach; ?></div><?php else: ?>
                <div class="empty-state py-4">
                    <div class="muted">No property images uploaded.</div><a
                        href="propertyimages.php?property_id=<?= $property_id ?>" class="btn btn-sm btn-outline-dark mt-3">Add
                        Images</a>
                </div><?php endif; ?>
        </section>
        <section class="detail-section">
            <h3><i class="bi bi-stars me-2"></i>Amenities</h3>
            <div class="amenity-grid"><?php foreach ($amenities as $key => $label):
                $on = !empty($property[$key]); ?>
                    <div class="amenity-item <?= $on ? '' : 'amenity-off' ?>"><i
                            class="bi <?= $on ? 'bi-check-circle-fill' : 'bi-dash-circle' ?>"></i><?= e($label) ?></div>
                <?php endforeach; ?>
            </div>
        </section>
        <section class="detail-section">
            <h3><i class="bi bi-info-circle me-2"></i>Additional Details</h3>
            <div class="row g-3">
                <div class="col-sm-6">
                    <div class="muted small">RERA Number</div>
                    <strong><?= e($property['rera_number'] ?? 'Not provided') ?></strong>
                </div>
                <div class="col-sm-6">
                    <div class="muted small">Room Area</div><strong><?= e($property['room_sq_ft'] ?? '-') ?> sq ft</strong>
                </div>
                <div class="col-sm-6">
                    <div class="muted small">Balconies</div><strong><?= e($property['balconies'] ?? 0) ?></strong>
                </div>
                <div class="col-sm-6">
                    <div class="muted small">Property Age</div><strong><?= e($property['property_age'] ?? '-') ?>
                        years</strong>
                </div>
            </div>
        </section>
    </div>
    <aside class="side-price">
        <section class="price-highlight mb-3">
            <div class="small">Price per sq ft</div>
            <div class="amount">₹<?= number_format($price, 2) ?></div>
            <div class="small mt-1"><?= number_format($area, 2) ?> sq ft area</div><?php if ($total > 0): ?>
                <hr style="border-color:rgba(255,255,255,.18)">
                <div class="small">Estimated total property value</div>
                <div class="fs-4 fw-bold">₹<?= number_format($total, 2) ?></div><?php endif; ?>
        </section>
        <section class="detail-section">
            <h3>Quick Actions</h3>
            <div class="d-grid gap-2"><a href="propertyspecifications.php?property_id=<?= $property_id ?>"
                    class="btn btn-light text-start"><i class="bi bi-list-check me-2"></i>Specifications</a><a
                    href="propertyimages.php?property_id=<?= $property_id ?>" class="btn btn-light text-start"><i
                        class="bi bi-images me-2"></i>Manage Images</a><a
                    href="propertyamenities.php?property_id=<?= $property_id ?>" class="btn btn-light text-start"><i
                        class="bi bi-stars me-2"></i>Edit Amenities</a><a
                    href="propertyprices.php?property_id=<?= $property_id ?>" class="btn btn-light text-start"><i
                        class="bi bi-currency-rupee me-2"></i>Edit Pricing</a></div>
        </section>
    </aside>
</div>
<?php require 'footer.php';