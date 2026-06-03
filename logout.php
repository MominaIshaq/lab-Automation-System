<?php
/**
 * LAB AUTOMATION SYSTEM - Logout
 * Destroys session and redirects to login.
 */
require_once __DIR__ . '/includes/init.php';
logoutUser();
redirect('/index.php');
