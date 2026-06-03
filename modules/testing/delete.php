<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$testId = $_GET['id'] ?? '';
if ($testId) {
    $pdo->prepare('DELETE FROM testing_records WHERE test_id = ?')->execute([$testId]);
    auditLog('Test Record Deleted', 'testing_records', $testId);
    setFlash('success', 'Test record deleted.');
}
redirect('/modules/testing/index.php');
