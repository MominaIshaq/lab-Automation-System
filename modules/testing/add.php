<?php
/**
 * TESTING MODULE - Add Testing Record
 * ALGORITHM: Testing Workflow - generate Test ID, assign engineer, update product status
 */
require_once __DIR__ . '/../../includes/init.php';
requireEngineerOrAdmin();

$pdo = getDBConnection();
$pageTitle = 'Add Testing Record';
$errors = [];

$products = $pdo->query('SELECT product_id, product_code, product_name, revision_number FROM products ORDER BY product_name')->fetchAll();
$types = $pdo->query('SELECT * FROM testing_types WHERE is_active=1')->fetchAll();
$departments = $pdo->query('SELECT * FROM testing_departments ORDER BY department_name')->fetchAll();
$engineers = $pdo->query('SELECT * FROM test_engineers WHERE is_active=1 ORDER BY engineer_name')->fetchAll();

$preselectedProduct = $_GET['product_id'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $productId = $_POST['product_id'] ?? '';
    $typeId = (int)($_POST['testing_type_id'] ?? 0);
    $deptId = (int)($_POST['department_id'] ?? 0);
    $engineerId = (int)($_POST['tested_by_engineer_id'] ?? 0);
    $testingDate = $_POST['testing_date'] ?? '';
    $result = $_POST['result'] ?? 'Pending';

    $errors = collectErrors([
        validateRequired($productId, 'Product'),
        $typeId < 1 ? 'Please select a testing type.' : null,
        $deptId < 1 ? 'Please select a department.' : null,
        $engineerId < 1 ? 'Who performed the test? Please select an engineer.' : null,
        validateDateNotFuture($testingDate, 'Testing Date'),
    ]);

    if (empty($errors)) {
        // Get product details for Test ID generation
        $stmt = $pdo->prepare('SELECT product_code, revision_number FROM products WHERE product_id = ?');
        $stmt->execute([$productId]);
        $product = $stmt->fetch();

        $stmt = $pdo->prepare('SELECT testing_code FROM testing_types WHERE testing_type_id = ?');
        $stmt->execute([$typeId]);
        $testType = $stmt->fetch();

        $rollNumber = getNextRollNumber($pdo, $productId, $typeId);
        $testId = generateTestId($product['product_code'], $product['revision_number'], $testType['testing_code'], $rollNumber);

        // Check duplicate Test ID
        $stmt = $pdo->prepare('SELECT test_id FROM testing_records WHERE test_id = ?');
        $stmt->execute([$testId]);
        if ($stmt->fetch()) {
            $errors[] = 'Generated Test ID already exists. Please try again.';
        } else {
            $pdo->beginTransaction();
            try {
                $stmt = $pdo->prepare(
                    'INSERT INTO testing_records (test_id, product_id, testing_type_id, department_id,
                     testing_date, result, tested_by_engineer_id, tested_by_user_id, roll_number)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $testId, $productId, $typeId, $deptId, $testingDate, $result,
                    $engineerId, $_SESSION['user_id'], $rollNumber
                ]);

                // Save remarks if provided
                $criteria = trim($_POST['testing_criteria'] ?? '');
                if ($criteria !== '' || trim($_POST['engineer_remarks'] ?? '') !== '') {
                    $stmt = $pdo->prepare(
                        'INSERT INTO test_remarks (test_id, testing_criteria, expected_output, actual_output,
                         result_analysis, engineer_remarks, additional_notes) VALUES (?,?,?,?,?,?,?)'
                    );
                    $stmt->execute([
                        $testId,
                        $_POST['testing_criteria'] ?? '',
                        $_POST['expected_output'] ?? '',
                        $_POST['actual_output'] ?? '',
                        $_POST['result_analysis'] ?? '',
                        $_POST['engineer_remarks'] ?? '',
                        $_POST['additional_notes'] ?? ''
                    ]);
                }

                // Update product status based on test workflow
                updateProductStatus($pdo, $productId, 'Under Testing', 'Test record created', $_SESSION['user_id']);

                if ($result === 'Passed') {
                    updateProductStatus($pdo, $productId, 'Passed', 'Test passed', $_SESSION['user_id']);
                } elseif ($result === 'Failed') {
                    updateProductStatus($pdo, $productId, 'Failed', 'Test failed', $_SESSION['user_id']);
                }

                $pdo->commit();
                auditLog('Test Record Created', 'testing_records', $testId);
                setFlash('success', "Test record created. Test ID: $testId");
                redirect('/modules/testing/view.php?id=' . urlencode($testId));
            } catch (Exception $e) {
                $pdo->rollBack();
                $errors[] = 'Failed to create test record.';
            }
        }
    }
}

require_once __DIR__ . '/../../includes/header.php';
include __DIR__ . '/_form.php';
require_once __DIR__ . '/../../includes/footer.php';
