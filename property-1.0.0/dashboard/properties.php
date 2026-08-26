<?php
require_once __DIR__ . '/config.php';
admin_required();
$page_title = 'Properties';
$current_page = 'properties.php';
$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');
$view = $_GET['view'] ?? 'grid';
$notice = '';
$notice_type = 'success';
if (isset($_GET['deleted'])) {
    $notice = $_GET['deleted'] === '1' ? 'Property deleted successfully.' : 'Unable to delete property: ' . ($_GET['error'] ?? '');
    $notice_type = $_GET['deleted'] === '1' ? 'success' : 'danger';
}
$sql = "SELECT p.property_id,p.title,p.purpose,p.status,p.created_at, COALESCE(ps.sq_ft,pr.area_sq_ft) area_sq_ft, ps.bedrooms,ps.bathrooms,ps.furnished_status, pr.price_per_sq_ft, (SELECT image FROM property_images pi WHERE pi.property_id=p.property_id ORDER BY pi.image_id LIMIT 1) image, (SELECT COUNT(*) FROM property_images pi2 WHERE pi2.property_id=p.property_id) image_count FROM properties p LEFT JOIN property_specifications ps ON ps.property_id=p.property_id LEFT JOIN property_prices pr ON pr.property_id=p.property_id WHERE 1";
$types = '';
$params = [];
if ($search !== '') {
    $sql .= " AND (p.title LIKE ? OR p.purpose LIKE ? OR p.status LIKE ?)";
    $types .= 'sss';
    $like = '%' . $search . '%';
    $params[] = $like;
    $params[] = $like;
    $params[] = $like;
}
if ($status !== '') {
    $sql .= " AND p.status=?";
    $types .= 's';
    $params[] = $status;
}
$sql .= ' ORDER BY p.property_id DESC LIMIT 200';
$stmt = mysqli_prepare($conn, $sql);
if ($types)
    mysqli_stmt_bind_param($stmt, $types, ...$params);
mysqli_stmt_execute($stmt);
$q = mysqli_stmt_get_result($stmt);
$rows = [];
while ($q && ($r = mysqli_fetch_assoc($q)))
    $rows[] = $r;
mysqli_stmt_close($stmt);
require 'header.php';
function status_class($s)
{
    $s = strtolower($s);
    return $s === 'sold' ? 'sold' : (($s === 'rented' || $s === 'leased') ? 'rented' : ($s === 'pending' ? 'pending' : ''));
}
function status_icon($s)
{
    $s = strtolower($s);
    return $s === 'sold' ? 'bi-x-circle' : ($s === 'pending' ? 'bi-clock' : 'bi-check-circle');
}
?>
<div class="page-head">
    <div class="page-head-copy">
        <div class="eyebrow">Property Management</div>
        <h1 class="page-title">My Properties</h1>
        <div class="muted">A premium overview of every property in your portfolio.</div>
    </div><a href="addproperty.php" class="btn btn-premium"><i class="bi bi-plus-lg me-1"></i>Add New Property</a>
</div>
<section class="properties-hero mb-4">
    <div class="properties-hero-copy">
        <span class="properties-hero-kicker"><i class="bi bi-buildings"></i> Portfolio library</span>
        <h2>Every property, beautifully organised.</h2>
        <p>Review your listings, update details and keep your catalogue ready for the next buyer.</p>
    </div>
    <div class="properties-hero-stats">
        <strong><?= number_format(count($rows)) ?></strong>
        <span>matching listings</span>
    </div>
</section>
<?php if ($notice): ?>
<div class="alert alert-<?= $notice_type ?> border-0 shadow-sm"><?= e($notice) ?></div><?php endif; ?>
<div class="panel search-panel mb-4">
    <form class="row g-2 align-items-center">
        <div class="col-lg-6">
            <div class="input-group"><span class="input-group-text bg-transparent border-end-0"><i
                        class="bi bi-search"></i></span><input name="search" value="<?= e($search) ?>"
                    class="form-control border-start-0" placeholder="Search by title, purpose or status..."></div>
        </div>
        <div class="col-lg-3"><select name="status" class="form-select">
                <option value="">All Status</option>
                <?php foreach (['Available', 'Sold', 'Rented', 'Leased', 'Pending'] as $s): ?>
                <option value="<?= e($s) ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="col-lg-1"><input type="hidden" name="view" value="<?= $view ?>"><button
                class="btn btn-dark w-100"><i class="bi bi-search"></i></button></div>
        <div class="col-lg-2 d-flex justify-content-lg-end gap-1"><a
                href="?<?= http_build_query(['search' => $search, 'status' => $status, 'view' => 'grid']) ?>"
                class="btn <?= $view === 'grid' ? 'btn-dark' : 'btn-outline-secondary' ?>"><i
                    class="bi bi-grid-3x3-gap"></i></a><a
                href="?<?= http_build_query(['search' => $search, 'status' => $status, 'view' => 'list']) ?>"
                class="btn <?= $view === 'list' ? 'btn-dark' : 'btn-outline-secondary' ?>"><i
                    class="bi bi-list-ul"></i></a>
        </div>
    </form>
