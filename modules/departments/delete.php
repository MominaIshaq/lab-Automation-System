<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id) { try { $pdo->prepare('DELETE FROM testing_departments WHERE department_id=?')->execute([$id]); setFlash('success','Deleted.'); } catch(PDOException $e){ setFlash('danger','Cannot delete - records exist.'); } }
redirect('/modules/departments/index.php');
