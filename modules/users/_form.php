<?php $u = $user ?? []; $isEdit = !empty($user); ?>
<div class="card"><div class="card-body">
    <?php if (!empty($errors)): ?><div class="alert alert-danger"><ul class="mb-0"><?php foreach ($errors as $e): ?><li><?= e($e) ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <form method="POST">
        <?php if (!$isEdit): ?>
        <div class="mb-3"><label>Username *</label><input type="text" name="username" class="form-control" required value="<?= e($_POST['username']??'') ?>"></div>
        <?php endif; ?>
        <div class="mb-3"><label>Full Name *</label><input type="text" name="full_name" class="form-control" required value="<?= e($u['full_name'] ?? $_POST['full_name'] ?? '') ?>"></div>
        <div class="mb-3"><label>Email</label><input type="email" name="email" class="form-control" value="<?= e($u['email'] ?? $_POST['email'] ?? '') ?>"></div>
        <div class="mb-3"><label>Role *</label>
            <select name="role" class="form-select" required>
                <?php foreach (USER_ROLES as $key => $label): ?>
                <option value="<?= e($key) ?>" <?= ($u['role']??$_POST['role']??'')===$key?'selected':'' ?>><?= e($label) ?></option>
                <?php endforeach; ?>
            </select></div>
        <div class="mb-3"><label>Password <?= $isEdit ? '(leave blank to keep)' : '*' ?></label>
            <input type="password" name="password" class="form-control" <?= $isEdit ? '' : 'required minlength="6"' ?>></div>
        <?php if ($isEdit): ?>
        <div class="mb-3 form-check"><input type="checkbox" name="is_active" class="form-check-input" id="active" <?= $u['is_active']?'checked':'' ?>><label for="active">Active</label></div>
        <?php endif; ?>
        <button type="submit" class="btn btn-primary">Save</button>
        <a href="index.php" class="btn btn-secondary">Cancel</a>
    </form>
</div></div>
