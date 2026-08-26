<?php

$conn = mysqli_connect("localhost", "root", "", "user_system");

if (!$conn) {
	die("Database connection failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

/**
 * CSRF protection helpers, shared by all public-facing forms.
 * csrf_token() returns (and lazily creates) the token for this session.
 * csrf_field() echoes a hidden input to embed in a <form>.
 * csrf_verify() checks $_POST['csrf_token'] and dies with 403 on mismatch.
 * Requires session_start() to already have been called by the including page.
 */
if (!function_exists('csrf_token')) {
    function csrf_token()
    {
        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('csrf_field')) {
    function csrf_field()
    {
        return '<input type="hidden" name="csrf_token" value="' . htmlspecialchars(csrf_token(), ENT_QUOTES, 'UTF-8') . '">';
    }
}

if (!function_exists('csrf_verify')) {
    function csrf_verify()
    {
        $token = $_POST['csrf_token'] ?? '';
        if (!is_string($token) || !hash_equals($_SESSION['csrf_token'] ?? '', $token)) {
            http_response_code(403);
            die('Security check failed. Please go back and try again.');
        }
    }
}
