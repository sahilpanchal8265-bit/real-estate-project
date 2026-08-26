<?php
require_once __DIR__ . "/config.php";
dashboard_access_required();
$current = basename($_SERVER['PHP_SELF']);
$branding = dashboard_branding($conn);
?>
<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($page_title ?? 'Admin Dashboard') ?> | Property</title>
    <link href="../assets/css/bootstrap.css" rel="stylesheet">
    <link href="assets/css/admin.css" rel="stylesheet">
    <link href="../assets/css/bootstrap-icons.min.css" rel="stylesheet">
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap"
        rel="stylesheet">
    <script src="assets/js/chart.umd.min.js"></script>
    <style>
    :root {
        --navy: #102a43;
        --navy2: #174a63;
        --gold: #c1843d;
        --gold2: #e2b45b;
        --bg: #f3f8f7;
        --text: #193247;
        --muted: #718492;
        --line: #dfeae8;
        --white: #fff
    }

    :root {
        --gold: <?= e($branding['primary_color']) ?>;
        --gold2: <?= e($branding['accent_color']) ?>;
        --navy2: <?= e($branding['accent_color']) ?>;
    }

    * {
        box-sizing: border-box
    }

    body {
        margin: 0;
        background: linear-gradient(135deg, #f3f8f7 0%, #eef5f6 55%, #faf6ee 100%);
        color: var(--text);
        font-family: "DM Sans", sans-serif
    }

    .sidebar {
        position: fixed;
        inset: 0 auto 0 0;
        width: 260px;
        background: linear-gradient(180deg, #071827, #0b2239 70%, #102e49);
        z-index: 1040;
        color: #fff;
        padding: 24px 16px;
        overflow-y: auto
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 4px 10px 28px;
        border-bottom: 1px solid rgba(255, 255, 255, .1);
        margin-bottom: 18px
    }

    .brand-icon {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        background: linear-gradient(135deg, var(--gold), var(--gold2));
        color: var(--navy);
        display: grid;
        place-items: center;
        font-size: 22px
    }

    .brand strong {
        font-family: "Playfair Display";
        font-size: 22px
    }

    .brand small {
        display: block;
        color: #aebccc;
        font-size: 10px;
        letter-spacing: 1.4px;
        text-transform: uppercase
    }

    .nav-title {
        font-size: 10px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #8293a6;
        padding: 12px 12px 7px
    }

    .side-link {
        display: flex;
        align-items: center;
        gap: 12px;
        color: #b9c7d5;
        text-decoration: none;
        padding: 12px 13px;
        border-radius: 10px;
        margin: 3px 0;
        font-size: 14px;
        font-weight: 600;
        transition: .2s
    }

    .side-link i {
        font-size: 17px;
        width: 20px
    }

    .side-link:hover,
    .side-link.active {
        background: rgba(255, 255, 255, .1);
        color: #fff
    }

    .side-link.active {
        box-shadow: inset 3px 0 var(--gold)
    }

    .logout {
        color: #ffb8be
    }

    .logout:hover {
        background: rgba(220, 53, 69, .12);
        color: #ffd7da
    }

    .main {
        margin-left: 270px;
        min-height: 100vh
    }

    .topbar {
        height: 74px;
        background: rgba(255, 255, 255, .88);
        backdrop-filter: blur(14px);
        border-bottom: 1px solid var(--line);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 0 30px;
        position: sticky;
        top: 0;
        z-index: 1000
    }

    .topbar::after {
        content: "";
        position: absolute;
        top: 0;
        right: 0;
        width: 260px;
        height: 100%;
        background: linear-gradient(90deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, .12)), url("../assets/images/hero_bg_1.jpg") center 42% / cover;
        opacity: .12;
        pointer-events: none
    }

    .mobile-btn {
        display: none
    }

    .user-pill {
        display: flex;
        align-items: center;
        gap: 10px;
        position: relative;
        z-index: 1
    }

    .avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: var(--navy);
        color: #fff;
        display: grid;
        place-items: center;
        font-weight: 700
    }

    .content {
        padding: 30px
    }

    .eyebrow {
        color: var(--gold);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 2px;
        text-transform: uppercase
    }

    .page-title {
        font-family: "Playfair Display";
        color: var(--navy);
        font-size: 32px;
        margin: 4px 0
    }

    .muted {
        color: var(--muted)
    }

    .stat {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 10px 28px rgba(16, 42, 67, .07);
        transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
        height: 100%
    }

    .stat:hover {
        transform: translateY(-3px);
        border-color: rgba(58, 166, 160, .45);
        box-shadow: 0 16px 34px rgba(16, 42, 67, .12)
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 14px;
        display: grid;
        place-items: center;
        background: linear-gradient(135deg, #fff3d8, #f5dfae);
        color: #a66a2c;
        font-size: 21px
    }

    .stat h3 {
        font-size: 27px;
        margin: 15px 0 3px;
        color: var(--navy)
    }

    .trend {
        font-size: 12px;
        color: #188653
    }

    .panel {
        background: #fff;
        border: 1px solid var(--line);
        border-radius: 18px;
        box-shadow: 0 10px 30px rgba(16, 42, 67, .07);
        transition: box-shadow .2s ease, border-color .2s ease;
        padding: 22px
    }

    .panel:hover {
        border-color: rgba(58, 166, 160, .35);
        box-shadow: 0 16px 38px rgba(16, 42, 67, .10)
    }

    .panel-title {
        font-weight: 700;
        color: var(--navy);
        font-size: 16px
    }

    .chart-box {
        height: 310px
    }

    .table thead th {
        font-size: 11px;
        text-transform: uppercase;
        letter-spacing: .7px;
        color: #7b8795;
        border-bottom: 1px solid var(--line)
    }

    .table td {
        vertical-align: middle;
        color: #34465a
    }

    .badge-status {
        padding: 7px 10px;
        border-radius: 30px;
        font-size: 11px;
        font-weight: 700
    }

    .active-b {
        background: #e6f6ed;
        color: #187a49
    }

    .sold-b {
        background: #fce8eb;
        color: #b42c3d
    }

    .rent-b {
        background: #e8f1fb;
        color: #28659a
    }

    .pending-b {
        background: #fff3d9;
        color: #9a6a12
    }

    .btn-gold {
        background: var(--gold);
        border: 0;
        color: #fff;
        font-weight: 700
    }

    .btn-gold:hover {
        background: #a97b2d;
        color: #fff
    }

    .form-control,
    .form-select {
        border-color: #dfe5ec;
        padding: 11px 13px;
        border-radius: 10px
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--gold);
        box-shadow: 0 0 0 .2rem rgba(196, 154, 74, .15)
    }

    .mobile-overlay {
        display: none
    }

    @media(max-width:991px) {
        .sidebar {
            transform: translateX(-100%);
            transition: .25s
        }

        .sidebar.open {
            transform: translateX(0)
        }

        .main {
            margin-left: 0
        }

        .mobile-btn {
            display: inline-grid;
            place-items: center;
            border: 0;
            background: transparent;
            font-size: 23px;
            color: var(--navy)
        }

        .mobile-overlay.show {
            display: block;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            z-index: 1030
        }

        .content {
            padding: 20px
        }

        .topbar {
            padding: 0 18px
        }
    }
    </style>
</head>

<body>
    <?php include __DIR__ . "/sidebar.php"; ?>

    <div class="main">
        <header class="topbar">
            <button class="mobile-btn" onclick="toggleMenu()"><i class="bi bi-list"></i></button>
            <div class="d-none d-md-block"><span class="muted small">Property Management /
                </span><strong><?= e($page_title ?? 'Dashboard') ?></strong></div>
            <div class="user-pill">
                <div class="text-end d-none d-sm-block"><strong><?= e($_SESSION['name'] ?? 'Administrator') ?></strong>
                    <div class="muted" style="font-size:11px"><?= ($_SESSION['role'] ?? '') === 'agent' ? 'Property Agent' : 'Administrator' ?></div>
                </div>
                <div class="avatar"><?= e(strtoupper(substr($_SESSION['name'] ?? 'A', 0, 1))) ?></div>
            </div>
        </header>
        <main class="content">