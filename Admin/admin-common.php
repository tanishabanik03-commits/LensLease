<?php
require_once '../db.php';
require_once '../Includes/functions.php';
require_admin();
function admin_start($title)
{
    global $pageTitle;
    $pageTitle = $title . ' | LensLease Admin';
    include '../Includes/header.php';
    echo '<div class="admin-layout"><aside class="admin-sidebar"><span class="eyebrow">MANAGEMENT</span><a href="dashboard.php">Dashboard</a><a href="equipment.php">Equipment</a><a href="add-equipment.php">Add Equipment</a><a href="booking.php">Bookings</a><a href="user.php">Users</a><a href="user-wishlist.php">Wishlists</a><a href="message.php">Messages</a></aside><div class="admin-content">';
}
function admin_end()
{
    echo '</div></div>';
    include '../Includes/footer.php';
}
function save_equipment_image($field = 'image')
{
    if (empty($_FILES[$field]['name']))
        return '';
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK)
        throw new Exception('Image upload failed.');
    $allowed = ['jpg' => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png', 'webp' => 'image/webp'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!isset($allowed[$ext]) || !in_array(mime_content_type($file['tmp_name']), $allowed, true))
        throw new Exception('Upload a JPG, PNG or WEBP image.');
    if ($file['size'] > 4 * 1024 * 1024)
        throw new Exception('Image must be smaller than 4 MB.');
    $name = uniqid('gear_', true) . '.' . $ext;
    $dir = __DIR__ . '/../Assets/uploads/equipment/';
    if (!is_dir($dir))
        mkdir($dir, 0755, true);
    if (!move_uploaded_file($file['tmp_name'], $dir . $name))
        throw new Exception('Could not save image.');
    return $name;
}
?>