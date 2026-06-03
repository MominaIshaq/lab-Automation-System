<?php
/**
 * TESTING TYPES MODULE - View all testing types
 */
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$pageTitle = 'Testing Types';
$types = $pdo->query('SELECT * FROM testing_types ORDER BY type_name')->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between mb-4">
    <h2><i class="bi bi-clipboard-check"></i> Testing Types</h2>
    <?php if (hasRole('admin')): ?>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Type</a>
    <?php endif; ?>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>ID</th><th>Name</th><th>Code</th><th>Description</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($types as $t): ?>
            <tr>
                <td><?= $t['testing_type_id'] ?></td>
                <td><?= e($t['type_name']) ?></td>
                <td><code><?= e($t['testing_code']) ?></code></td>
                <td><?= e($t['description'] ?? '-') ?></td>
                <td><?= $t['is_active'] ? 'Yes' : 'No' ?></td>
                <td>
                    <?php if (hasRole('admin')): ?>
                    <a href="edit.php?id=<?= $t['testing_type_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <a href="delete.php?id=<?= $t['testing_type_id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete>Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
