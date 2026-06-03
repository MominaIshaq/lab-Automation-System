<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$id = (int)($_GET['id'] ?? 0);
$errors = [];
$pageTitle = 'Edit User';

$stmt = $pdo->prepare('SELECT * FROM users WHERE user_id = ?');
$stmt->execute([$id]);
$user = $stmt->fetch();
if (!$user) { setFlash('danger','Not found.'); redirect('/modules/users/index.php'); }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sql = 'UPDATE users SET full_name=?, email=?, role=?, is_active=?';
    $params = [trim($_POST['full_name']), trim($_POST['email']??''), $_POST['role'], isset($_POST['is_active'])?1:0];
    if (!empty($_POST['password'])) {
        $sql .= ', password_hash=?';
        $params[] = password_hash($_POST['password'], PASSWORD_DEFAULT);
    }
    $sql .= ' WHERE user_id=?';
    $params[] = $id;
    $pdo->prepare($sql)->execute($params);
    setFlash('success', 'User updated.');
    redirect('/modules/users/index.php');
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
