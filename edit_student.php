<?php
// =====================================================================
// edit_student.php - Update an existing student record.
// =====================================================================
require __DIR__ . '/includes/auth.php';

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
if ($id <= 0) { header('Location: dashboard.php'); exit; }

// Load the student
$stmt = $pdo->prepare('SELECT * FROM students WHERE student_id = ?');
$stmt->execute([$id]);
$data = $stmt->fetch();
if (!$data) { $_SESSION['flash'] = 'Student not found.'; header('Location: dashboard.php'); exit; }

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form token. Please reload and try again.';
    }

    foreach (['full_name','email','phone','gender','department','registration_date'] as $k) {
        $data[$k] = trim($_POST[$k] ?? '');
    }

    if ($data['full_name'] === '')                                           $errors[] = 'Full name is required.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))                  $errors[] = 'Valid email is required.';
    if ($data['phone'] === '')                                               $errors[] = 'Phone number is required.';
    if (!in_array($data['gender'], ['Male','Female','Other'], true))         $errors[] = 'Please select a gender.';
    if ($data['department'] === '')                                          $errors[] = 'Department is required.';
    if (!DateTime::createFromFormat('Y-m-d', $data['registration_date']))    $errors[] = 'Invalid registration date.';

    // Email must remain unique (but allow keeping the same one)
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT student_id FROM students WHERE email = ? AND student_id <> ? LIMIT 1');
        $stmt->execute([$data['email'], $id]);
        if ($stmt->fetch()) $errors[] = 'Another student already uses this email.';
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'UPDATE students
             SET full_name = ?, email = ?, phone = ?, gender = ?, department = ?, registration_date = ?
             WHERE student_id = ?'
        );
        $stmt->execute([
            $data['full_name'], $data['email'], $data['phone'],
            $data['gender'], $data['department'], $data['registration_date'],
            $id,
        ]);

        $_SESSION['flash'] = 'Student updated successfully.';
        header('Location: dashboard.php');
        exit;
    }
}

$pageTitle = 'Edit Student';
require __DIR__ . '/includes/header.php';
?>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-3">Edit Student #<?= (int)$id ?></h3>

        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="post" novalidate>
            <input type="hidden" name="id" value="<?= (int)$id ?>">
            <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Full Name</label>
                    <input type="text" name="full_name" class="form-control"
                           value="<?= htmlspecialchars($data['full_name']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control"
                           value="<?= htmlspecialchars($data['email']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Phone</label>
                    <input type="text" name="phone" class="form-control"
                           value="<?= htmlspecialchars($data['phone']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Gender</label>
                    <select name="gender" class="form-select" required>
                        <?php foreach (['Male','Female','Other'] as $g): ?>
                            <option value="<?= $g ?>" <?= $data['gender']===$g?'selected':'' ?>><?= $g ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Department</label>
                    <input type="text" name="department" class="form-control"
                           value="<?= htmlspecialchars($data['department']) ?>" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Registration Date</label>
                    <input type="date" name="registration_date" class="form-control"
                           value="<?= htmlspecialchars($data['registration_date']) ?>" required>
                </div>
            </div>

            <div class="mt-4">
                <button class="btn btn-primary">Update Student</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
