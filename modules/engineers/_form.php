<?php $eng = $engineer ?? []; ?>
<div class="card"><div class="card-body">
    <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="POST">
        <div class="mb-3"><label class="form-label">Engineer Name *</label>
            <input type="text" name="engineer_name" class="form-control" required value="<?= e($eng['engineer_name'] ?? $_POST['engineer_name'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Employee ID *</label>
            <input type="text" name="employee_id" class="form-control" required value="<?= e($eng['employee_id'] ?? $_POST['employee_id'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Contact Phone</label>
            <input type="text" name="contact_phone" class="form-control" value="<?= e($eng['contact_phone'] ?? $_POST['contact_phone'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Contact Email</label>
            <input type="email" name="contact_email" class="form-control" value="<?= e($eng['contact_email'] ?? $_POST['contact_email'] ?? '') ?>"></div>
        <div class="mb-3"><label class="form-label">Department</label>
            <select name="department_id" class="form-select">
                <option value="">Select Department</option>
                <?php foreach ($departments as $d): ?>
                <option value="<?= $d['department_id'] ?>" <?= ($eng['department_id'] ?? '') == $d['department_id'] ? 'selected' : '' ?>><?= e($d['department_name']) ?></option>
                <?php endforeach; ?>
            </select></div>
        <?php if (!empty($engineer)): ?>
        <div class="mb-3 form-check"><input type="checkbox" name="is_active" class="form-check-input" id="active" <?= $eng['is_active'] ? 'checked' : '' ?>><label for="active">Active</label></div>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>
