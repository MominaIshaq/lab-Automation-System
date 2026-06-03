<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id) { try { $pdo->prepare('DELETE FROM product_categories WHERE category_id=?')->execute([$id]); setFlash('success','Deleted.'); } catch(PDOException $e){ setFlash('danger','Cannot delete - products exist.'); } }
redirect('/modules/categories/index.php');
