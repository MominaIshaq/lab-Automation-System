<?php
/**
 * TESTING MODULE - View Testing Record with Remarks
 */
require_once __DIR__ . '/../../includes/init.php';
requireLogin();

$pdo = getDBConnection();
$testId = $_GET['id'] ?? '';
$pageTitle = 'Test Details';

$stmt = $pdo->prepare(
    "SELECT tr.*, p.product_name, p.product_code, p.product_id, tt.type_name,
     td.department_name, te.engineer_name, te.employee_id, u.full_name as user_name
     FROM testing_records tr
     JOIN products p ON tr.product_id = p.product_id
     JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
     JOIN testing_departments td ON tr.department_id = td.department_id
     LEFT JOIN test_engineers te ON tr.tested_by_engineer_id = te.engineer_id
     LEFT JOIN users u ON tr.tested_by_user_id = u.user_id
     WHERE tr.test_id = ?"
);
$stmt->execute([$testId]);
$record = $stmt->fetch();

if (!$record) {
    setFlash('danger', 'Test record not found.');
    redirect('/modules/testing/index.php');
}

$stmt = $pdo->prepare('SELECT * FROM test_remarks WHERE test_id = ?');
$stmt->execute([$testId]);
$remarks = $stmt->fetch();

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-4">Test Record: <?= e($testId) ?></h2>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Test Information</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>Test ID</th><td><?= e($record['test_id']) ?></td></tr>
                    <tr><th>Product</th><td><a href="<?= BASE_URL ?>/modules/products/view.php?id=<?= e($record['product_id']) ?>"><?= e($record['product_name']) ?></a></td></tr>
                    <tr><th>Test Type</th><td><?= e($record['type_name']) ?></td></tr>
                    <tr><th>Department</th><td><?= e($record['department_name']) ?></td></tr>
                    <tr><th>Testing Date</th><td><?= formatDate($record['testing_date']) ?></td></tr>
                    <tr><th>Result</th><td><span class="badge bg-primary"><?= e($record['result']) ?></span></td></tr>
                    <tr><th>Performed By</th><td><?= e($record['engineer_name']) ?> (<?= e($record['employee_id']) ?>)</td></tr>
                    <tr><th>Recorded By</th><td><?= e($record['user_name'] ?? '-') ?></td></tr>
                </table>
                <?php if (hasRole(['admin', 'engineer'])): ?>
                <a href="edit.php?id=<?= e($testId) ?>" class="btn btn-warning">Edit</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Detailed Remarks</div>
            <div class="card-body">
                <?php if ($remarks): ?>
                <p><strong>Testing Criteria:</strong><br><?= nl2br(e($remarks['testing_criteria'] ?: '-')) ?></p>
                <p><strong>Expected Output:</strong><br><?= nl2br(e($remarks['expected_output'] ?: '-')) ?></p>
                <p><strong>Actual Output:</strong><br><?= nl2br(e($remarks['actual_output'] ?: '-')) ?></p>
                <p><strong>Result Analysis:</strong><br><?= nl2br(e($remarks['result_analysis'] ?: '-')) ?></p>
                <p><strong>Engineer Remarks:</strong><br><?= nl2br(e($remarks['engineer_remarks'] ?: '-')) ?></p>
                <p><strong>Additional Notes:</strong><br><?= nl2br(e($remarks['additional_notes'] ?: '-')) ?></p>
                <?php else: ?>
                <p class="text-muted">No remarks recorded.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
