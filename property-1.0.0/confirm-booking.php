<?php
session_start();
$base = '';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$property_id = (int) ($_POST['property_id'] ?? 0);

if ($property_id <= 0) {
    die('Invalid property.');
}

require_once __DIR__ . '/connection.php';

$user_id = (int) $_SESSION['user_id'];


/* =========================================
   GET USER DETAILS
========================================= */

$user_stmt = mysqli_prepare(
    $conn,
    'SELECT name, email FROM users WHERE user_id = ? LIMIT 1'
);

mysqli_stmt_bind_param($user_stmt, 'i', $user_id);
mysqli_stmt_execute($user_stmt);

$user = mysqli_fetch_assoc(
    mysqli_stmt_get_result($user_stmt)
);

mysqli_stmt_close($user_stmt);

if (!$user) {
    die('User not found.');
}


/* =========================================
   GET PROPERTY DETAILS
========================================= */

$property_stmt = mysqli_prepare(
    $conn,
    'SELECT p.title, (SELECT pi.image FROM property_images pi WHERE pi.property_id = p.property_id ORDER BY pi.image_id DESC LIMIT 1) AS image FROM properties p WHERE p.property_id = ? LIMIT 1'
);

mysqli_stmt_bind_param(
    $property_stmt,
    'i',
    $property_id
);

mysqli_stmt_execute($property_stmt);

$property = mysqli_fetch_assoc(
    mysqli_stmt_get_result($property_stmt)
);

mysqli_stmt_close($property_stmt);

if (!$property) {
    die('Property not found.');
}


/* =========================================
   GET VISIT DETAILS
   USER SELECTS DAY, DATE AND TIME
========================================= */

$booking_date = trim($_POST['booking_date'] ?? '');
$booking_time = trim($_POST['booking_time'] ?? '');

/* =========================================
   VALIDATE DATE
========================================= */

$date_object = DateTime::createFromFormat(
    'Y-m-d',
    $booking_date
);

if (
    !$date_object ||
    $date_object->format('Y-m-d') !== $booking_date
) {
    die('Please select a valid visit date.');
}


/* =========================================
   VALIDATE TIME
========================================= */

$time_object = DateTime::createFromFormat(
    'H:i',
    $booking_time
);

if (
    !$time_object ||
    $time_object->format('H:i') !== $booking_time
) {
    die('Please select a valid visit time.');
}


/* =========================================
   DATE CANNOT BE IN PAST
========================================= */

$today = new DateTime('today');

if ($date_object < $today) {
    die('Visit date cannot be in the past.');
}

$booking_day = $date_object->format('l');


/* =========================================
   FORMAT TIME
========================================= */

$booking_time = $time_object->format('H:i:s');

$booking_status = 'pending';


/* =========================================
   INSERT BOOKING
========================================= */

$booking_stmt = mysqli_prepare(
    $conn,
    'INSERT INTO property_bookings
    (
        user_id,
        buyer_name,
        buyer_email,
        property_id,
        property_name,
        booking_day,
        booking_date,
        booking_time,
        booking_status  
    )
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
);

mysqli_stmt_bind_param(
    $booking_stmt,
    'ississsss',
    $user_id,
    $user['name'],
    $user['email'],
    $property_id,
    $property['title'],
    $booking_day,
    $booking_date,
    $booking_time,
    $booking_status
);


if (!mysqli_stmt_execute($booking_stmt)) {
    die(
        'Booking could not be saved: '
        . mysqli_stmt_error($booking_stmt)
    );
}


$booking_id = mysqli_insert_id($conn);

mysqli_stmt_close($booking_stmt);


/* =========================================
   DISPLAY FORMATTED DETAILS
========================================= */

$display_date = date(
    'd M Y',
    strtotime($booking_date)
);

$display_time = date(
    'h:i A',
    strtotime($booking_time)
);

?>

<!doctype html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        Visit Scheduled | Property
    </title>


    <!-- Bootstrap -->

    <link
        rel="stylesheet"
        href="assets/css/bootstrap.css"
    >

    <link rel="stylesheet" href="assets/fonts/icomoon/style.css">
    <link rel="stylesheet" href="assets/fonts/flaticon/font/flaticon.css">
    <link rel="stylesheet" href="assets/css/tiny-slider.css">
    <link rel="stylesheet" href="assets/css/aos.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/theme.css">
    <link rel="stylesheet" href="assets/css/property-pages.css">


    <!-- Bootstrap Icons -->

    <link
        rel="stylesheet"
        href="assets/css/bootstrap-icons.min.css"
    >


    <link rel="stylesheet" href="assets/css/confirm-booking.css">

</head>


<body class="confirmation-page property-page-shell">


<?php include __DIR__ . '/partials/nav.php'; ?>


<!-- =========================================
     CONFIRMATION SECTION
========================================= -->

