<?php
/**
 * TESTING TYPES MODULE - Edit Testing Type
 */
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();

$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
$errors = [];
$pageTitle = 'Edit Testing Type';

$stmt = $pdo->prepare('SELECT * FROM testing_types WHERE testing_type_id = ?');
$stmt->execute([$id]);
$type = $stmt->fetch();

if (!$type) {
    setFlash('danger', 'Testing type not found.');
    redirect('/modules/testing_types/index.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['type_name'] ?? '');
    $code = strtoupper(trim($_POST['testing_code'] ?? ''));
    $desc = trim($_POST['description'] ?? '');
    $active = isset($_POST['is_active']) ? 1 : 0;

    $errors = collectErrors([
        validateRequired($name, 'Type Name'),
        strlen($code) !== 2 ? 'Testing code must be exactly 2 characters.' : null,
    ]);

    if (empty($errors)) {
        $stmt = $pdo->prepare('UPDATE testing_types SET type_name=?, testing_code=?, description=?, is_active=? WHERE testing_type_id=?');
        $stmt->execute([$name, $code, $desc, $active, $id]);
        auditLog('Testing Type Updated', 'testing_types', $id);
        setFlash('success', 'Testing type updated.');
        redirect('/modules/testing_types/index.php');
    }
    $type = array_merge($type, $_POST);
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
