<?php
require_once __DIR__ . '/config.php';
admin_required();

$messages = [];
$errors = [];
function has_table($conn, $table)
{
  $t = mysqli_real_escape_string($conn, $table);
  $q = mysqli_query($conn, "SHOW TABLES LIKE '$t'");
  return $q && mysqli_num_rows($q) > 0;
}
function has_fk($conn, $table, $name)
{
  $t = mysqli_real_escape_string($conn, $table);
  $n = mysqli_real_escape_string($conn, $name);
  $q = mysqli_query($conn, "SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='$t' AND CONSTRAINT_NAME='$n'");
  return $q && mysqli_num_rows($q) > 0;
}
function has_col($conn, $table, $col)
{
  $t = mysqli_real_escape_string($conn, $table);
  $c = mysqli_real_escape_string($conn, $col);
  $q = mysqli_query($conn, "SHOW COLUMNS FROM `$t` LIKE '$c'");
  return $q && mysqli_num_rows($q) > 0;
}
function run_sql($conn, $sql, $label, &$messages, &$errors)
{
  if (mysqli_query($conn, $sql))
    $messages[] = $label . ' OK';
  else
    $errors[] = $label . ': ' . mysqli_error($conn);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (has_table($conn, 'users') && !has_col($conn, 'users', 'role'))
    run_sql($conn, "ALTER TABLE users ADD role VARCHAR(20) NOT NULL DEFAULT 'user' AFTER password", 'Add users.role', $messages, $errors);
  if (!has_table($conn, 'properties')) {
    run_sql($conn, "CREATE TABLE properties (property_id INT AUTO_INCREMENT PRIMARY KEY,user_id INT NOT NULL,title VARCHAR(255) NOT NULL,purpose ENUM('Rent','Sale','Lease') NOT NULL,status VARCHAR(50) NOT NULL DEFAULT 'Available',created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,INDEX(user_id),CONSTRAINT fk_property_user FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4", 'Create properties', $messages, $errors);
  } else {
    if (!has_col($conn, 'properties', 'user_id'))
      run_sql($conn, "ALTER TABLE properties ADD user_id INT NULL AFTER property_id", 'Add properties.user_id', $messages, $errors);
    if (!has_col($conn, 'properties', 'title'))
      run_sql($conn, "ALTER TABLE properties ADD title VARCHAR(255) NOT NULL DEFAULT 'Property'", 'Add properties.title', $messages, $errors);
    if (!has_col($conn, 'properties', 'purpose'))
      run_sql($conn, "ALTER TABLE properties ADD purpose VARCHAR(30) NOT NULL DEFAULT 'Sale'", 'Add properties.purpose', $messages, $errors);
    if (!has_col($conn, 'properties', 'status'))
      run_sql($conn, "ALTER TABLE properties ADD status VARCHAR(50) NOT NULL DEFAULT 'Available'", 'Add properties.status', $messages, $errors);
    if (!has_col($conn, 'properties', 'created_at'))
      run_sql($conn, "ALTER TABLE properties ADD created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP", 'Add properties.created_at', $messages, $errors);
    if (has_col($conn, 'properties', 'user_id') && has_table($conn, 'users') && !has_fk($conn, 'properties', 'fk_property_user'))
      run_sql($conn, "ALTER TABLE properties ADD CONSTRAINT fk_property_user FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE CASCADE ON UPDATE CASCADE", 'Add properties.user_id foreign key', $messages, $errors);
  }

  run_sql($conn, "CREATE TABLE IF NOT EXISTS property_specifications (specification_id INT AUTO_INCREMENT PRIMARY KEY,property_id INT NOT NULL,sq_ft DECIMAL(12,2) NULL,rera_number VARCHAR(100) NULL,bedrooms INT NOT NULL DEFAULT 0,bathrooms INT NOT NULL DEFAULT 0,room_sq_ft DECIMAL(12,2) NULL,balconies INT NOT NULL DEFAULT 0,floor_number INT NULL,total_floors INT NULL,parking_spaces INT NOT NULL DEFAULT 0,furnished_status VARCHAR(50) NULL,property_age INT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,UNIQUE KEY uq_spec_property(property_id),CONSTRAINT fk_spec_property FOREIGN KEY(property_id) REFERENCES properties(property_id) ON DELETE CASCADE ON UPDATE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4", 'Create property_specifications', $messages, $errors);
  run_sql($conn, "CREATE TABLE IF NOT EXISTS property_images (image_id INT AUTO_INCREMENT PRIMARY KEY,property_id INT NOT NULL,image VARCHAR(255) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,INDEX(property_id),CONSTRAINT fk_image_property FOREIGN KEY(property_id) REFERENCES properties(property_id) ON DELETE CASCADE ON UPDATE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4", 'Create property_images', $messages, $errors);
  run_sql($conn, "CREATE TABLE IF NOT EXISTS property_amenities (amenity_id INT AUTO_INCREMENT PRIMARY KEY,property_id INT NOT NULL,furniture TINYINT(1) NOT NULL DEFAULT 0,garden TINYINT(1) NOT NULL DEFAULT 0,parking TINYINT(1) NOT NULL DEFAULT 0,swimming_pool TINYINT(1) NOT NULL DEFAULT 0,lift TINYINT(1) NOT NULL DEFAULT 0,security TINYINT(1) NOT NULL DEFAULT 0,power_backup TINYINT(1) NOT NULL DEFAULT 0,gym TINYINT(1) NOT NULL DEFAULT 0,cctv TINYINT(1) NOT NULL DEFAULT 0,wifi TINYINT(1) NOT NULL DEFAULT 0,water_supply TINYINT(1) NOT NULL DEFAULT 0,air_conditioning TINYINT(1) NOT NULL DEFAULT 0,fire_safety TINYINT(1) NOT NULL DEFAULT 0,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,UNIQUE KEY uq_amenity_property(property_id),CONSTRAINT fk_amenity_property FOREIGN KEY(property_id) REFERENCES properties(property_id) ON DELETE CASCADE ON UPDATE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4", 'Create property_amenities', $messages, $errors);
  run_sql($conn, "CREATE TABLE IF NOT EXISTS property_prices (price_id INT AUTO_INCREMENT PRIMARY KEY,property_id INT NOT NULL,area_sq_ft DECIMAL(12,2) NOT NULL,price_per_sq_ft DECIMAL(14,2) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,UNIQUE KEY uq_price_property(property_id),CONSTRAINT fk_price_property FOREIGN KEY(property_id) REFERENCES properties(property_id) ON DELETE CASCADE ON UPDATE CASCADE) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4", 'Create property_prices', $messages, $errors);

  if (has_table($conn, 'properties') && has_col($conn, 'properties', 'user_id') && !has_col($conn, 'properties', 'created_at')) { /* handled above */
  }
  $messages[] = 'Setup finished. You can now use Add Property → Specifications → Images → Amenities → Prices.';
}
?>
<!doctype html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>Database Setup</title>
  <link href="../assets/css/bootstrap.css" rel="stylesheet">
  <link href="assets/css/admin.css" rel="stylesheet">
  <link rel="stylesheet" href="../assets/css/bootstrap-icons.min.css">
</head>

<body><?php $page_title = 'Database Setup';
$current_page = 'setup_database.php';
require 'header.php'; ?>
  <div class="mb-4">
    <div class="eyebrow">System</div>
    <h1 class="page-title">Database Setup</h1>
    <p class="muted">Run this once after importing the project.</p>
  </div><?php foreach ($messages as $m): ?>
    <div class="alert alert-success"><?= e($m) ?></div>
  <?php endforeach; ?><?php foreach ($errors as $m): ?>
    <div class="alert alert-danger"><?= e($m) ?></div>
  <?php endforeach; ?>
  <div class="panel">
    <form method="post"><button class="btn btn-dark btn-lg"><i class="bi bi-database-check me-2"></i>Setup / Repair
        Database</button></form>
  </div><?php require 'footer.php';