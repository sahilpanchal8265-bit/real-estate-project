<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/connection.php';

function e($value) {
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

$user_id = (int) $_SESSION['user_id'];
$sql = "SELECT p.*, ps.bedrooms, ps.bathrooms, pr.area_sq_ft, pr.price_per_sq_ft,
               (SELECT pi.image FROM property_images pi
                WHERE pi.property_id = p.property_id
                ORDER BY pi.image_id DESC LIMIT 1) AS image
        FROM user_favorites f
        INNER JOIN properties p ON p.property_id = f.property_id
        LEFT JOIN property_specifications ps ON ps.property_id = p.property_id
        LEFT JOIN property_prices pr ON pr.property_id = p.property_id
        WHERE f.user_id = ?
        ORDER BY f.created_at DESC";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, 'i', $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$favorite_count = $result->num_rows;
$page_title = 'Saved Properties | REALTY';
$base = '';
?>
<!doctype html>
<html lang="en">
<head>
    <?php include __DIR__ . '/partials/head.php'; ?>
    <style>
        .favorites-page { background: linear-gradient(135deg, #f7fbfb, #fffaf1); }
        .favorites-hero { position: relative; overflow: hidden; min-height: 330px; padding: 150px 32px 58px; background: linear-gradient(110deg, rgba(16,42,67,.96), rgba(23,74,99,.76)), url('assets/images/hero_bg_2.jpg') center 48% / cover; }
        .favorites-hero::after { content: ''; position: absolute; width: 280px; height: 280px; right: -90px; top: -140px; border: 1px solid rgba(240,201,120,.5); border-radius: 50%; box-shadow: 0 0 0 22px rgba(240,201,120,.08), 0 0 0 44px rgba(240,201,120,.04); }
        .favorites-hero-inner { position: relative; z-index: 1; max-width: 1176px; margin: 0 auto; display: flex; align-items: end; justify-content: space-between; gap: 30px; }
        .favorites-hero h1 { margin: 7px 0 10px; color: #fff; font-family: 'Playfair Display', serif; font-size: clamp(38px, 5vw, 58px); }
        .favorites-hero p { margin: 0; color: rgba(255,255,255,.74); font-size: 15px; }
        .favorites-kicker { color: #f0c978; font-size: 12px; font-weight: 800; letter-spacing: 2px; text-transform: uppercase; }
        .saved-count { min-width: 150px; padding: 19px 22px; border: 1px solid rgba(255,255,255,.2); border-radius: 14px; background: rgba(255,255,255,.1); color: #fff; backdrop-filter: blur(8px); }
        .saved-count strong { display: block; color: #f0c978; font-family: 'Playfair Display', serif; font-size: 35px; line-height: 1; }
        .saved-count span { display: block; margin-top: 7px; color: rgba(255,255,255,.75); font-size: 12px; }
        .favorites-main { max-width: 1176px; margin: 0 auto; padding: 58px 32px 90px; }
        .favorites-toolbar { display: flex; align-items: center; justify-content: space-between; gap: 20px; margin-bottom: 26px; }
        .favorites-toolbar h2 { margin: 0; color: #102a43; font-family: 'Playfair Display', serif; font-size: 30px; }
        .favorites-toolbar a { display: inline-flex; align-items: center; gap: 8px; color: #238b8d; font-size: 13px; font-weight: 700; }
        .favorites-grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 24px; }
        .favorite-card { overflow: hidden; background: #fff; border: 1px solid #e1e9e8; border-radius: 15px; box-shadow: 0 12px 28px rgba(16,42,67,.06); transition: transform .25s ease, box-shadow .25s ease; }
        .favorite-card:hover { transform: translateY(-5px); box-shadow: 0 22px 40px rgba(16,42,67,.12); }
        .favorite-image { position: relative; display: block; aspect-ratio: 4 / 3; overflow: hidden; }
        .favorite-image img { width: 100%; height: 100%; object-fit: cover; transition: transform .45s ease; }
        .favorite-card:hover .favorite-image img { transform: scale(1.06); }
        .favorite-badge { position: absolute; top: 14px; left: 14px; padding: 6px 10px; border-radius: 7px; background: #102a43; color: #fff; font-size: 10px; font-weight: 800; letter-spacing: .7px; text-transform: uppercase; }
        .favorite-content { padding: 20px; }
        .favorite-price { color: #102a43; font-family: 'Poppins', sans-serif; font-size: 20px; font-weight: 700; }
        .favorite-title { margin: 5px 0 7px; color: #172b4d; font-size: 16px; font-weight: 700; }
        .favorite-purpose { display: flex; align-items: center; gap: 6px; color: #64748b; font-size: 12px; }
        .favorite-purpose i { color: #c1843d; }
        .favorite-actions { display: flex; gap: 9px; margin-top: 18px; }
        .favorite-details, .favorite-remove { display: inline-flex; align-items: center; justify-content: center; gap: 7px; min-height: 42px; border-radius: 9px; font-size: 12px; font-weight: 700; }
        .favorite-details { flex: 1; background: #eaf6f4; color: #174a63; }
        .favorite-details:hover { background: #174a63; color: #fff; }
        .favorite-remove { padding: 0 13px; border: 1px solid #f1d2d6; background: #fff7f8; color: #c93545; cursor: pointer; }
        .favorite-remove:hover { background: #fff0f2; }
        .favorites-empty { position: relative; overflow: hidden; padding: 76px 24px; border: 1px solid #dfebe8; border-radius: 16px; background: linear-gradient(110deg, rgba(255,255,255,.96), rgba(238,248,246,.92)), url('assets/images/hero_bg_3.jpg') right center / 48% 100% no-repeat; text-align: center; }
        .favorites-empty i { display: grid; width: 64px; height: 64px; margin: 0 auto 18px; place-items: center; border-radius: 50%; background: #fff1d6; color: #c1843d; font-size: 25px; }
        .favorites-empty h2 { margin: 0 0 8px; color: #102a43; font-family: 'Playfair Display', serif; font-size: 30px; }
        .favorites-empty p { margin: 0 auto 22px; color: #64748b; font-size: 14px; }
        .favorites-browse { display: inline-flex; align-items: center; gap: 8px; padding: 13px 18px; border-radius: 9px; background: #102a43; color: #fff; font-size: 13px; font-weight: 700; }
        .favorites-browse:hover { background: #238b8d; color: #fff; }
        @media (max-width: 800px) { .favorites-hero-inner { align-items: start; flex-direction: column; } .favorites-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 560px) { .favorites-hero { padding: 132px 20px 42px; } .favorites-main { padding: 38px 20px 65px; } .favorites-grid { grid-template-columns: 1fr; } .favorites-toolbar { align-items: start; flex-direction: column; } .saved-count { min-width: 125px; } }
    </style>
</head>
<body class="favorites-page">
<?php include __DIR__ . '/partials/nav.php'; ?>

<section class="favorites-hero">
    <div class="favorites-hero-inner">
        <div>
            <span class="favorites-kicker">Your property shortlist</span>
            <h1>Saved Properties</h1>
            <p>Keep the places that feel like the right next move close at hand.</p>
        </div>
        <div class="saved-count">
            <strong><?php echo $favorite_count; ?></strong>
            <span><?php echo $favorite_count === 1 ? 'saved property' : 'saved properties'; ?></span>
        </div>
    </div>
</section>

<main class="favorites-main">
    <?php if ($favorite_count === 0): ?>
        <div class="favorites-empty">
            <i class="fa-regular fa-heart"></i>
            <h2>Your shortlist is waiting</h2>
            <p>Save a property while exploring and it will appear here for easy comparison.</p>
            <a href="properties.php" class="favorites-browse"><i class="fa-solid fa-compass"></i> Explore properties</a>
        </div>
    <?php else: ?>
        <div class="favorites-toolbar">
            <h2>Places worth another look</h2>
            <a href="properties.php"><i class="fa-solid fa-arrow-left"></i> Continue exploring</a>
        </div>
        <div class="favorites-grid">
            <?php while ($property = $result->fetch_assoc()): ?>
                <?php
                $property_id = (int) $property['property_id'];
                $image = !empty($property['image']) ? 'dashboard/' . ltrim($property['image'], '/') : 'assets/images/img_1.jpg';
                $price = (float) ($property['price_per_sq_ft'] ?? 0) * (float) ($property['area_sq_ft'] ?? 0);
                ?>
                <article class="favorite-card">
                    <a href="property-single.php?id=<?php echo $property_id; ?>" class="favorite-image">
                        <span class="favorite-badge">Saved <?php echo e($property['purpose'] ?? 'Property'); ?></span>
                        <img src="<?php echo e($image); ?>" alt="<?php echo e($property['title']); ?>">
                    </a>
                    <div class="favorite-content">
                        <div class="favorite-price">₹<?php echo number_format($price); ?></div>
                        <div class="favorite-title"><?php echo e($property['title']); ?></div>
                        <div class="favorite-purpose"><i class="fa-solid fa-house"></i> <?php echo e($property['purpose'] ?? 'Property'); ?></div>
                        <div class="favorite-actions">
                            <a href="property-single.php?id=<?php echo $property_id; ?>" class="favorite-details">View details <i class="fa-solid fa-arrow-right"></i></a>
                            <form action="toggle_favourite.php" method="post">
                                <input type="hidden" name="property_id" value="<?php echo $property_id; ?>">
                                <input type="hidden" name="redirect" value="favorites.php">
                                <input type="hidden" name="desired" value="0">
                                <button type="submit" class="favorite-remove" aria-label="Remove <?php echo e($property['title']); ?> from saved properties"><i class="fa-solid fa-trash-can"></i></button>
                            </form>
                        </div>
                    </div>
                </article>
            <?php endwhile; ?>
        </div>
    <?php endif; ?>
</main>

<?php include __DIR__ . '/partials/footer.php'; ?>

</body>
</html>
<?php mysqli_stmt_close($stmt); ?>
