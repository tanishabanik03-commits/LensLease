<?php
// Shared helper functions used throughout LensLease.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (!defined('BASE_URL')) {
    // Change this only if you install the project in a differently named folder.
    define('BASE_URL', '/LensLease');
}

function e($value)
{
    return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
}

function is_logged_in()
{
    return isset($_SESSION['user_id']);
}

function require_login()
{
    if (!is_logged_in()) {
        flash('Please log in to continue.', 'error');
        header('Location: ' . BASE_URL . '/User/login.php');
        exit;
    }
}

function require_admin()
{
    if (!is_logged_in() || ($_SESSION['role'] ?? '') !== 'admin') {
        flash('Administrator access is required.', 'error');
        header('Location: ' . BASE_URL . '/User/login.php');
        exit;
    }
}

function flash($message, $type = 'success')
{
    $_SESSION['flash'] = ['message' => $message, 'type' => $type];
}

function show_flash()
{
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        $type = in_array($f['type'] ?? '', ['success', 'error', 'warning'], true) ? $f['type'] : 'success';
        echo '<div class="alert alert-' . e($type) . '">' . e($f['message'] ?? '') . '</div>';
        unset($_SESSION['flash']);
    }
}

// Add this field to every form that changes data.
function csrf_field()
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    echo '<input type="hidden" name="csrf_token" value="' . e($_SESSION['csrf_token']) . '">';
}

// Stop a request if a form was not submitted by the current session.
function require_valid_csrf()
{
    $sent = $_POST['csrf_token'] ?? '';
    $saved = $_SESSION['csrf_token'] ?? '';
    if (!$sent || !$saved || !hash_equals($saved, $sent)) {
        http_response_code(403);
        if (is_ajax_request()) {
            json_response(['success' => false, 'errors' => ['This form has expired. Refresh the page and try again.']], 403);
        }
        exit('This form has expired or is invalid. Go back, refresh the page, and try again.');
    }
}

function is_ajax_request()
{
    return strtolower($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '') === 'xmlhttprequest';
}

function json_response($data, $status = 200)
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode($data);
    exit;
}

function equipment_image($image)
{
    $folder = __DIR__ . '/../Assets/uploads/equipment/';
    if ($image && basename($image) === $image && is_file($folder . $image)) {
        return BASE_URL . '/Assets/uploads/equipment/' . rawurlencode($image);
    }
    return 'https://images.unsplash.com/photo-1516035069371-29a1b244cc32?auto=format&fit=crop&w=900&q=80';
}
?>
