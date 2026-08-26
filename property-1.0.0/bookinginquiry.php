<?php
session_start();
$base = '';


require_once __DIR__ . '/connection.php';



if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];



if (!isset($_GET['property_id']) || !is_numeric($_GET['property_id'])) {
    die("Invalid Property ID.");
}

$property_id = (int) $_GET['property_id'];



$user_sql = "SELECT user_id, name, email
             FROM users
             WHERE user_id = $user_id
             LIMIT 1";

$user_result = mysqli_query($conn, $user_sql);

if (!$user_result || mysqli_num_rows($user_result) == 0) {
    die("User not found.");
}

$user = mysqli_fetch_assoc($user_result);




$property_sql = "
    SELECT 
        p.property_id,
        p.title,
        p.purpose,
        p.status,
        pp.area_sq_ft,
        pp.price_per_sq_ft,
        pp.total_price
    FROM properties p
    LEFT JOIN property_prices pp
        ON p.property_id = pp.property_id
    WHERE p.property_id = $property_id
    LIMIT 1
";

$property_result = mysqli_query($conn, $property_sql);

if (!$property_result || mysqli_num_rows($property_result) == 0) {
    die("Property not found.");
}

$property = mysqli_fetch_assoc($property_result);



date_default_timezone_set("Asia/Kolkata");

$current_day  = date("l");
$current_date = date("Y-m-d");
$current_time = date("H:i:s");




$total_price = $property['total_price'] ?? 0;

if (!$total_price && $property['area_sq_ft'] && $property['price_per_sq_ft']) {
    $total_price =
        $property['area_sq_ft'] *
        $property['price_per_sq_ft'];
}

?>
<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Buy Property | PropertySales</title>


    <!-- Bootstrap -->
    <link
        href="assets/css/bootstrap.css"
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link
        href="assets/css/bootstrap-icons.min.css"
        rel="stylesheet"
    >

    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/theme.css">


    <link rel="stylesheet" href="assets/css/bookinginquiry.css">

</head>


<body class="booking-page property-page-shell">


<?php include __DIR__ . '/partials/nav.php'; ?>



<!-- =========================================
     MAIN CONTENT
========================================= -->

