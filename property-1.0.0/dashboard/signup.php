<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit();

}
require_once __DIR__ . '/../connection.php';

if (isset($_POST['signup'])) {

    $name = trim($_POST['name'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'];

    /*
     * ROLE / ADMIN SIGNUP SECURITY
     * --------------------------------
     * User can register normally as "user".
     * Admin registration requires the secret key below.
     *
     * CHANGE THIS KEY to your own secret key.
     */
    $ADMIN_SIGNUP_KEY = 'PROPERTY_ADMIN_2026';

    $role = isset($_POST['role']) ? $_POST['role'] : 'user';
    $admin_key = isset($_POST['admin_key']) ? $_POST['admin_key'] : '';

    // Only user, agent and admin roles are allowed.
    if ($role !== 'user' && $role !== 'agent' && $role !== 'admin') {
        $role = 'user';
    }

    // Admin account can only be created with the correct secret key.
    if ($role === 'admin') {

        if ($admin_key !== $ADMIN_SIGNUP_KEY) {

            echo "<script>
                    alert('Invalid Admin Registration Key!');
                    window.history.back();
                  </script>";
            exit();
        }
    }

    // Hash password before storing
    $password = password_hash($password, PASSWORD_DEFAULT);

        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, mobile, password, role) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $mobile, $password, $role);

        if (mysqli_stmt_execute($stmt)) {
        echo "<script>
                alert('Account created successfully!');
                window.location.href='login.php';
              </script>";
    } else {
        echo "<script>
                                alert('Signup failed. Please check your details and try again.');
              </script>";
    }
        mysqli_stmt_close($stmt);
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>PropertySales | Create Account</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">

    <style>

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        :root {
            --navy: #07172f;
            --navy-light: #102746;
            --gold: #d6a63c;
            --gold-light: #edc76a;
            --text: #172238;
            --muted: #8b929d;
            --border: #e6e8ec;
        }

        body {
            min-height: 100vh;
            font-family: "DM Sans", sans-serif;
            background:
                radial-gradient(circle at 10% 20%, #ffffff 0, transparent 25%),
                #edf0f5;

            display: flex;
            align-items: center;
            justify-content: center;

            padding: 35px;
        }


        /* ==============================
           MAIN CARD
        ============================== */

        .container {

            width: 1220px;
            max-width: 100%;

            min-height: 720px;

            background: white;

            border-radius: 30px;

            overflow: hidden;

            display: grid;

            grid-template-columns: 46% 54%;

            box-shadow:
                0 30px 80px rgba(7, 23, 47, .15);

            position: relative;
        }


        /* ==============================
           LEFT PANEL
        ============================== */

        .visual {

            position: relative;

            overflow: hidden;

            padding: 45px 50px;

            color: white;

            background:
                linear-gradient(
                    145deg,
                    rgba(3, 16, 35, .65),
                    rgba(5, 20, 42, .92)
                ),
                url("property.jpg");

            background-size: cover;

            background-position: center;
        }


        /* decorative glow */

        .visual .glow {

            position: absolute;

            width: 350px;
            height: 350px;

            border-radius: 50%;

            background: rgba(214,166,60,.14);

            filter: blur(5px);

            right: -170px;
            top: 70px;
        }


        .visual .circle {

            position: absolute;

            width: 300px;
            height: 300px;

            border: 1px solid rgba(214,166,60,.35);

            border-radius: 50%;

            right: -140px;
            bottom: -100px;
        }


        /* ==============================
           BRAND
        ============================== */

        .brand {

            position: relative;

            z-index: 3;

            display: flex;

            align-items: center;

            gap: 14px;
        }


        .brand-logo {

            width: 58px;
            height: 58px;

            border-radius: 17px;

            border: 1.5px solid var(--gold);

            background: rgba(255,255,255,.04);

            display: flex;

            justify-content: center;
            align-items: center;

            position: relative;

            backdrop-filter: blur(10px);
        }


        .brand-logo span {

            font-family: Georgia, serif;

            font-size: 36px;

            font-weight: bold;

            color: var(--gold);
        }


        .brand-logo i {

            position: absolute;

            width: 7px;
            height: 7px;

            background: var(--gold);

            border-radius: 2px;

            right: 10px;
            top: 10px;
        }


        .brand-name {

            font-size: 27px;

            font-weight: 700;

            letter-spacing: -.8px;
        }


        .brand-name span {

            color: var(--gold-light);
        }


        .tagline {

            margin-top: 4px;

            font-size: 9px;

            letter-spacing: 4px;

            color: #d6dce5;
        }


        /* ==============================
           HERO CONTENT
        ============================== */

        .hero {

            position: relative;

            z-index: 3;

            margin-top: 105px;

            max-width: 440px;
        }


        .hero-line {

            width: 58px;
            height: 3px;

            background: var(--gold);

            margin-bottom: 22px;
        }


        .hero h1 {

            font-family: "Playfair Display", serif;

            font-size: 48px;

            line-height: 1.12;

            font-weight: 600;

            margin-bottom: 20px;
        }


        .hero h1 span {

            color: var(--gold-light);
        }


        .hero p {

            color: #d5dbe4;

            font-size: 14px;

            line-height: 1.8;

            max-width: 390px;
        }


        /* ==============================
           FLOATING BADGE
        ============================== */

        .verified {

            position: absolute;

            z-index: 5;

            right: 45px;

            top: 225px;

            background: rgba(255,255,255,.10);

            backdrop-filter: blur(14px);

            border: 1px solid rgba(255,255,255,.16);

            padding: 12px 16px;

            border-radius: 13px;

            display: flex;

            align-items: center;

            gap: 9px;

            font-size: 11px;
        }


        .verified-icon {

            width: 25px;
            height: 25px;

            border-radius: 50%;

            background: var(--gold);

            color: var(--navy);

            display: flex;

            align-items: center;
            justify-content: center;

            font-weight: bold;
        }


        /* ==============================
           STATS
        ============================== */

        .stats {

            position: absolute;

            z-index: 5;

            left: 50px;
            right: 50px;

            bottom: 42px;

            display: grid;

            grid-template-columns: repeat(3,1fr);

            background: rgba(3,15,32,.78);

            backdrop-filter: blur(15px);

            border: 1px solid rgba(255,255,255,.10);

            border-radius: 18px;

            padding: 20px 10px;
        }


        .stat {

            text-align: center;

            border-right: 1px solid rgba(255,255,255,.12);
        }


        .stat:last-child {
            border: none;
        }


        .stat strong {

            display: block;

            font-size: 20px;

            color: var(--gold-light);

            margin-bottom: 4px;
        }


        .stat span {

            font-size: 10px;

            color: #d5dbe3;
        }


        /* ==============================
           RIGHT PANEL
        ============================== */

        .form-panel {

            padding: 55px 85px;

            display: flex;

            align-items: center;

            justify-content: center;
        }


        .form-content {

            width: 100%;

            max-width: 460px;
        }


        /* ==============================
           TITLE
        ============================== */

        .title {

            text-align: center;

            margin-bottom: 30px;
        }


        .title h2 {

            font-family: "Playfair Display", serif;

            color: var(--text);

            font-size: 37px;

            margin-bottom: 7px;
        }


        .title p {

            font-size: 13px;

            color: var(--muted);
        }


        /* ==============================
           FORM ROW
        ============================== */

        .row {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 14px;
        }


        .group {

            margin-bottom: 17px;
        }


        .group label {

            display: block;

            color: #4d5664;

            font-size: 12px;

            font-weight: 600;

            margin-bottom: 7px;
        }


        .input-wrapper {

            position: relative;
        }


        .input-wrapper input,
        .input-wrapper select {

            width: 100%;

            height: 49px;

            border: 1px solid var(--border);

            border-radius: 11px;

            padding: 0 43px 0 15px;

            outline: none;

            font-family: inherit;

            font-size: 13px;

            transition: .25s;

            background: white;

            appearance: none;

            -webkit-appearance: none;
        }


        .input-wrapper input:hover,
        .input-wrapper select:hover {

            border-color: #ccd1d8;
        }


        .input-wrapper input:focus,
        .input-wrapper select:focus {

            border-color: var(--gold);

            box-shadow:
                0 0 0 4px rgba(214,166,60,.10);
        }


        .icon {

            position: absolute;

            right: 15px;

            top: 50%;

            transform: translateY(-50%);

            color: #a0a6af;

            font-size: 15px;

            pointer-events: none;
        }


        /* ==============================
           PASSWORD
        ============================== */

        .password-toggle {

            cursor: pointer;

            user-select: none;

            pointer-events: auto;
        }


        /* ==============================
           PASSWORD STRENGTH
        ============================== */

        .strength {

            display: flex;

            gap: 4px;

            margin-top: 7px;
        }


        .strength span {

            height: 3px;

            flex: 1;

            background: #e5e7eb;

            border-radius: 10px;

            transition: .3s;
        }


        .strength-text {

            font-size: 9px;

            color: #9aa0a9;

            margin-top: 4px;
        }


        /* ==============================
           TERMS
        ============================== */

        .terms {

            display: flex;

            align-items: flex-start;

            gap: 8px;

            color: #777f89;

            font-size: 11px;

            line-height: 1.5;

            margin: 2px 0 20px;
        }


        .terms input {

            accent-color: var(--gold);

            margin-top: 2px;
        }


        .terms a {

            color: #bd8618;

            text-decoration: none;

            font-weight: 600;
        }


        /* ==============================
           BUTTON
        ============================== */

        .create-btn {

            width: 100%;

            height: 53px;

            border: none;

            border-radius: 12px;

            background: var(--navy);

            color: white;

            font-family: inherit;

            font-size: 14px;

            font-weight: 600;

            cursor: pointer;

            transition: .3s;

            position: relative;

            overflow: hidden;
        }


        .create-btn::before {

            content: "";

            position: absolute;

            width: 0;

            height: 100%;

            left: 0;

            top: 0;

            background: var(--navy-light);

            transition: .4s;
        }


        .create-btn:hover::before {

            width: 100%;
        }


        .create-btn span {

            position: relative;

            z-index: 2;
        }


        .arrow {

            color: var(--gold-light);

            font-size: 20px;

            margin-left: 13px;

            transition: .3s;
        }


        .create-btn:hover .arrow {

            margin-left: 21px;
        }


        /* ==============================
           DIVIDER
        ============================== */

        .divider {

            display: flex;

            align-items: center;

            gap: 12px;

            margin: 23px 0 18px;

            color: #a1a7b0;

            font-size: 10px;
        }


        .divider::before,
        .divider::after {

            content: "";

            height: 1px;

            background: #e6e8ec;

            flex: 1;
        }


        /* ==============================
           SOCIAL
        ============================== */

        .social {

            display: grid;

            grid-template-columns: 1fr 1fr;

            gap: 12px;
        }


        .social button {

            height: 46px;

            border: 1px solid var(--border);

            border-radius: 11px;

            background: white;

            display: flex;

            align-items: center;

            justify-content: center;

            gap: 9px;

            font-family: inherit;

            font-size: 12px;

            color: #444;

            cursor: pointer;

            transition: .25s;
        }


        .social button:hover {

            transform: translateY(-2px);

            border-color: #d6a63c;

            box-shadow:
                0 8px 20px rgba(0,0,0,.06);
        }


        .google {

            color: #4285f4;

            font-weight: bold;

            font-size: 17px;
        }


        .apple {

            font-size: 18px;

            color: #111;
        }


        /* ==============================
           LOGIN
        ============================== */

        .login {

            text-align: center;

            color: #858c96;

            font-size: 12px;

            margin-top: 22px;
        }


        .login a {

            color: #bd8618;

            text-decoration: none;

            font-weight: 700;

            margin-left: 4px;
        }


        /* ==============================
           RESPONSIVE
        ============================== */

        @media(max-width: 1000px) {

            .container {

                grid-template-columns: 1fr;
            }

            .visual {

                min-height: 520px;
            }

            .form-panel {

                padding: 55px 45px;
            }

        }


        @media(max-width: 600px) {

            body {

                padding: 0;
            }

            .container {

                border-radius: 0;

                min-height: 100vh;
            }

            .visual {

                padding: 32px 25px;

                min-height: 500px;
            }

            .hero {

                margin-top: 75px;
            }

            .hero h1 {

                font-size: 37px;
            }

            .stats {

                left: 25px;

                right: 25px;

                bottom: 25px;
            }

            .form-panel {

                padding: 45px 25px;
            }

            .row {

                grid-template-columns: 1fr;
                gap: 0;
            }

            .title h2 {

                font-size: 32px;
            }

        }

    </style>
</head>


<body>


<div class="container">


    <!-- =====================================
         LEFT VISUAL
    ====================================== -->

    <section class="visual">


        <div class="glow"></div>

        <div class="circle"></div>


        <!-- BRAND -->

        <div class="brand">

            <div class="brand-logo">

                <span>P</span>

                <i></i>

            </div>


            <div>

                <div class="brand-name">

                    Property<span>Sales</span>

                </div>

                <div class="tagline">

                    FIND • BUY • SELL • SMILE

                </div>

            </div>

        </div>



        <!-- VERIFIED BADGE -->

        <div class="verified">

            <div class="verified-icon">
                ✓
            </div>

            Trusted Property Platform

        </div>



        <!-- HERO -->

        <div class="hero">

            <div class="hero-line"></div>

            <h1>

                Find a Place
                <br>

                You'll Call
                <span>Home.</span>

            </h1>

            <p>

                Join thousands of property seekers and discover
                verified homes, apartments and commercial spaces
                with PropertySales.

            </p>

        </div>



        <!-- STATS -->

        <div class="stats">

            <div class="stat">

                <strong>5K+</strong>

                <span>
                    Properties
                </span>

            </div>


            <div class="stat">

                <strong>2K+</strong>

                <span>
                    Happy Users
                </span>

            </div>


            <div class="stat">

                <strong>98%</strong>

                <span>
                    Satisfaction
                </span>

            </div>

        </div>

    </section>



    <!-- =====================================
         RIGHT FORM
    ====================================== -->

    <section class="form-panel">


        <div class="form-content">


            <!-- TITLE -->

            <div class="title">

                <h2>
                    Create Account
                </h2>

                <p>
                    Start your property journey with us
                </p>

            </div>



            <form id="signupForm" method="POST">


                <!-- NAME + PHONE -->

                <div class="row">


                    <div class="group">

                        <label>
                            Full Name
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="text"
                                name="name"
                                placeholder="enter name"
                                required
                            >

                            <span class="icon">
                                ♙
                            </span>

                        </div>

                    </div>


                    <div class="group">

                        <label>
                            Mobile Number
                        </label>

                        <div class="input-wrapper">

                            <input
                                type="tel"
                                name="mobile"
                                placeholder="+91 98765 43210"
                                maxlength="10"
                                required
                            >

                            <span class="icon">
                                ☎
                            </span>

                        </div>

                    </div>

                </div>



                <!-- EMAIL -->

                <div class="group">

                    <label>
                        Email Address
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="email"
                            name="email"
                            placeholder="you@examp+le.com"
                            required
                        >

                        <span class="icon">
                            @
                        </span>

                    </div>

                </div>






                <!-- ROLE -->

                <div class="group">

                    <label>
                        Register As
                    </label>

                    <div class="input-wrapper">

                        <select
                            name="role"
                            id="role"
                            required
                            onchange="toggleAdminKey()"
                        >
                            <option value="user" selected>User</option>
                            <option value="agent">Agent</option>
                            <option value="admin">Admin</option>
                        </select>

                        <span class="icon">
                            ▾
                        </span>

                    </div>

                </div>

                <!-- ADMIN REGISTRATION KEY -->

                <div
                    class="group"
                    id="adminKeyGroup"
                    style="display:none;"
                >

                    <label>
                        Admin Registration Key
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            name="admin_key"
                            id="admin_key"
                            placeholder="Enter admin registration key"
                        >

                        <span
                            class="icon password-toggle"
                            onclick="togglePassword('admin_key')"
                        >
                            ◉
                        </span>

                    </div>

                </div>

                <!-- PASSWORD -->

                <div class="group">

                    <label>
                        Password
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Create a strong password"
                            required
                            oninput="checkStrength()"
                        >

                        <span
                            class="icon password-toggle"
                            onclick="togglePassword('password')"
                        >
                            ◉
                        </span>

                    </div>


                    <div class="strength">

                        <span id="s1"></span>
                        <span id="s2"></span>
                        <span id="s3"></span>
                        <span id="s4"></span>

                    </div>

                    <div
                        class="strength-text"
                        id="strengthText"
                    >
                        Password strength

                    </div>

                </div>



                <!-- CONFIRM -->

                <div class="group">

                    <label>
                        Confirm Password
                    </label>

                    <div class="input-wrapper">

                        <input
                            type="password"
                            name="confirmPassword"
                            id="confirmPassword"
                            placeholder="Re-enter your password"
                            required
                        >

                        <span
                            class="icon password-toggle"
                            onclick="togglePassword('confirmPassword')"
                        >
                            ◉
                        </span>

                    </div>

                </div>



                <!-- TERMS -->

                <div class="terms">

                    <input
                        type="checkbox"
                        id="terms"
                        required
                    >

                    <label for="terms">

                        I agree to the

                        <a href="#">
                            Terms & Conditions
                        </a>

                        and

                        <a href="#">
                            Privacy Policy
                        </a>

                    </label>

                </div>



                <!-- BUTTON -->

                <button
                    type="submit"
                    name="signup"
                    class="create-btn"
                >

                    <span>
                        Create My Account
                    </span>

                    <span class="arrow">
                        →
                    </span>

                </button>


            </form>



            <!-- DIVIDER -->

            <div class="divider">

                OR CONTINUE WITH

            </div>



            <!-- SOCIAL -->

            <div class="social">

                <button type="button">

                    <span class="google">
                        G
                    </span>

                    Continue with Google

                </button>


                <button type="button">

                    <span class="apple">
                        
                    </span>

                    Continue with Apple

                </button>

            </div>



            <!-- LOGIN -->

            <div class="login">

                Already have an account?

                <a href="login.php">
                    Login
                </a>

            </div>


        </div>

    </section>

</div>



<script>


    /* ==========================
       SHOW / HIDE PASSWORD
    ========================== */

    function togglePassword(id) {

        const input =
            document.getElementById(id);

        if (input.type === "password") {

            input.type = "text";

        } else {

            input.type = "password";

        }

    }



    /* ==========================
       ADMIN KEY SHOW / HIDE
    ========================== */

    function toggleAdminKey() {

        const role =
            document.getElementById("role").value;

        const adminKeyGroup =
            document.getElementById("adminKeyGroup");

        const adminKey =
            document.getElementById("admin_key");

        if (role === "admin") {

            adminKeyGroup.style.display = "block";
            adminKey.required = true;

        } else {

            adminKeyGroup.style.display = "none";
            adminKey.required = false;
            adminKey.value = "";
        }
    }


    /* ==========================
       PASSWORD STRENGTH
    ========================== */

    function checkStrength() {

        const password =
            document.getElementById("password").value;

        const bars = [

            document.getElementById("s1"),
            document.getElementById("s2"),
            document.getElementById("s3"),
            document.getElementById("s4")

        ];

        const text =
            document.getElementById("strengthText");


        bars.forEach(bar => {

            bar.style.background = "#e5e7eb";

        });


        if (password.length === 0) {

            text.textContent =
                "Password strength";

            return;

        }


        let strength = 0;


        if (password.length >= 6)
            strength++;

        if (/[A-Z]/.test(password))
            strength++;

        if (/[0-9]/.test(password))
            strength++;

        if (/[^A-Za-z0-9]/.test(password))
            strength++;


        for (let i = 0; i < strength; i++) {

            bars[i].style.background =
                "#d6a63c";

        }


        if (strength <= 1) {

            text.textContent =
                "Weak password";

        } else if (strength === 2) {

            text.textContent =
                "Medium password";

        } else if (strength === 3) {

            text.textContent =
                "Strong password";

        } else {

            text.textContent =
                "Very strong password";

        }

    }



    /* ==========================
       FORM VALIDATION
    ========================== */

    document
        .getElementById("signupForm")
        .addEventListener("submit", function(e) {

            const password =
                document.getElementById("password").value;

            const confirm =
                document.getElementById("confirmPassword").value;

            if (password !== confirm) {

                e.preventDefault();

                alert(
                    "Password and Confirm Password do not match."
                );

                return;
            }

        });

</script>


</body>
</html>