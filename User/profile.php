<?php require_once '../db.php';
require_login();
$uid = (int) $_SESSION['user_id'];
$errors = [];
$stmt = mysqli_prepare($conn, 'SELECT username,email FROM users WHERE user_id=?');
mysqli_stmt_bind_param($stmt, 'i', $uid);
mysqli_stmt_execute($stmt);
$profile = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $name = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $old = $_POST['current_password'] ?? '';
    $new = $_POST['new_password'] ?? '';
    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Enter a valid username and email.';
    $stmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE email=? AND user_id<>?');
    mysqli_stmt_bind_param($stmt, 'si', $email, $uid);
    mysqli_stmt_execute($stmt);
    if (mysqli_stmt_get_result($stmt)->num_rows)
        $errors[] = 'Email already belongs to another account.';
    if ($new !== '' && strlen($new) < 8)
        $errors[] = 'New password must be at least 8 characters.';
    $stmt = mysqli_prepare($conn, 'SELECT password FROM users WHERE user_id=?');
    mysqli_stmt_bind_param($stmt, 'i', $uid);
    mysqli_stmt_execute($stmt);
    $current = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    if ($new !== '' && !password_verify($old, $current['password']))
        $errors[] = 'Current password is incorrect.';
    if (!$errors) {
        if ($new !== '') {
            $hash = password_hash($new, PASSWORD_DEFAULT);
            $stmt = mysqli_prepare($conn, 'UPDATE users SET username=?,email=?,password=? WHERE user_id=?');
            mysqli_stmt_bind_param($stmt, 'sssi', $name, $email, $hash, $uid);
        } else {
            $stmt = mysqli_prepare($conn, 'UPDATE users SET username=?,email=? WHERE user_id=?');
            mysqli_stmt_bind_param($stmt, 'ssi', $name, $email, $uid);
        }
        if (mysqli_stmt_execute($stmt)) {
            $_SESSION['username'] = $name;
            $_SESSION['email'] = $email;
            flash('Profile updated.');
            header('Location: profile.php');
            exit;
        } else
            $errors[] = 'Profile update failed.';
    }
}
$pageTitle = 'My Profile';
include '../Includes/header.php'; ?>
<section class="auth-wrap">
    <form class="form-card auth-card" method="post"><?php csrf_field(); ?><span class="eyebrow">ACCOUNT SETTINGS</span>
        <h1>My profile</h1><?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?><label>Username</label><input
            name="username" required value="<?= e($_POST['username'] ?? $profile['username']) ?>"><label>Email</label><input type="email"
            name="email" required value="<?= e($_POST['email'] ?? $profile['email']) ?>">
        <hr>
        <h3>Change password (optional)</h3><label>Current password</label><input type="password"
            name="current_password"><label>New password</label><input type="password" name="new_password"
            minlength="8"><button class="btn btn-primary full-width">Save Changes</button>
    </form>
</section><?php include '../Includes/footer.php'; ?>