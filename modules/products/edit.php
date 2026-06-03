<?php
/**
 * PRODUCTS MODULE - Edit Product
 */
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$productId = $_GET['id'] ?? '';
$errors = [];
$pageTitle = 'Edit Product';

$stmt = $pdo->prepare(
    'SELECT p.*, c.category_name FROM products p
     JOIN product_categories c ON p.category_id = c.category_id
     WHERE p.product_id = ?'
);
$stmt->execute([$productId]);
$product = $stmt->fetch();

if (!$product) {
    setFlash('danger', 'Product not found.');
    redirect('/modules/products/index.php');
}

$categories = $pdo->query('SELECT * FROM product_categories ORDER BY category_name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $oldStatus = $product['current_status'];
    $data = [
        'product_code'         => trim($_POST['product_code'] ?? ''),
        'product_name'         => trim($_POST['product_name'] ?? ''),
        'revision_number'      => trim($_POST['revision_number'] ?? ''),
        'manufacturing_number' => trim($_POST['manufacturing_number'] ?? ''),
        'category_id'          => (int)($_POST['category_id'] ?? 0),
        'manufacturing_date'   => $_POST['manufacturing_date'] ?? '',
        'current_status'       => $_POST['current_status'] ?? '',
    ];

    $errors = collectErrors([
        validateRequired($data['product_code'], 'Product Code'),
        validateRequired($data['product_name'], 'Product Name'),
        validateDateNotFuture($data['manufacturing_date'], 'Manufacturing Date'),
    ]);

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE products SET product_code=?, product_name=?, revision_number=?,
             manufacturing_number=?, category_id=?, manufacturing_date=?, current_status=?
             WHERE product_id=?'
        );
        $stmt->execute([
            $data['product_code'], $data['product_name'], $data['revision_number'],
            $data['manufacturing_number'], $data['category_id'], $data['manufacturing_date'],
            $data['current_status'], $productId
        ]);

        if ($oldStatus !== $data['current_status']) {
            updateProductStatus($pdo, $productId, $data['current_status'], 'Manual edit', $_SESSION['user_id']);
        }

        auditLog('Product Updated', 'products', $productId);
        setFlash('success', 'Product updated successfully.');
        redirect('/modules/products/view.php?id=' . urlencode($productId));
    }
    $product = array_merge($product, $data);
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
