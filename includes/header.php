<?php
/**
 * LAB AUTOMATION SYSTEM - Common Page Header
 * Includes navigation sidebar based on user role.
 */
$currentPage = basename($_SERVER['PHP_SELF']);
$role = $_SESSION['role'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle ?? APP_NAME) ?> - <?= e(APP_NAME) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="<?= BASE_URL ?>/assets/css/style.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
</head>
<body>
<div class="wrapper d-flex">
    <!-- Sidebar Navigation -->
    <nav class="sidebar bg-dark text-white p-3">
        <h5 class="text-center mb-4"><i class="bi bi-lightning-charge"></i> Lab System</h5>
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link text-white <?= $currentPage === 'dashboard.php' ? 'active' : '' ?>" href="<?= BASE_URL ?>/dashboard.php">
                    <i class="bi bi-speedometer2"></i> Dashboard
                </a>
            </li>
            <?php if (hasRole(['admin', 'engineer'])): ?>
            <li class="nav-item">
                <a class="nav-link text-white <?= strpos($currentPage, 'product') !== false ? 'active' : '' ?>" href="<?= BASE_URL ?>/modules/products/index.php">
                    <i class="bi bi-box"></i> Products
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/testing_types/index.php">
                    <i class="bi bi-clipboard-check"></i> Testing Types
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/testing/index.php">
                    <i class="bi bi-file-earmark-medical"></i> Testing Records
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/engineers/index.php">
                    <i class="bi bi-person-badge"></i> Engineers
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasRole(['admin', 'supervisor'])): ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/reports/index.php">
                    <i class="bi bi-bar-chart"></i> Reports
                </a>
            </li>
            <?php endif; ?>
            <?php if (hasRole(['admin', 'supervisor'])): ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/products/index.php">
                    <i class="bi bi-eye"></i> View Products
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/search/index.php">
                    <i class="bi bi-search"></i> Search
                </a>
            </li>
            <?php if (hasRole('admin')): ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/users/index.php">
                    <i class="bi bi-people"></i> User Management
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/categories/index.php">
                    <i class="bi bi-tags"></i> Categories
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/modules/departments/index.php">
                    <i class="bi bi-building"></i> Departments
                </a>
            </li>
            <?php endif; ?>
            <li class="nav-item">
                <a class="nav-link text-white" href="<?= BASE_URL ?>/settings.php">
                    <i class="bi bi-gear"></i> Settings
                </a>
            </li>
            <li class="nav-item mt-3">
                <a class="nav-link text-danger" href="<?= BASE_URL ?>/logout.php">
                    <i class="bi bi-box-arrow-right"></i> Logout
                </a>
            </li>
        </ul>
        <div class="mt-4 small text-muted">
            <p class="mb-0"><?= e($_SESSION['full_name'] ?? '') ?></p>
            <p class="mb-0"><?= e(USER_ROLES[$role] ?? $role) ?></p>
        </div>
    </nav>

    <!-- Main Content Area -->
    <main class="main-content flex-grow-1 p-4">
        <?php $flash = getFlash(); if ($flash): ?>
        <div class="alert alert-<?= e($flash['type']) ?> alert-dismissible fade show">
            <?= e($flash['message']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php endif; ?>
