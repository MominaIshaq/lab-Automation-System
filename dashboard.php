<?php
/**
 * LAB AUTOMATION SYSTEM - Admin Dashboard
 * Shows statistics, charts, and key metrics.
 */
require_once __DIR__ . '/includes/init.php';
requireLogin();

$pdo = getDBConnection();
$pageTitle = 'Dashboard';

// Fetch dashboard statistics using simple COUNT queries
$stats = [
    'total_products' => $pdo->query('SELECT COUNT(*) FROM products')->fetchColumn(),
    'total_tests'    => $pdo->query('SELECT COUNT(*) FROM testing_records')->fetchColumn(),
    'passed_tests'   => $pdo->query("SELECT COUNT(*) FROM testing_records WHERE result = 'Passed'")->fetchColumn(),
    'failed_tests'   => $pdo->query("SELECT COUNT(*) FROM testing_records WHERE result = 'Failed'")->fetchColumn(),
    'pending_tests'  => $pdo->query("SELECT COUNT(*) FROM testing_records WHERE result = 'Pending'")->fetchColumn(),
    'sent_cpri'      => $pdo->query("SELECT COUNT(*) FROM products WHERE current_status = 'Sent To CPRI'")->fetchColumn(),
    'released'       => $pdo->query("SELECT COUNT(*) FROM products WHERE current_status = 'Released To Market'")->fetchColumn(),
];

// Chart data: tests by result
$chartResults = $pdo->query(
    "SELECT result, COUNT(*) as cnt FROM testing_records GROUP BY result"
)->fetchAll(PDO::FETCH_KEY_PAIR);

// Chart data: products by status
$chartStatus = $pdo->query(
    "SELECT current_status, COUNT(*) as cnt FROM products GROUP BY current_status"
)->fetchAll(PDO::FETCH_KEY_PAIR);

// Recent testing activity
$recentTests = $pdo->query(
    "SELECT tr.test_id, tr.testing_date, tr.result, p.product_name, tt.type_name
     FROM testing_records tr
     JOIN products p ON tr.product_id = p.product_id
     JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
     ORDER BY tr.created_at DESC LIMIT 5"
)->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<h2 class="mb-4"><i class="bi bi-speedometer2"></i> Dashboard</h2>

<!-- Statistics Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card bg-primary text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Total Products</h6>
                    <h2 class="mb-0"><?= (int)$stats['total_products'] ?></h2>
                </div>
                <i class="bi bi-box stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card bg-info text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Total Tests</h6>
                    <h2 class="mb-0"><?= (int)$stats['total_tests'] ?></h2>
                </div>
                <i class="bi bi-clipboard-check stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card bg-success text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Passed Tests</h6>
                    <h2 class="mb-0"><?= (int)$stats['passed_tests'] ?></h2>
                </div>
                <i class="bi bi-check-circle stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card bg-danger text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Failed Tests</h6>
                    <h2 class="mb-0"><?= (int)$stats['failed_tests'] ?></h2>
                </div>
                <i class="bi bi-x-circle stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card bg-warning text-dark">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Pending Tests</h6>
                    <h2 class="mb-0"><?= (int)$stats['pending_tests'] ?></h2>
                </div>
                <i class="bi bi-hourglass stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card bg-secondary text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Sent To CPRI</h6>
                    <h2 class="mb-0"><?= (int)$stats['sent_cpri'] ?></h2>
                </div>
                <i class="bi bi-send stat-icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3 col-sm-6">
        <div class="card stat-card bg-dark text-white">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0">Released</h6>
                    <h2 class="mb-0"><?= (int)$stats['released'] ?></h2>
                </div>
                <i class="bi bi-shop stat-icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- Charts Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Test Results Distribution</div>
            <div class="card-body">
                <canvas id="chartResults" height="200"></canvas>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">Product Status Distribution</div>
            <div class="card-body">
                <canvas id="chartStatus" height="200"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card">
    <div class="card-header">Recent Testing Activity</div>
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>Test ID</th>
                    <th>Product</th>
                    <th>Test Type</th>
                    <th>Date</th>
                    <th>Result</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($recentTests as $test): ?>
                <tr>
                    <td><a href="<?= BASE_URL ?>/modules/testing/view.php?id=<?= e($test['test_id']) ?>"><?= e($test['test_id']) ?></a></td>
                    <td><?= e($test['product_name']) ?></td>
                    <td><?= e($test['type_name']) ?></td>
                    <td><?= formatDate($test['testing_date']) ?></td>
                    <td>
                        <span class="badge bg-<?= $test['result'] === 'Passed' ? 'success' : ($test['result'] === 'Failed' ? 'danger' : 'warning') ?>">
                            <?= e($test['result']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (empty($recentTests)): ?>
                <tr><td colspan="5" class="text-center text-muted">No tests yet</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php
$pageScripts = '<script>
const chartResults = ' . json_encode($chartResults) . ';
const chartStatus = ' . json_encode($chartStatus) . ';

new Chart(document.getElementById("chartResults"), {
    type: "doughnut",
    data: {
        labels: Object.keys(chartResults),
        datasets: [{ data: Object.values(chartResults), backgroundColor: ["#198754","#dc3545","#ffc107"] }]
    }
});
new Chart(document.getElementById("chartStatus"), {
    type: "bar",
    data: {
        labels: Object.keys(chartStatus),
        datasets: [{ label: "Products", data: Object.values(chartStatus), backgroundColor: "#0d6efd" }]
    },
    options: { scales: { x: { ticks: { maxRotation: 45, minRotation: 45 } } } }
});
</script>';
require_once __DIR__ . '/includes/footer.php';
