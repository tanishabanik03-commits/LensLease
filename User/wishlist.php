<?php
require_once '../db.php';
require_login();
$uid = (int) $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $id = (int) ($_POST['equipment_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id > 0 && $action === 'add') {
        $stmt = mysqli_prepare($conn, 'INSERT IGNORE INTO wishlists (user_id, equipment_id) SELECT ?, equipment_id FROM equipment WHERE equipment_id = ?');
        mysqli_stmt_bind_param($stmt, 'ii', $uid, $id);
        mysqli_stmt_execute($stmt);
        flash(mysqli_stmt_affected_rows($stmt) > 0 ? 'Equipment added to your wishlist.' : 'This equipment is already saved or no longer exists.');
    } elseif ($id > 0 && $action === 'remove') {
        $stmt = mysqli_prepare($conn, 'DELETE FROM wishlists WHERE user_id = ? AND equipment_id = ?');
        mysqli_stmt_bind_param($stmt, 'ii', $uid, $id);
        mysqli_stmt_execute($stmt);
        flash('Removed from wishlist.');
    }
    header('Location: wishlist.php');
    exit;
}

$stmt = mysqli_prepare($conn, 'SELECT e.* FROM wishlists w JOIN equipment e ON w.equipment_id=e.equipment_id WHERE w.user_id=? ORDER BY w.date_added DESC');
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
$items = mysqli_stmt_get_result($stmt);
$pageTitle = 'My Wishlist';
include '../Includes/header.php'; ?>
<section class="section">
    <div class="section-heading"><div><span class="eyebrow">SAVED GEAR</span><h1>My wishlist</h1></div></div>
    <div class="equipment-grid">
        <?php if ($items && mysqli_num_rows($items)): while ($item = mysqli_fetch_assoc($items)): ?>
            <article class="equipment-card">
                <a class="equipment-photo" href="equipment-details.php?id=<?= (int) $item['equipment_id'] ?>"><img src="<?= e(equipment_image($item['image'])) ?>" alt="<?= e($item['equipment_name']) ?>"></a>
                <div class="equipment-info"><span class="card-category"><?= e($item['category']) ?></span><h3><?= e($item['equipment_name']) ?></h3>
                    <div class="card-bottom"><strong>₹<?= number_format((float) $item['price_per_day'], 2) ?>/day</strong>
                        <form method="post" class="inline-form"><?php csrf_field(); ?><input type="hidden" name="equipment_id" value="<?= (int) $item['equipment_id'] ?>"><input type="hidden" name="action" value="remove"><button class="small-link" type="submit">Remove</button></form>
                    </div>
                </div>
            </article>
        <?php endwhile; else: ?><div class="empty-state"><h3>Your wishlist is empty</h3><a class="text-link" href="../Pages/equipment.php">Explore equipment →</a></div><?php endif; ?>
    </div>
</section>
<?php include '../Includes/footer.php'; ?>
