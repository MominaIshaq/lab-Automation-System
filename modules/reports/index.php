<?php
/**
 * REPORTS MODULE - Report selection hub
 */
require_once __DIR__ . '/../../includes/init.php';
requireSupervisorOrAdmin();

$pageTitle = 'Reports';
require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-4"><i class="bi bi-bar-chart"></i> Reports</h2>

<div class="row g-3">
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5>Product Testing History</h5>
                <p class="text-muted">Full testing history for products</p>
                <a href="product_history.php" class="btn btn-primary btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5>Failed Products</h5>
                <p class="text-muted">Products and tests that failed</p>
                <a href="failed.php" class="btn btn-danger btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5>Passed Products</h5>
                <p class="text-muted">Successfully passed tests</p>
                <a href="passed.php" class="btn btn-success btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5>Department Reports</h5>
                <p class="text-muted">Tests grouped by department</p>
                <a href="department.php" class="btn btn-info btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5>Engineer Reports</h5>
                <p class="text-muted">Tests performed by engineers</p>
                <a href="engineer.php" class="btn btn-warning btn-sm">View Report</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card h-100">
            <div class="card-body">
                <h5>Date-wise Reports</h5>
                <p class="text-muted">Tests filtered by date range</p>
                <a href="datewise.php" class="btn btn-secondary btn-sm">View Report</a>
            </div>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
