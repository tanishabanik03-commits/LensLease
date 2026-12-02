<?php

require_once '../db.php';
require_once '../config/razorpay.php';

require_login();
require_valid_csrf();

// Get booking ID
$booking_id = (int) ($_POST['booking_id'] ?? 0);

if ($booking_id <= 0) {
    exit("Invalid booking ID.");
}

// Check whether booking belongs to logged-in user
$user_id = (int) $_SESSION['user_id'];

$stmt = mysqli_prepare($conn,
    "SELECT * FROM bookings
     WHERE booking_id = ? AND user_id = ?"
);

mysqli_stmt_bind_param($stmt, "ii", $booking_id, $user_id);
mysqli_stmt_execute($stmt);

$booking = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$booking) {
    exit("Booking not found.");
}

// Payment is allowed only after admin approval
if ($booking['booking_status'] !== 'Approved') {
    exit("Your booking must be approved before payment.");
}

// Check whether payment is already successful
$check = mysqli_prepare($conn,
    "SELECT payment_id FROM payments
     WHERE booking_id = ? AND payment_status = 'Successful'"
);

mysqli_stmt_bind_param($check, "i", $booking_id);
mysqli_stmt_execute($check);

if (mysqli_fetch_assoc(mysqli_stmt_get_result($check))) {
    exit("Payment has already been completed.");
}

// Fetch actual booking amount
$totalAmount = (float) $booking['total_amount'];

// Convert rupees into paise
$amountInPaise = (int) round($totalAmount * 100);

try {

    // Create Razorpay order
    $order = $api->order->create([
        'receipt' => 'LL' . $booking_id . '_' . time(),
        'amount' => $amountInPaise,
        'currency' => 'INR'
    ]);

    $orderId = $order['id'];

    // Save payment order in database
    $insert = mysqli_prepare($conn,
        "INSERT INTO payments
        (booking_id, razorpay_order_id, amount, payment_status)
        VALUES (?, ?, ?, 'Pending')"
    );

    mysqli_stmt_bind_param(
        $insert,
        "isd",
        $booking_id,
        $orderId,
        $totalAmount
    );

    if (!mysqli_stmt_execute($insert)) {
        exit("Could not save payment details.");
    }

} catch (Exception $e) {

    exit("Unable to create Razorpay order. Please try again.");

}

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>LensLease Payment</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #171717;
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .payment-box {
            background: #252525;
            padding: 35px;
            border-radius: 12px;
            text-align: center;
            width: 350px;
        }

        button {
            background: #d4a35b;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }
    </style>

</head>

<body>

<div class="payment-box">

    <h2>LensLease Payment</h2>

    <p>Booking ID: #<?= (int) $booking_id ?></p>

    <h3>Amount: ₹<?= number_format($totalAmount, 2) ?></h3>

    <p>Complete your payment securely using Razorpay.</p>

    <form action="verify_payment.php" method="POST">

        <input type="hidden" name="booking_id"
               value="<?= (int) $booking_id ?>">

        <?php csrf_field(); ?>       

        <script
            src="https://checkout.razorpay.com/v1/checkout.js"
            data-key="<?= htmlspecialchars($keyId) ?>"
            data-amount="<?= $amountInPaise ?>"
            data-currency="INR"
            data-order_id="<?= htmlspecialchars($orderId) ?>"
            data-buttontext="Pay Now"
            data-name="LensLease"
            data-description="Camera Equipment Rental"
            data-theme.color="#d4a35b">
        </script>

    </form>

    <p>Booking payment powered by Razorpay.</p>

</div>

</body>
</html>