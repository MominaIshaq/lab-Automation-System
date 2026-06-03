<?php
/**
 * PRODUCTS MODULE - Product Details Page
 */
require_once __DIR__ . '/../../includes/init.php';
requireLogin();

$pdo = getDBConnection();
$productId = $_GET['id'] ?? '';
$pageTitle = 'Product Details';

$stmt = $pdo->prepare(
    "SELECT p.*, c.category_name FROM products p
     JOIN product_categories c ON p.category_id = c.category_id
     WHERE p.product_id = ?"
);
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('danger', 'Product not found.');
    redirect('/modules/products/index.php');
}

// Get related tests for this product
$tests = $pdo->prepare(
    "SELECT tr.*, tt.type_name, td.department_name, te.engineer_name
     FROM testing_records tr
     JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
     JOIN testing_departments td ON tr.department_id = td.department_id
     LEFT JOIN test_engineers te ON tr.tested_by_engineer_id = te.engineer_id
     WHERE tr.product_id = ? ORDER BY tr.testing_date DESC"
);
$tests->execute([$productId]);
$testList = $tests->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-4"><i class="bi bi-box"></i> Product Details</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Product Information</div>
            <div class="card-body">
                <table class="table table-borderless">
                    <tr><th>Product ID</th><td><?= e($product['product_id']) ?></td></tr>
                    <tr><th>Product Code</th><td><?= e($product['product_code']) ?></td></tr>
                    <tr><th>Product Name</th><td><?= e($product['product_name']) ?></td></tr>
                    <tr><th>Revision</th><td><?= e($product['revision_number']) ?></td></tr>
                    <tr><th>Mfg Number</th><td><?= e($product['manufacturing_number']) ?></td></tr>
                    <tr><th>Category</th><td><?= e($product['category_name']) ?></td></tr>
                    <tr><th>Mfg Date</th><td><?= formatDate($product['manufacturing_date']) ?></td></tr>
                    <tr><th>Status</th><td><span class="badge bg-primary"><?= e($product['current_status']) ?></span></td></tr>
                </table>
                <?php if (hasRole(['admin', 'engineer'])): ?>
                <a href="edit.php?id=<?= e($productId) ?>" class="btn btn-warning">Edit</a>
                <a href="history.php?id=<?= e($productId) ?>" class="btn btn-secondary">View History</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header d-flex justify-content-between">
                <span>Testing Records</span>
                <?php if (hasRole(['admin', 'engineer'])): ?>
                <a href="<?= BASE_URL ?>/modules/testing/add.php?product_id=<?= e($productId) ?>" class="btn btn-sm btn-primary">Add Test</a>
                <?php endif; ?>
            </div>
            <div class="table-responsive">
                <table class="table table-sm mb-0">
                    <thead><tr><th>Test ID</th><th>Type</th><th>Result</th></tr></thead>
                    <tbody>
                        <?php foreach ($testList as $t): ?>
                        <tr>
                            <td><a href="<?= BASE_URL ?>/modules/testing/view.php?id=<?= e($t['test_id']) ?>"><?= e($t['test_id']) ?></a></td>
                            <td><?= e($t['type_name']) ?></td>
                            <td><?= e($t['result']) ?></td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if (empty($testList)): ?>
                        <tr><td colspan="3" class="text-muted">No tests yet</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
