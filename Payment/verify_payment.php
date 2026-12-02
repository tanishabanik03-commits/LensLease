<?php

require_once '../db.php';
require_once '../config/razorpay.php';

require_login();

// Check whether the request contains payment details
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    exit("Invalid request.");
}

// Verify CSRF token
require_valid_csrf();

// Get payment details returned by Razorpay
$booking_id = (int) ($_POST['booking_id'] ?? 0);

$razorpay_order_id = $_POST['razorpay_order_id'] ?? '';
$razorpay_payment_id = $_POST['razorpay_payment_id'] ?? '';
$razorpay_signature = $_POST['razorpay_signature'] ?? '';

$user_id = (int) $_SESSION['user_id'];

// Check required details
if (
    $booking_id <= 0 ||
    $razorpay_order_id === '' ||
    $razorpay_payment_id === '' ||
    $razorpay_signature === ''
) {
    exit("Payment details are missing.");
}

// Find the payment and verify booking ownership
$stmt = mysqli_prepare($conn,
    "SELECT p.payment_id, p.payment_status
     FROM payments p
     JOIN bookings b ON p.booking_id = b.booking_id
     WHERE p.booking_id = ?
     AND p.razorpay_order_id = ?
     AND b.user_id = ?
     AND b.booking_status = 'Approved'
     LIMIT 1"
);

mysqli_stmt_bind_param(
    $stmt,
    "isi",
    $booking_id,
    $razorpay_order_id,
    $user_id
);

mysqli_stmt_execute($stmt);

$payment = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

if (!$payment) {
    exit("Invalid payment or booking details.");
}

// Avoid processing an already successful payment
if ($payment['payment_status'] === 'Successful') {
    flash("Payment has already been completed.", "success");
    header("Location: ../User/mybookings.php");
    exit;
}

// Verify Razorpay payment signature
$attributes = [
    'razorpay_order_id' => $razorpay_order_id,
    'razorpay_payment_id' => $razorpay_payment_id,
    'razorpay_signature' => $razorpay_signature
];

try {

    // Teacher's Razorpay verification method
    $api->utility->verifyPaymentSignature($attributes);

    // Update payment details in database
    $update = mysqli_prepare($conn,
        "UPDATE payments
         SET razorpay_payment_id = ?,
             payment_status = 'Successful',
             payment_date = NOW()
         WHERE payment_id = ?
         AND payment_status = 'Pending'"
    );

    mysqli_stmt_bind_param(
        $update,
        "si",
        $razorpay_payment_id,
        $payment['payment_id']
    );

    mysqli_stmt_execute($update);

    if (mysqli_stmt_affected_rows($update) === 1) {

        flash("Payment successful! Your booking payment is confirmed.", "success");

    } else {

        flash("Payment could not be updated. Please contact support.", "error");

    }

    header("Location: ../User/mybookings.php");
    exit;

} catch (Exception $e) {

    // Do not mark an unverified payment as successful
    flash("Payment verification failed. Please contact support.", "error");

    header("Location: ../User/mybookings.php");
    exit;

}

?>