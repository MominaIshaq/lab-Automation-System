<?php
require_once __DIR__ . '/../../includes/init.php';
requireSupervisorOrAdmin();
$pdo = getDBConnection();
$pageTitle = 'Product Testing History';

$productId = trim($_GET['product_id'] ?? '');
$sql = "SELECT tr.test_id, tr.testing_date, tr.result, p.product_id, p.product_name,
        tt.type_name, td.department_name, te.engineer_name
        FROM testing_records tr
        JOIN products p ON tr.product_id = p.product_id
        JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
        JOIN testing_departments td ON tr.department_id = td.department_id
        LEFT JOIN test_engineers te ON tr.tested_by_engineer_id = te.engineer_id";
$params = [];
if ($productId) { $sql .= ' WHERE p.product_id LIKE ?'; $params[] = "%$productId%"; }
$sql .= ' ORDER BY tr.testing_date DESC';
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();

$exportHeaders = ['Test ID','Product ID','Product Name','Test Type','Department','Date','Result','Engineer'];
$exportRows = array_map(fn($r)=>[$r['test_id'],$r['product_id'],$r['product_name'],$r['type_name'],$r['department_name'],$r['testing_date'],$r['result'],$r['engineer_name']??''], $rows);
$exportFilename = 'product_testing_history.csv';
require_once __DIR__ . '/export_helper.php';
handleReportExport($exportFilename, $exportHeaders, $exportRows);

require_once __DIR__ . '/../../includes/header.php';
reportExportToolbar();
?>
<h2>Product Testing History</h2>
<form method="GET" class="row g-2 mb-3 no-print">
    <div class="col-auto"><input type="text" name="product_id" class="form-control" placeholder="Product ID" value="<?= e($productId) ?>"></div>
    <div class="col-auto"><button class="btn btn-primary">Filter</button></div>
</form>
<div class="table-responsive">
<table class="table table-bordered"><thead><tr>
<?php foreach ($exportHeaders as $h): ?><th><?= e($h) ?></th><?php endforeach; ?>
</tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= e($r['test_id']) ?></td><td><?= e($r['product_id']) ?></td><td><?= e($r['product_name']) ?></td>
<td><?= e($r['type_name']) ?></td><td><?= e($r['department_name']) ?></td><td><?= formatDate($r['testing_date']) ?></td>
<td><?= e($r['result']) ?></td><td><?= e($r['engineer_name']??'-') ?></td>
</tr><?php endforeach; ?>
</tbody></table></div>
<a href="index.php" class="btn btn-secondary no-print">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
