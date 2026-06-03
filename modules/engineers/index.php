<?php
/**
 * TEST ENGINEERS MODULE - List engineers
 */
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$pageTitle = 'Test Engineers';
$engineers = $pdo->query(
    "SELECT te.*, td.department_name FROM test_engineers te
     LEFT JOIN testing_departments td ON te.department_id = td.department_id
     ORDER BY te.engineer_name"
)->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between mb-4">
    <h2><i class="bi bi-person-badge"></i> Test Engineers</h2>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Engineer</a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Name</th><th>Employee ID</th><th>Phone</th><th>Email</th><th>Department</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($engineers as $e): ?>
            <tr>
                <td><?= e($e['engineer_name']) ?></td>
                <td><?= e($e['employee_id']) ?></td>
                <td><?= e($e['contact_phone'] ?? '-') ?></td>
                <td><?= e($e['contact_email'] ?? '-') ?></td>
                <td><?= e($e['department_name'] ?? '-') ?></td>
                <td>
                    <a href="edit.php?id=<?= $e['engineer_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <?php if (hasRole('admin')): ?>
                    <a href="delete.php?id=<?= $e['engineer_id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete>Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
