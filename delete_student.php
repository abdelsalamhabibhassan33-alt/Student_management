<?php
// =====================================================================
// delete_student.php - POST-only deletion with CSRF check.
// =====================================================================
require __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: dashboard.php');
    exit;
}

if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
    $_SESSION['flash'] = 'Invalid request token.';
    header('Location: dashboard.php');
    exit;
}

$id = (int)($_POST['id'] ?? 0);
if ($id > 0) {
    $stmt = $pdo->prepare('DELETE FROM students WHERE student_id = ?');
    $stmt->execute([$id]);
    $_SESSION['flash'] = 'Student deleted.';
}

header('Location: dashboard.php');
exit;
