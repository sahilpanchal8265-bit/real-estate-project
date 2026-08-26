<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}
?>
<?php
require_once __DIR__ . '/config.php';
$branding = dashboard_branding($conn);
$settings_message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_branding'])) {
    $site_name = trim($_POST['site_name'] ?? '');
    $dashboard_name = trim($_POST['dashboard_name'] ?? '');
    $logo_text = trim($_POST['logo_text'] ?? '');
    $primary_color = dashboard_color($_POST['primary_color'] ?? ($branding['primary_color'] ?? '#c1843d'));
    $accent_color = dashboard_color($_POST['accent_color'] ?? ($branding['accent_color'] ?? '#3aa6a0'));
    $logo_path = $branding['logo_path'] ?? '';
    if ($site_name === '' || $dashboard_name === '' || $logo_text === '' || $primary_color === '' || $accent_color === '') {
        $settings_message = 'Please complete all branding fields and enter valid color names.';
    } elseif (!empty($_FILES['logo']['name'])) {
        $allowed_types = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $file_type = mime_content_type($_FILES['logo']['tmp_name']);
        if ($_FILES['logo']['error'] !== UPLOAD_ERR_OK || !isset($allowed_types[$file_type]) || $_FILES['logo']['size'] > 2 * 1024 * 1024 || @getimagesize($_FILES['logo']['tmp_name']) === false) {
            $settings_message = 'Please upload a valid JPG, PNG, or WEBP logo under 2 MB.';
        } else {
            $logo_dir = __DIR__ . '/uploads/branding';
            if (!is_dir($logo_dir)) {
                mkdir($logo_dir, 0755, true);
            }
            $logo_filename = 'site-logo-' . bin2hex(random_bytes(8)) . '.' . $allowed_types[$file_type];
            if (!move_uploaded_file($_FILES['logo']['tmp_name'], $logo_dir . '/' . $logo_filename)) {
                $settings_message = 'The logo could not be saved.';
            } else {
                $logo_path = 'uploads/branding/' . $logo_filename;
            }
        }
    }

    if ($settings_message === '') {
        $settings_stmt = mysqli_prepare($conn, "INSERT INTO site_settings (setting_key, setting_value) VALUES (?, ?) ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)");
        foreach ([['site_name', $site_name], ['dashboard_name', $dashboard_name], ['logo_text', $logo_text], ['logo_path', $logo_path], ['primary_color', $primary_color], ['accent_color', $accent_color]] as $setting) {
            mysqli_stmt_bind_param($settings_stmt, 'ss', $setting[0], $setting[1]);
            mysqli_stmt_execute($settings_stmt);
        }
        mysqli_stmt_close($settings_stmt);
        $branding = ['site_name' => $site_name, 'dashboard_name' => $dashboard_name, 'logo_text' => $logo_text, 'logo_path' => $logo_path, 'primary_color' => $primary_color, 'accent_color' => $accent_color];
        $settings_message = 'Dashboard branding saved successfully.';
    }
}
$page_title = "Settings";
$current_page = basename(__FILE__);
require "header.php";
?>
<div class="mb-4">
    <div class="eyebrow">Administration</div>
    <h1 class="page-title">Settings</h1>
    <div class="muted">Configure your property administration preferences.</div>
</div>
<?php if ($settings_message): ?><div class="alert alert-success"><?= e($settings_message) ?></div><?php endif; ?>
<div class="row g-4">
    <div class="col-lg-8">
        <div class="panel">
            <div class="panel-title mb-4">Dashboard Branding</div>
            <form method="post" enctype="multipart/form-data">
                <div class="mb-3"><label class="form-label fw-semibold" for="site_name">Website Name</label><input class="form-control" id="site_name" name="site_name" maxlength="80" required value="<?= e($branding['site_name']) ?>"></div>
                <div class="mb-3"><label class="form-label fw-semibold" for="dashboard_name">Logo Name</label><input class="form-control" id="dashboard_name" name="dashboard_name" maxlength="80" required value="<?= e($branding['dashboard_name']) ?>"></div>
                <div class="mb-3"><label class="form-label fw-semibold" for="logo_text">Logo Subtitle</label><input class="form-control" id="logo_text" name="logo_text" maxlength="80" required value="<?= e($branding['logo_text']) ?>"></div>
                <div class="row g-3 mb-3"><div class="col-sm-6"><label class="form-label fw-semibold" for="primary_color">Primary Color</label><input class="form-control" type="text" id="primary_color" name="primary_color" value="<?= e($branding['primary_color']) ?>" placeholder="blue, teal, gold" maxlength="20" required></div><div class="col-sm-6"><label class="form-label fw-semibold" for="accent_color">Accent Color</label><input class="form-control" type="text" id="accent_color" name="accent_color" value="<?= e($branding['accent_color']) ?>" placeholder="teal or gold" maxlength="20" required></div></div>
                <div class="mb-3"><label class="form-label fw-semibold" for="logo">Dashboard Logo</label><input class="form-control" type="file" id="logo" name="logo" accept="image/jpeg,image/png,image/webp"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Admin Email</label><input type="email"
                        class="form-control" value="<?= e($_SESSION['email'] ?? 'admin@example.com') ?>"></div>
                <div class="mb-3"><label class="form-label fw-semibold">Default Currency</label><select
                        class="form-select">
                        <option>INR - Indian Rupee</option>
                    </select></div><button type="submit" name="save_branding" class="btn btn-gold"><i class="bi bi-palette me-1"></i>Save Branding</button>
            </form>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="panel">
            <div class="panel-title mb-3">Admin Shortcuts</div><a href="index.php"
                class="btn btn-outline-dark w-100 mb-2">Dashboard</a><a href="properties.php"
                class="btn btn-outline-dark w-100 mb-2">Properties</a><a href="../profile.php"
                class="btn btn-outline-dark w-100">My Profile</a>
        </div>
    </div>
</div>
<?php require "footer.php"; ?>