<?php
/**
 * LAB AUTOMATION SYSTEM - Login Page
 * Entry point for unauthenticated users.
 */
require_once __DIR__ . '/includes/init.php';

// If already logged in, go to dashboard
if (isLoggedIn()) {
    redirect('/dashboard.php');
}

$error = '';

// Handle login form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $loginError = attemptLogin($username, $password);
    if ($loginError) {
        $error = $loginError;
    } else {
        redirect('/dashboard.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-card card p-4 bg-white">
        <div class="text-center mb-4">
            <i class="bi bi-lightning-charge text-primary" style="font-size: 3rem;"></i>
            <h3 class="mt-2"><?= e(APP_NAME) ?></h3>
            <p class="text-muted">Electrical Product Laboratory</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="mb-3">
                <label class="form-label">Username</label>
                <input type="text" name="username" class="form-control" required
                       value="<?= e($_POST['username'] ?? '') ?>" autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i> Login
            </button>
        </form>

        <div class="mt-4 small text-muted text-center">
            <p class="mb-1"><strong>Demo Accounts:</strong></p>
            <p class="mb-0">admin / admin123</p>
            <p class="mb-0">engineer1 / engineer123</p>
            <p class="mb-0">supervisor1 / super123</p>
        </div>
    </div>
</body>
</html>
