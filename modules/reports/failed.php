<?php
require_once __DIR__ . '/../../includes/init.php';
requireSupervisorOrAdmin();
$pdo = getDBConnection();
$pageTitle = 'Failed Products Report';

$rows = $pdo->query(
    "SELECT p.product_id, p.product_name, p.product_code, p.current_status,
     tr.test_id, tr.testing_date, tt.type_name, tr.result
     FROM products p
     LEFT JOIN testing_records tr ON p.product_id = tr.product_id AND tr.result = 'Failed'
     LEFT JOIN testing_types tt ON tr.testing_type_id = tt.testing_type_id
     WHERE p.current_status IN ('Failed', 'Sent For Re-Manufacturing') OR tr.result = 'Failed'
     ORDER BY p.product_id"
)->fetchAll();

$exportHeaders = ['Product ID','Product Name','Code','Status','Test ID','Test Type','Date','Result'];
$exportRows = array_map(fn($r)=>[$r['product_id'],$r['product_name'],$r['product_code'],$r['current_status'],$r['test_id']??'-',$r['type_name']??'-',$r['testing_date']??'-',$r['result']??'-'], $rows);
$exportFilename = 'failed_products.csv';
require_once __DIR__ . '/export_helper.php';
handleReportExport($exportFilename, $exportHeaders, $exportRows);

require_once __DIR__ . '/../../includes/header.php';
reportExportToolbar();
?>
<h2>Failed Products Report</h2>
<div class="table-responsive"><table class="table table-bordered"><thead><tr>
<?php foreach ($exportHeaders as $h): ?><th><?= e($h) ?></th><?php endforeach; ?>
</tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<?php foreach ([$r['product_id'],$r['product_name'],$r['product_code'],$r['current_status'],$r['test_id']??'-',$r['type_name']??'-',$r['testing_date']?formatDate($r['testing_date']):'-',$r['result']??'-'] as $c): ?>
<td><?= e($c) ?></td><?php endforeach; ?>
</tr><?php endforeach; ?>
</tbody></table></div>
<a href="index.php" class="btn btn-secondary no-print">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
