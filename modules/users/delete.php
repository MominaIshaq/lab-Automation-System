<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
if ($id && $id != $_SESSION['user_id']) {
    $pdo->prepare('DELETE FROM users WHERE user_id=?')->execute([$id]);
    setFlash('success', 'User deleted.');
}
redirect('/modules/users/index.php');
