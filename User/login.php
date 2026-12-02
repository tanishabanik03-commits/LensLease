<?php
require_once '../db.php';
$pageTitle = 'Login | LensLease';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    require_valid_csrf();
    $identifier = trim($_POST['identifier'] ?? ($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $loginRole = $_POST['login_role'] ?? '';
    if (!in_array($loginRole, ['user', 'admin'], true)) {
        $errors[] = 'Select whether you are logging in as a user or admin.';
    }
    if ($identifier === '' || $password === '') {
        $errors[] = 'Enter your username or email and password.';
    }
    if (!$errors) {
        $stmt = mysqli_prepare($conn, 'SELECT user_id,username,email,password,role FROM users WHERE email=? OR username=? LIMIT 2');
        mysqli_stmt_bind_param($stmt, 'ss', $identifier, $identifier);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $user = mysqli_fetch_assoc($result);
        $ambiguous = mysqli_fetch_assoc($result);
        if ($user && !$ambiguous && password_verify($password, $user['password'])) {
            if ($user['role'] !== $loginRole) {
                $errors[] = 'This account does not have the selected login role.';
            } else {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['user_id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
                $log = mysqli_prepare($conn, 'INSERT INTO login_logs(user_id) VALUES(?)');
                mysqli_stmt_bind_param($log, 'i', $user['user_id']);
                mysqli_stmt_execute($log);
                if (is_ajax_request()) {
                    json_response([
                        'success' => true,
                        'username' => $user['username'],
                        'role' => $user['role'],
                        'csrf_token' => $_SESSION['csrf_token'],
                        'base_url' => BASE_URL
                    ]);
                }
                header('Location: ' . ($user['role'] === 'admin' ? '../Admin/dashboard.php' : '../index.php'));
                exit;
            }
        } else {
            $errors[] = 'Incorrect username/email or password.';
        }
    }
    if (is_ajax_request()) {
        json_response(['success' => false, 'errors' => $errors], 422);
    }
}
include '../Includes/header.php'; ?>
<section class="auth-wrap">
    <form class="form-card auth-card" method="post"><?php csrf_field(); ?><span class="eyebrow">WELCOME BACK</span>
        <h1>Login to LensLease</h1>
        <p>Continue planning your next creative project.</p><?php foreach ($errors as $error): ?>
            <div class="alert alert-error"><?= e($error) ?></div><?php endforeach; ?><label>Username or Email</label><input
            name="identifier" required value="<?= e($_POST['identifier'] ?? ($_POST['email'] ?? '')) ?>"><label>Password</label><input type="password" name="password"
            required>
        <fieldset class="role-options"><legend>Login as</legend>
            <label><input type="radio" name="login_role" value="user" required> User</label>
            <label><input type="radio" name="login_role" value="admin" required> Admin</label>
        </fieldset>
        <button class="btn btn-primary full-width">Login</button>
        <p class="form-foot">New here? <a href="registration.php">Create an account</a></p>
    </form>
</section><?php include '../Includes/footer.php'; ?>