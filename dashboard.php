<?php
// =====================================================================
// dashboard.php - List students with a search box.
// =====================================================================
require __DIR__ . '/includes/auth.php';

$search = trim($_GET['q'] ?? '');

if ($search !== '') {
    // LIKE search across multiple columns - still a prepared statement
    $like = '%' . $search . '%';
    $stmt = $pdo->prepare(
        'SELECT * FROM students
         WHERE full_name LIKE ? OR email LIKE ? OR department LIKE ?
         ORDER BY student_id DESC'
    );
    $stmt->execute([$like, $like, $like]);
} else {
    $stmt = $pdo->query('SELECT * FROM students ORDER BY student_id DESC');
}
$students = $stmt->fetchAll();

$flash = $_SESSION['flash'] ?? '';
unset($_SESSION['flash']);

$pageTitle = 'Dashboard';
require __DIR__ . '/includes/header.php';
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
    <h3 class="mb-0">Students</h3>
    <a href="add_student.php" class="btn btn-success">+ Add Student</a>
</div>

<?php if ($flash): ?>
    <div class="alert alert-success"><?= htmlspecialchars($flash) ?></div>
<?php endif; ?>

<form method="get" class="row g-2 mb-3">
    <div class="col-sm-9 col-md-10">
        <input type="text" name="q" class="form-control"
               placeholder="Search by name, email, or department..."
               value="<?= htmlspecialchars($search) ?>">
    </div>
    <div class="col-sm-3 col-md-2 d-grid">
        <button class="btn btn-primary">Search</button>
    </div>
</form>

<div class="table-responsive bg-white shadow-sm rounded">
    <table class="table table-striped table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Gender</th>
                <th>Department</th>
                <th>Reg. Date</th>
                <th class="text-end">Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if (!$students): ?>
            <tr><td colspan="8" class="text-center text-muted py-4">No students found.</td></tr>
        <?php else: foreach ($students as $s): ?>
            <tr>
                <td><?= (int)$s['student_id'] ?></td>
                <td><?= htmlspecialchars($s['full_name']) ?></td>
                <td><?= htmlspecialchars($s['email']) ?></td>
                <td><?= htmlspecialchars($s['phone']) ?></td>
                <td><?= htmlspecialchars($s['gender']) ?></td>
                <td><?= htmlspecialchars($s['department']) ?></td>
                <td><?= htmlspecialchars($s['registration_date']) ?></td>
                <td class="text-end action-btns">
                    <a href="edit_student.php?id=<?= (int)$s['student_id'] ?>"
                       class="btn btn-sm btn-warning">Edit</a>
                    <form action="delete_student.php" method="post" class="d-inline"
                          onsubmit="return confirm('Delete this student?');">
                        <input type="hidden" name="id" value="<?= (int)$s['student_id'] ?>">
                        <input type="hidden" name="csrf_token"
                               value="<?= htmlspecialchars($_SESSION['csrf_token']) ?>">
                        <button class="btn btn-sm btn-danger">Delete</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; endif; ?>
        </tbody>
    </table>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
