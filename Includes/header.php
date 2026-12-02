<?php
require_once __DIR__ . '/functions.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$pageTitle = $pageTitle ?? 'LensLease | Camera & Gear Rentals';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= BASE_URL ?>/Assets/style.css">
</head>

<body>
    <header class="site-header">
        <a class="brand" href="<?= BASE_URL ?>/index.php">
            <span class="brand-icon">◉</span>
            <span>Lens<span class="gold">Lease</span><small>CAMERA &amp; GEAR RENTALS</small></span>
        </a>
        <button class="nav-toggle" type="button" aria-label="Toggle navigation">☰</button>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="<?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/index.php">Home</a>
            <a href="<?= BASE_URL ?>/Pages/about.php">About</a>
            <a href="<?= BASE_URL ?>/Pages/equipment.php">Equipment</a>
            <a href="<?= BASE_URL ?>/Pages/contact.php">Contact</a>
            <?php if (is_logged_in()): ?>
                <span class="welcome-message">Welcome, <?= e($_SESSION['username'] ?? 'User') ?>!</span>
                <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
                    <a href="<?= BASE_URL ?>/Admin/dashboard.php">Admin Dashboard</a>
                <?php else: ?>
                    <a href="<?= BASE_URL ?>/User/wishlist.php">Wishlist</a>
                    <a href="<?= BASE_URL ?>/User/mybookings.php">My Bookings</a>
                    <a href="<?= BASE_URL ?>/User/profile.php">Profile</a>
                <?php endif; ?>
                <a class="nav-button" href="<?= BASE_URL ?>/User/logout.php?return=<?= rawurlencode($_SERVER['REQUEST_URI'] ?? (BASE_URL . '/index.php')) ?>">Logout</a>
            <?php else: ?>
                <span class="account-nav" id="account-nav">
                    <a href="<?= BASE_URL ?>/User/login.php" data-open-auth="login">Login</a>
                    <a class="nav-button" href="<?= BASE_URL ?>/User/registration.php" data-open-auth="register">Register</a>
                </span>
            <?php endif; ?>
        </nav>
    </header>
    <?php if (!is_logged_in()): ?>
        <div class="modal fade auth-modal" id="login-modal" tabindex="-1" aria-hidden="true" aria-labelledby="login-modal-title">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <section class="modal-content auth-modal-dialog form-card">
                    <button class="btn-close auth-modal-close" type="button" data-bs-dismiss="modal" aria-label="Close login"></button>
                    <span class="eyebrow">WELCOME BACK</span>
                    <h2 id="login-modal-title">Login to LensLease</h2>
                    <p>Continue planning your next creative project.</p>
                    <div class="auth-modal-errors" role="alert" aria-live="polite"></div>
                    <form method="post" action="<?= BASE_URL ?>/User/login.php" data-auth-form="login">
                        <?php csrf_field(); ?>
                        <label for="login-identifier">Username or Email</label>
                        <input id="login-identifier" name="identifier" type="text" autocomplete="username" required>
                        <label for="login-password">Password</label>
                        <input id="login-password" name="password" type="password" autocomplete="current-password" required>
                        <fieldset class="role-options">
                            <legend>Login as</legend>
                            <label><input type="radio" name="login_role" value="user" required> User</label>
                            <label><input type="radio" name="login_role" value="admin" required> Admin</label>
                        </fieldset>
                        <button class="btn btn-primary full-width" type="submit">Login</button>
                    </form>
                    <p class="form-foot">New here? <a href="<?= BASE_URL ?>/User/registration.php" data-open-auth="register">Create an account</a></p>
                </section>
            </div>
        </div>
        <div class="modal fade auth-modal" id="register-modal" tabindex="-1" aria-hidden="true" aria-labelledby="register-modal-title">
            <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
                <section class="modal-content auth-modal-dialog form-card">
                    <button class="btn-close auth-modal-close" type="button" data-bs-dismiss="modal" aria-label="Close registration"></button>
                    <span class="eyebrow">JOIN THE COMMUNITY</span>
                    <h2 id="register-modal-title">Create your account</h2>
                    <p>Sign up to save gear and manage rentals.</p>
                    <div class="auth-modal-errors" role="alert" aria-live="polite"></div>
                    <form method="post" action="<?= BASE_URL ?>/User/registration.php" data-auth-form="register">
                        <?php csrf_field(); ?>
                        <label for="register-full-name">Full Name</label>
                        <input id="register-full-name" name="full_name" autocomplete="name" required>
                        <label for="register-username">Username</label>
                        <input id="register-username" name="username" autocomplete="username" required>
                        <label for="register-email">Email</label>
                        <input id="register-email" name="email" type="email" autocomplete="email" required>
                        <label for="register-password">Password</label>
                        <input id="register-password" name="password" type="password" autocomplete="new-password" minlength="8" required>
                        <label for="register-confirm-password">Confirm Password</label>
                        <input id="register-confirm-password" name="confirm_password" type="password" autocomplete="new-password" minlength="8" required>
                        <button class="btn btn-primary full-width" type="submit">Register</button>
                    </form>
                    <p class="form-foot">Already registered? <a href="<?= BASE_URL ?>/User/login.php" data-open-auth="login">Login</a></p>
                </section>
            </div>
        </div>
    <?php endif; ?>
    <main class="site-main">
        <div class="container"><?php show_flash(); ?>