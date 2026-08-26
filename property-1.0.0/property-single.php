<?php
session_start();
require_once __DIR__ . '/connection.php';
$base = '';

if (!function_exists('e')) {
  function e($value)
  {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
  }
}

$requested_id = (int) ($_GET['id'] ?? 0);

if ($requested_id <= 0) {
  header('Location: properties.php');
  exit;
}

$detail_sql = "
    SELECT p.*, ps.sq_ft, ps.rera_number, ps.bedrooms, ps.bathrooms,
           ps.room_sq_ft, ps.balconies, ps.floor_number, ps.total_floors,
           ps.parking_spaces, ps.furnished_status, ps.property_age,
           pr.area_sq_ft, pr.price_per_sq_ft,
           pa.furniture, pa.garden, pa.parking, pa.swimming_pool,
           pa.lift, pa.security, pa.power_backup, pa.gym, pa.cctv,
           pa.wifi, pa.water_supply, pa.air_conditioning, pa.fire_safety
    FROM properties p
    LEFT JOIN property_specifications ps ON ps.property_id = p.property_id
    LEFT JOIN property_prices pr ON pr.property_id = p.property_id
    LEFT JOIN property_amenities pa ON pa.property_id = p.property_id
    WHERE p.property_id = ?
    LIMIT 1
";
$detail_stmt = mysqli_prepare($conn, $detail_sql);
mysqli_stmt_bind_param($detail_stmt, 'i', $requested_id);
mysqli_stmt_execute($detail_stmt);
$detail = mysqli_fetch_assoc(mysqli_stmt_get_result($detail_stmt));
mysqli_stmt_close($detail_stmt);

if (!$detail) {
  http_response_code(404);
  include __DIR__ . '/partials/head.php';
  echo '<body><div style="padding:160px 32px;text-align:center;">Property not found. <a href="properties.php">Back to properties</a></div></body>';
  exit;
}

/* gallery images */
$gallery = [];
$img_stmt = mysqli_prepare($conn, "SELECT image FROM property_images WHERE property_id = ? ORDER BY image_id DESC");
mysqli_stmt_bind_param($img_stmt, 'i', $requested_id);
mysqli_stmt_execute($img_stmt);
$img_res = mysqli_stmt_get_result($img_stmt);
while ($row = mysqli_fetch_assoc($img_res)) {
  $path = 'dashboard/' . ltrim($row['image'], '/');
  if (file_exists(__DIR__ . '/' . $path)) {
    $gallery[] = $path;
  }
}
if (empty($gallery)) {
  $gallery[] = 'assets/images/img_1.jpg';
}

$page_title = e($detail['title']) . ' | REALTY';
$detail_price = (float) ($detail['price_per_sq_ft'] ?? 0);
$detail_area = (float) ($detail['area_sq_ft'] ?? $detail['sq_ft'] ?? 0);
$detail_total = $detail_price * $detail_area;
$detail_amenities = [
  'furniture' => ['Furniture', 'fa-couch'],
  'garden' => ['Garden', 'fa-seedling'],
  'parking' => ['Parking', 'fa-square-parking'],
  'swimming_pool' => ['Swimming Pool', 'fa-person-swimming'],
  'lift' => ['Lift', 'fa-elevator'],
  'security' => ['Security', 'fa-shield-halved'],
  'power_backup' => ['Power Backup', 'fa-battery-full'],
  'gym' => ['Gym', 'fa-dumbbell'],
  'cctv' => ['CCTV', 'fa-video'],
  'wifi' => ['WiFi', 'fa-wifi'],
  'water_supply' => ['Water Supply', 'fa-droplet'],
  'air_conditioning' => ['AC', 'fa-wind'],
  'fire_safety' => ['Fire Safety', 'fa-fire-extinguisher'],
];
$purpose_value = $detail['purpose'] ?? 'Sale';
$purpose = e($purpose_value === 'Lease' ? 'Sell' : $purpose_value);
$badgeClass = $purpose === 'Rent' ? 'rent' : ($purpose === 'Lease' ? 'lease' : '');
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <?php include __DIR__ . '/partials/head.php'; ?>
</head>

