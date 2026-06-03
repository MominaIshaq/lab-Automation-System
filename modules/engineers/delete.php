<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id) { $pdo->prepare('DELETE FROM test_engineers WHERE engineer_id=?')->execute([$id]); setFlash('success','Deleted.'); }
redirect('/modules/engineers/index.php');
