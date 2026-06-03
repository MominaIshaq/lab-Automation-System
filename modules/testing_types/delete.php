<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare('DELETE FROM testing_types WHERE testing_type_id = ?')->execute([$id]);
    auditLog('Testing Type Deleted', 'testing_types', $id);
    setFlash('success', 'Testing type deleted.');
}
redirect('/modules/testing_types/index.php');
