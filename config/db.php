<?php
// =====================================================================
// config/db.php - Database connection using PDO
// Edit DB_USER / DB_PASS to match your local MySQL setup.
// =====================================================================

define('DB_HOST', 'localhost');
define('DB_NAME', 'student_management');
define('DB_USER', 'root');   // default for XAMPP
define('DB_PASS', '');       // default for XAMPP is empty

try {
    // Build the DSN (Data Source Name) for MySQL with UTF-8
    $dsn = 'mysql:host=' . DB_HOST
         . ';dbname=' . DB_NAME
         . ';charset=utf8mb4';

    // Create the PDO instance with safe defaults
    $pdo = new PDO($dsn, DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw on errors
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // associative arrays
        PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared statements
    ]);
} catch (PDOException $e) {
    // In production you would log this instead of printing.
    die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
}

// Start a session for every page that includes this file.
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
