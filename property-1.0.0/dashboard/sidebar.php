<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

dashboard_access_required();
$branding = dashboard_branding($conn);
?>

<aside class="admin-sidebar" id="adminSidebar">
    <div class="sidebar-brand">
        <a href="index.php" class="brand-link">
            <span class="brand-logo"><?php if (!empty($branding['logo_path'])): ?><img src="<?= e($branding['logo_path']) ?>" alt="<?= e($branding['dashboard_name']) ?> logo"><?php else: ?><i class="bi bi-buildings-fill"></i><?php endif; ?></span>
            <span>
                <strong><?= e($branding['dashboard_name']) ?></strong>
                <small><?= e($branding['logo_text']) ?></small>
            </span>
        </a>
        <div class="sidebar-brand-visual">
            <span><i class="bi bi-buildings"></i> Property workspace</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <?php if (($_SESSION['role'] ?? '') === 'agent'): ?>
        <div class="sidebar-label">Agent workspace</div>
        <a href="agent.php" class="sidebar-link <?= $current_page === 'agent.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i><span>Overview</span>
        </a>
        <a href="addproperty.php" class="sidebar-link <?= in_array($current_page, ['addproperty.php', 'propertyspecifications.php', 'propertyprices.php', 'propertyamenities.php', 'propertyimages.php'], true) ? 'active' : '' ?>">
            <i class="bi bi-house-add-fill"></i><span>Add Property</span>
        </a>
        <a href="../profile.php" class="sidebar-link">
            <i class="bi bi-person-circle"></i><span>My Profile</span>
        </a>
        <a href="../favourites.php" class="sidebar-link">
            <i class="bi bi-heart-fill"></i><span>Saved Properties</span>
        </a>
        <a href="feedback.php" class="sidebar-link <?= $current_page === 'feedback.php' ? 'active' : '' ?>">
            <i class="bi bi-chat-heart-fill"></i><span>User Feedback</span>
        </a>
        <a href="../logout.php" class="sidebar-link sidebar-logout">
            <i class="bi bi-box-arrow-right"></i><span>Logout</span>
        </a>
        <?php else: ?>
        <div class="sidebar-label">Overview</div>

        <a href="index.php" class="sidebar-link <?= $current_page === 'index.php' ? 'active' : '' ?>">
            <i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span>
        </a>

        <div class="sidebar-label">Management</div>

        <a href="properties.php" class="sidebar-link <?= $current_page === 'properties.php' ? 'active' : '' ?>">
            <i class="bi bi-house-door-fill"></i><span>Properties</span>
        </a>

        <a href="users.php" class="sidebar-link <?= $current_page === 'users.php' ? 'active' : '' ?>">
            <i class="bi bi-people-fill"></i><span>Users</span>
        </a>

        <a href="inquiries.php" class="sidebar-link <?= $current_page === 'inquiries.php' ? 'active' : '' ?>">
            <i class="bi bi-chat-left-text-fill"></i><span>Inquiries</span>
        </a>

        <a href="agents.php" class="sidebar-link <?= $current_page === 'agents.php' ? 'active' : '' ?>">
            <i class="bi bi-person-badge-fill"></i><span>Agents</span>
        </a>

        <a href="contact-messages.php" class="sidebar-link <?= $current_page === 'contact-messages.php' ? 'active' : '' ?>">
            <i class="bi bi-envelope-paper-fill"></i><span>Contact Messages</span>
        </a>

        <a href="feedback.php" class="sidebar-link <?= $current_page === 'feedback.php' ? 'active' : '' ?>">
            <i class="bi bi-chat-heart-fill"></i><span>User Feedback</span>
        </a>

        <div class="sidebar-label">Business</div>

        <a href="reports.php" class="sidebar-link <?= $current_page === 'reports.php' ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-fill"></i><span>Reports &amp; Analytics</span>
        </a>

        <div class="sidebar-label">Pages</div>

        <a href="settings.php" class="sidebar-link <?= $current_page === 'settings.php' ? 'active' : '' ?>">
            <i class="bi bi-gear-fill"></i><span>Settings</span>
        </a>

        <a href="../profile.php" class="sidebar-link">
            <i class="bi bi-person-circle"></i><span>My Profile</span>
        </a>

        <div class="sidebar-portfolio-card">
            <div class="sidebar-portfolio-image"></div>
            <div class="sidebar-portfolio-content">
                <span>Portfolio workspace</span>
                <strong>Keep every listing ready.</strong>
                <a href="properties.php">Open properties <i class="bi bi-arrow-up-right"></i></a>
            </div>
        </div>

        <a href="../logout.php" class="sidebar-link sidebar-logout">
            <i class="bi bi-box-arrow-right"></i><span>Logout</span>
        </a>
        <?php endif; ?>
    </nav>
</aside>

<div class="sidebar-overlay" id="sidebarOverlay" onclick="toggleAdminSidebar()"></div>