<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../connection.php';

function admin_required()
{
    if (!isset($_SESSION['user_id']) || !isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        header("Location: ../login.php");
        exit();
    }
}

function property_manager_required()
{
    if (!isset($_SESSION['user_id']) || !in_array($_SESSION['role'] ?? '', ['admin', 'agent'], true)) {
        header("Location: ../login.php");
        exit();
    }
}

function dashboard_access_required()
{
    if (!isset($_SESSION['user_id'])) {
        header("Location: ../login.php");
        exit();
    }

    if (($_SESSION['role'] ?? '') === 'admin') {
        return;
    }

    $agent_pages = ['agent.php', 'addproperty.php', 'propertyspecifications.php', 'propertyprices.php', 'propertyamenities.php', 'propertyimages.php', 'feedback.php'];
    if (($_SESSION['role'] ?? '') !== 'agent' || !in_array(basename($_SERVER['PHP_SELF']), $agent_pages, true)) {
        header("Location: ../index.php");
        exit();
    }
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

/**
 * Ownership guard for property-editing pages.
 * Admins may manage any property. Agents may only manage properties
 * they created (properties.user_id === session user_id).
 * Exits with a redirect if the property doesn't exist or isn't owned
 * by the current agent.
 */
function property_owner_required($conn, $property_id)
{
    $property_id = (int) $property_id;
    if ($property_id <= 0) {
        header("Location: properties.php");
        exit();
    }

    if (($_SESSION['role'] ?? '') === 'admin') {
        return; // admins can manage any property
    }

    $stmt = mysqli_prepare($conn, "SELECT user_id FROM properties WHERE property_id = ?");
    mysqli_stmt_bind_param($stmt, 'i', $property_id);
    mysqli_stmt_execute($stmt);
    $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    mysqli_stmt_close($stmt);

    if (!$row || (int) $row['user_id'] !== (int) ($_SESSION['user_id'] ?? 0)) {
        header("Location: properties.php?error=forbidden");
        exit();
    }
}

// csrf_token(), csrf_field() and csrf_verify() are defined in ../connection.php
// (required above), so every dashboard page and every public page share the
// exact same CSRF implementation and the same session token.

function dashboard_branding($conn)
{
    static $branding;
    if ($branding !== null) {
        return $branding;
    }

    mysqli_query($conn, "CREATE TABLE IF NOT EXISTS site_settings (setting_key VARCHAR(80) PRIMARY KEY, setting_value VARCHAR(255) NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $branding = ['dashboard_name' => 'PROPERTY HUB', 'logo_text' => 'ADMIN PORTAL', 'logo_path' => '', 'site_name' => 'REALTY', 'primary_color' => '#c1843d', 'accent_color' => '#3aa6a0'];
    $result = mysqli_query($conn, "SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('dashboard_name', 'logo_text', 'logo_path', 'site_name', 'primary_color', 'accent_color')");
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $branding[$row['setting_key']] = $row['setting_value'];
        }
    }
    $branding['primary_color'] = ['#c1843d' => 'gold', '#e2b45b' => 'gold'][$branding['primary_color']] ?? $branding['primary_color'];
    $branding['accent_color'] = ['#3aa6a0' => 'teal', '#207a83' => 'teal'][$branding['accent_color']] ?? $branding['accent_color'];
    return $branding;
}

function dashboard_color($value)
{
    $named_colors = ['blue', 'teal', 'green', 'red', 'orange', 'gold', 'purple', 'black', 'white', 'slate'];
    $color = strtolower(trim((string) $value));
    if (in_array($color, $named_colors, true)) {
        return $color === 'slate' ? 'slategray' : $color;
    }
    return preg_match('/^#[0-9a-f]{6}$/', $color) ? $color : '';
}

function count_rows($conn, $table)
{
    $allowed = ['properties', 'users', 'inquiries', 'property_bookings', 'agents', 'contact_messages'];
    if (!in_array($table, $allowed, true))
        return 0;
    $q = mysqli_query($conn, "SELECT COUNT(*) c FROM `$table`");
    return $q ? (int) mysqli_fetch_assoc($q)['c'] : 0;
}