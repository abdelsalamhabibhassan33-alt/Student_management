<?php
// =====================================================================
// includes/auth.php - Drop this at the top of any protected page.
// It ensures the visitor is logged in; otherwise redirects to login.php
// =====================================================================

require_once __DIR__ . '/../config/db.php';

if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Generate a CSRF token once per session for forms that perform writes.
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