<section class="confirmation-section">


    <!-- Background decoration -->

    <div class="bg-circle circle-one"></div>

    <div class="bg-circle circle-two"></div>


    <div class="container">


        <div class="confirmation-card">


            <!-- =====================================
                 SUCCESS HEADER
            ====================================== -->

            <div class="success-header">


                <div class="success-icon">

                    <i class="bi bi-check-lg"></i>

                </div>


                <span class="success-label">

                    Visit Request Submitted

                </span>


                <h1>

                    Your Property Visit is Scheduled

                </h1>


                <p>

                    Your visit request has been successfully
                    submitted. Please keep your booking ID for
                    future reference.

                </p>


            </div>



            <!-- =====================================
                 BODY
            ====================================== -->

            <div class="confirmation-body">


                <!-- BOOKING ID -->

                <div class="booking-id-box">

                    <div>

                        <div class="booking-id-label">

                            VISIT / BOOKING ID

                        </div>

                        <div class="booking-id">

                            #<?php echo $booking_id; ?>

                        </div>

                    </div>


                    <div>

                        <span class="badge bg-warning text-dark px-3 py-2">

                            <i class="bi bi-clock me-1"></i>

                            Pending

                        </span>

                    </div>

                </div>



                <!-- PROPERTY -->

                <div class="section-title">

                    <i class="bi bi-house-door-fill"></i>

                    Property Details

                </div>


                <div class="property-box">


                    <div class="property-icon">

                        <i class="bi bi-buildings-fill"></i>

                    </div>


                    <div>

                        <div class="property-label">

                            Selected Property

                        </div>


                        <h2 class="property-name">

                            <?php
                            echo htmlspecialchars(
                                $property['title'],
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </h2>


                        <div class="property-number">

                            Property ID:

                            <strong>
                                #<?php echo $property_id; ?>
                            </strong>

                        </div>

                    </div>

                </div>



                <!-- VISIT SCHEDULE -->

                <div class="section-title">

                    <i class="bi bi-calendar-check-fill"></i>

                    Visit Schedule

                </div>


                <div class="info-grid">


                    <!-- DAY -->

                    <div class="info-card">


                        <div class="info-icon">

                            <i class="bi bi-calendar-event"></i>

                        </div>


                        <div class="info-label">

                            Visit Day

                        </div>


                        <div class="info-value">

                            <?php
                            echo htmlspecialchars(
                                $booking_day,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </div>

                    </div>



                    <!-- DATE -->

                    <div class="info-card">


                        <div class="info-icon">

                            <i class="bi bi-calendar3"></i>

                        </div>


                        <div class="info-label">

                            Visit Date

                        </div>


                        <div class="info-value">

                            <?php
                            echo htmlspecialchars(
                                $display_date,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </div>

                    </div>



                    <!-- TIME -->

                    <div class="info-card">


                        <div class="info-icon">

                            <i class="bi bi-clock-fill"></i>

                        </div>


                        <div class="info-label">

                            Visit Time

                        </div>


                        <div class="info-value">

                            <?php
                            echo htmlspecialchars(
                                $display_time,
                                ENT_QUOTES,
                                'UTF-8'
                            );
                            ?>

                        </div>

                    </div>


                </div>



                <!-- VISITOR -->

                <div class="section-title">

                    <i class="bi bi-person-check-fill"></i>

                    Visitor Information

                </div>


                <div class="visitor-box">


                    <div class="visitor-row">


                        <div class="visitor-avatar">

                            <i class="bi bi-person-fill"></i>

                        </div>


                        <div>

                            <div class="visitor-name">

                                <?php
                                echo htmlspecialchars(
                                    $user['name'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>

                            </div>


                            <div class="visitor-email">

                                <i class="bi bi-envelope me-1"></i>

                                <?php
                                echo htmlspecialchars(
                                    $user['email'],
                                    ENT_QUOTES,
                                    'UTF-8'
                                );
                                ?>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- STATUS -->

                <div class="status-box">


                    <div class="status-icon">

                        <i class="bi bi-info-circle-fill"></i>

                    </div>


                    <div>

                        <div class="status-title">

                            Visit Request Pending

                        </div>


                        <div class="status-text">

                            Your requested visit time has been sent
                            to the property administrator. The admin
                            will review your request and confirm the
                            visit.

                        </div>

                    </div>

                </div>



                <!-- BUTTONS -->

                <div class="action-buttons">


                    <a
                        href="properties.php"
                        class="btn-primary-custom"
                    >

                        <i class="bi bi-buildings me-2"></i>

                        Browse Properties

                    </a>


                    <a
                        href="profile.php"
                        class="btn-secondary-custom"
                    >

                        <i class="bi bi-person me-2"></i>

                        My Profile

                    </a>


                </div>


                <!-- SECURITY -->

                <div class="secure-note">

                    <i class="bi bi-shield-check me-1"></i>

                    Your visitor information is securely stored.

                </div>


            </div>

        </div>

    </div>

</section>


<?php include __DIR__ . '/partials/footer.php'; ?>


<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/aos.js"></script>

<script src="assets/js/custom.js"></script>


</body>

</html>
