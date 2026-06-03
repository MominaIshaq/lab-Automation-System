<?php
/**
 * ADVANCED SEARCH MODULE
 * ALGORITHM: Search Process - build dynamic query with filters, sort, pagination
 */
require_once __DIR__ . '/../../includes/init.php';
requireLogin();

$pdo = getDBConnection();
$pageTitle = 'Advanced Search';

// Get filter values from URL/form
$filters = [
    'product_id'    => trim($_GET['product_id'] ?? ''),
    'test_id'       => trim($_GET['test_id'] ?? ''),
    'product_name'  => trim($_GET['product_name'] ?? ''),
    'product_code'  => trim($_GET['product_code'] ?? ''),
    'testing_type'  => (int)($_GET['testing_type'] ?? 0),
    'engineer_name' => trim($_GET['engineer_name'] ?? ''),
    'department'    => (int)($_GET['department'] ?? 0),
    'result'        => trim($_GET['result'] ?? ''),
    'status'        => trim($_GET['status'] ?? ''),
    'date_from'     => trim($_GET['date_from'] ?? ''),
    'date_to'       => trim($_GET['date_to'] ?? ''),
];
$sortBy = $_GET['sort'] ?? 'testing_date';
$sortDir = ($_GET['dir'] ?? 'DESC') === 'ASC' ? 'ASC' : 'DESC';
$page = max(1, (int)($_GET['page'] ?? 1));
$perPage = 15;

// Build dynamic WHERE clause safely with prepared statements
$where = ['1=1'];
$params = [];

if ($filters['product_id']) {
    $where[] = 'p.product_id LIKE ?';
    $params[] = '%' . $filters['product_id'] . '%';
}
if ($filters['test_id']) {
    $where[] = 'tr.test_id LIKE ?';
    $params[] = '%' . $filters['test_id'] . '%';
}
if ($filters['product_name']) {
    $where[] = 'p.product_name LIKE ?';
    $params[] = '%' . $filters['product_name'] . '%';
}
if ($filters['product_code']) {
    $where[] = 'p.product_code LIKE ?';
    $params[] = '%' . $filters['product_code'] . '%';
}
if ($filters['testing_type']) {
    $where[] = 'tr.testing_type_id = ?';
    $params[] = $filters['testing_type'];
}
if ($filters['engineer_name']) {
    $where[] = 'te.engineer_name LIKE ?';
    $params[] = '%' . $filters['engineer_name'] . '%';
}
if ($filters['department']) {
    $where[] = 'tr.department_id = ?';
    $params[] = $filters['department'];
}
if ($filters['result']) {
    $where[] = 'tr.result = ?';
    $params[] = $filters['result'];
}
if ($filters['status']) {
    $where[] = 'p.current_status = ?';
    $params[] = $filters['status'];
}
if ($filters['date_from']) {
    $where[] = 'tr.testing_date >= ?';
    $params[] = $filters['date_from'];
}
if ($filters['date_to']) {
    $where[] = 'tr.testing_date <= ?';
    $params[] = $filters['date_to'];
}

$whereSql = implode(' AND ', $where);
$allowedSort = ['testing_date', 'test_id', 'product_name', 'result'];
if (!in_array($sortBy, $allowedSort)) $sortBy = 'testing_date';

// Count total for pagination
$countSql = "SELECT COUNT(*) FROM testing_records tr
    JOIN products p ON tr.product_id = p.product_id
    JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
    JOIN testing_departments td ON tr.department_id = td.department_id
    LEFT JOIN test_engineers te ON tr.tested_by_engineer_id = te.engineer_id
    WHERE $whereSql";
$countStmt = $pdo->prepare($countSql);
$countStmt->execute($params);
$total = $countStmt->fetchColumn();
$pagination = paginate($total, $page, $perPage);

// Fetch results
$sql = "SELECT tr.*, p.product_name, p.product_code, p.current_status,
        tt.type_name, td.department_name, te.engineer_name
        FROM testing_records tr
        JOIN products p ON tr.product_id = p.product_id
        JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
        JOIN testing_departments td ON tr.department_id = td.department_id
        LEFT JOIN test_engineers te ON tr.tested_by_engineer_id = te.engineer_id
        WHERE $whereSql
        ORDER BY $sortBy $sortDir
        LIMIT {$pagination['per_page']} OFFSET {$pagination['offset']}";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$results = $stmt->fetchAll();

$types = $pdo->query('SELECT * FROM testing_types')->fetchAll();
$departments = $pdo->query('SELECT * FROM testing_departments')->fetchAll();

require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-4"><i class="bi bi-search"></i> Advanced Search</h2>

