<?php
require_once '../db.php';

// Accept only a local LensLease path as the post-logout destination.
$returnTo = $_GET['return'] ?? (BASE_URL . '/index.php');
if (!is_string($returnTo) || strpos($returnTo, BASE_URL . '/') !== 0 || strpos($returnTo, '//') === 0) {
    $returnTo = BASE_URL . '/index.php';
}

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $cookie = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $cookie['path'], $cookie['domain'], $cookie['secure'], $cookie['httponly']);
}
session_destroy();

header('Location: ' . $returnTo);
exit;
?>
