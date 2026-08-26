<?php
require_once __DIR__ . '/config.php';
property_manager_required();
$property_id = (int) ($_GET['property_id'] ?? $_POST['property_id'] ?? 0);
if ($property_id > 0) {
    property_owner_required($conn, $property_id);
}
$message = '';
$type = '';
$p = mysqli_prepare($conn, "SELECT property_id,title FROM properties WHERE property_id=?");
mysqli_stmt_bind_param($p, 'i', $property_id);
mysqli_stmt_execute($p);
$property = mysqli_fetch_assoc(mysqli_stmt_get_result($p));
mysqli_stmt_close($p);
$upload_dir = __DIR__ . '/uploads/properties';
if (!is_dir($upload_dir))
    mkdir($upload_dir, 0755, true);
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_image']) && $property) {
    csrf_verify();
    $iid = (int) $_POST['delete_image'];
    $s = mysqli_prepare($conn, "SELECT image FROM property_images WHERE image_id=? AND property_id=?");
    mysqli_stmt_bind_param($s, 'ii', $iid, $property_id);
    mysqli_stmt_execute($s);
    $im = mysqli_fetch_assoc(mysqli_stmt_get_result($s));
    mysqli_stmt_close($s);
    if ($im) {
        $d = mysqli_prepare($conn, "DELETE FROM property_images WHERE image_id=? AND property_id=?");
        mysqli_stmt_bind_param($d, 'ii', $iid, $property_id);
        mysqli_stmt_execute($d);
        mysqli_stmt_close($d);
        $path = __DIR__ . '/' . $im['image'];
        if (is_file($path))
            @unlink($path);
    }
    header('Location: propertyimages.php?property_id=' . $property_id);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $property) {
    csrf_verify();
    // Map allowed MIME types (as detected from actual file content) to a safe extension.
    // We never trust the client-supplied filename/extension for anything other than
    // display; the extension written to disk always comes from this map.
    $allowed_mimes = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp',
    ];
    $ok = 0;
    $errs = [];
    foreach ($_FILES['images']['name'] as $i => $name) {
        if ($_FILES['images']['error'][$i] !== UPLOAD_ERR_OK)
            continue;
        if ($_FILES['images']['size'][$i] > 5 * 1024 * 1024) {
            $errs[] = 'Image too large: ' . $name;
            continue;
        }
        $tmp_name = $_FILES['images']['tmp_name'][$i];

        // Verify the upload is actually a real image (blocks disguised PHP/HTML
        // payloads that merely have a .jpg-style name) and pull the true MIME type.
        $info = @getimagesize($tmp_name);
        if ($info === false || !isset($allowed_mimes[$info['mime']])) {
            $errs[] = 'Invalid image type: ' . $name;
            continue;
        }
        $ext = $allowed_mimes[$info['mime']];
        $file = uniqid('property_' . $property_id . '_', true) . '.' . $ext;
        $dest = $upload_dir . '/' . $file;
        if (move_uploaded_file($tmp_name, $dest)) {
            $rel = 'uploads/properties/' . $file;
            $s = mysqli_prepare($conn, "INSERT INTO property_images(property_id,image) VALUES(?,?)");
            mysqli_stmt_bind_param($s, 'is', $property_id, $rel);
            if (mysqli_stmt_execute($s))
                $ok++;
            else
                @unlink($dest);
            mysqli_stmt_close($s);
        }
    }
    if ($ok) {
        header('Location: propertyamenities.php?property_id=' . $property_id);
        exit;
    }
    if (isset($_POST['next'])) {
        header('Location: propertyamenities.php?property_id=' . $property_id);
        exit;
    }
    $message = $errs ? implode(' ', $errs) : 'Please select at least one image.';
    $type = 'danger';
}
$existing = [];
if ($property) {
    $q = mysqli_prepare($conn, "SELECT image_id,image FROM property_images WHERE property_id=? ORDER BY image_id DESC");
    mysqli_stmt_bind_param($q, 'i', $property_id);
    mysqli_stmt_execute($q);
    $res = mysqli_stmt_get_result($q);
    while ($x = mysqli_fetch_assoc($res))
        $existing[] = $x;
    mysqli_stmt_close($q);
}
$page_title = 'Property Images';
$current_page = 'propertyimages.php';
$current_step = 3;
require 'header.php';
?>
<div class="mb-3">
    <div class="eyebrow">Step 3 of 5</div>
    <h1 class="page-title">Property Images</h1>
    <div class="muted">Add one or more JPG, PNG or WEBP images for <?= e($property['title'] ?? 'property') ?>.</div>
</div><?php require 'property_progress.php'; ?><?php if ($message): ?>
<div class="alert alert-<?= $type ?>"><?= e($message) ?></div><?php endif; ?>
<?php if ($property): ?>
<div class="images-layout">
    <aside class="images-visual">
        <div class="images-visual-content">
            <span class="images-kicker"><i class="bi bi-image"></i> Visual story</span>
            <h2>Show buyers what makes it worth seeing.</h2>
            <p>Upload bright, clear images in the next step to make this property feel real before the first visit.</p>
            <div class="images-tip"><i class="bi bi-camera"></i><span>Use landscape photos with good natural light for the strongest gallery.</span></div>
        </div>
    </aside>
    <div class="panel images-form">
        <form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="property_id"
            value="<?= $property_id ?>"><label class="form-label">Add Property Images</label><div class="image-upload-box"><i class="bi bi-cloud-arrow-up"></i><strong>Choose property photos</strong><span>JPG, PNG or WEBP · up to 5 MB each</span><input type="file"
            name="images[]" class="form-control" accept="image/jpeg,image/png,image/webp" multiple></div>
        <div class="form-text">Maximum 5 MB per image. You can also continue without adding another image.</div>
        <div class="sticky-actions"><a href="propertyspecifications.php?property_id=<?= $property_id ?>"
                class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Back</a><button name="next" value="1"
                class="btn btn-dark ms-2">Save & Next <i class="bi bi-arrow-right"></i></button></div>
    </form>
    <?php if ($existing): ?>
    <hr>
    <div class="d-flex justify-content-between align-items-center mt-3"><h5 class="mb-0">Uploaded Images</h5><span class="small muted"><?= count($existing) ?> photos</span></div>
    <div class="row g-3 mt-1 images-gallery"><?php foreach ($existing as $im): ?>
        <div class="col-6 col-md-3">
            <div class="border rounded-3 p-2"><img src="<?= e($im['image']) ?>" class="w-100"
                    style="height:150px;object-fit:cover;border-radius:8px">
                <form method="post" class="mt-2" onsubmit="return confirm('Delete this image?')"><?= csrf_field() ?><input type="hidden"
                        name="property_id" value="<?= $property_id ?>"><input type="hidden" name="delete_image"
                        value="<?= $im['image_id'] ?>"><button class="btn btn-sm btn-outline-danger w-100"><i
                            class="bi bi-trash"></i> Delete</button></form>
            </div>
        </div><?php endforeach; ?>
    </div><?php endif; ?>
</div>
</div>
<?php else: ?>
<div class="panel empty-state images-empty">
    <div class="empty-icon"><i class="bi bi-link-45deg"></i></div>
    <h3 class="fw-bold">Property not selected</h3>
    <p class="muted mb-4">Choose a property before uploading images.</p>
    <a href="properties.php" class="btn btn-premium"><i class="bi bi-buildings me-1"></i>View Properties</a>
</div>
<?php endif; ?>
<?php require 'footer.php';