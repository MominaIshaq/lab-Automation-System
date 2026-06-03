<?php
/**
 * PRODUCTS MODULE - List all products with pagination
 */
require_once __DIR__ . '/../../includes/init.php';
requireLogin();
if (!hasRole(['admin', 'engineer', 'supervisor'])) {
    setFlash('danger', 'Access denied.');
    redirect('/dashboard.php');
}

$pdo = getDBConnection();
$pageTitle = 'Products';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 10;

$total = $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn();
$pagination = paginate($total, $page, $perPage);

$stmt = $pdo->prepare(
    "SELECT p.*, c.category_name FROM products p
     JOIN product_categories c ON p.category_id = c.category_id
     ORDER BY p.created_at DESC LIMIT ? OFFSET ?"
);
$stmt->bindValue(1, $perPage, PDO::PARAM_INT);
$stmt->bindValue(2, $pagination['offset'], PDO::PARAM_INT);
$stmt->execute();
$products = $stmt->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-box"></i> Products</h2>
    <?php if (hasRole(['admin', 'engineer'])): ?>
    <a href="add.php" class="btn btn-primary"><i class="bi bi-plus"></i> Add Product</a>
    <?php endif; ?>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr>
                <th>Product ID</th>
                <th>Code</th>
                <th>Name</th>
                <th>Revision</th>
                <th>Category</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
            <tr>
                <td><?= e($p['product_id']) ?></td>
                <td><?= e($p['product_code']) ?></td>
                <td><?= e($p['product_name']) ?></td>
                <td><?= e($p['revision_number']) ?></td>
                <td><?= e($p['category_name']) ?></td>
                <td><span class="badge bg-secondary"><?= e($p['current_status']) ?></span></td>
                <td>
                    <a href="view.php?id=<?= e($p['product_id']) ?>" class="btn btn-sm btn-info">View</a>
                    <?php if (hasRole(['admin', 'engineer'])): ?>
                    <a href="edit.php?id=<?= e($p['product_id']) ?>" class="btn btn-sm btn-warning">Edit</a>
                    <?php endif; ?>
                    <a href="history.php?id=<?= e($p['product_id']) ?>" class="btn btn-sm btn-secondary">History</a>
                    <?php if (hasRole('admin')): ?>
                    <a href="delete.php?id=<?= e($p['product_id']) ?>" class="btn btn-sm btn-danger" data-confirm-delete>Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/pagination.php'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
