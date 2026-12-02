<?php

require_once '../db.php';
require_login();

$uid = (int) $_SESSION['user_id'];

// Cancel booking functionality
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'cancel') {

    require_valid_csrf();

    $bid = (int) ($_POST['booking_id'] ?? 0);

    $stmt = mysqli_prepare($conn,
        "UPDATE bookings
         SET booking_status='Cancelled'
         WHERE booking_id=?
         AND user_id=?
         AND booking_status='Pending'"
    );

    mysqli_stmt_bind_param($stmt, 'ii', $bid, $uid);
    mysqli_stmt_execute($stmt);

    flash(
        mysqli_stmt_affected_rows($stmt) > 0
            ? 'Booking request cancelled.'
            : 'Only your pending bookings can be cancelled.',
        mysqli_stmt_affected_rows($stmt) > 0 ? 'success' : 'error'
    );

    header('Location: mybookings.php');
    exit;
}


// Fetch bookings and latest payment information
$query = "
    SELECT
        b.*,
        e.equipment_name,
        e.image,
        p.payment_status,
        p.razorpay_payment_id

    FROM bookings b

    JOIN equipment e
        ON b.equipment_id = e.equipment_id

    LEFT JOIN (
        SELECT p1.*
        FROM payments p1

        INNER JOIN (
            SELECT booking_id, MAX(payment_id) AS latest_id
            FROM payments
            GROUP BY booking_id
        ) latest

        ON p1.payment_id = latest.latest_id

    ) p ON b.booking_id = p.booking_id

    WHERE b.user_id = ?

    ORDER BY b.booking_date DESC
";

$stmt = mysqli_prepare($conn, $query);

mysqli_stmt_bind_param($stmt, 'i', $uid);

mysqli_stmt_execute($stmt);

$rows = mysqli_stmt_get_result($stmt);

$pageTitle = 'My Bookings';

include '../Includes/header.php';

?>

<section class="section">

    <div class="section-heading">

        <div>
            <span class="eyebrow">YOUR RENTALS</span>
            <h1>My bookings</h1>
        </div>

        <a class="btn btn-primary" href="../Pages/equipment.php">
            Book Equipment
        </a>

    </div>


    <div class="table-responsive">

        <table class="admin-table">

            <thead>

                <tr>
                    <th>Equipment</th>
                    <th>Dates</th>
                    <th>Days</th>
                    <th>Total</th>
                    <th>Booking Status</th>
                    <th>Payment Status</th>
                    <th>Action</th>
                </tr>

            </thead>


            <tbody>

                <?php if ($rows && mysqli_num_rows($rows)): ?>

                    <?php while ($b = mysqli_fetch_assoc($rows)): ?>

                        <tr>

                            <!-- Equipment -->
                            <td>
                                <?= e($b['equipment_name']) ?>
                            </td>


                            <!-- Booking Dates -->
                            <td>
                                <?= e($b['start_date']) ?>
                                –
                                <?= e($b['end_date']) ?>
                            </td>


                            <!-- Rental Days -->
                            <td>
                                <?= (int) $b['rental_days'] ?>
                            </td>


                            <!-- Total Amount -->
                            <td>
                                ₹<?= number_format((float) $b['total_amount'], 2) ?>
                            </td>


                            <!-- Booking Status -->
                            <td>
                                <?= e($b['booking_status']) ?>
                            </td>


                            <!-- Payment Status -->
                            <td>

                                <?php if ($b['payment_status'] === 'Successful'): ?>

                                    <span style="color:green;">
                                        Payment Successful
                                    </span>

                                <?php elseif ($b['payment_status'] === 'Pending'): ?>

                                    <span style="color:orange;">
                                        Payment Pending
                                    </span>

                                <?php elseif ($b['payment_status'] === 'Failed'): ?>

                                    <span style="color:red;">
                                        Payment Failed
                                    </span>

                                <?php else: ?>

                                    <span>Not Paid</span>

                                <?php endif; ?>

                            </td>


                            <!-- Actions -->
                            <td>

                                <?php if ($b['booking_status'] === 'Pending'): ?>

                                    <form method="post"
                                          class="inline-form"
                                          onsubmit="return confirm('Cancel this booking request?');">

                                        <?php csrf_field(); ?>

                                        <input type="hidden"
                                               name="action"
                                               value="cancel">

                                        <input type="hidden"
                                               name="booking_id"
                                               value="<?= (int) $b['booking_id'] ?>">

                                        <button class="small-link" type="submit">
                                            Cancel
                                        </button>

                                    </form>


                                <?php elseif (
                                    $b['booking_status'] === 'Approved'
                                    && $b['payment_status'] !== 'Successful'
                                ): ?>

                                    <form action="../Payment/create_order.php"
                                          method="POST">

                                        <?php csrf_field(); ?>

                                        <input type="hidden"
                                               name="booking_id"
                                               value="<?= (int) $b['booking_id'] ?>">

                                        <button type="submit"
                                                class="btn btn-primary">

                                            Pay Now

                                        </button>

                                    </form>


                                <?php elseif ($b['payment_status'] === 'Successful'): ?>

                                    <span style="color:green;">
                                        Paid ✓
                                    </span>

                                <?php else: ?>

                                    <span>—</span>

                                <?php endif; ?>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7">
                            You have no bookings yet.
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</section>

<?php include '../Includes/footer.php'; ?>