<?php
require_once __DIR__ . '/config.php';
property_manager_required();
$property_id = (int) ($_GET['property_id'] ?? $_POST['property_id'] ?? 0);
$editing = $property_id > 0;
if ($editing) {
    property_owner_required($conn, $property_id);
}
$title = $purpose = $status = '';
$message = '';
$message_type = '';
if ($editing) {
    $s = mysqli_prepare($conn, "SELECT property_id,title,purpose,status FROM properties WHERE property_id=?");
    mysqli_stmt_bind_param($s, 'i', $property_id);
    mysqli_stmt_execute($s);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    mysqli_stmt_close($s);
    if (!$row) {
        $editing = false;
        $message = 'Property not found.';
        $message_type = 'danger';
    } else {
        $title = $row['title'];
        $purpose = $row['purpose'];
        $status = $row['status'];
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_verify();
    $title = trim($_POST['title'] ?? '');
    $purpose = trim($_POST['purpose'] ?? '');
    $status = trim($_POST['status'] ?? '');
    $property_id = (int) ($_POST['property_id'] ?? 0);
    $editing = $property_id > 0;
    if ($editing) {
        property_owner_required($conn, $property_id);
    }
    if ($title === '' || $purpose === '' || $status === '') {
        $message = 'Please fill all fields.';
        $message_type = 'danger';
    } elseif ($editing) {
        $stmt = mysqli_prepare($conn, "UPDATE properties SET title=?,purpose=?,status=? WHERE property_id=?");
        mysqli_stmt_bind_param($stmt, 'sssi', $title, $purpose, $status, $property_id);
        if (mysqli_stmt_execute($stmt)) {
            header('Location: propertyspecifications.php?property_id=' . $property_id);
            exit;
        }
        $message = mysqli_stmt_error($stmt);
        $message_type = 'danger';
        mysqli_stmt_close($stmt);
    } else {
        $stmt = mysqli_prepare($conn, "INSERT INTO properties (user_id,title,purpose,status) VALUES (?,?,?,?)");
        if (!$stmt) {
            $message = 'Database error: ' . mysqli_error($conn);
            $message_type = 'danger';
        } else {
            $uid = (int) $_SESSION['user_id'];
            mysqli_stmt_bind_param($stmt, 'isss', $uid, $title, $purpose, $status);
            if (mysqli_stmt_execute($stmt)) {
                $id = mysqli_insert_id($conn);
                header('Location: propertyspecifications.php?property_id=' . $id);
                exit;
            }
            $message = 'Unable to add property: ' . mysqli_stmt_error($stmt);
            $message_type = 'danger';
            mysqli_stmt_close($stmt);
        }
    }
}
$page_title = $editing ? 'Edit Property' : 'Add Property';
$current_page = 'addproperty.php';
$current_step = 1;
require 'header.php';
?>
<div class="mb-3">
    <div class="eyebrow">Property Management</div>
    <h1 class="page-title"><?= $editing ? 'Edit Property' : 'Add Property' ?></h1>
    <div class="muted">Step 1 of 5 — basic property information.</div>
</div>
<?php require 'property_progress.php'; ?>
<?php if ($message): ?>
    <div class="alert alert-<?= $message_type ?>"><?= e($message) ?></div><?php endif; ?>
<div class="add-property-layout">
    <aside class="add-property-visual">
        <div class="add-property-visual-content">
            <span class="add-property-kicker"><i class="bi bi-stars"></i> Build your portfolio</span>
            <h2>Give every address a better first impression.</h2>
            <p>Start with the essentials. You can add specifications, photos, amenities and pricing in the next steps.
            </p>
            <div class="add-property-checklist">
                <span><i class="bi bi-check2-circle"></i> Clear property details</span>
                <span><i class="bi bi-check2-circle"></i> Better listing visibility</span>
                <span><i class="bi bi-check2-circle"></i> Ready for enquiries</span>
            </div>
        </div>
    </aside>
    <div class="panel add-property-form">
        <form method="post"><?= csrf_field() ?><input type="hidden" name="property_id" value="<?= $property_id ?>">
            <div class="mb-3"><label class="form-label">Property Title</label><input name="title" class="form-control"
                    value="<?= e($title) ?>" required></div>
            <div class="row g-3">
                <div class="col-md-6"><label class="form-label">Purpose</label><select name="purpose"
                        class="form-select" required>
                        <option value="">Select</option>
                        <?php foreach (['Rent' => 'Rent', 'Sale' => 'Buy', 'Lease' => 'Sell'] as $value => $label): ?>
                            <option value="<?= e($value) ?>" <?= $purpose === $value ? 'selected' : '' ?>><?= e($label) ?>
                            </option>
                        <?php endforeach; ?>
                    </select></div>
                <div class="col-md-6"><label class="form-label">Status</label><select name="status" class="form-select"
                        required>
                        <option value="">Select</option>
                        <?php foreach (['Available', 'Sold', 'Rented', 'Leased', 'Pending'] as $v): ?>
                            <option value="<?= e($v) ?>" <?= $status === $v ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?>
                    </select></div>
            </div>
            <div class="sticky-actions"><button class="btn btn-dark px-4">Save & Next <i
                        class="bi bi-arrow-right ms-1"></i></button><a href="properties.php"
                    class="btn btn-outline-secondary ms-2">Cancel</a></div>
        </form>
    </div>
</div>
<?php require 'footer.php';