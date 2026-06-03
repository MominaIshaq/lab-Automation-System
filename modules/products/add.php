<?php
/**
 * PRODUCTS MODULE - Add New Product
 * ALGORITHM: Product Creation - validate, check duplicate, insert, log status history
 */
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$pageTitle = 'Add Product';
$errors = [];

$categories = $pdo->query('SELECT * FROM product_categories ORDER BY category_name')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = trim($_POST['product_id'] ?? '');
    $data = [
        'product_code'         => trim($_POST['product_code'] ?? ''),
        'product_name'         => trim($_POST['product_name'] ?? ''),
        'revision_number'      => trim($_POST['revision_number'] ?? '01'),
        'manufacturing_number' => trim($_POST['manufacturing_number'] ?? ''),
        'category_id'          => (int)($_POST['category_id'] ?? 0),
        'manufacturing_date'   => $_POST['manufacturing_date'] ?? '',
        'current_status'       => $_POST['current_status'] ?? 'Manufactured',
    ];

    $errors = collectErrors([
        validateProductId($productId),
        validateRequired($data['product_code'], 'Product Code'),
        validateRequired($data['product_name'], 'Product Name'),
        validateRequired($data['manufacturing_number'], 'Manufacturing Number'),
        validateDateNotFuture($data['manufacturing_date'], 'Manufacturing Date'),
        $data['category_id'] < 1 ? 'Please select a category.' : null,
    ]);

    // Check duplicate Product ID
    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT product_id FROM products WHERE product_id = ?');
        $stmt->execute([$productId]);
        if ($stmt->fetch()) {
            $errors[] = 'Product ID already exists. Please use a unique 10-digit ID.';
        }
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO products (product_id, product_code, product_name, revision_number,
             manufacturing_number, category_id, manufacturing_date, current_status, created_by)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $productId, $data['product_code'], $data['product_name'], $data['revision_number'],
            $data['manufacturing_number'], $data['category_id'], $data['manufacturing_date'],
            $data['current_status'], $_SESSION['user_id']
        ]);

        // Record initial status in history
        $stmt = $pdo->prepare(
            'INSERT INTO product_status_history (product_id, old_status, new_status, changed_by, change_reason)
             VALUES (?, NULL, ?, ?, ?)'
        );
        $stmt->execute([$productId, $data['current_status'], $_SESSION['user_id'], 'Initial product creation']);
        auditLog('Product Created', 'products', $productId);
        setFlash('success', 'Product added successfully.');
        redirect('/modules/products/view.php?id=' . urlencode($productId));
    }
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
