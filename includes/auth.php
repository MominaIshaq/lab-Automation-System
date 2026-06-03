<?php
/**
 * LAB AUTOMATION SYSTEM - Authentication & Authorization
 * Handles login checks, role permissions, and session management.
 */

/**
 * Check if user is logged in
 */
function isLoggedIn() {
    return !empty($_SESSION['user_id']);
}

/**
 * Require login - redirect to login page if not authenticated
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('/index.php');
    }
}

/**
 * Require specific role(s) - redirect to dashboard if unauthorized
 */
function requireRole($roles) {
    requireLogin();
    if (!hasRole($roles)) {
        setFlash('danger', 'You do not have permission to access this page.');
        redirect('/dashboard.php');
    }
}

/**
 * Admin has full access
 */
function requireAdmin() {
    requireRole(['admin']);
}

/**
 * Engineer can manage testing
 */
function requireEngineerOrAdmin() {
    requireRole(['admin', 'engineer']);
}

/**
 * Supervisor can view reports and monitor
 */
function requireSupervisorOrAdmin() {
    requireRole(['admin', 'supervisor']);
}

/**
 * Attempt login with username and password
 */
function attemptLogin($username, $password) {
    $pdo = getDBConnection();
    $stmt = $pdo->prepare(
        'SELECT user_id, username, password_hash, full_name, role, is_active
         FROM users WHERE username = ? LIMIT 1'
    );
    $stmt->execute([trim($username)]);
    $user = $stmt->fetch();

    if (!$user || !$user['is_active']) {
        return 'Invalid username or password.';
    }

    if (!password_verify($password, $user['password_hash'])) {
        return 'Invalid username or password.';
    }

    // Regenerate session ID to prevent session fixation
    session_regenerate_id(true);

    $_SESSION['user_id']   = $user['user_id'];
    $_SESSION['username']  = $user['username'];
    $_SESSION['full_name'] = $user['full_name'];
    $_SESSION['role']      = $user['role'];

    auditLog('User Login', 'users', $user['user_id']);
    return null; // Success
}

/**
 * Logout and destroy session
 */
function logoutUser() {
    if (isLoggedIn()) {
        auditLog('User Logout', 'users', $_SESSION['user_id']);
    }
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']
        );
    }
    session_destroy();
}
