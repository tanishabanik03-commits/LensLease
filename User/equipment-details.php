<?php
require_once '../db.php';
$id = (int) ($_GET['id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT * FROM equipment WHERE equipment_id=?');
mysqli_stmt_bind_param($stmt, 'i', $id);
mysqli_stmt_execute($stmt);
$item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$item) {
    flash('Equipment not found.', 'error');
    header('Location: ../Pages/equipment.php');
    exit;
}
$pageTitle = $item['equipment_name'] . ' | LensLease';
include '../Includes/header.php'; ?>
<section class="detail-layout section">
    <div class="detail-image"><img src="<?= e(equipment_image($item['image'])) ?>"
            alt="<?= e($item['equipment_name']) ?>"></div>
    <div class="detail-content"><span class="eyebrow"><?= e($item['category']) ?></span>
        <h1><?= e($item['equipment_name']) ?></h1>
        <p class="detail-price">₹<?= number_format($item['price_per_day'], 2) ?> <small>/ day</small></p><span
            class="status-pill"><?= e($item['availability']) ?></span>
        <p><?= nl2br(e($item['description'] ?? '')) ?></p><?php if (!empty($item['specifications'])): ?>
            <h3>Specifications</h3>
            <p><?= nl2br(e($item['specifications'])) ?></p><?php endif; ?>
        <div class="hero-actions"><?php if ($item['availability'] === 'Available'): ?><a class="btn btn-primary"
                    href="booking.php?id=<?= (int) $id ?>">Book Equipment</a><?php endif; ?><form method="post" action="wishlist.php" class="inline-form"><?php csrf_field(); ?><input type="hidden" name="action" value="add"><input type="hidden" name="equipment_id" value="<?= (int) $id ?>"><button class="btn btn-outline" type="submit">♡ Add to Wishlist</button></form></div>
    </div>
</section><?php include '../Includes/footer.php'; ?>