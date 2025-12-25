<?php
// auth.php - Authentication helpers

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

/**
 * Check if a user is logged in
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

/**
 * Require login for protected routes
 */
function requireLogin() {
    if (!isLoggedIn()) {
        header("Location: /auth/login.php");
        exit;
    }
}

/**
 * Redirect if already logged in (e.g., login/register pages)
 */
function redirectIfLoggedIn() {
    if (isLoggedIn()) {
        header("Location: /dashboard.php");
        exit;
    }
}
?>
