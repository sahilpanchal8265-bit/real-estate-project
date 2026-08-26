<?php
session_start();
$base = '';
$page_title = 'Create Account | REALTY';

require_once __DIR__ . '/connection.php';

$reg_error = '';
$reg_success = false;

if (isset($_POST['register'])) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $mobile = trim($_POST['mobile'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    $role = $_POST['role'] ?? 'user';

    if ($role !== 'user' && $role !== 'agent') {
      $role = 'user';
    }

    if ($name === '' || $email === '' || $mobile === '' || $password === '') {
        $reg_error = 'Please fill in all fields.';
    } elseif ($password !== $confirm) {
        $reg_error = 'Passwords do not match.';
    } elseif (strlen($password) < 6) {
        $reg_error = 'Password must be at least 6 characters.';
    } else {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users (name, email, mobile, password, role) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, 'sssss', $name, $email, $mobile, $hashed, $role);
        if (mysqli_stmt_execute($stmt)) {
            $reg_success = true;
        } else {
            $reg_error = (mysqli_errno($conn) === 1062)
                ? 'An account with this email or mobile already exists.'
                : 'Something went wrong. Please try again.';
        }
        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include __DIR__ . '/partials/head.php'; ?>
<style>
.auth-wrap{background:#f7faf9}
.auth-visual{background:linear-gradient(145deg,rgba(16,42,67,.91),rgba(32,122,131,.72)),url("assets/images/hero_bg_2.jpg") center / cover;justify-content:flex-end;padding:64px;min-height:100vh}
.auth-visual::before{content:"";position:absolute;inset:32px;border:1px solid rgba(255,255,255,.2);border-radius:24px;pointer-events:none}.auth-visual::after{content:"";position:absolute;width:300px;height:300px;right:-130px;top:-110px;border:1px solid rgba(240,201,120,.36);border-radius:50%;box-shadow:0 0 0 22px rgba(240,201,120,.08),0 0 0 44px rgba(240,201,120,.05)}.auth-visual>*{position:relative;z-index:1}.auth-visual h2{font-family:'Playfair Display',serif;font-size:37px;line-height:1.12;max-width:520px}.auth-visual p{color:rgba(255,255,255,.76);max-width:390px}
.auth-form-side{background:linear-gradient(135deg,#fff 0%,#f6fbfa 100%);padding:42px}.auth-card{max-width:440px;padding:34px 38px;border:1px solid #e1ebe9;border-radius:22px;background:rgba(255,255,255,.88);box-shadow:0 20px 55px rgba(16,42,67,.08)}.auth-card h1{font-family:'Playfair Display',serif;font-size:31px;color:#102a43}.auth-card>p{line-height:1.6;margin-bottom:22px}.form-group{margin-bottom:14px}.form-group input,.form-group select{width:100%;border:1px solid #d7e5e2;border-radius:12px;padding:13px 15px;background:#fff;color:#172b4d;font:500 14px 'Inter',sans-serif;transition:border-color .2s,box-shadow .2s}.form-group select{appearance:none;background-image:linear-gradient(45deg,transparent 50%,#238b8d 50%),linear-gradient(135deg,#238b8d 50%,transparent 50%);background-position:calc(100% - 18px) 50%,calc(100% - 13px) 50%;background-size:5px 5px,5px 5px;background-repeat:no-repeat;cursor:pointer}.form-group input:focus,.form-group select:focus{border-color:#3aa6a0;box-shadow:0 0 0 4px rgba(58,166,160,.13);outline:none}.auth-card .btn-primary{background:linear-gradient(135deg,#102a43,#207a83);border-radius:12px;min-height:48px;box-shadow:0 10px 20px rgba(16,42,67,.16)}.auth-card .btn-primary:hover{background:linear-gradient(135deg,#174a63,#238b8d)}.auth-switch a{color:#b06f2b}
@media(max-width:900px){.auth-form-side{padding:24px 16px}.auth-card{padding:28px 22px}.auth-card h1{font-size:28px}}
</style>
</head>
<body>

<div class="auth-wrap">
  <div class="auth-visual">
    <div class="eyebrow" style="margin-bottom:16px;color:#8FB5FF;">Join REALTY</div>
    <h2>Own more than a home. Own the decision.</h2>
    <p>Create a free account to save properties, book site visits, and list your own property in minutes.</p>
    <div style="margin-top:40px;display:flex;gap:14px;flex-wrap:wrap;">
      <div class="floating-chip" style="position:static;"><i class="fa-solid fa-circle-check"></i> Verified Listings</div>
      <div class="floating-chip" style="position:static;"><i class="fa-solid fa-shield-halved"></i> Secure &amp; Trusted</div>
    </div>
  </div>
  <div class="auth-form-side">
    <div class="auth-card">
      <h1>Create your account</h1>
      <p>It only takes a minute to get started.</p>

      <?php if ($reg_success): ?>
        <div class="form-msg success">Account created successfully! <a href="login.php" style="font-weight:600;">Log in now →</a></div>
      <?php else: ?>
        <?php if ($reg_error): ?><div class="form-msg error"><?php echo htmlspecialchars($reg_error, ENT_QUOTES, 'UTF-8'); ?></div><?php endif; ?>
        <form method="POST" action="register.php">
          <div class="form-group">
            <label for="name">Full Name</label>
            <input type="text" id="name" name="name" required placeholder="Your full name">
          </div>
          <div class="form-group">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email" required placeholder="you@example.com">
          </div>
          <div class="form-group">
            <label for="mobile">Mobile Number</label>
            <input type="text" id="mobile" name="mobile" required placeholder="10-digit mobile number">
          </div>
          <div class="form-group">
            <label for="role">Register As</label>
            <select id="role" name="role">
              <option value="user">User</option>
              <option value="agent">Property agent</option>
            </select>
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" required placeholder="At least 6 characters">
          </div>
          <div class="form-group">
            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" required placeholder="Re-enter password">
          </div>
          <button type="submit" name="register" class="btn btn-primary" style="width:100%;justify-content:center;">Create Account</button>
        </form>
      <?php endif; ?>

      <div class="auth-switch">Already have an account? <a href="login.php">Log in</a></div>
    </div>
  </div>
</div>

</body>
</html>
