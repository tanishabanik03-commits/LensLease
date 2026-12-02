<?php
require_once '../db.php';
$pageTitle = 'Create Account | LensLease';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    if (!USER_FULL_NAME_SCHEMA_READY) {
        $errors[] = 'Registration needs the users.full_name database column. Add it or allow the site database account to update the schema.';
    }
    $fullName = trim($_POST['full_name'] ?? '');
    $username = trim($_POST['username'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm = $_POST['confirm_password'] ?? '';
    if (USER_FULL_NAME_SCHEMA_READY && ($fullName === '' || $username === '' || $email === '' || $password === '' || $confirm === ''))
        $errors[] = 'Please complete all fields.';
    if (USER_FULL_NAME_SCHEMA_READY && (strlen($fullName) > 150 || strlen($username) > 100))
        $errors[] = 'Full name must be at most 150 characters and username at most 100 characters.';
    if (USER_FULL_NAME_SCHEMA_READY && !filter_var($email, FILTER_VALIDATE_EMAIL))
        $errors[] = 'Enter a valid email.';
    if (USER_FULL_NAME_SCHEMA_READY && strlen($email) > 150)
        $errors[] = 'Email must be at most 150 characters.';
    if (USER_FULL_NAME_SCHEMA_READY && strlen($password) < 8)
        $errors[] = 'Password must be at least 8 characters.';
    if (USER_FULL_NAME_SCHEMA_READY && $password !== $confirm)
        $errors[] = 'Passwords do not match.';
    if (USER_FULL_NAME_SCHEMA_READY && !$errors) {
        $stmt = mysqli_prepare($conn, 'SELECT user_id FROM users WHERE email=? OR username=? LIMIT 1');
        mysqli_stmt_bind_param($stmt, 'ss', $email, $username);
        mysqli_stmt_execute($stmt);
        if (mysqli_stmt_get_result($stmt)->num_rows)
            $errors[] = 'That email or username is already in use.';
    }
    if (USER_FULL_NAME_SCHEMA_READY && !$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = mysqli_prepare($conn, "INSERT INTO users(full_name,username,email,password,role) VALUES(?,?,?,?,'user')");
        mysqli_stmt_bind_param($stmt, 'ssss', $fullName, $username, $email, $hash);
        if (mysqli_stmt_execute($stmt)) {
            if (is_ajax_request()) {
                json_response(['success' => true, 'username' => $username]);
            }
            flash('Account created. Please log in.');
            header('Location: login.php');
            exit;
        } else
            $errors[] = 'Registration failed. Please try again.';
    }
    if (is_ajax_request()) {
        json_response(['success' => false, 'errors' => $errors], 422);
    }
}
include '../Includes/header.php'; ?>
<section class="auth-wrap">
    <form class="form-card auth-card" method="post"><?php csrf_field(); ?><span class="eyebrow">JOIN THE COMMUNITY</span>
        <h1>Create your account</h1>
        <p>Sign up to save gear and manage rentals.</p><?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?><label>Full Name</label><input
            name="full_name" required value="<?= e($_POST['full_name'] ?? '') ?>"><label>Username</label><input
            name="username" required value="<?= e($_POST['username'] ?? '') ?>"><label>Email</label><input type="email"
            name="email" required value="<?= e($_POST['email'] ?? '') ?>"><label>Password</label><input type="password"
            name="password" required minlength="8"><label>Confirm Password</label><input type="password"
            name="confirm_password" required><button class="btn btn-primary full-width">Create Account</button>
        <p class="form-foot">Already registered? <a href="login.php">Login</a></p>
    </form>
</section><?php include '../Includes/footer.php'; ?>