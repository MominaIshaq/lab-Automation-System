<?php
/**
 * LAB AUTOMATION SYSTEM - Database Connection
 * Uses PDO for secure database access (prevents SQL injection).
 */

// Database connection settings for XAMPP default setup
define('DB_HOST', 'localhost');
define('DB_NAME', 'lab_automation_db');
define('DB_USER', 'root');
define('DB_PASS', ''); // Default XAMPP has empty password

/**
 * Get PDO database connection (singleton pattern - one connection per request)
 * @return PDO
 */
function getDBConnection() {
    static $pdo = null;

    if ($pdo === null) {
        try {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false, // Real prepared statements
            ]);
        } catch (PDOException $e) {
            die('Database connection failed. Please import database/lab_automation.sql in phpMyAdmin.');
        }
    }

    return $pdo;
}
