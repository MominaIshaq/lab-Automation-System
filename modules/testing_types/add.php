<?php
/**
 * TESTING TYPES MODULE - Add Testing Type (Admin)
 */
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();

$pdo = getDBConnection();
$pageTitle = 'Add Testing Type';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['type_name'] ?? '');
    $code = strtoupper(trim($_POST['testing_code'] ?? ''));
    $desc = trim($_POST['description'] ?? '');

    $errors = collectErrors([
        validateRequired($name, 'Type Name'),
        validateRequired($code, 'Testing Code'),
        strlen($code) !== 2 ? 'Testing code must be exactly 2 characters.' : null,
    ]);

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare('INSERT INTO testing_types (type_name, testing_code, description) VALUES (?, ?, ?)');
            $stmt->execute([$name, $code, $desc]);
            auditLog('Testing Type Added', 'testing_types', $pdo->lastInsertId());
            setFlash('success', 'Testing type added.');
            redirect('/modules/testing_types/index.php');
        } catch (PDOException $e) {
            $errors[] = 'Duplicate name or code. Please use unique values.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