<div class="page-wrapper">

    <div class="container">


        <!-- PAGE HEADING -->

        <div class="page-heading">

            <div class="small-title">
                Property Purchase
            </div>

            <h1>
                Confirm Your Purchase
            </h1>

            <p>
                Review the property and buyer information before confirming.
            </p>

        </div>



        <!-- MAIN CARD -->

        <div class="main-card">

            <div class="row g-0">


                <!-- =====================================
                     PROPERTY DETAILS
                ====================================== -->

                <div class="col-lg-7">

                    <div class="property-section">


                        <div class="property-icon">

                            <i class="bi bi-house-door-fill"></i>

                        </div>


                        <h2 class="property-title">

                            <?= htmlspecialchars($property['title']); ?>

                        </h2>


                        <div class="property-meta">

                            <?php if (!empty($property['purpose'])): ?>

                                <span class="badge-custom badge-purpose">

                                    <i class="bi bi-tag me-1"></i>

                                    <?= htmlspecialchars(
                                        ucfirst($property['purpose'])
                                    ); ?>

                                </span>

                            <?php endif; ?>


                            <?php if (!empty($property['status'])): ?>

                                <span class="badge-custom badge-status">

                                    <i class="bi bi-check-circle me-1"></i>

                                    <?= htmlspecialchars(
                                        ucfirst($property['status'])
                                    ); ?>

                                </span>

                            <?php endif; ?>

                        </div>



                        <!-- PRICE -->

                        <div class="price-box">

                            <div class="price-label">
                                TOTAL PROPERTY PRICE
                            </div>

                            <div class="total-price">

                                â‚¹ <?= number_format(
                                    (float)$total_price,
                                    2
                                ); ?>

                            </div>

                            <?php if (!empty($property['area_sq_ft'])): ?>

                                <div class="price-detail mt-1">

                                    <?= number_format(
                                        (float)$property['area_sq_ft'],
                                        2
                                    ); ?>

                                    sq. ft.

                                    <?php if (!empty($property['price_per_sq_ft'])): ?>

                                        Ã— â‚¹<?= number_format(
                                            (float)$property['price_per_sq_ft'],
                                            2
                                        ); ?>/sq. ft.

                                    <?php endif; ?>

                                </div>

                            <?php endif; ?>

                        </div>



                        <!-- PROPERTY INFORMATION -->

                        <div class="info-box">

                            <div class="info-row">

                                <span class="info-label">
                                    Property ID
                                </span>

                                <span class="info-value">
                                    #<?= $property['property_id']; ?>
                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    Property Type
                                </span>

                                <span class="info-value">

                                    <?= !empty($property['purpose'])
                                        ? htmlspecialchars(
                                            ucfirst($property['purpose'])
                                        )
                                        : 'Property'; ?>

                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    Area
                                </span>

                                <span class="info-value">

                                    <?= !empty($property['area_sq_ft'])
                                        ? number_format(
                                            (float)$property['area_sq_ft'],
                                            2
                                        ) . ' sq. ft.'
                                        : 'N/A'; ?>

                                </span>

                            </div>


                            <div class="info-row">

                                <span class="info-label">
                                    Price / Sq. Ft.
                                </span>

                                <span class="info-value">

                                    <?= !empty($property['price_per_sq_ft'])
                                        ? 'â‚¹' . number_format(
                                            (float)$property['price_per_sq_ft'],
                                            2
                                        )
                                        : 'N/A'; ?>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- =====================================
                     BUYER DETAILS
                ====================================== -->

                <div class="col-lg-5">

                    <div class="buyer-section">


                        <div class="section-title">

                            <i class="bi bi-person-check me-2 text-primary"></i>

                            Buyer Information

                        </div>


                        <!-- BUYER CARD -->

                        <div class="buyer-card">

                            <div class="d-flex align-items-center">

                                <div class="buyer-icon">

                                    <i class="bi bi-person-fill"></i>

                                </div>

                                <div>

                                    <div class="buyer-name">
                                        <?= htmlspecialchars(
                                            $user['name']
                                        ); ?>

                                    </div>

                                    <div class="buyer-email">

                                        <?= htmlspecialchars(
                                            $user['email']
                                        ); ?>

                                    </div>

                                </div>

                            </div>

                        </div>



                        <!-- BOOKING INFORMATION -->

                        <div class="section-title">

                            <i class="bi bi-calendar-check me-2 text-primary"></i>

                            Purchase Information

                        </div>


                        <div class="booking-box purchase-info-grid">


                            <div class="booking-item purchase-day-item">

                                <div class="booking-item-icon">

                                    <i class="bi bi-calendar-event"></i>

                                </div>

                                <div>

                                    <div class="booking-item-label">
                                        DAY
                                    </div>

                                    <div class="booking-item-value">

                                        <span id="selected-day"><?= $current_day; ?></span>

                                    </div>

                                </div>

                            </div>



                            <div class="booking-item purchase-field-item">

                                <div class="booking-item-icon">

                                    <i class="bi bi-calendar3"></i>

                                </div>

                                <div>

                                    <div class="booking-item-label">
                                        DATE
                                    </div>

                                    <div class="booking-item-value">

                                        <input type="date" id="booking-date-picker" name="booking_date" form="booking-form" min="<?= $current_date; ?>" value="<?= $current_date; ?>" required>

                                    </div>

                                </div>

                            </div>



                            <div class="booking-item purchase-field-item">

                                <div class="booking-item-icon">

                                    <i class="bi bi-clock"></i>

                                </div>

                                <div>

                                    <div class="booking-item-label">
                                        TIME
                                    </div>

                                    <div class="booking-item-value">

                                        <input type="time" name="booking_time" form="booking-form" value="<?= date('H:i'); ?>" required>

                                    </div>

                                </div>

                            </div>


                        </div>



                        <!-- TERMS -->

                        <div class="terms">

                            <i class="bi bi-info-circle-fill me-2"></i>

                            By clicking <strong>Confirm Purchase</strong>,
                            you agree to submit this property purchase
                            request. Your booking will initially be marked
                            as <strong>Pending</strong>.

                        </div>



                        <!-- CONFIRM FORM -->

                        <form
                            id="booking-form"
                            action="confirm-booking.php"
                            method="POST"
                        >

                            <input
                                type="hidden"
                                name="property_id"
                                value="<?= $property['property_id']; ?>"
                            >

                            <button
                                type="submit"
                                class="btn-confirm"
                            >

                                <i class="bi bi-check-circle me-2"></i>

                                Confirm Purchase

                            </button>

                        </form>



                        <!-- BACK BUTTON -->

                        <a
                            href="property-single.php?property_id=<?= $property['property_id']; ?>"
                            class="btn btn-back"
                        >

                            <i class="bi bi-arrow-left me-2"></i>

                            Back to Property

                        </a>


                        <div class="secure-text">

                            <i class="bi bi-shield-check me-1"></i>

                            Your information is securely stored.

                        </div>


                    </div>

                </div>


            </div>

        </div>

    </div>

</div>



<?php include __DIR__ . '/partials/footer.php'; ?>


<!-- Bootstrap JS -->

<script
    src="assets/js/bootstrap.bundle.min.js">
</script>

<script src="assets/js/aos.js"></script>
<script src="assets/js/tiny-slider.js"></script>
<script src="assets/js/navbar.js"></script>
<script src="assets/js/custom.js"></script>
<script src="assets/js/bookinginquiry.js"></script>


</body>
</html>
