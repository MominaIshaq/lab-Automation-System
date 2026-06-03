<?php $isEdit = !empty($type); ?>
<div class="card"><div class="card-body">
    <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Type Name *</label>
            <input type="text" name="type_name" class="form-control" required value="<?= e($type['type_name'] ?? $_POST['type_name'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Testing Code (2 chars) *</label>
            <input type="text" name="testing_code" class="form-control" maxlength="2" required
                   value="<?= e($type['testing_code'] ?? $_POST['testing_code'] ?? '') ?>">
        </div>
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="3"><?= e($type['description'] ?? $_POST['description'] ?? '') ?></textarea>
        </div>
        <?php if ($isEdit): ?>
        <div class="mb-3 form-check">
            <input type="checkbox" name="is_active" class="form-check-input" id="active" <?= ($type['is_active'] ?? 1) ? 'checked' : '' ?>>
            <label class="form-check-label" for="active">Active</label>
        </div>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>
