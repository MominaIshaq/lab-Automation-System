<?php $isEdit = !empty($record); ?>
<div class="card"><div class="card-body">
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <form method="POST">
        <h5 class="mb-3">Test Information</h5>
        <div class="row">
            <?php if ($isEdit): ?>
            <div class="col-md-6 mb-3">
                <label class="form-label">Test ID</label>
                <input type="text" class="form-control" readonly value="<?= e($record['test_id']) ?>">
            </div>
            <?php endif; ?>
            <div class="col-md-6 mb-3">
                <label class="form-label">Product *</label>
                <select name="product_id" class="form-select" required <?= $isEdit ? 'disabled' : '' ?>>
                    <option value="">Select Product</option>
                    <?php foreach ($products as $p): ?>
                    <option value="<?= e($p['product_id']) ?>"
                        <?= ($record['product_id'] ?? $preselectedProduct ?? $_POST['product_id'] ?? '') === $p['product_id'] ? 'selected' : '' ?>>
                        <?= e($p['product_id'] . ' - ' . $p['product_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
                <?php if ($isEdit): ?><input type="hidden" name="product_id" value="<?= e($record['product_id']) ?>"><?php endif; ?>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Testing Type *</label>
                <select name="testing_type_id" class="form-select" required <?= $isEdit ? 'disabled' : '' ?>>
                    <option value="">Select Type</option>
                    <?php foreach ($types as $t): ?>
                    <option value="<?= $t['testing_type_id'] ?>"
                        <?= ($record['testing_type_id'] ?? $_POST['testing_type_id'] ?? '') == $t['testing_type_id'] ? 'selected' : '' ?>>
                        <?= e($t['type_name']) ?> (<?= e($t['testing_code']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Testing Department *</label>
                <select name="department_id" class="form-select" required>
                    <option value="">Select Department</option>
                    <?php foreach ($departments as $d): ?>
                    <option value="<?= $d['department_id'] ?>"
                        <?= ($record['department_id'] ?? $_POST['department_id'] ?? '') == $d['department_id'] ? 'selected' : '' ?>>
                        <?= e($d['department_name']) ?>
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Who performed the test? (Engineer) *</label>
                <select name="tested_by_engineer_id" class="form-select" required>
                    <option value="">Select Engineer</option>
                    <?php foreach ($engineers as $eng): ?>
                    <option value="<?= $eng['engineer_id'] ?>"
                        <?= ($record['tested_by_engineer_id'] ?? $_POST['tested_by_engineer_id'] ?? '') == $eng['engineer_id'] ? 'selected' : '' ?>>
                        <?= e($eng['engineer_name']) ?> (<?= e($eng['employee_id']) ?>)
                    </option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Testing Date *</label>
                <input type="date" name="testing_date" class="form-control" required
                       value="<?= e($record['testing_date'] ?? $_POST['testing_date'] ?? date('Y-m-d')) ?>">
            </div>
            <div class="col-md-6 mb-3">
                <label class="form-label">Result *</label>
                <select name="result" class="form-select" required>
                    <?php foreach (TEST_RESULTS as $res): ?>
                    <option value="<?= e($res) ?>" <?= ($record['result'] ?? $_POST['result'] ?? 'Pending') === $res ? 'selected' : '' ?>><?= e($res) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <h5 class="mt-4 mb-3">Detailed Remarks</h5>
        <div class="mb-3">
            <label class="form-label">Testing Criteria</label>
            <textarea name="testing_criteria" class="form-control" rows="2"><?= e($remarks['testing_criteria'] ?? $_POST['testing_criteria'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Expected Output</label>
            <textarea name="expected_output" class="form-control" rows="2"><?= e($remarks['expected_output'] ?? $_POST['expected_output'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Actual Output</label>
            <textarea name="actual_output" class="form-control" rows="2"><?= e($remarks['actual_output'] ?? $_POST['actual_output'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Result Analysis</label>
            <textarea name="result_analysis" class="form-control" rows="2"><?= e($remarks['result_analysis'] ?? $_POST['result_analysis'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Engineer Remarks</label>
            <textarea name="engineer_remarks" class="form-control" rows="2"><?= e($remarks['engineer_remarks'] ?? $_POST['engineer_remarks'] ?? '') ?></textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Additional Notes</label>
            <textarea name="additional_notes" class="form-control" rows="2"><?= e($remarks['additional_notes'] ?? $_POST['additional_notes'] ?? '') ?></textarea>
        </div>

        <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update' : 'Create' ?> Test Record</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>
