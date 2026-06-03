<?php
/**
 * LAB AUTOMATION SYSTEM - Main Configuration File
 * This file holds application-wide settings and constants.
 */

// Start session if not already started (needed for login)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Application name shown in browser title and headers
define('APP_NAME', 'Lab Automation System');

// Base URL path - adjust if project folder name changes
define('BASE_URL', '/E-project');

// Full path to project root on server
define('ROOT_PATH', dirname(__DIR__));

// Timezone for date displays
date_default_timezone_set('Asia/Kolkata');

// Product status list - used across the application
define('PRODUCT_STATUSES', [
    'Manufactured',
    'Under Testing',
    'Passed',
    'Failed',
    'Sent For Re-Manufacturing',
    'Sent To CPRI',
    'Approved By CPRI',
    'Released To Market'
]);

// Test result options
define('TEST_RESULTS', ['Passed', 'Failed', 'Pending']);

// User roles and their display names
define('USER_ROLES', [
    'admin'      => 'Administrator',
    'engineer'   => 'Testing Engineer',
    'supervisor' => 'Supervisor'
]);
