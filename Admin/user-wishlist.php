<?php require_once 'admin-common.php';
$rows = mysqli_query($conn, 'SELECT w.date_added,u.username,u.email,e.equipment_name,e.category,e.price_per_day FROM wishlists w JOIN users u ON w.user_id=u.user_id JOIN equipment e ON w.equipment_id=e.equipment_id ORDER BY w.date_added DESC');
admin_start('Wishlists'); ?>
<div class="admin-page-heading">
    <div><span class="eyebrow">CUSTOMER INTEREST</span>
        <h1>User wishlists</h1>
        <p>See which equipment customers have saved.</p>
    </div>
</div>
<div class="table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>User</th>
                <th>Email</th>
                <th>Equipment</th>
                <th>Category</th>
                <th>Price/day</th>
                <th>Added</th>
            </tr>
        </thead>
        <tbody><?php if ($rows && mysqli_num_rows($rows)):
            while ($w = mysqli_fetch_assoc($rows)): ?>
                    <tr>
                        <td><?= e($w['username']) ?></td>
                        <td><?= e($w['email']) ?></td>
                        <td><?= e($w['equipment_name']) ?></td>
                        <td><?= e($w['category']) ?></td>
                        <td>₹<?= number_format($w['price_per_day'], 2) ?></td>
                        <td><?= e($w['date_added']) ?></td>
                    </tr><?php endwhile; else: ?>
                <tr>
                    <td colspan="6">No wishlist entries.</td>
                </tr><?php endif; ?>
        </tbody>
    </table>
</div><?php admin_end(); ?>