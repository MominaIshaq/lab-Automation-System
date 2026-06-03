<?php
/**
 * TESTING MODULE - List all testing records
 */
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$pageTitle = 'Testing Records';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$total = $pdo->query('SELECT COUNT(*) FROM testing_records')->fetchColumn();
$pagination = paginate($total, $page, $perPage);

$stmt = $pdo->prepare(
    "SELECT tr.*, p.product_name, p.product_code, tt.type_name, td.department_name, te.engineer_name
     FROM testing_records tr
     JOIN products p ON tr.product_id = p.product_id
     JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
     JOIN testing_departments td ON tr.department_id = td.department_id
     LEFT JOIN test_engineers te ON tr.tested_by_engineer_id = te.engineer_id
     ORDER BY tr.created_at DESC LIMIT ? OFFSET ?"
);
$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $pagination['offset'], PDO::PARAM_INT);
$stmt->execute();
$records = $stmt->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between mb-4">
    <h2><i class="bi bi-file-earmark-medical"></i> Testing Records</h2>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Test Record</a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr><th>Test ID</th><th>Product</th><th>Type</th><th>Department</th><th>Date</th><th>Engineer</th><th>Result</th><th>Actions</th></tr>
        </thead>
        <tbody>
            <?php foreach ($records as $r): ?>
            <tr>
                <td><?= e($r['test_id']) ?></td>
                <td><?= e($r['product_name']) ?></td>
                <td><?= e($r['type_name']) ?></td>
                <td><?= e($r['department_name']) ?></td>
                <td><?= formatDate($r['testing_date']) ?></td>
                <td><?= e($r['engineer_name'] ?? '-') ?></td>
                <td><span class="badge bg-<?= $r['result']==='Passed'?'success':($r['result']==='Failed'?'danger':'warning') ?>"><?= e($r['result']) ?></span></td>
                <td>
                    <a href="view.php?id=<?= e($r['test_id']) ?>" class="btn btn-sm btn-info">View</a>
                    <a href="edit.php?id=<?= e($r['test_id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <?php if (hasRole('admin')): ?>
                    <a href="delete.php?id=<?= e($r['test_id']) ?>" class="btn btn-sm btn-danger" data-confirm-delete>Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/pagination.php'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
