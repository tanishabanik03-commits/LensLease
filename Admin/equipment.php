<?php
require_once 'admin-common.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_valid_csrf();
    $id = (int) ($_POST['equipment_id'] ?? 0);
    $stmt = mysqli_prepare($conn, 'DELETE FROM equipment WHERE equipment_id=?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    if (mysqli_stmt_execute($stmt)) {
        flash('Equipment deleted.');
    } else {
        flash('Cannot delete equipment with booking records. Mark it unavailable instead.', 'error');
    }
    header('Location: equipment.php');
    exit;
}
$items = mysqli_query($conn, 'SELECT * FROM equipment ORDER BY created_at DESC');
admin_start('Equipment'); ?>
<div class="admin-page-heading"><div><span class="eyebrow">INVENTORY</span><h1>Equipment</h1><p>Manage rental products and availability.</p></div><a class="btn btn-primary" href="add-equipment.php">+ Add Equipment</a></div>
<div class="table-responsive"><table class="admin-table"><thead><tr><th>Image</th><th>Name</th><th>Category</th><th>Price/day</th><th>Availability</th><th>Actions</th></tr></thead><tbody>
<?php if ($items && mysqli_num_rows($items)): while ($i = mysqli_fetch_assoc($items)): ?>
<tr><td><img class="table-thumb" src="<?= e(equipment_image($i['image'])) ?>" alt=""></td><td><?= e($i['equipment_name']) ?></td><td><?= e($i['category']) ?></td><td>₹<?= number_format((float) $i['price_per_day'], 2) ?></td><td><?= e($i['availability']) ?></td><td><a class="small-link" href="edit-equipment.php?id=<?= (int) $i['equipment_id'] ?>">Edit</a>
<form method="post" class="inline-form" onsubmit="return confirm('Delete this equipment?');"><?php csrf_field(); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="equipment_id" value="<?= (int) $i['equipment_id'] ?>"><button class="small-link danger-link" type="submit">Delete</button></form></td></tr>
<?php endwhile; else: ?><tr><td colspan="6">No equipment added yet.</td></tr><?php endif; ?>
</tbody></table></div><?php admin_end(); ?>
