<?php
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
$errors = [];
$pageTitle = 'Edit Engineer';

$stmt = $pdo->prepare('SELECT * FROM test_engineers WHERE engineer_id = ?');
$stmt->execute([$id]);
$engineer = $stmt->fetch();
if (!$engineer) { setFlash('danger', 'Not found.'); redirect('/modules/engineers/index.php'); }

$departments = $pdo->query('SELECT * FROM testing_departments')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'UPDATE test_engineers SET engineer_name=?, employee_id=?, contact_phone=?,
         contact_email=?, department_id=?, is_active=? WHERE engineer_id=?'
    );
    $stmt->execute([
        trim($_POST['engineer_name']), trim($_POST['employee_id']),
        trim($_POST['contact_phone'] ?? ''), trim($_POST['contact_email'] ?? ''),
        (int)($_POST['department_id'] ?? 0) ?: null,
        isset($_POST['is_active']) ? 1 : 0, $id
    ]);
    setFlash('success', 'Engineer updated.');
    redirect('/modules/engineers/index.php');
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
