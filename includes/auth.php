<?php
// Start session once (include this file first on every page that needs auth)
if (session_status() === PHP_SESSION_NONE) {
    // Production hardening suggestions (optional but good):
    // ini_set('session.cookie_httponly', 1);
    // ini_set('session.use_only_cookies', 1);
    // ini_set('session.cookie_secure', isset($_SERVER['HTTPS']));
    session_start();
}

function require_login(): void {
    if (empty($_SESSION['user_id'])) {
        header('Location: /login.php');
        exit();
    }
}

function isAdmin(): bool {
    return !empty($_SESSION['user_role']) && $_SESSION['user_role'] === 'admin';
}

