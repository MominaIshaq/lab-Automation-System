<?php
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$pageTitle = 'Add Engineer';
$errors = [];
$departments = $pdo->query('SELECT * FROM testing_departments')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = collectErrors([
        validateRequired($_POST['engineer_name'] ?? '', 'Engineer Name'),
        validateRequired($_POST['employee_id'] ?? '', 'Employee ID'),
        validateEmail($_POST['contact_email'] ?? ''),
    ]);

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare(
                'INSERT INTO test_engineers (engineer_name, employee_id, contact_phone, contact_email, department_id)
                 VALUES (?, ?, ?, ?, ?)'
            );
            $stmt->execute([
                trim($_POST['engineer_name']),
                trim($_POST['employee_id']),
                trim($_POST['contact_phone'] ?? ''),
                trim($_POST['contact_email'] ?? ''),
                (int)($_POST['department_id'] ?? 0) ?: null
            ]);
            auditLog('Engineer Added', 'test_engineers', $pdo->lastInsertId());
            setFlash('success', 'Engineer added.');
            redirect('/modules/engineers/index.php');
        } catch (PDOException $e) {
            $errors[] = 'Employee ID already exists.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
