<?php
session_start();

require_once __DIR__ . '/connection.php';
$base = '';
$page_title = 'Properties | REALTY';

if (!function_exists('e')) {
    function e($value) {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

$property_select = "
    SELECT p.*, ps.sq_ft, ps.bedrooms, ps.bathrooms, ps.parking_spaces,
           pr.area_sq_ft, pr.price_per_sq_ft,
           (SELECT pi.image FROM property_images pi
            WHERE pi.property_id = p.property_id
            ORDER BY pi.image_id DESC LIMIT 1) AS image
    FROM properties p
    LEFT JOIN property_specifications ps ON ps.property_id = p.property_id
    LEFT JOIN property_prices pr ON pr.property_id = p.property_id
";

/* =========================================
   BUY / SELL / RENT FILTER
========================================= */

$selected_type = $_GET['type'] ?? '';
$search = trim($_GET['search'] ?? '');

$where = [];
$params = [];
$param_types = '';

if (in_array($selected_type, ['buy', 'sell', 'rent'], true)) {
    $purpose_filters = $selected_type === 'buy'
        ? ['Sale', 'Buy', 'sale', 'buy']
        : ($selected_type === 'rent' ? ['Rent', 'rent'] : ['Lease', 'Sell', 'lease', 'sell']);
    $where[] = 'p.purpose IN (' . implode(',', array_fill(0, count($purpose_filters), '?')) . ')';
    foreach ($purpose_filters as $purpose_filter) {
        $params[] = $purpose_filter;
        $param_types .= 's';
    }
}

if ($search !== '') {
    $where[] = '(p.title LIKE ? OR p.purpose LIKE ? OR p.status LIKE ?)';
    $search_like = '%' . $search . '%';
    $params[] = $search_like;
    $params[] = $search_like;
    $params[] = $search_like;
    $param_types .= 'sss';
}

$query = $property_select;
if ($where) {
    $query .= ' WHERE ' . implode(' AND ', $where);
}
$query .= ' ORDER BY p.created_at DESC';

$stmt = $conn->prepare($query);
if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

if ($params) {
    $stmt->bind_param($param_types, ...$params);
}

if (!$stmt->execute()) {
    die("Property query failed: " . $stmt->error);
}

$grid_result = $stmt->get_result();
$total_count = $grid_result->num_rows;

$type_labels = ['buy' => 'Buy', 'rent' => 'Rent', 'sell' => 'Sell'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/partials/head.php'; ?>
</head>
<body class="properties-page">
<?php include __DIR__ . '/partials/nav.php'; ?>

<section class="page-hero properties-page-hero">
  <div class="container">
    <h1>Available Properties</h1>
    <ul class="breadcrumb">
      <li><a href="index.php">Home</a></li>
      <li>Properties</li>
    </ul>
  </div>
</section>

<section class="section" style="padding-top:40px;">
  <div class="container">
    <div class="listing-wrap">

      <!-- ===== FILTER SIDEBAR ===== -->
      <aside class="filter-box">
        <h4>Purpose</h4>
        <div class="filter-group" style="display:flex;flex-direction:column;gap:4px;">
          <a href="properties.php<?php echo $search ? '?search=' . urlencode($search) : ''; ?>" class="filter-chip <?php echo $selected_type === '' ? 'active' : ''; ?>">All Properties</a>
          <a href="properties.php?type=buy<?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="filter-chip <?php echo $selected_type === 'buy' ? 'active' : ''; ?>">For Sale</a>
          <a href="properties.php?type=rent<?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="filter-chip <?php echo $selected_type === 'rent' ? 'active' : ''; ?>">For Rent</a>
          <a href="properties.php?type=sell<?php echo $search ? '&search=' . urlencode($search) : ''; ?>" class="filter-chip <?php echo $selected_type === 'sell' ? 'active' : ''; ?>">Sell Property</a>
        </div>

        <form action="properties.php" method="get">
          <?php if ($selected_type): ?><input type="hidden" name="type" value="<?php echo e($selected_type); ?>"><?php endif; ?>
          <div class="filter-group">
            <label>Search</label>
            <input type="text" name="search" value="<?php echo e($search); ?>" placeholder="Title or keyword">
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;">Apply Filters</button>
        </form>
      </aside>

      <!-- ===== RESULTS ===== -->
      <div>
        <div class="listing-toolbar">
          <div class="listing-count"><strong><?php echo $total_count; ?></strong> properties found</div>
        </div>

        <?php if ($selected_type || $search): ?>
        <div class="chips-active">
          <?php if ($selected_type): ?><span class="chip-tag"><?php echo e($type_labels[$selected_type] ?? $selected_type); ?> <a href="properties.php<?php echo $search ? '?search=' . urlencode($search) : ''; ?>"><i class="fa-solid fa-xmark"></i></a></span><?php endif; ?>
          <?php if ($search): ?><span class="chip-tag">"<?php echo e($search); ?>" <a href="properties.php<?php echo $selected_type ? '?type=' . e($selected_type) : ''; ?>"><i class="fa-solid fa-xmark"></i></a></span><?php endif; ?>
        </div>
        <?php endif; ?>

        <div class="prop-grid" style="grid-template-columns:repeat(3,1fr);">
          <?php if ($grid_result && $grid_result->num_rows > 0): ?>
            <?php while ($p = $grid_result->fetch_assoc()):
              $pid = (int) $p['property_id'];
              $title = e($p['title'] ?? 'Property');
              $purpose_value = $p['purpose'] ?? 'Sale';
              $purpose = e($purpose_value === 'Lease' ? 'Sell' : $purpose_value);
              $image = 'assets/images/img_1.jpg';
              if (!empty($p['image'])) {
                $img_path = 'dashboard/' . ltrim($p['image'], '/');
                if (file_exists(__DIR__ . '/' . $img_path)) { $image = $img_path; }
              }
              $area = (float) ($p['area_sq_ft'] ?? $p['sq_ft'] ?? 0);
              $price = (float) ($p['price_per_sq_ft'] ?? 0) * $area;
              $badgeClass = $purpose_value === 'Rent' ? 'rent' : ($purpose_value === 'Lease' ? 'lease' : '');
            ?>
            <div class="prop-card">
              <div class="prop-photo">
                <span class="badge <?php echo $badgeClass; ?>">For <?php echo $purpose; ?></span>
                <button type="button" class="fav" data-favorite-id="<?php echo $pid; ?>" aria-label="Save <?php echo $title; ?> to favorites" aria-pressed="false"><i class="fa-regular fa-heart"></i></button>
                <a href="property-single.php?id=<?php echo $pid; ?>"><img src="<?php echo e($image); ?>" alt="<?php echo $title; ?>"></a>
              </div>
              <div class="prop-body">
                <div class="prop-price">₹<?php echo number_format($price); ?></div>
                <div class="prop-title"><?php echo $title; ?></div>
                <div class="prop-loc"><i class="fa-solid fa-location-dot"></i> Location on request</div>
                <div class="prop-specs">
                  <span><i class="fa-solid fa-bed"></i> <?php echo (int) ($p['bedrooms'] ?? 0); ?> Beds</span>
                  <span><i class="fa-solid fa-bath"></i> <?php echo (int) ($p['bathrooms'] ?? 0); ?> Baths</span>
                  <span><i class="fa-solid fa-square-parking"></i> <?php echo (int) ($p['parking_spaces'] ?? 0); ?></span>
                </div>
                <a href="property-single.php?id=<?php echo $pid; ?>" class="prop-cta">View Details</a>
              </div>
            </div>
            <?php endwhile; ?>
          <?php else: ?>
            <p style="text-align:center;color:var(--muted);grid-column:1/-1;padding:60px 0;">No properties match your filters. <a href="properties.php" style="color:var(--sky);">Clear filters</a></p>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include __DIR__ . '/partials/footer.php'; ?>
</body>
</html>
