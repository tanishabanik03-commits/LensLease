<?php
require_once '../db.php';
require_login();

$id = (int) ($_GET['id'] ?? $_POST['equipment_id'] ?? 0);
$stmt = mysqli_prepare($conn, 'SELECT * FROM equipment WHERE equipment_id = ? AND availability = ?');
$available = 'Available';
mysqli_stmt_bind_param($stmt, 'is', $id, $available);
mysqli_stmt_execute($stmt);
$item = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if (!$item) {
    flash('This equipment is unavailable or no longer exists.', 'error');
    header('Location: ../Pages/equipment.php');
    exit;
}

$errors = [];
$start = $_POST['start_date'] ?? '';
$end = $_POST['end_date'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();

    $startDate = DateTime::createFromFormat('!Y-m-d', $start);
    $endDate = DateTime::createFromFormat('!Y-m-d', $end);
    $today = new DateTime('today');

    if (!$startDate || !$endDate || $startDate->format('Y-m-d') !== $start || $endDate->format('Y-m-d') !== $end) {
        $errors[] = 'Please choose valid start and end dates.';
    } elseif ($startDate < $today || $endDate < $startDate) {
        $errors[] = 'Start date must be today or later, and end date must not be before start date.';
    } else {
        // Rental days include both the start date and end date.
        $days = (int) $startDate->diff($endDate)->days + 1;
        $total = $days * (float) $item['price_per_day'];
        $uid = (int) $_SESSION['user_id'];

        // Lock this equipment row so two people cannot submit overlapping requests at once.
        mysqli_begin_transaction($conn);
        $lock = mysqli_prepare($conn, 'SELECT equipment_id FROM equipment WHERE equipment_id=? AND availability=? FOR UPDATE');
        mysqli_stmt_bind_param($lock, 'is', $id, $available);
        mysqli_stmt_execute($lock);
        $stillAvailable = mysqli_fetch_assoc(mysqli_stmt_get_result($lock));

        if (!$stillAvailable) {
            mysqli_rollback($conn);
            $errors[] = 'This equipment is no longer available.';
        } else {
            // Pending and approved requests reserve equipment dates.
            $check = mysqli_prepare($conn, "SELECT booking_id FROM bookings WHERE equipment_id=? AND booking_status IN ('Pending','Approved') AND start_date<=? AND end_date>=? LIMIT 1");
            mysqli_stmt_bind_param($check, 'iss', $id, $end, $start);
            mysqli_stmt_execute($check);
            $conflict = mysqli_fetch_assoc(mysqli_stmt_get_result($check));

            if ($conflict) {
                mysqli_rollback($conn);
                $errors[] = 'This equipment already has a pending or approved booking for some of those dates. Please choose different dates.';
            } else {
                $insert = mysqli_prepare($conn, 'INSERT INTO bookings (user_id, equipment_id, start_date, end_date, rental_days, total_amount) VALUES (?, ?, ?, ?, ?, ?)');
                mysqli_stmt_bind_param($insert, 'iissid', $uid, $id, $start, $end, $days, $total);
                if (mysqli_stmt_execute($insert)) {
                    mysqli_commit($conn);
                    flash('Booking request submitted. You can track it in My Bookings.');
                    header('Location: mybookings.php');
                    exit;
                }
                mysqli_rollback($conn);
                $errors[] = 'Could not create the booking. Please try again.';
            }
        }
    }
}
$pageTitle = 'Book Equipment | LensLease';
include '../Includes/header.php'; ?>
<section class="auth-wrap">
    <form class="form-card auth-card" method="post">
        <?php csrf_field(); ?>
        <span class="eyebrow">RESERVE YOUR GEAR</span>
        <h1>Book equipment</h1>
        <h3><?= e($item['equipment_name']) ?></h3>
        <p>Rental rate: <strong>₹<?= number_format((float) $item['price_per_day'], 2) ?> / day</strong></p>
        <?php foreach ($errors as $error): ?><div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?>
        <input type="hidden" name="equipment_id" value="<?= $id ?>">
        <label>Start date</label>
        <input type="date" name="start_date" min="<?= date('Y-m-d') ?>" required value="<?= e($start) ?>">
        <label>End date</label>
        <input type="date" name="end_date" min="<?= e($start ?: date('Y-m-d')) ?>" required value="<?= e($end) ?>">
        <p class="muted">Total includes both selected dates. Your request remains pending until an administrator reviews it.</p>
        <button class="btn btn-primary full-width" type="submit">Submit Booking Request</button>
    </form>
</section>
<?php include '../Includes/footer.php'; ?>
