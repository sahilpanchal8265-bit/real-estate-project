<?php
session_start();
$base = '';
$page_title = 'Login | REALTY';

$redirect = $_GET['redirect'] ?? $_POST['redirect'] ?? 'index.php';
if (!preg_match('/^(index\.php|contact\.php\?property_id=\d+(?:&property=[^&]*)?)$/', $redirect)) {
  $redirect = 'index.php';
}
if (isset($_SESSION['user_id'])) {
  header("Location: " . $redirect);
  exit();
}

require_once __DIR__ . '/connection.php';

$login_error = '';

if (isset($_POST['login'])) {
  $login = trim($_POST['login_value'] ?? '');
  $password = $_POST['password'] ?? '';

  $stmt = mysqli_prepare($conn, "SELECT * FROM users WHERE email = ? OR mobile = ? LIMIT 1");
  mysqli_stmt_bind_param($stmt, 'ss', $login, $login);
  mysqli_stmt_execute($stmt);
  $result = mysqli_stmt_get_result($stmt);

  if ($result && mysqli_num_rows($result) === 1) {
    $user = mysqli_fetch_assoc($result);
    if (password_verify($password, $user['password'])) {
            session_regenerate_id(true);
      $_SESSION['user_id'] = $user['user_id'];
      $_SESSION['name'] = $user['name'];
      $_SESSION['email'] = $user['email'] ?? '';
      $_SESSION['mobile'] = $user['mobile'] ?? '';
      $_SESSION['role'] = $user['role'] ?? '';
      header("Location: " . $redirect);
      exit();
    } else {
      $login_error = 'Incorrect password. Please try again.';
    }
  } else {
    $login_error = 'No account found with that email or mobile number.';
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <?php include __DIR__ . '/partials/head.php'; ?>
    <style>
    .auth-wrap {
        background: #f7faf9
    }

    .auth-visual {
        background: linear-gradient(145deg, rgba(16, 42, 67, .92), rgba(23, 74, 99, .76)), url("assets/images/hero_bg_1.jpg") center / cover;
        justify-content: flex-end;
        padding: 64px;
        min-height: 100vh
    }

    .auth-visual::before {
        content: "";
        position: absolute;
        inset: 32px;
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 24px;
        pointer-events: none
    }

    .auth-visual::after {
        content: "";
        position: absolute;
        width: 300px;
        height: 300px;
        right: -130px;
        top: -110px;
        border: 1px solid rgba(240, 201, 120, .36);
        border-radius: 50%;
        box-shadow: 0 0 0 22px rgba(240, 201, 120, .08), 0 0 0 44px rgba(240, 201, 120, .05)
    }

    .auth-visual>* {
        position: relative;
        z-index: 1
    }

    .auth-visual h2 {
        font-family: 'Playfair Display', serif;
        font-size: 38px;
        line-height: 1.12;
        max-width: 490px
    }

    .auth-visual p {
        color: rgba(255, 255, 255, .76)
    }

    .auth-form-side {
        background: linear-gradient(135deg, #fff 0%, #f6fbfa 100%);
        padding: 48px
    }

    .auth-card {
        max-width: 420px;
        padding: 38px;
        border: 1px solid #e1ebe9;
        border-radius: 22px;
        background: rgba(255, 255, 255, .86);
        box-shadow: 0 20px 55px rgba(16, 42, 67, .08)
    }

    .auth-card h1 {
        font-family: 'Playfair Display', serif;
        font-size: 31px;
        color: #102a43
    }

    .auth-card>p {
        line-height: 1.6
    }

    .form-group input {
        border-color: #d7e5e2;
        border-radius: 12px;
        padding: 14px 15px;
        background: #fff;
        transition: border-color .2s, box-shadow .2s
    }

    .form-group input:focus {
        border-color: #3aa6a0;
        box-shadow: 0 0 0 4px rgba(58, 166, 160, .13)
    }

    .auth-card .btn-primary {
        background: linear-gradient(135deg, #102a43, #207a83);
        border-radius: 12px;
        min-height: 48px;
        box-shadow: 0 10px 20px rgba(16, 42, 67, .16)
    }

    .auth-card .btn-primary:hover {
        background: linear-gradient(135deg, #174a63, #238b8d)
    }

    .auth-switch a {
        color: #b06f2b
    }

    @media(max-width:900px) {
        .auth-form-side {
            padding: 24px 16px
        }

        .auth-card {
            padding: 28px 22px
        }

        .auth-card h1 {
            font-size: 28px
        }
    }
    </style>
</head>

<body>

    <div class="auth-wrap">
        <div class="auth-visual">
            <div class="eyebrow" style="margin-bottom:16px;color:#8FB5FF;">Welcome Back</div>
            <h2>Pick up right where you left off.</h2>
            <p>Log in to save properties, book site visits, and message agents directly from your dashboard.</p>
            <div style="margin-top:40px;display:flex;gap:14px;">
                <div class="floating-chip" style="position:static;"><i class="fa-solid fa-heart"></i> Saved Properties
                </div>
                <div class="floating-chip" style="position:static;"><i class="fa-solid fa-calendar-check"></i> My Visits
                </div>
            </div>
        </div>
        <div class="auth-form-side">
            <div class="auth-card">
                <h1>Log in to REALTY</h1>
                <p>Enter your email or mobile number to continue.</p>

                <?php if ($login_error): ?>
                <div class="form-msg error">
                    <?php echo htmlspecialchars($login_error, ENT_QUOTES, 'UTF-8'); ?>
                </div><?php endif; ?>

                <form method="POST" action="login.php">
                    <input type="hidden" name="redirect"
                        value="<?php echo htmlspecialchars($redirect, ENT_QUOTES, 'UTF-8'); ?>">
                    <div class="form-group">
                        <label for="login_value">Email or Mobile Number</label>
                        <input type="text" id="login_value" name="login_value" required placeholder="you@example.com">
                    </div>
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required placeholder="••••••••">
                    </div>
                    <div style="text-align:right;margin-bottom:20px;">
                        <a href="#" style="font-size:12.5px;color:var(--sky);">Forgot password?</a>
                    </div>
                    <button type="submit" name="login" class="btn btn-primary"
                        style="width:100%;justify-content:center;">Log
                        In</button>
                </form>

                <div class="auth-switch">Don't have an account? <a href="register.php">Sign up</a></div>
            </div>
        </div>
    </div>


</body>

</html>