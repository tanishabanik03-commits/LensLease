<?php
require_once 'admin-common.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $id = (int) ($_POST['user_id'] ?? 0);
    $action = $_POST['action'] ?? '';

    if ($id > 0 && $id !== (int) $_SESSION['user_id'] && $action === 'toggle') {
        $stmt = mysqli_prepare($conn, "UPDATE users SET role=IF(role='admin','user','admin') WHERE user_id=?");
        mysqli_stmt_bind_param($stmt, 'i', $id);
        mysqli_stmt_execute($stmt);
        flash(mysqli_stmt_affected_rows($stmt) > 0 ? 'User role updated.' : 'User was not found.');
    } elseif ($id > 0 && $id !== (int) $_SESSION['user_id'] && $action === 'delete') {
        $stmt = mysqli_prepare($conn, 'DELETE FROM users WHERE user_id=?');
        mysqli_stmt_bind_param($stmt, 'i', $id);
        if (mysqli_stmt_execute($stmt)) {
            flash('User deleted.');
        } else {
            flash('This user has booking records and cannot be deleted. You can change the account role instead.', 'error');
        }
    }
    header('Location: user.php');
    exit;
}
$rows = mysqli_query($conn, 'SELECT u.*, (SELECT COUNT(*) FROM bookings b WHERE b.user_id=u.user_id) booking_count FROM users u ORDER BY registration_date DESC');
admin_start('Users'); ?>
<div class="admin-page-heading"><div><span class="eyebrow">CUSTOMER ACCOUNTS</span><h1>Users</h1><p>Manage registered accounts and roles.</p></div></div>
<div class="table-responsive"><table class="admin-table"><thead><tr><th>User</th><th>Email</th><th>Role</th><th>Bookings</th><th>Registered</th><th>Actions</th></tr></thead><tbody>
<?php if ($rows && mysqli_num_rows($rows)): while ($u = mysqli_fetch_assoc($rows)): ?>
<tr><td><?= e($u['username']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['role']) ?></td><td><?= (int) $u['booking_count'] ?></td><td><?= e($u['registration_date']) ?></td><td>
<?php if ((int) $u['user_id'] !== (int) $_SESSION['user_id']): ?>
<form method="post" class="inline-form"><?php csrf_field(); ?><input type="hidden" name="user_id" value="<?= (int) $u['user_id'] ?>"><button class="small-link" type="submit" name="action" value="toggle">Toggle role</button></form>
<form method="post" class="inline-form" onsubmit="return confirm('Delete this user? Users with bookings cannot be deleted.');"><?php csrf_field(); ?><input type="hidden" name="user_id" value="<?= (int) $u['user_id'] ?>"><button class="small-link danger-link" type="submit" name="action" value="delete">Delete</button></form>
<?php else: ?>Current admin<?php endif; ?></td></tr>
<?php endwhile; else: ?><tr><td colspan="6">No users.</td></tr><?php endif; ?>
</tbody></table></div><?php admin_end(); ?>
