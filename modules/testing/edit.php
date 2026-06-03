<?php
/**
 * TESTING MODULE - Edit Testing Record and Remarks
 */
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$testId = $_GET['id'] ?? '';
$errors = [];
$pageTitle = 'Edit Testing Record';

$stmt = $pdo->prepare('SELECT * FROM testing_records WHERE test_id = ?');
$stmt->execute([$testId]);
$record = $stmt->fetch();

if (!$record) {
    setFlash('danger', 'Test record not found.');
    redirect('/modules/testing/index.php');
}

$stmt = $pdo->prepare('SELECT * FROM test_remarks WHERE test_id = ?');
$stmt->execute([$testId]);
$remarks = $stmt->fetch() ?: [];

$products = $pdo->query('SELECT product_id, product_code, product_name, revision_number FROM products')->fetchAll();
$types = $pdo->query('SELECT * FROM testing_types')->fetchAll();
$departments = $pdo->query('SELECT * FROM testing_departments')->fetchAll();
$engineers = $pdo->query('SELECT * FROM test_engineers WHERE is_active=1')->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $deptId = (int)($_POST['department_id'] ?? 0);
    $engineerId = (int)($_POST['tested_by_engineer_id'] ?? 0);
    $testingDate = $_POST['testing_date'] ?? '';
    $result = $_POST['result'] ?? 'Pending';

    $errors = collectErrors([
        $deptId < 1 ? 'Please select a department.' : null,
        $engineerId < 1 ? 'Who performed the test? Please select an engineer.' : null,
        validateDateNotFuture($testingDate, 'Testing Date'),
    ]);

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'UPDATE testing_records SET department_id=?, testing_date=?, result=?,
             tested_by_engineer_id=? WHERE test_id=?'
        );
        $stmt->execute([$deptId, $testingDate, $result, $engineerId, $testId]);

        // Upsert remarks
        $stmt = $pdo->prepare('SELECT remark_id FROM test_remarks WHERE test_id = ?');
        $stmt->execute([$testId]);
        if ($stmt->fetch()) {
            $stmt = $pdo->prepare(
                'UPDATE test_remarks SET testing_criteria=?, expected_output=?, actual_output=?,
                 result_analysis=?, engineer_remarks=?, additional_notes=? WHERE test_id=?'
            );
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO test_remarks (testing_criteria, expected_output, actual_output,
                 result_analysis, engineer_remarks, additional_notes, test_id) VALUES (?,?,?,?,?,?,?)'
            );
        }
        $stmt->execute([
            $_POST['testing_criteria'] ?? '', $_POST['expected_output'] ?? '',
            $_POST['actual_output'] ?? '', $_POST['result_analysis'] ?? '',
            $_POST['engineer_remarks'] ?? '', $_POST['additional_notes'] ?? '', $testId
        ]);

        // Update product status based on result
        if ($result === 'Passed') {
            updateProductStatus($pdo, $record['product_id'], 'Passed', 'Test passed (updated)', $_SESSION['user_id']);
        } elseif ($result === 'Failed') {
            updateProductStatus($pdo, $record['product_id'], 'Failed', 'Test failed (updated)', $_SESSION['user_id']);
        }

        auditLog('Test Record Updated', 'testing_records', $testId);
        setFlash('success', 'Test record updated.');
        redirect('/modules/testing/view.php?id=' . urlencode($testId));
    }
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
