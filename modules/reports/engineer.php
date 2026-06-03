<?php
require_once __DIR__ . '/../../includes/init.php';
requireSupervisorOrAdmin();
$pdo = getDBConnection();
$pageTitle = 'Engineer Report';

$rows = $pdo->query(
    "SELECT te.engineer_name, te.employee_id, td.department_name,
     COUNT(tr.test_id) as total_tests,
     SUM(tr.result='Passed') as passed, SUM(tr.result='Failed') as failed
     FROM test_engineers te
     LEFT JOIN testing_records tr ON te.engineer_id = tr.tested_by_engineer_id
     LEFT JOIN testing_departments td ON te.department_id = td.department_id
     GROUP BY te.engineer_id ORDER BY te.engineer_name"
)->fetchAll();

$exportHeaders = ['Engineer','Employee ID','Department','Total','Passed','Failed'];
$exportRows = array_map(fn($r)=>[$r['engineer_name'],$r['employee_id'],$r['department_name']??'-',$r['total_tests'],$r['passed'],$r['failed']], $rows);
$exportFilename = 'engineer_report.csv';
require_once __DIR__ . '/export_helper.php';
handleReportExport($exportFilename, $exportHeaders, $exportRows);

require_once __DIR__ . '/../../includes/header.php';
reportExportToolbar();
?>
<h2>Engineer Report</h2>
<div class="table-responsive"><table class="table table-bordered"><thead><tr>
<?php foreach ($exportHeaders as $h): ?><th><?= e($h) ?></th><?php endforeach; ?>
</tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= e($r['engineer_name']) ?></td><td><?= e($r['employee_id']) ?></td><td><?= e($r['department_name']??'-') ?></td>
<td><?= $r['total_tests'] ?></td><td><?= $r['passed'] ?></td><td><?= $r['failed'] ?></td>
</tr><?php endforeach; ?>
</tbody></table></div>
<a href="index.php" class="btn btn-secondary no-print">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
