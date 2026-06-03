<?php
/**
 * PRODUCTS MODULE - Shared form partial for add/edit
 */
$isEdit = !empty($product);
$formAction = $isEdit ? 'edit.php?id=' . e($product['product_id']) : 'add.php';
?>
<div class="card">
    <div class="card-body">
        <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul>
        </div>
        <?php endif; ?>

        <form method="POST" action="<?= $formAction ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product ID (10 digits) *</label>
                    <input type="text" name="product_id" class="form-control"
                           data-validate-product-id maxlength="10"
                           value="<?= e($product['product_id'] ?? $_POST['product_id'] ?? '') ?>"
                           <?= $isEdit ? 'readonly' : 'required' ?>>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product Code *</label>
                    <input type="text" name="product_code" class="form-control" required
                           value="<?= e($product['product_code'] ?? $_POST['product_code'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Product Name *</label>
                    <input type="text" name="product_name" class="form-control" required
                           value="<?= e($product['product_name'] ?? $_POST['product_name'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Revision Number *</label>
                    <input type="text" name="revision_number" class="form-control" required
                           value="<?= e($product['revision_number'] ?? $_POST['revision_number'] ?? '01') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Manufacturing Number *</label>
                    <input type="text" name="manufacturing_number" class="form-control" required
                           value="<?= e($product['manufacturing_number'] ?? $_POST['manufacturing_number'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Category *</label>
                    <select name="category_id" class="form-select" required>
                        <option value="">Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                        <option value="<?= $cat['category_id'] ?>"
                            <?= ($product['category_id'] ?? $_POST['category_id'] ?? '') == $cat['category_id'] ? 'selected' : '' ?>>
                            <?= e($cat['category_name']) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Manufacturing Date *</label>
                    <input type="date" name="manufacturing_date" class="form-control" required
                           value="<?= e($product['manufacturing_date'] ?? $_POST['manufacturing_date'] ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Current Status *</label>
                    <select name="current_status" class="form-select" required>
                        <?php foreach (PRODUCT_STATUSES as $status): ?>
                        <option value="<?= e($status) ?>"
                            <?= ($product['current_status'] ?? $_POST['current_status'] ?? 'Manufactured') === $status ? 'selected' : '' ?>>
                            <?= e($status) ?>
                        </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Update' : 'Save' ?> Product</button>
            <a href="index.php" class="btn btn-secondary">Cancel</a>
        </form>
    </div>
</div>
