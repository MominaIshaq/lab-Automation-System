<?php
/**
 * PRODUCTS MODULE - Product Status History
 */
require_once __DIR__ . '/../../includes/init.php';
requireLogin();

$pdo = getDBConnection();
$productId = $_GET['id'] ?? '';
$pageTitle = 'Product History';

$stmt = $pdo->prepare('SELECT product_name FROM products WHERE product_id = ?');
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('danger', 'Product not found.');
    redirect('/modules/products/index.php');
}

$history = $pdo->prepare(
    "SELECT h.*, u.full_name FROM product_status_history h
     LEFT JOIN users u ON h.changed_by = u.user_id
     WHERE h.product_id = ? ORDER BY h.changed_at DESC"
);
$history->execute([$productId]);
$records = $history->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-4">Status History: <?= e($product['product_name']) ?></h2>
<p class="text-muted">Product ID: <?= e($productId) ?></p>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr><th>Date</th><th>Old Status</th><th>New Status</th><th>Changed By</th><th>Reason</th></tr>
        </thead>
        <tbody>
            <?php foreach ($records as $r): ?>
            <tr>
                <td><?= e($r['changed_at']) ?></td>
                <td><?= e($r['old_status'] ?? '-') ?></td>
                <td><span class="badge bg-info"><?= e($r['new_status']) ?></span></td>
                <td><?= e($r['full_name'] ?? 'System') ?></td>
                <td><?= e($r['change_reason'] ?? '-') ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<a href="view.php?id=<?= e($productId) ?>" class="btn btn-secondary">Back to Product</a>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
