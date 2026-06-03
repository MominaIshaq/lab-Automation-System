<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$pageTitle = 'Add User';
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $errors = collectErrors([
        validateRequired($_POST['username'] ?? '', 'Username'),
        validateRequired($_POST['full_name'] ?? '', 'Full Name'),
        validateRequired($_POST['password'] ?? '', 'Password'),
        validateEmail($_POST['email'] ?? ''),
        strlen($_POST['password'] ?? '') < 6 ? 'Password must be at least 6 characters.' : null,
    ]);

    if (empty($errors)) {
        try {
            $hash = password_hash($_POST['password'], PASSWORD_DEFAULT);
            $stmt = $pdo->prepare('INSERT INTO users (username, password_hash, full_name, email, role) VALUES (?,?,?,?,?)');
            $stmt->execute([trim($_POST['username']), $hash, trim($_POST['full_name']), trim($_POST['email']??''), $_POST['role']]);
            auditLog('User Created', 'users', $pdo->lastInsertId());
            setFlash('success', 'User created.');
            redirect('/modules/users/index.php');
        } catch (PDOException $e) {
            $errors[] = 'Username already exists.';
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
