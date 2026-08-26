<?php

session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

require_once __DIR__ . '/connection.php';

csrf_verify();

$user_id = (int) $_SESSION['user_id'];
$property_id = (int) ($_POST['property_id'] ?? 0);
$desired = $_POST['desired'] ?? '';
$redirect = $_POST['redirect'] ?? 'properties.php';

if ($property_id <= 0) {
    header('Location: properties.php');
    exit;
}

$property_stmt = mysqli_prepare($conn, 'SELECT property_id FROM properties WHERE property_id = ? LIMIT 1');
mysqli_stmt_bind_param($property_stmt, 'i', $property_id);
mysqli_stmt_execute($property_stmt);
$property_exists = mysqli_stmt_get_result($property_stmt)->num_rows > 0;
mysqli_stmt_close($property_stmt);

if (!$property_exists) {
    header('Location: properties.php');
    exit;
}

$favorite_stmt = mysqli_prepare($conn, 'SELECT favorite_id FROM user_favorites WHERE user_id = ? AND property_id = ? LIMIT 1');
mysqli_stmt_bind_param($favorite_stmt, 'ii', $user_id, $property_id);
mysqli_stmt_execute($favorite_stmt);
$favorite_result = mysqli_stmt_get_result($favorite_stmt);
$favorite = $favorite_result->fetch_assoc();
mysqli_stmt_close($favorite_stmt);

if (($desired === '0' && $favorite) || ($desired !== '0' && $desired !== '1' && $favorite)) {
    $delete_stmt = mysqli_prepare($conn, 'DELETE FROM user_favorites WHERE favorite_id = ? AND user_id = ?');
    mysqli_stmt_bind_param($delete_stmt, 'ii', $favorite['favorite_id'], $user_id);
    mysqli_stmt_execute($delete_stmt);
    mysqli_stmt_close($delete_stmt);
} elseif (!$favorite) {
    $insert_stmt = mysqli_prepare($conn, 'INSERT INTO user_favorites (user_id, property_id) VALUES (?, ?)');
    mysqli_stmt_bind_param($insert_stmt, 'ii', $user_id, $property_id);
    mysqli_stmt_execute($insert_stmt);
    mysqli_stmt_close($insert_stmt);
}

if ($redirect === 'favourites.php') {
    header('Location: favourites.php');
} elseif (preg_match('/^property-single\.php\?id=\d+$/', $redirect)) {
    header('Location: ' . $redirect);
} else {
    header('Location: properties.php');
}
exit;