<body class="detail-page" style="--property-background:url('<?php echo e($gallery[0]); ?>');">
  <?php include __DIR__ . '/partials/nav.php'; ?>

  <section class="page-hero detail-page-hero"
    style="background-image:linear-gradient(110deg,rgba(16,42,67,.94),rgba(23,74,99,.78)),url('<?php echo e($gallery[0]); ?>');">
    <div class="container">
      <ul class="breadcrumb">
        <li><a href="index.php">Home</a></li>
        <li><a href="properties.php">Properties</a></li>
        <li><?php echo e($detail['title']); ?></li>
      </ul>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="detail-grid">
        <div>
          <div class="gallery-main"><img id="mainImg" src="<?php echo e($gallery[0]); ?>"
              alt="<?php echo e($detail['title']); ?>"></div>
          <?php if (count($gallery) > 1): ?>
            <div class="gallery-thumbs">
              <?php foreach ($gallery as $i => $g): ?>
                <img src="<?php echo e($g); ?>" class="<?php echo $i === 0 ? 'active' : ''; ?>"
                  onclick="document.getElementById('mainImg').src=this.src; document.querySelectorAll('.gallery-thumbs img').forEach(t=>t.classList.remove('active')); this.classList.add('active');">
              <?php endforeach; ?>
            </div>
          <?php endif; ?>

          <div class="detail-title-row">
            <div>
              <span class="badge <?php echo $badgeClass; ?>"
                style="position:static;display:inline-block;margin-bottom:10px;">For
                <?php echo $purpose; ?></span>
              <h1 style="font-size:26px;"><?php echo e($detail['title']); ?></h1>
              <p style="color:var(--muted);font-size:13.5px;">Property ID #<?php echo $requested_id; ?> ·
                Status: <?php echo e($detail['status'] ?? 'Available'); ?></p>
            </div>
            <div class="detail-title-actions">
              <div class="detail-price">₹<?php echo number_format($detail_total); ?></div><button type="button"
                class="detail-favorite" data-favorite-id="<?php echo $requested_id; ?>"
                aria-label="Save <?php echo e($detail['title']); ?> to favorites" aria-pressed="false"><i
                  class="fa-regular fa-heart"></i><span>Save
                  Property</span></button>
            </div>
          </div>

          <div class="detail-facts">
            <div class="fact-box"><i
                class="fa-solid fa-ruler-combined"></i><strong><?php echo number_format($detail_area, 0); ?></strong><span>SQ
                FT</span></div>
            <div class="fact-box"><i
                class="fa-solid fa-bed"></i><strong><?php echo (int) ($detail['bedrooms'] ?? 0); ?></strong><span>BEDROOMS</span>
            </div>
            <div class="fact-box"><i
                class="fa-solid fa-bath"></i><strong><?php echo (int) ($detail['bathrooms'] ?? 0); ?></strong><span>BATHROOMS</span>
            </div>
            <div class="fact-box"><i
                class="fa-solid fa-square-parking"></i><strong><?php echo (int) ($detail['parking_spaces'] ?? 0); ?></strong><span>PARKING</span>
            </div>
          </div>

          <h3 style="font-size:18px;margin-bottom:14px;">About This Property</h3>
          <p style="color:var(--muted);line-height:1.8;font-size:14.5px;margin-bottom:36px;">
            <?php echo e($detail['title']); ?> is available for <?php echo strtolower($purpose); ?> with
            <?php echo (int) ($detail['bedrooms'] ?? 0); ?> bedrooms and
            <?php echo (int) ($detail['bathrooms'] ?? 0); ?> bathrooms across
            <?php echo number_format($detail_area, 0); ?> sq
            ft<?php echo !empty($detail['floor_number']) ? ', located on floor ' . (int) $detail['floor_number'] : ''; ?>.
            <?php if (!empty($detail['furnished_status'])): ?>This property is
              <?php echo strtolower(e($detail['furnished_status'])); ?>.<?php endif; ?>
          </p>

          <h3 style="font-size:18px;margin-bottom:14px;">Amenities</h3>
          <div class="amenity-grid">
            <?php $has_amenity = false;
            foreach ($detail_amenities as $key => $meta):
              if (!empty($detail[$key])):
                $has_amenity = true; ?>
                <div class="amenity-item"><i class="fa-solid <?php echo $meta[1]; ?>"></i>
                  <?php echo $meta[0]; ?></div>
              <?php endif; endforeach; ?>
            <?php if (!$has_amenity): ?>
              <p style="color:var(--muted);font-size:13.5px;">No amenities listed
                for this property yet.</p><?php endif; ?>
          </div>
        </div>

        <div class="sticky-card">
          <div class="action-card-label"><i class="fa-solid fa-house-circle-check"></i> Property overview
          </div>
          <div class="action-total-label">Total property price</div>
          <p class="action-total-price">₹<?php echo number_format($detail_total); ?></p>
          <div class="action-price-row"><span>Price per sq
              ft</span><strong>₹<?php echo number_format($detail_price, 2); ?></strong></div>
          <div class="action-divider"></div>
          <a href="bookinginquiry.php?property_id=<?php echo $requested_id; ?>" class="btn btn-primary"><i
              class="fa-solid fa-calendar-check"></i> Schedule Visit</a>
          <a href="contact.php?property_id=<?php echo $requested_id; ?>&amp;property=<?php echo urlencode($detail['title']); ?>"
            class="btn btn-outline"><i class="fa-solid fa-user-tie"></i> Contact Agent</a>
          <a href="tel:+919876543210" class="btn btn-outline"><i class="fa-solid fa-phone"></i> Call Now</a>
          <?php if (!empty($detail['rera_number'])): ?>
            <p class="rera-number"><i class="fa-solid fa-shield-halved"></i> RERA No.
              <?php echo e($detail['rera_number']); ?>
            </p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </section>

  <?php include __DIR__ . '/partials/footer.php'; ?>
</body>

</html>