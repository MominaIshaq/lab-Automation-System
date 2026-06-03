<?php
require_once __DIR__ . '/../../includes/init.php';
requireSupervisorOrAdmin();
$pdo = getDBConnection();
$pageTitle = 'Passed Products Report';

$rows = $pdo->query(
    "SELECT tr.test_id, p.product_id, p.product_name, tt.type_name, tr.testing_date, te.engineer_name
     FROM testing_records tr
     JOIN products p ON tr.product_id = p.product_id
     JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
     LEFT JOIN test_engineers te ON tr.tested_by_engineer_id = te.engineer_id
     WHERE tr.result = 'Passed' ORDER BY tr.testing_date DESC"
)->fetchAll();

$exportHeaders = ['Test ID','Product ID','Product Name','Test Type','Date','Engineer'];
$exportRows = array_map(fn($r)=>[$r['test_id'],$r['product_id'],$r['product_name'],$r['type_name'],$r['testing_date'],$r['engineer_name']??''], $rows);
$exportFilename = 'passed_products.csv';
require_once __DIR__ . '/export_helper.php';
handleReportExport($exportFilename, $exportHeaders, $exportRows);

require_once __DIR__ . '/../../includes/header.php';
reportExportToolbar();
?>
<h2>Passed Products Report</h2>
<div class="table-responsive"><table class="table table-bordered"><thead><tr>
<?php foreach ($exportHeaders as $h): ?><th><?= e($h) ?></th><?php endforeach; ?>
</tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= e($r['test_id']) ?></td><td><?= e($r['product_id']) ?></td><td><?= e($r['product_name']) ?></td>
<td><?= e($r['type_name']) ?></td><td><?= formatDate($r['testing_date']) ?></td><td><?= e($r['engineer_name']??'-') ?></td>
</tr><?php endforeach; ?>
</tbody></table></div>
<a href="index.php" class="btn btn-secondary no-print">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
