<?php
require_once 'admin-common.php';

// Update booking status
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['booking_id'], $_POST['booking_status'])) {

    require_valid_csrf();

    $id = (int) $_POST['booking_id'];
    $status = $_POST['booking_status'];

    $allowed = ['Pending', 'Approved', 'Rejected', 'Cancelled', 'Completed'];

    if (in_array($status, $allowed, true)) {

        // Prevent overlapping approved bookings
        if ($status === 'Approved') {

            $check = mysqli_prepare($conn, "
                SELECT equipment_id, start_date, end_date
                FROM bookings
                WHERE booking_id = ?
            ");

            mysqli_stmt_bind_param($check, 'i', $id);
            mysqli_stmt_execute($check);

            $booking = mysqli_fetch_assoc(mysqli_stmt_get_result($check));

            if ($booking) {

                $overlap = mysqli_prepare($conn, "
                    SELECT booking_id
                    FROM bookings
                    WHERE equipment_id = ?
                    AND booking_id <> ?
                    AND booking_status = 'Approved'
                    AND start_date <= ?
                    AND end_date >= ?
                    LIMIT 1
                ");

                mysqli_stmt_bind_param(
                    $overlap,
                    'iiss',
                    $booking['equipment_id'],
                    $id,
                    $booking['end_date'],
                    $booking['start_date']
                );

                mysqli_stmt_execute($overlap);

                if (mysqli_fetch_assoc(mysqli_stmt_get_result($overlap))) {
                    flash('Cannot approve: another approved booking overlaps these dates.', 'error');
                    header('Location: booking.php');
                    exit;
                }
            }
        }

        // Update booking status
        $stmt = mysqli_prepare($conn, "
            UPDATE bookings
            SET booking_status = ?
            WHERE booking_id = ?
        ");

        mysqli_stmt_bind_param($stmt, 'si', $status, $id);
        mysqli_stmt_execute($stmt);

        $changed = mysqli_stmt_affected_rows($stmt) > 0;

        flash(
            $changed ? 'Booking status updated.' : 'No booking was changed.',
            $changed ? 'success' : 'warning'
        );
    }

    header('Location: booking.php');
    exit;
}


// Get bookings with their latest payment details
$rows = mysqli_query($conn, "
    SELECT
        b.*,
        u.username,
        u.email,
        e.equipment_name,
        p.payment_status,
        p.razorpay_payment_id,
        p.payment_date

    FROM bookings b

    JOIN users u ON b.user_id = u.user_id

    JOIN equipment e ON b.equipment_id = e.equipment_id

    LEFT JOIN (
        SELECT p1.*
        FROM payments p1
        INNER JOIN (
            SELECT booking_id, MAX(payment_id) AS latest_id
            FROM payments
            GROUP BY booking_id
        ) latest ON p1.payment_id = latest.latest_id
    ) p ON b.booking_id = p.booking_id

    ORDER BY b.booking_date DESC
");

admin_start('Bookings');
?>

<div class="admin-page-heading">
    <div>
        <span class="eyebrow">RENTAL MANAGEMENT</span>
        <h1>Bookings</h1>
        <p>Review bookings and check customer payment details.</p>
    </div>
</div>

<div class="table-responsive">

    <table class="admin-table">

        <thead>
            <tr>
                <th>ID / Customer</th>
                <th>Equipment</th>
                <th>Rental Dates</th>
                <th>Days / Amount</th>
                <th>Booking Status</th>
                <th>Payment Details</th>
                <th>Update</th>
            </tr>
        </thead>

        <tbody>

        <?php if ($rows && mysqli_num_rows($rows) > 0): ?>

            <?php while ($b = mysqli_fetch_assoc($rows)): ?>

                <tr>

                    <td>
                        #<?= (int) $b['booking_id'] ?><br>
                        <?= e($b['username']) ?><br>
                        <small><?= e($b['email']) ?></small>
                    </td>

                    <td>
                        <?= e($b['equipment_name']) ?>
                    </td>

                    <td>
                        <?= e($b['start_date']) ?><br>
                        to <?= e($b['end_date']) ?>
                    </td>

                    <td>
                        <?= (int) $b['rental_days'] ?> days<br>
                        ₹<?= number_format((float) $b['total_amount'], 2) ?>
                    </td>

                    <td>
                        <?= e($b['booking_status']) ?>
                    </td>

                    <td>

                        <?php if ($b['payment_status'] === 'Successful'): ?>

                            <strong style="color: green;">Paid</strong><br>

                            <small>
                                Payment ID:<br>
                                <?= e($b['razorpay_payment_id']) ?>
                            </small>

                            <?php if (!empty($b['payment_date'])): ?>
                                <br>
                                <small><?= e($b['payment_date']) ?></small>
                            <?php endif; ?>

                        <?php elseif ($b['payment_status'] === 'Pending'): ?>

                            <strong style="color: orange;">Payment Pending</strong>

                        <?php elseif ($b['payment_status'] === 'Failed'): ?>

                            <strong style="color: red;">Payment Failed</strong>

                        <?php else: ?>

                            <strong>Unpaid</strong>

                        <?php endif; ?>

                    </td>

                    <td>

                        <form method="post" class="inline-form">

                            <?php csrf_field(); ?>

                            <input
                                type="hidden"
                                name="booking_id"
                                value="<?= (int) $b['booking_id'] ?>"
                            >

                            <select name="booking_status">

                                <?php foreach (['Pending', 'Approved', 'Rejected', 'Cancelled', 'Completed'] as $status): ?>

                                    <option
                                        value="<?= e($status) ?>"
                                        <?= $status === $b['booking_status'] ? 'selected' : '' ?>
                                    >
                                        <?= e($status) ?>
                                    </option>

                                <?php endforeach; ?>

                            </select>

                            <button class="small-button" type="submit">
                                Save
                            </button>

                        </form>

                    </td>

                </tr>

            <?php endwhile; ?>

        <?php else: ?>

            <tr>
                <td colspan="7">No bookings found.</td>
            </tr>

        <?php endif; ?>

        </tbody>

    </table>

</div>

<?php admin_end(); ?>
