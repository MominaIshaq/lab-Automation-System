<?php
require_once __DIR__ . '/../../includes/init.php';
requireSupervisorOrAdmin();
$pdo = getDBConnection();
$pageTitle = 'Department Report';

$rows = $pdo->query(
    "SELECT td.department_name, COUNT(tr.test_id) as total_tests,
     SUM(tr.result='Passed') as passed, SUM(tr.result='Failed') as failed, SUM(tr.result='Pending') as pending
     FROM testing_departments td
     LEFT JOIN testing_records tr ON td.department_id = tr.department_id
     GROUP BY td.department_id ORDER BY td.department_name"
)->fetchAll();

$exportHeaders = ['Department','Total Tests','Passed','Failed','Pending'];
$exportRows = array_map(fn($r)=>[$r['department_name'],$r['total_tests'],$r['passed'],$r['failed'],$r['pending']], $rows);
$exportFilename = 'department_report.csv';
require_once __DIR__ . '/export_helper.php';
handleReportExport($exportFilename, $exportHeaders, $exportRows);

require_once __DIR__ . '/../../includes/header.php';
reportExportToolbar();
?>
<h2>Department Report</h2>
<div class="table-responsive"><table class="table table-bordered"><thead><tr>
<?php foreach ($exportHeaders as $h): ?><th><?= e($h) ?></th><?php endforeach; ?>
</tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
<td><?= e($r['department_name']) ?></td><td><?= $r['total_tests'] ?></td>
<td><?= $r['passed'] ?></td><td><?= $r['failed'] ?></td><td><?= $r['pending'] ?></td>
</tr><?php endforeach; ?>
</tbody></table></div>
<a href="index.php" class="btn btn-secondary no-print">Back</a>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
