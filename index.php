<?php
// =====================================================================
// index.php - Entry point. Sends user to dashboard if logged in,
// otherwise to the login page.
// =====================================================================
require_once __DIR__ . '/config/db.php';

if (!empty($_SESSION['user_id'])) {
    header('Location: dashboard.php');
} else {
    header('Location: login.php');
}
exit;
