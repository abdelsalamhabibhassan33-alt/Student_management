<?php
// =====================================================================
// add_student.php - Insert a new student record.
// =====================================================================
require __DIR__ . '/includes/auth.php';

$errors = [];
$data = [
    'full_name'         => '',
    'email'             => '',
    'phone'             => '',
    'gender'            => '',
    'department'        => '',
    'registration_date' => date('Y-m-d'),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF check
    if (!hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'] ?? '')) {
        $errors[] = 'Invalid form token. Please reload and try again.';
    }

    foreach ($data as $k => $_) {
        $data[$k] = trim($_POST[$k] ?? '');
    }

    if ($data['full_name'] === '')                                           $errors[] = 'Full name is required.';
    if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL))                  $errors[] = 'Valid email is required.';
    if ($data['phone'] === '')                                               $errors[] = 'Phone number is required.';
    if (!in_array($data['gender'], ['Male','Female','Other'], true))         $errors[] = 'Please select a gender.';
    if ($data['department'] === '')                                          $errors[] = 'Department is required.';
    if (!DateTime::createFromFormat('Y-m-d', $data['registration_date']))    $errors[] = 'Invalid registration date.';

    // Check email uniqueness
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT student_id FROM students WHERE email = ? LIMIT 1');
        $stmt->execute([$data['email']]);
        if ($stmt->fetch()) {
            $errors[] = 'A student with this email already exists.';
        }
    }

    if (!$errors) {
        $stmt = $pdo->prepare(
            'INSERT INTO students (full_name, email, phone, gender, department, registration_date)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['full_name'], $data['email'], $data['phone'],
            $data['gender'], $data['department'], $data['registration_date'],
        ]);

        $_SESSION['flash'] = 'Student added successfully.';
        header('Location: dashboard.php');
        exit;
    }
}

$pageTitle = 'Add Student';
require __DIR__ . '/includes/header.php';
?>
<div class="card shadow-sm">
    <div class="card-body p-4">
        <h3 class="mb-3">Add Student</h3>

        <?php if ($errors): ?>
            <div class="alert alert-danger">
                <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?></ul>
            </div>
        <?php endif; ?>

        <form method="post" novalidate>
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
                        <option value="">-- Select --</option>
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
                <button class="btn btn-primary">Save Student</button>
                <a href="dashboard.php" class="btn btn-secondary">Cancel</a>
            </div>
        </form>
    </div>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
