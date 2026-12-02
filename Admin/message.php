<?php require_once 'admin-common.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'delete') {
    require_valid_csrf();
    $id = (int) ($_POST['message_id'] ?? 0);
    $stmt = mysqli_prepare($conn, 'DELETE FROM contact_messages WHERE message_id=?');
    mysqli_stmt_bind_param($stmt, 'i', $id);
    mysqli_stmt_execute($stmt);
    flash(mysqli_stmt_affected_rows($stmt) > 0 ? 'Message deleted.' : 'Message was not found.');
    header('Location: message.php');
    exit;
}
$rows = mysqli_query($conn, 'SELECT * FROM contact_messages ORDER BY submission_date DESC');
admin_start('Messages'); ?>
<div class="admin-page-heading">
    <div><span class="eyebrow">INBOX</span>
        <h1>Contact messages</h1>
        <p>Messages submitted through the contact page.</p>
    </div>
</div>
<div class="table-responsive">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Sender</th>
                <th>Subject / Message</th>
                <th>Phone</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody><?php if ($rows && mysqli_num_rows($rows)):
            while ($m = mysqli_fetch_assoc($rows)): ?>
                    <tr>
                        <td><?= e($m['full_name']) ?><br><?= e($m['email']) ?></td>
                        <td><strong><?= e($m['subject']) ?></strong><br><?= nl2br(e($m['message'])) ?></td>
                        <td><?= e($m['phone']) ?></td>
                        <td><?= e($m['submission_date']) ?></td>
                        <td><form method="post" class="inline-form" onsubmit="return confirm('Delete this message?');"><?php csrf_field(); ?><input type="hidden" name="action" value="delete"><input type="hidden" name="message_id" value="<?= (int) $m['message_id'] ?>"><button class="small-link danger-link" type="submit">Delete</button></form></td>
                    </tr><?php endwhile; else: ?>
                <tr>
                    <td colspan="5">No messages.</td>
                </tr><?php endif; ?>
        </tbody>
    </table>
</div><?php admin_end(); ?>