<?php
/**
 * LAB AUTOMATION SYSTEM - Settings Page
 * Change password and view profile information.
 */
require_once __DIR__ . '/includes/init.php';
requireLogin();

$pdo = getDBConnection();
$pageTitle = 'Settings';
$errors = [];
$success = '';

// Handle password change
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $currentPassword = $_POST['current_password'] ?? '';
    $newPassword     = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    $stmt = $pdo->prepare('SELECT password_hash FROM users WHERE user_id = ?');
    $stmt->execute([$_SESSION['user_id']]);
    $user = $stmt->fetch();

    if (!password_verify($currentPassword, $user['password_hash'])) {
        $errors[] = 'Current password is incorrect.';
    }
    if (strlen($newPassword) < 6) {
        $errors[] = 'New password must be at least 6 characters.';
    }
    if ($newPassword !== $confirmPassword) {
        $errors[] = 'New passwords do not match.';
    }

    if (empty($errors)) {
        $hash = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare('UPDATE users SET password_hash = ? WHERE user_id = ?');
        $stmt->execute([$hash, $_SESSION['user_id']]);
        auditLog('Password Changed', 'users', $_SESSION['user_id']);
        $success = 'Password updated successfully.';
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<h2 class="mb-4"><i class="bi bi-gear"></i> Settings</h2>

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header">Profile Information</div>
            <div class="card-body">
                <p><strong>Name:</strong> <?= e($_SESSION['full_name']) ?></p>
                <p><strong>Username:</strong> <?= e($_SESSION['username']) ?></p>
                <p><strong>Role:</strong> <?= e(USER_ROLES[$_SESSION['role']] ?? $_SESSION['role']) ?></p>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Change Password</div>
            <div class="card-body">
                <?php foreach ($errors as $err): ?>
                <div class="alert alert-danger"><?= e($err) ?></div>
                <?php endforeach; ?>
                <?php if ($success): ?>
                <div class="alert alert-success"><?= e($success) ?></div>
                <?php endif; ?>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password" name="new_password" class="form-control" required minlength="6">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="confirm_password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update Password</button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
