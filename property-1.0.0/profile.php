<?php

session_start();

/* =========================================================
   LOGIN CHECK
========================================================= */

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}


/* =========================================================
   DATABASE CONNECTION
========================================================= */

require_once __DIR__ . '/connection.php';


/* =========================================================
   USER ID
========================================================= */

$user_id = intval($_SESSION['user_id']);


/* =========================================================
   GET USER DATA
========================================================= */

$user_sql = "SELECT
                user_id,
                name,
                email,
                mobile,
                role,
                signup_at
             FROM users
             WHERE user_id = $user_id
             LIMIT 1";

$user_result = mysqli_query($conn, $user_sql);

if (!$user_result) {
    die("User query failed: " . mysqli_error($conn));
}

if (mysqli_num_rows($user_result) == 0) {

    session_unset();
    session_destroy();

    header("Location: login.php");
    exit();
}

$user = mysqli_fetch_assoc($user_result);


/* =========================================================
   GET PROFILE DATA
========================================================= */

$profile_sql = "SELECT
                    profile_id,
                    user_id,
                    image,
                    bio,
                    created_at,
                    updated_at
                FROM user_profiles
                WHERE user_id = $user_id
                LIMIT 1";

$profile_result = mysqli_query($conn, $profile_sql);

if (!$profile_result) {
    die("Profile query failed: " . mysqli_error($conn));
}

$profile = null;

if (mysqli_num_rows($profile_result) > 0) {
    $profile = mysqli_fetch_assoc($profile_result);
}

