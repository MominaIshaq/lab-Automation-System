<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$pageTitle = 'Testing Departments';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['department_name'] ?? '');
    $code = strtoupper(trim($_POST['department_code'] ?? ''));
    if ($name && strlen($code) === 2) {
        try {
            $pdo->prepare('INSERT INTO testing_departments (department_name, department_code, description) VALUES (?,?,?)')->execute([$name, $code, $_POST['description']??'']);
            setFlash('success', 'Department added.');
        } catch (PDOException $e) { setFlash('danger', 'Duplicate name or code.'); }
    } else { setFlash('danger', 'Name and 2-char code required.'); }
    redirect('/modules/departments/index.php');
}

$departments = $pdo->query('SELECT * FROM testing_departments ORDER BY department_name')->fetchAll();
require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-4">Testing Departments</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4"><div class="card-header">Add Department</div><div class="card-body">
            <form method="POST">
                <input type="hidden" name="add" value="1">
                <div class="mb-3"><label>Name *</label><input type="text" name="department_name" class="form-control" required></div>
                <div class="mb-3"><label>Code (2 chars) *</label><input type="text" name="department_code" class="form-control" maxlength="2" required></div>
                <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-8">
        <div class="table-responsive"><table class="table table-hover">
            <thead><tr><th>Name</th><th>Code</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($departments as $d): ?>
                <tr>
                    <td><?= e($d['department_name']) ?></td>
                    <td><code><?= e($d['department_code']) ?></code></td>
                    <td><?= e($d['description'] ?? '-') ?></td>
                    <td><a href="delete.php?id=<?= $d['department_id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete>Delete</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