<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3"><label class="form-label">Product ID</label>
                <input type="text" name="product_id" class="form-control" value="<?= e($filters['product_id']) ?>"></div>
            <div class="col-md-3"><label class="form-label">Test ID</label>
                <input type="text" name="test_id" class="form-control" value="<?= e($filters['test_id']) ?>"></div>
            <div class="col-md-3"><label class="form-label">Product Name</label>
                <input type="text" name="product_name" class="form-control" value="<?= e($filters['product_name']) ?>"></div>
            <div class="col-md-3"><label class="form-label">Product Code</label>
                <input type="text" name="product_code" class="form-control" value="<?= e($filters['product_code']) ?>"></div>
            <div class="col-md-3"><label class="form-label">Testing Type</label>
                <select name="testing_type" class="form-select">
                    <option value="">All</option>
                    <?php foreach ($types as $t): ?>
                    <option value="<?= $t['testing_type_id'] ?>" <?= $filters['testing_type']==$t['testing_type_id']?'selected':'' ?>><?= e($t['type_name']) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div class="col-md-3"><label class="form-label">Engineer Name</label>
                <input type="text" name="engineer_name" class="form-control" value="<?= e($filters['engineer_name']) ?>"></div>
            <div class="col-md-3"><label class="form-label">Department</label>
                <select name="department" class="form-select">
                    <option value="">All</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['department_id'] ?>" <?= $filters['department']==$d['department_id']?'selected':'' ?>><?= e($d['department_name']) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div class="col-md-3"><label class="form-label">Result</label>
                <select name="result" class="form-select">
                    <option value="">All</option>
                    <?php foreach (TEST_RESULTS as $r): ?>
                    <option value="<?= e($r) ?>" <?= $filters['result']===$r?'selected':'' ?>><?= e($r) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div class="col-md-3"><label class="form-label">Product Status</label>
                <select name="status" class="form-select">
                    <option value="">All</option>
                    <?php foreach (PRODUCT_STATUSES as $s): ?>
                    <option value="<?= e($s) ?>" <?= $filters['status']===$s?'selected':'' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select></div>
            <div class="col-md-3"><label class="form-label">Date From</label>
                <input type="date" name="date_from" class="form-control" value="<?= e($filters['date_from']) ?>"></div>
            <div class="col-md-3"><label class="form-label">Date To</label>
                <input type="date" name="date_to" class="form-control" value="<?= e($filters['date_to']) ?>"></div>
            <div class="col-md-3"><label class="form-label">Sort By</label>
                <select name="sort" class="form-select">
                    <option value="testing_date" <?= $sortBy==='testing_date'?'selected':'' ?>>Testing Date</option>
                    <option value="test_id" <?= $sortBy==='test_id'?'selected':'' ?>>Test ID</option>
                    <option value="product_name" <?= $sortBy==='product_name'?'selected':'' ?>>Product Name</option>
                    <option value="result" <?= $sortBy==='result'?'selected':'' ?>>Result</option>
                </select></div>
            <div class="col-md-3"><label class="form-label">Direction</label>
                <select name="dir" class="form-select">
                    <option value="DESC" <?= $sortDir==='DESC'?'selected':'' ?>>Descending</option>
                    <option value="ASC" <?= $sortDir==='ASC'?'selected':'' ?>>Ascending</option>
                </select></div>
            <div class="col-12">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search"></i> Search</button>
                <a href="index.php" class="btn btn-secondary">Clear</a>
            </div>
        </form>
    </div>
</div>

<p class="text-muted"><?= (int)$total ?> result(s) found</p>

<div class="table-responsive">
    <table class="table table-hover">
        <thead>
            <tr><th>Test ID</th><th>Product</th><th>Type</th><th>Department</th><th>Engineer</th><th>Date</th><th>Result</th><th>Status</th></tr>
        </thead>
        <tbody>
            <?php foreach ($results as $r): ?>
            <tr>
                <td><a href="<?= BASE_URL ?>/modules/testing/view.php?id=<?= e($r['test_id']) ?>"><?= e($r['test_id']) ?></a></td>
                <td><?= e($r['product_name']) ?></td>
                <td><?= e($r['type_name']) ?></td>
                <td><?= e($r['department_name']) ?></td>
                <td><?= e($r['engineer_name'] ?? '-') ?></td>
                <td><?= formatDate($r['testing_date']) ?></td>
                <td><?= e($r['result']) ?></td>
                <td><?= e($r['current_status']) ?></td>
            </tr>
            <?php endforeach; ?>
            <?php if (empty($results)): ?>
            <tr><td colspan="8" class="text-center text-muted">No records found</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php include __DIR__ . '/../../includes/pagination.php'; ?>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