mysqli_query($conn, "CREATE TABLE IF NOT EXISTS user_feedback (feedback_id INT AUTO_INCREMENT PRIMARY KEY, user_id INT NOT NULL, rating TINYINT NOT NULL, message TEXT NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, INDEX(user_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

if (isset($_POST['submit_feedback']) && ($user['role'] ?? 'user') !== 'admin') {
    csrf_verify();
    $feedback_rating = (int) ($_POST['rating'] ?? 0);
    $feedback_message = trim($_POST['feedback_message'] ?? '');
    if ($feedback_rating < 1 || $feedback_rating > 5 || $feedback_message === '') {
        die('Please select a rating and write your feedback.');
    }

    $feedback_stmt = mysqli_prepare($conn, 'INSERT INTO user_feedback (user_id, rating, message) VALUES (?, ?, ?)');
    mysqli_stmt_bind_param($feedback_stmt, 'iis', $user_id, $feedback_rating, $feedback_message);
    mysqli_stmt_execute($feedback_stmt);
    mysqli_stmt_close($feedback_stmt);
    header('Location: profile.php?feedback=1');
    exit();
}


/* =========================================================
   UPDATE PROFILE
========================================================= */

if (isset($_POST['update_profile'])) {
    csrf_verify();

    /* -----------------------------------------------------
       GET FORM DATA
    ----------------------------------------------------- */

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $bio = trim($_POST['bio'] ?? '');


    /* -----------------------------------------------------
       VALIDATION
    ----------------------------------------------------- */

    if ($name === '') {
        die("Name is required.");
    }

    if ($email === '') {
        die("Email is required.");
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Please enter a valid email address.");
    }

    if ($mobile === '') {
        die("Mobile number is required.");
    }

    if (!preg_match('/^[0-9]{10}$/', $mobile)) {
        die("Mobile number must contain exactly 10 digits.");
    }


    /* -----------------------------------------------------
       ESCAPE
    ----------------------------------------------------- */

    $name = mysqli_real_escape_string($conn, $name);
    $email = mysqli_real_escape_string($conn, $email);
    $mobile = mysqli_real_escape_string($conn, $mobile);
    $bio = mysqli_real_escape_string($conn, $bio);


    /* -----------------------------------------------------
       CHECK EMAIL
    ----------------------------------------------------- */

    $email_check_sql = "SELECT user_id
                        FROM users
                        WHERE email = '$email'
                        AND user_id != $user_id
                        LIMIT 1";

    $email_check_result = mysqli_query(
        $conn,
        $email_check_sql
    );

    if (!$email_check_result) {
        die("Email check failed: " . mysqli_error($conn));
    }

    if (mysqli_num_rows($email_check_result) > 0) {
        die("This email address is already registered.");
    }


    /* -----------------------------------------------------
       UPDATE USERS TABLE
    ----------------------------------------------------- */

    $update_user_sql = "UPDATE users
                        SET
                            name = '$name',
                            email = '$email',
                            mobile = '$mobile'
                        WHERE user_id = $user_id";

    if (!mysqli_query($conn, $update_user_sql)) {
        die(
            "User information update failed: "
            . mysqli_error($conn)
        );
    }


    /* -----------------------------------------------------
       IMAGE
    ----------------------------------------------------- */

    $image_name = null;

    if (
        isset($_FILES['image']) &&
        $_FILES['image']['error'] === 0
    ) {

        /* Check size */

        if ($_FILES['image']['size'] > 5 * 1024 * 1024) {
            die("Image size must be less than 5 MB.");
        }

        /* Verify this is actually an image (checks real file content,
           not just the filename) and derive a safe extension from it. */

        $allowed_mimes = [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ];

        $image_info = @getimagesize($_FILES['image']['tmp_name']);

        if ($image_info === false || !isset($allowed_mimes[$image_info['mime']])) {
            die(
                "Only JPG, JPEG, PNG and WEBP images are allowed."
            );
        }

        $extension = $allowed_mimes[$image_info['mime']];


        /* Upload folder */

        $upload_folder = "uploads/";

        if (!is_dir($upload_folder)) {
            mkdir(
                $upload_folder,
                0755,
                true
            );
        }


        /* Delete old image */

        if (
            $profile &&
            !empty($profile['image'])
        ) {

            $old_image =
                $upload_folder
                . $profile['image'];

            if (
                file_exists($old_image) &&
                is_file($old_image)
            ) {
                unlink($old_image);
            }
        }


        /* New image name */

        $image_name =
            time()
            . "_"
            . $user_id
            . "_"
            . bin2hex(random_bytes(4))
            . "."
            . $extension;


        $image_path =
            $upload_folder
            . $image_name;


        /* Upload */

        if (!move_uploaded_file(
            $_FILES['image']['tmp_name'],
            $image_path
        )) {

            die("Image upload failed.");
        }
    }


    /* -----------------------------------------------------
       CHECK PROFILE
    ----------------------------------------------------- */

    $check_profile_sql = "SELECT profile_id
                          FROM user_profiles
                          WHERE user_id = $user_id
                          LIMIT 1";

    $check_profile_result = mysqli_query(
        $conn,
        $check_profile_sql
    );

    if (!$check_profile_result) {
        die(
            "Profile check failed: "
            . mysqli_error($conn)
        );
    }


    /* -----------------------------------------------------
       UPDATE EXISTING PROFILE
    ----------------------------------------------------- */

    if (mysqli_num_rows($check_profile_result) > 0) {

        if ($image_name !== null) {

            $profile_update_sql = "UPDATE user_profiles
                                   SET
                                       image = '$image_name',
                                       bio = '$bio',
                                       updated_at = NOW()
                                   WHERE user_id = $user_id";

        } else {

            $profile_update_sql = "UPDATE user_profiles
                                   SET
                                       bio = '$bio',
                                       updated_at = NOW()
                                   WHERE user_id = $user_id";
        }


        if (!mysqli_query(
            $conn,
            $profile_update_sql
        )) {

            die(
                "Profile update failed: "
                . mysqli_error($conn)
            );
        }

    }


    /* -----------------------------------------------------
       CREATE PROFILE
    ----------------------------------------------------- */

    else {

        if ($image_name !== null) {

            $profile_insert_sql = "INSERT INTO user_profiles
                                   (
                                       user_id,
                                       image,
                                       bio,
                                       created_at,
                                       updated_at
                                   )
                                   VALUES
                                   (
                                       $user_id,
                                       '$image_name',
                                       '$bio',
                                       NOW(),
                                       NOW()
                                   )";

        } else {

            $profile_insert_sql = "INSERT INTO user_profiles
                                   (
                                       user_id,
                                       bio,
                                       created_at,
                                       updated_at
                                   )
                                   VALUES
                                   (
                                       $user_id,
                                       '$bio',
                                       NOW(),
                                       NOW()
                                   )";
        }


        if (!mysqli_query(
            $conn,
            $profile_insert_sql
        )) {

            die(
                "Profile creation failed: "
                . mysqli_error($conn)
            );
        }
    }


    /* -----------------------------------------------------
       REFRESH
    ----------------------------------------------------- */

    header(
        "Location: profile.php?updated=1"
    );

    exit();
}


/* =========================================================
   MANAGE PROPERTY VISITS
========================================================= */

if (isset($_POST['manage_visit'])) {
    csrf_verify();
    $booking_id = (int) ($_POST['booking_id'] ?? 0);
    $visit_action = $_POST['visit_action'] ?? '';

    $booking_check = mysqli_prepare($conn, "SELECT booking_id, booking_status FROM property_bookings WHERE booking_id = ? AND user_id = ? LIMIT 1");
    mysqli_stmt_bind_param($booking_check, 'ii', $booking_id, $user_id);
    mysqli_stmt_execute($booking_check);
    $booking = mysqli_fetch_assoc(mysqli_stmt_get_result($booking_check));
    mysqli_stmt_close($booking_check);

    if (!$booking || !in_array($booking['booking_status'], ['pending', 'accepted'], true)) {
        die('This visit can no longer be changed.');
    }

    if (in_array($visit_action, ['bought', 'not_bought'], true)) {
        $visit_time_stmt = mysqli_prepare($conn, 'SELECT booking_date, booking_time FROM property_bookings WHERE booking_id = ? AND user_id = ? LIMIT 1');
        mysqli_stmt_bind_param($visit_time_stmt, 'ii', $booking_id, $user_id);
        mysqli_stmt_execute($visit_time_stmt);
        $visit_time = mysqli_fetch_assoc(mysqli_stmt_get_result($visit_time_stmt));
        mysqli_stmt_close($visit_time_stmt);
        if (!$visit_time || strtotime($visit_time['booking_date'] . ' ' . $visit_time['booking_time']) > time()) {
            die('You can choose an outcome after the scheduled visit time.');
        }
        $outcome = $visit_action === 'bought' ? 'bought' : 'not_bought';
        $outcome_stmt = mysqli_prepare($conn, "UPDATE property_bookings SET booking_status = ? WHERE booking_id = ? AND user_id = ? AND booking_status IN ('pending', 'accepted')");
        mysqli_stmt_bind_param($outcome_stmt, 'sii', $outcome, $booking_id, $user_id);
        mysqli_stmt_execute($outcome_stmt);
        mysqli_stmt_close($outcome_stmt);
        header('Location: profile.php?visit_updated=' . $outcome);
        exit();
    }

    if ($booking['booking_status'] !== 'pending') {
        die('Only pending visits can be rescheduled or cancelled.');
    }

    if ($visit_action === 'cancel') {
        $cancel_stmt = mysqli_prepare($conn, "UPDATE property_bookings SET booking_status = 'cancelled' WHERE booking_id = ? AND user_id = ? AND booking_status = 'pending'");
        mysqli_stmt_bind_param($cancel_stmt, 'ii', $booking_id, $user_id);
        mysqli_stmt_execute($cancel_stmt);
        mysqli_stmt_close($cancel_stmt);
        header('Location: profile.php?visit_updated=cancelled');
        exit();
    }

    if ($visit_action === 'reschedule') {
        $new_date = trim($_POST['booking_date'] ?? '');
        $new_time = trim($_POST['booking_time'] ?? '');
        $date_object = DateTime::createFromFormat('Y-m-d', $new_date);
        $time_object = DateTime::createFromFormat('H:i', $new_time);

        if (!$date_object || $date_object->format('Y-m-d') !== $new_date || $date_object < new DateTime('today') || !$time_object || $time_object->format('H:i') !== $new_time) {
            die('Please select a valid future visit date and time.');
        }

        $new_day = $date_object->format('l');
        $new_time = $time_object->format('H:i:s');
        $reschedule_stmt = mysqli_prepare($conn, "UPDATE property_bookings SET booking_day = ?, booking_date = ?, booking_time = ? WHERE booking_id = ? AND user_id = ? AND booking_status = 'pending'");
        mysqli_stmt_bind_param($reschedule_stmt, 'sssii', $new_day, $new_date, $new_time, $booking_id, $user_id);
        mysqli_stmt_execute($reschedule_stmt);
        mysqli_stmt_close($reschedule_stmt);
        header('Location: profile.php?visit_updated=rescheduled');
        exit();
    }
}

$visit_stmt = mysqli_prepare($conn, "SELECT booking_id, property_name, booking_day, booking_date, booking_time, booking_status FROM property_bookings WHERE user_id = ? ORDER BY booking_date ASC, booking_time ASC");
mysqli_stmt_bind_param($visit_stmt, 'i', $user_id);
mysqli_stmt_execute($visit_stmt);
$visit_result = mysqli_stmt_get_result($visit_stmt);


/* =========================================================
   INITIAL
========================================================= */

$initial = strtoupper(
    substr(
        trim($user['name']),
        0,
        1
    )
);

$profile_completion = 50;
$profile_role = strtolower($user['role'] ?? 'user');
$is_agent = $profile_role === 'agent';

if ($profile && !empty($profile['image'])) {
    $profile_completion += 25;
}

if ($profile && !empty($profile['bio'])) {
    $profile_completion += 25;
}

?>

<!DOCTYPE html>

<html lang="en">

<head>

    <?php
    $page_title = 'My Profile | REALTY';
    $base = '';

    include __DIR__ . '/partials/head.php';
    ?>
    <link rel="stylesheet" href="assets/css/property-pages.css">


    <!-- =====================================================
         PROFILE CSS
    ====================================================== -->

    <link rel="stylesheet" href="assets/css/profile-page.css">

</head>


<body class="property-page-shell">


<?php include __DIR__ . '/partials/nav.php'; ?>


<!-- =========================================================
     PAGE TITLE
========================================================= -->

<div class="profile-title-area">

    <span class="eyebrow">
        My Account
    </span>

    <h1>
        My Profile
    </h1>

    <p>
        Manage your personal information and profile
    </p>

</div>



<!-- =========================================================
     PROFILE CONTAINER
========================================================= -->

<div class="profile-container">


    <!-- =====================================================
         PROFILE HERO
    ====================================================== -->

    <div class="profile-hero">


        <?php

        if (
            $profile &&
            !empty($profile['image']) &&
            file_exists(
                "uploads/" . $profile['image']
            )
        ) {

        ?>

            <img
                src="uploads/<?php
                    echo htmlspecialchars(
                        $profile['image']
                    );
                ?>"
                class="profile-avatar"
                alt="Profile Picture"
            >

        <?php

        } else {

        ?>

            <div class="profile-avatar-default">

                <?php
                echo htmlspecialchars($initial);
                ?>

            </div>

        <?php

        }

        ?>


        <div class="profile-hero-content">

            <div class="welcome">
                <?php echo htmlspecialchars(ucfirst($user['role'] ?? 'user')); ?> Account
            </div>


            <h2>

                <?php
                echo htmlspecialchars(
                    $user['name']
                );
                ?>

            </h2>


            <div class="profile-email">
                <i class="fa-regular fa-envelope"></i>
                <?php
                echo htmlspecialchars(
                    $user['email']
                );
                ?>

            </div>


            <div class="profile-mobile">
                <i class="fa-solid fa-phone"></i>
                <?php
                echo htmlspecialchars(
                    $user['mobile']
                );
                ?>

            </div>

        </div>


        <div class="hero-gold-line"></div>

    </div>

    <div class="profile-insights">
        <div class="completion-panel">
            <p class="insight-kicker">Profile strength</p>
            <div class="completion-content">
                <div class="completion-ring" style="--completion: <?php echo $profile_completion; ?>%;">
                    <strong><?php echo $profile_completion; ?>%</strong>
                </div>
                <div class="completion-copy">
                    <h3 class="insight-heading">Make your profile memorable</h3>
                    <p>Add a photo and short introduction so property conversations feel more personal.</p>
                </div>
            </div>
        </div>

        <div class="activity-panel">
            <p class="insight-kicker"><?php echo $is_agent ? 'Agent workspace' : 'Homefinder workspace'; ?></p>
            <h3 class="insight-heading"><?php echo $is_agent ? 'Build trust with every listing' : 'Ready for your next move'; ?></h3>
            <p><?php echo $is_agent ? 'Keep your identity polished so clients know who they are working with.' : 'Your account is set up to explore properties and keep your details current.'; ?></p>
            <div class="activity-bars" aria-hidden="true">
                <span class="activity-bar"></span>
                <span class="activity-bar"></span>
                <span class="activity-bar"></span>
                <span class="activity-bar"></span>
                <span class="activity-bar"></span>
            </div>
        </div>
    </div>



    <!-- =====================================================
         PROFILE BODY
    ====================================================== -->

    <div class="profile-body">


        <!-- =================================================
             SUCCESS
        ================================================== -->

        <?php

        if (
            isset($_GET['updated']) &&
            $_GET['updated'] == '1'
        ) {

        ?>

            <div class="success-message">

                <span class="success-check">
                    âœ“
                </span>

                <span>
                    Your profile has been updated successfully.
                </span>

            </div>

        <?php

        }

        ?>

        <?php if (isset($_GET['visit_updated'])): ?>
            <div class="success-message">
                <span class="success-check"><i class="fa-solid fa-check"></i></span>
                <span>Your visit was <?php echo htmlspecialchars(str_replace('_', ' ', $_GET['visit_updated'])); ?> successfully.</span>
            </div>
        <?php endif; ?>

        <div class="profile-section visits-section">
            <div class="section-header">
                <div class="section-icon"><i class="fa-regular fa-calendar-check"></i></div>
                <div><h3>My Visits</h3><p>Manage your scheduled property visits</p></div>
            </div>
            <?php if (mysqli_num_rows($visit_result) === 0): ?>
                <div class="visits-empty"><i class="fa-regular fa-calendar-xmark"></i><span>No property visits scheduled yet.</span><a href="properties.php">Explore properties <i class="fa-solid fa-arrow-right"></i></a></div>
            <?php else: ?>
                <div class="visit-list">
                    <?php while ($visit = mysqli_fetch_assoc($visit_result)): ?>
                        <div class="visit-card">
                            <div class="visit-card-main"><span class="visit-icon"><i class="fa-solid fa-house"></i></span><div><h4><?php echo htmlspecialchars($visit['property_name']); ?></h4><p><i class="fa-regular fa-calendar"></i> <?php echo date('d M Y', strtotime($visit['booking_date'])); ?> <span>Â·</span> <i class="fa-regular fa-clock"></i> <?php echo date('h:i A', strtotime($visit['booking_time'])); ?></p></div></div>
                            <div class="visit-card-actions"><span class="visit-status visit-status-<?php echo htmlspecialchars($visit['booking_status']); ?>"><?php echo $visit['booking_status'] === 'not_bought' ? 'Not Bought' : ucfirst(htmlspecialchars($visit['booking_status'])); ?></span>
                                <?php if ($visit['booking_status'] === 'pending' && strtotime($visit['booking_date'] . ' ' . $visit['booking_time']) > time()): ?>
                                    <details class="visit-manage"><summary><i class="fa-solid fa-pen"></i> Change visit</summary>
                                        <form method="post" class="visit-edit-form"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?php echo (int) $visit['booking_id']; ?>"><input type="hidden" name="visit_action" value="reschedule"><input type="date" name="booking_date" min="<?php echo date('Y-m-d'); ?>" value="<?php echo htmlspecialchars($visit['booking_date']); ?>" required><input type="time" name="booking_time" value="<?php echo date('H:i', strtotime($visit['booking_time'])); ?>" required><button type="submit" name="manage_visit">Save</button></form>
                                        <form method="post" class="visit-cancel-form"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?php echo (int) $visit['booking_id']; ?>"><input type="hidden" name="visit_action" value="cancel"><button type="submit" name="manage_visit">Cancel visit</button></form>
                                    </details>
                                <?php elseif (in_array($visit['booking_status'], ['pending', 'accepted'], true) && strtotime($visit['booking_date'] . ' ' . $visit['booking_time']) <= time()): ?>
                                    <form method="post" class="visit-outcome-form"><?= csrf_field() ?><input type="hidden" name="booking_id" value="<?php echo (int) $visit['booking_id']; ?>"><button type="submit" name="visit_action" value="bought" class="visit-bought"><i class="fa-solid fa-bag-shopping"></i> Bought</button><button type="submit" name="visit_action" value="not_bought" class="visit-not-bought"><i class="fa-solid fa-rotate-left"></i> Not Bought</button><input type="hidden" name="manage_visit" value="1"></form>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </div>

        <?php if (($user['role'] ?? 'user') !== 'admin' && isset($_GET['feedback'])): ?>
            <div class="success-message"><span class="success-check"><i class="fa-solid fa-check"></i></span><span>Thank you for sharing your feedback.</span></div>
        <?php endif; ?>

        <?php if (($user['role'] ?? 'user') !== 'admin'): ?>
        <div class="profile-section">
            <div class="section-header">
                <div class="section-icon"><i class="fa-regular fa-comment-dots"></i></div>
                <div><h3>Share Feedback</h3><p>Tell us about your REALTY experience</p></div>
            </div>
            <div class="feedback-card">
                <form method="post" class="feedback-form">
                    <?= csrf_field() ?>
                    <div class="feedback-rating" role="radiogroup" aria-label="Rate your experience">
                        <?php for ($rating = 1; $rating <= 5; $rating++): ?><input type="radio" id="rating-<?php echo $rating; ?>" name="rating" value="<?php echo $rating; ?>" required><label for="rating-<?php echo $rating; ?>" title="<?php echo $rating; ?> out of 5"><i class="fa-solid fa-star"></i></label><?php endfor; ?>
                    </div>
                    <textarea name="feedback_message" placeholder="Write your feedback..." maxlength="1000" required></textarea>
                    <button type="submit" name="submit_feedback" class="feedback-submit"><i class="fa-solid fa-paper-plane"></i> Send Feedback</button>
                </form>
            </div>
        </div>
        <?php endif; ?>

        <div class="profile-section">


            <div class="section-header">

                <div class="section-icon">
                    ðŸ‘¤
                </div>


                <div>

                    <h3>
                        Personal Information
                    </h3>

                    <p>
                        Your registered account details
                    </p>

                </div>

            </div>


            <div class="info-grid">


                <!-- NAME -->

                <div class="info-card">

                    <div class="info-label">
                        Full Name
                    </div>

                    <div class="info-value">

                        <?php
                        echo htmlspecialchars(
                            $user['name']
                        );
                        ?>

                    </div>

                </div>


                <!-- EMAIL -->

                <div class="info-card">

                    <div class="info-label">
                        Email Address
                    </div>

                    <div class="info-value">

                        <?php
                        echo htmlspecialchars(
                            $user['email']
                        );
                        ?>

                    </div>

                </div>


                <!-- MOBILE -->

                <div class="info-card">

                    <div class="info-label">
                        Mobile Number
                    </div>

                    <div class="info-value">

                        <?php
                        echo htmlspecialchars(
                            $user['mobile']
                        );
                        ?>

                    </div>

                </div>


                <!-- MEMBER -->

                <div class="info-card">

                    <div class="info-label">
                        Member Since
                    </div>

                    <div class="info-value">

                        <?php

                        echo date(
                            "d M Y",
                            strtotime(
                                $user['signup_at']
                            )
                        );

                        ?>

                    </div>

                </div>


            </div>

        </div>



        <!-- =================================================
             EDIT PROFILE
        ================================================== -->

        <div class="profile-section">


            <div class="section-header">

                <div class="section-icon">
                    âœŽ
                </div>


                <div>

                    <h3>
                        Edit Profile
                    </h3>

                    <p>
                        Update your personal information
                    </p>

                </div>

            </div>



            <form
                method="POST"
                enctype="multipart/form-data"
            >
                <?= csrf_field() ?>


                <div class="form-grid">


                    <!-- NAME -->

                    <div class="form-group">

                        <label for="name">
                            Full Name
                        </label>

                        <input
                            class="profile-input"
                            type="text"
                            id="name"
                            name="name"
                            value="<?php
                                echo htmlspecialchars(
                                    $user['name']
                                );
                            ?>"
                            placeholder="Enter your full name"
                            required
                        >

                    </div>



                    <!-- EMAIL -->

                    <div class="form-group">

                        <label for="email">
                            Email Address
                        </label>

                        <input
                            class="profile-input"
                            type="email"
                            id="email"
                            name="email"
                            value="<?php
                                echo htmlspecialchars(
                                    $user['email']
                                );
                            ?>"
                            placeholder="Enter your email"
                            required
                        >

                    </div>



                    <!-- MOBILE -->

                    <div class="form-group">

                        <label for="mobile">
                            Mobile Number
                        </label>

                        <input
                            class="profile-input"
                            type="text"
                            id="mobile"
                            name="mobile"
                            value="<?php
                                echo htmlspecialchars(
                                    $user['mobile']
                                );
                            ?>"
                            placeholder="Enter 10 digit mobile number"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            inputmode="numeric"
                            required
                        >

                    </div>



                    <!-- IMAGE -->

                    <div class="form-group">

                        <label for="image">
                            Profile Picture
                        </label>


                        <div class="image-upload-box">

                            <input
                                type="file"
                                id="image"
                                name="image"
                                accept=".jpg,.jpeg,.png,.webp"
                            >

                            <span class="image-note">
                                JPG, JPEG, PNG or WEBP Â· Maximum 5 MB
                            </span>

                        </div>

                    </div>



                    <!-- BIO -->

                    <div class="form-group full">

                        <label for="bio">
                            About You
                        </label>


                        <textarea
                            class="profile-textarea"
                            id="bio"
                            name="bio"
                            placeholder="Write something about yourself..."
                        ><?php

                        if (
                            $profile &&
                            !empty($profile['bio'])
                        ) {

                            echo htmlspecialchars(
                                $profile['bio']
                            );

                        }

                        ?></textarea>

                    </div>


                </div>



                <!-- =================================================
                     BUTTONS
                ================================================== -->

                <div class="profile-actions">


                    <button
                        type="submit"
                        name="update_profile"
                        class="save-button"
                    >

                        Save Changes

                    </button>


                    <a
                        href="logout.php"
                        class="logout-button"
                    >

                        Logout

                    </a>


                </div>


            </form>

        </div>


    </div>

</div>


<?php include __DIR__ . '/partials/footer.php'; ?>

</body>

</html>
