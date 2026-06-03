<?php
/**
 * USER MANAGEMENT MODULE - Admin only
 */
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();

$pdo = getDBConnection();
$pageTitle = 'User Management';
$users = $pdo->query('SELECT user_id, username, full_name, email, role, is_active, created_at FROM users ORDER BY username')->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<div class="d-flex justify-content-between mb-4">
    <h2><i class="bi bi-people"></i> User Management</h2>
    <a href="add.php" class="btn btn-primary">Add User</a>
</div>

<div class="table-responsive">
    <table class="table table-hover">
        <thead><tr><th>Username</th><th>Name</th><th>Email</th><th>Role</th><th>Active</th><th>Actions</th></tr></thead>
        <tbody>
            <?php foreach ($users as $u): ?>
            <tr>
                <td><?= e($u['username']) ?></td>
                <td><?= e($u['full_name']) ?></td>
                <td><?= e($u['email'] ?? '-') ?></td>
                <td><?= e(USER_ROLES[$u['role']] ?? $u['role']) ?></td>
                <td><?= $u['is_active'] ? 'Yes' : 'No' ?></td>
                <td>
                    <a href="edit.php?id=<?= $u['user_id'] ?>" class="btn btn-sm btn-warning">Edit</a>
                    <?php if ($u['user_id'] != $_SESSION['user_id']): ?>
                    <a href="delete.php?id=<?= $u['user_id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete>Delete</a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