</div>
<?php if (!$rows): ?>
<div class="panel empty-state">
    <div class="empty-icon"><i class="bi bi-buildings"></i></div>
    <h3 class="fw-bold">No properties found</h3>
    <p class="muted mb-4">Start building your portfolio by adding your first property.</p><a href="addproperty.php"
        class="btn btn-premium"><i class="bi bi-plus-lg me-1"></i>Add Property</a>
</div>
<?php elseif ($view === 'list'): ?>
<div class="panel table-card p-0">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th class="ps-4">Property</th>
                    <th>Purpose</th>
                    <th>Area</th>
                    <th>Price / sq ft</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody><?php foreach ($rows as $r): ?>
                <tr class="property-row">
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-3"><a
                                href="propertyview.php?property_id=<?= $r['property_id'] ?>"><?php if ($r['image']): ?><img
                                    src="<?= e($r['image']) ?>" class="property-table-img"><?php else: ?>
                                <div class="property-table-img d-grid place-items-center"><i
                                        class="bi bi-image text-muted"></i></div><?php endif; ?>
                            </a>
                            <div><a class="property-name text-decoration-none"
                                    href="propertyview.php?property_id=<?= $r['property_id'] ?>"><?= e($r['title']) ?></a>
                                <div class="property-id">Property #<?= e($r['property_id']) ?> ·
                                    <?= e($r['image_count']) ?>
                                    images
                                </div>
                            </div>
                        </div>
                    </td>
                    <td><?= e($r['purpose']) ?></td>
                    <td><?= e($r['area_sq_ft'] ?? '-') ?> sq ft</td>
                    <td><?= isset($r['price_per_sq_ft']) ? '₹' . number_format((float) $r['price_per_sq_ft'], 2) : '-' ?>
                    </td>
                    <td><span class="status-dot <?= status_class($r['status']) ?>"></span><?= e($r['status']) ?></td>
                    <td class="pe-4">
                        <div class="d-flex justify-content-end gap-1"><a class="icon-btn"
                                href="propertyview.php?property_id=<?= $r['property_id'] ?>" title="View"><i
                                    class="bi bi-eye"></i></a><a class="icon-btn"
                                href="addproperty.php?property_id=<?= $r['property_id'] ?>" title="Edit"><i
                                    class="bi bi-pencil"></i></a>
                            <form method="post" action="delete_property.php"
                                onsubmit="return confirm('Delete this property and all related data?');"><input
                                    type="hidden" name="property_id" value="<?= $r['property_id'] ?>"><button
                                    class="icon-btn danger" title="Delete"><i class="bi bi-trash"></i></button></form>
                        </div>
                    </td>
                </tr><?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
<?php else: ?>
<div class="row g-4"><?php foreach ($rows as $r): ?>
    <div class="col-md-6 col-xl-4">
        <article class="panel property-card">
            <div class="property-cover"><?php if ($r['image']): ?><img src="<?= e($r['image']) ?>"
                    alt="<?= e($r['title']) ?>"><?php else: ?>
                <div class="w-100 h-100 d-grid place-items-center"><i class="bi bi-buildings fs-1 text-secondary"></i>
                </div><?php endif; ?>
                <div class="shade"></div>
                <div class="property-badges"><span class="pill pill-gold"><i
                            class="bi bi-tag"></i><?= e($r['purpose']) ?></span><span class="pill pill-dark"><i
                            class="bi <?= status_icon($r['status']) ?>"></i><?= e($r['status']) ?></span></div>
                <div class="cover-title">
                    <h3><?= e($r['title']) ?></h3>
                    <p>Property #<?= e($r['property_id']) ?> · <?= e($r['image_count']) ?> photos</p>
                </div>
            </div>
            <div class="property-body">
                <div class="price-main">
                    <?= isset($r['price_per_sq_ft']) ? '₹' . number_format((float) $r['price_per_sq_ft'], 2) : 'Price not set' ?>
                    <span class="price-sub">/ sq ft</span>
                </div>
                <div class="property-meta">
                    <div class="meta-box"><strong><?= e($r['area_sq_ft'] ?? '-') ?></strong><span>Sq Ft</span></div>
                    <div class="meta-box"><strong><?= e($r['bedrooms'] ?? 0) ?></strong><span>Beds</span></div>
                    <div class="meta-box"><strong><?= e($r['bathrooms'] ?? 0) ?></strong><span>Baths</span></div>
                </div>
                <div class="d-flex align-items-center justify-content-between"><span class="small muted"><i
                            class="bi bi-door-open me-1"></i><?= e($r['furnished_status'] ?? 'Not specified') ?></span><span
                        class="small muted"><?= date('d M Y', strtotime($r['created_at'])) ?></span></div>
                <div class="card-actions"><a href="propertyview.php?property_id=<?= $r['property_id'] ?>"
                        class="btn btn-premium flex-grow-1"><i class="bi bi-eye me-1"></i>View Property</a><a
                        class="icon-btn" href="addproperty.php?property_id=<?= $r['property_id'] ?>" title="Edit"><i
                            class="bi bi-pencil"></i></a>
                    <form method="post" action="delete_property.php"
                        onsubmit="return confirm('Delete this property and all related data?');"><input type="hidden"
                            name="property_id" value="<?= $r['property_id'] ?>"><button class="icon-btn danger"
                            title="Delete"><i class="bi bi-trash"></i></button></form>
                </div>
            </div>
        </article>
    </div><?php endforeach; ?>
</div><?php endif; ?>
<?php require 'footer.php';