<?php
// Database settings for a local XAMPP/Laragon installation.
$host = 'localhost';
$db_user = 'root';
$db_password = '';
$db_name = 'lenslease_db';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Load shared helpers early: protected pages use require_login() before HTML loads.
require_once __DIR__ . '/Includes/functions.php';

mysqli_report(MYSQLI_REPORT_OFF); // Keep local setup errors beginner-friendly.
$conn = mysqli_connect($host, $db_user, $db_password, $db_name);
if (!$conn) {
    http_response_code(500);
    exit('Database connection failed. Start MySQL and check the database name and login details in db.php.');
}
mysqli_set_charset($conn, 'utf8mb4');

// Keep existing databases compatible with registration's full-name field.
$fullNameColumn = mysqli_query($conn, "SHOW COLUMNS FROM users LIKE 'full_name'");
if (!$fullNameColumn) {
    http_response_code(500);
    exit('Could not inspect the users table. Import database.sql and check the database schema.');
}
if (mysqli_num_rows($fullNameColumn) === 0 && !mysqli_query($conn, "ALTER TABLE users ADD COLUMN full_name VARCHAR(150) NOT NULL DEFAULT '' AFTER user_id")) {
    define('USER_FULL_NAME_SCHEMA_READY', false);
} else {
    define('USER_FULL_NAME_SCHEMA_READY', true);
}
?>
