<?php
require_once 'admin-common.php';

// Dashboard statistics
$stats = [
    'Registered users' => "SELECT COUNT(*) AS n FROM users WHERE role='user'",

    'Products in inventory' => 'SELECT COUNT(*) AS n FROM equipment',

    'Total bookings' => 'SELECT COUNT(*) AS n FROM bookings',

    'Pending bookings' => "SELECT COUNT(*) AS n FROM bookings WHERE booking_status='Pending'",

    'Wishlist saves' => 'SELECT COUNT(*) AS n FROM wishlists',

    'Users logged in today' => 'SELECT COUNT(DISTINCT user_id) AS n FROM login_logs WHERE DATE(login_time)=CURDATE()',

    'Login events today' => 'SELECT COUNT(*) AS n FROM login_logs WHERE DATE(login_time)=CURDATE()',

    'Contact messages' => 'SELECT COUNT(*) AS n FROM contact_messages',

    'Successful payments' => "SELECT COUNT(*) AS n FROM payments WHERE payment_status='Successful'",

    'Unpaid bookings' => "
        SELECT COUNT(*) AS n
        FROM bookings b
        WHERE NOT EXISTS (
            SELECT 1 FROM payments p
            WHERE p.booking_id=b.booking_id
            AND p.payment_status='Successful'
        )
    ",

    'Total revenue collected' => "
        SELECT COALESCE(SUM(amount), 0) AS n
        FROM payments
        WHERE payment_status='Successful'
    "
];

// Calculate statistics
foreach ($stats as $label => $sql) {

    $result = mysqli_query($conn, $sql);

    if ($result) {
        $value = mysqli_fetch_assoc($result)['n'];

        if ($label === 'Total revenue collected') {
            $stats[$label] = (float) $value;
        } else {
            $stats[$label] = (int) $value;
        }

    } else {
        $stats[$label] = 0;
    }
}


// Recent bookings
$recent = mysqli_query($conn, "
    SELECT
        b.*,
        u.username,
        e.equipment_name
    FROM bookings b
    JOIN users u ON b.user_id=u.user_id
    JOIN equipment e ON b.equipment_id=e.equipment_id
    ORDER BY b.booking_date DESC
    LIMIT 8
");


// Recent login activity
$recentLogins = mysqli_query($conn, "
    SELECT
        l.login_time,
        u.username,
        u.email,
        u.role
    FROM login_logs l
    JOIN users u ON l.user_id=u.user_id
    ORDER BY l.login_time DESC
    LIMIT 8
");


admin_start('Dashboard');
?>

<div class="admin-page-heading">

    <div>
        <span class="eyebrow">ADMIN PANEL</span>

        <h1>Dashboard</h1>

        <p>Manage products, rentals, customers and payments on LensLease.</p>
    </div>

    <a class="btn btn-primary" href="add-equipment.php">
        + Add Product
    </a>

</div>


<!-- Dashboard statistics -->

<div class="admin-stats-grid">

    <?php foreach ($stats as $label => $number): ?>

        <div class="admin-stat-card">

            <span class="admin-stat-icon">◈</span>

            <h3><?= e($label) ?></h3>

            <p>
                <?php if ($label === 'Total revenue collected'): ?>

                    ₹<?= number_format($number, 2) ?>

                <?php else: ?>

                    <?= number_format($number) ?>

                <?php endif; ?>
            </p>

        </div>

    <?php endforeach; ?>

</div>


<!-- Recent bookings -->

<div class="admin-table-section">

    <div class="admin-section-heading">

        <h2>Recent bookings / orders</h2>

        <a href="booking.php">View all →</a>

    </div>


    <div class="table-responsive">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>User</th>
                    <th>Product</th>
                    <th>Dates</th>
                    <th>Total</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recent && mysqli_num_rows($recent) > 0): ?>

                    <?php while ($b = mysqli_fetch_assoc($recent)): ?>

                        <tr>

                            <td>
                                #<?= (int) $b['booking_id'] ?>
                            </td>

                            <td>
                                <?= e($b['username']) ?>
                            </td>

                            <td>
                                <?= e($b['equipment_name']) ?>
                            </td>

                            <td>
                                <?= e($b['start_date']) ?>
                                –
                                <?= e($b['end_date']) ?>
                            </td>

                            <td>
                                ₹<?= number_format((float) $b['total_amount'], 2) ?>
                            </td>

                            <td>
                                <?= e($b['booking_status']) ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6">No bookings yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<!-- Recent login activity -->

<div class="admin-table-section">

    <div class="admin-section-heading">

        <h2>Recent login activity</h2>

        <a href="user.php">Manage users →</a>

    </div>


    <div class="table-responsive">

        <table class="admin-table">

            <thead>
                <tr>
                    <th>User</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Login time</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($recentLogins && mysqli_num_rows($recentLogins) > 0): ?>

                    <?php while ($log = mysqli_fetch_assoc($recentLogins)): ?>

                        <tr>

                            <td>
                                <?= e($log['username']) ?>
                            </td>

                            <td>
                                <?= e($log['email']) ?>
                            </td>

                            <td>
                                <?= e($log['role']) ?>
                            </td>

                            <td>
                                <?= e($log['login_time']) ?>
                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4">No login activity recorded yet.</td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>


<?php admin_end(); ?>
