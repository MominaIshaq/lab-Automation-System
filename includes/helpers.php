<?php
/**
 * LAB AUTOMATION SYSTEM - Helper Functions
 * Common utility functions used across all modules.
 */

/**
 * Escape output for HTML display (XSS protection)
 */
function e($string) {
    return htmlspecialchars((string)$string, ENT_QUOTES, 'UTF-8');
}

/**
 * Redirect to a URL within the application
 */
function redirect($path) {
    header('Location: ' . BASE_URL . $path);
    exit;
}

/**
 * Set a flash message to show on next page load
 */
function setFlash($type, $message) {
    $_SESSION['flash'] = ['type' => $type, 'message' => $message];
}

/**
 * Get and clear flash message
 */
function getFlash() {
    if (!empty($_SESSION['flash'])) {
        $flash = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $flash;
    }
    return null;
}

/**
 * Log an action to audit_logs table
 */
function auditLog($action, $tableName = null, $recordId = null, $details = null) {
    $pdo = getDBConnection();
    $userId = $_SESSION['user_id'] ?? null;
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';

    $stmt = $pdo->prepare(
        'INSERT INTO audit_logs (user_id, action, table_name, record_id, details, ip_address)
         VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([$userId, $action, $tableName, $recordId, $details, $ip]);
}

/**
 * ALGORITHM: Generate 12-digit Test ID
 * Format: [4 chars product code][2 revision][2 testing code][4 roll number]
 * Example: SG100101VT0001
 */
function generateTestId($productCode, $revisionNumber, $testingCode, $rollNumber) {
    // Take last 4 alphanumeric chars from product code, pad with zeros
    $codePart = strtoupper(preg_replace('/[^A-Z0-9]/i', '', $productCode));
    $codePart = str_pad(substr($codePart, -4), 4, '0', STR_PAD_LEFT);

    // Revision: 2 digits
    $revPart = str_pad(preg_replace('/\D/', '', $revisionNumber), 2, '0', STR_PAD_LEFT);
    $revPart = substr($revPart, -2);

    // Testing type code: 2 chars
    $testPart = strtoupper(str_pad(substr($testingCode, 0, 2), 2, '0', STR_PAD_LEFT));

    // Roll number: 4 digits
    $rollPart = str_pad((int)$rollNumber, 4, '0', STR_PAD_LEFT);

    return $codePart . $revPart . $testPart . $rollPart;
}

/**
 * Get next roll number for a product + testing type combination
 */
function getNextRollNumber($pdo, $productId, $testingTypeId) {
    $stmt = $pdo->prepare(
        'SELECT COALESCE(MAX(roll_number), 0) + 1 AS next_roll
         FROM testing_records
         WHERE product_id = ? AND testing_type_id = ?'
    );
    $stmt->execute([$productId, $testingTypeId]);
    $row = $stmt->fetch();
    return (int)$row['next_roll'];
}

/**
 * ALGORITHM: Update product status and record history
 */
function updateProductStatus($pdo, $productId, $newStatus, $reason = '', $userId = null) {
    // Get current status
    $stmt = $pdo->prepare('SELECT current_status FROM products WHERE product_id = ?');
    $stmt->execute([$productId]);
    $product = $stmt->fetch();

    if (!$product) {
        return false;
    }

    $oldStatus = $product['current_status'];

    if ($oldStatus === $newStatus) {
        return true; // No change needed
    }

    // Update product
    $stmt = $pdo->prepare('UPDATE products SET current_status = ? WHERE product_id = ?');
    $stmt->execute([$newStatus, $productId]);

    // Insert history record
    $stmt = $pdo->prepare(
        'INSERT INTO product_status_history (product_id, old_status, new_status, changed_by, change_reason)
         VALUES (?, ?, ?, ?, ?)'
    );
    $stmt->execute([$productId, $oldStatus, $newStatus, $userId, $reason]);

    auditLog('Status Changed', 'products', $productId, "$oldStatus -> $newStatus");
    return true;
}

/**
 * Check if user has required role(s)
 */
function hasRole($roles) {
    if (!is_array($roles)) {
        $roles = [$roles];
    }
    return isset($_SESSION['role']) && in_array($_SESSION['role'], $roles, true);
}

/**
 * Format date for display
 */
function formatDate($date) {
    if (empty($date)) return '-';
    return date('d M Y', strtotime($date));
}

/**
 * Build pagination data
 */
function paginate($totalRecords, $page, $perPage = 10) {
    $totalPages = max(1, (int)ceil($totalRecords / $perPage));
    $page = max(1, min($page, $totalPages));
    $offset = ($page - 1) * $perPage;
    return [
        'page'        => $page,
        'per_page'    => $perPage,
        'total'       => $totalRecords,
        'total_pages' => $totalPages,
        'offset'      => $offset
    ];
}

/**
 * Export array of rows to CSV (Excel-compatible)
 */
function exportCSV($filename, $headers, $rows) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    $output = fopen('php://output', 'w');
    fprintf($output, chr(0xEF) . chr(0xBB) . chr(0xBF)); // UTF-8 BOM for Excel
    fputcsv($output, $headers);
    foreach ($rows as $row) {
        fputcsv($output, $row);
    }
    fclose($output);
    exit;
}
