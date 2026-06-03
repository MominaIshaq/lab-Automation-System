<?php
require_once __DIR__ . '/../../includes/init.php';
requireSupervisorOrAdmin();
$pdo = getDBConnection();
$pageTitle = 'Date-wise Report';

$dateFrom = $_GET['date_from'] ?? date('Y-m-01');
$dateTo = $_GET['date_to'] ?? date('Y-m-d');

$stmt = $pdo->prepare(
    "SELECT tr.test_id, tr.testing_date, tr.result, p.product_name, tt.type_name, te.engineer_name
     FROM testing_records tr
     JOIN products p ON tr.product_id = p.product_id
     JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
     LEFT JOIN test_engineers te ON tr.tested_by_engineer_id = te.engineer_id
     WHERE tr.testing_date BETWEEN ? AND ? ORDER BY tr.testing_date"
);
$stmt->execute([$dateFrom, $dateTo]);
$rows = $stmt->fetchAll();

$exportHeaders = ['Test ID','Date','Product','Test Type','Result','Engineer'];
$exportRows = array_map(fn($r)=>[$r['test_id'],$r['testing_date'],$r['product_name'],$r['type_name'],$r['result'],$r['engineer_name']??''], $rows);
$exportFilename = 'datewise_report.csv';
require_once __DIR__ . '/export_helper.php';
handleReportExport($exportFilename, $exportHeaders, $exportRows);

require_once __DIR__ . '/../../includes/header.php';
reportExportToolbar();
?>
<h2>Date-wise Report</h2>
<form method="GET" class="row g-2 mb-3 no-print">
    <div class="col-auto"><label>From</label><input type="date" name="date_from" class="form-control" value="<?= e($dateFrom) ?>"></div>
    <div class="col-auto"><label>To</label><input type="date" name="date_to" class="form-control" value="<?= e($dateTo) ?>"></div>
    <div class="col-auto align-self-end"><button class="btn btn-primary">Filter</button></div>
</form>
<div class="table-responsive"><table class="table table-bordered"><thead><tr>
<?php foreach ($exportHeaders as $h): ?><th><?= e($h) ?></th><?php endforeach; ?>
</tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= e($r['test_id']) ?></td><td><?= formatDate($r['testing_date']) ?></td><td><?= e($r['product_name']) ?></td>
<td><?= e($r['type_name']) ?></td><td><?= e($r['result']) ?></td><td><?= e($r['engineer_name']??'-') ?></td>
</tr><?php endforeach; ?>
</tbody></table></div>
<a href="index.php" class="btn btn-secondary no-print">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
