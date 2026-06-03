<?php
/**
 * PRODUCTS MODULE - Delete Product (Admin only)
 */
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();

$pdo = getDBConnection();
$productId = $_GET['id'] ?? '';

if ($productId) {
    $stmt = $pdo->prepare('DELETE FROM products WHERE product_id = ?');
    $stmt->execute([$productId]);
    auditLog('Product Deleted', 'products', $productId);
    setFlash('success', 'Product deleted successfully.');
}

redirect('/modules/products/index.php');
