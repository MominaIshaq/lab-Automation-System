<?php
require_once __DIR__ . '/../../includes/init.php';
requireAdmin();
$pdo = getDBConnection();
$pageTitle = 'Product Categories';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add'])) {
    $name = trim($_POST['category_name'] ?? '');
    if ($name) {
        try {
            $pdo->prepare('INSERT INTO product_categories (category_name, description) VALUES (?,?)')->execute([$name, $_POST['description']??'']);
            setFlash('success', 'Category added.');
        } catch (PDOException $e) { setFlash('danger', 'Category already exists.'); }
    }
    redirect('/modules/categories/index.php');
}

$categories = $pdo->query('SELECT * FROM product_categories ORDER BY category_name')->fetchAll();
require_once __DIR__ . '/../../includes/header.php';
?>

<h2 class="mb-4">Product Categories</h2>
<div class="row">
    <div class="col-md-4">
        <div class="card mb-4"><div class="card-header">Add Category</div><div class="card-body">
            <form method="POST">
                <input type="hidden" name="add" value="1">
                <div class="mb-3"><label>Name *</label><input type="text" name="category_name" class="form-control" required></div>
                <div class="mb-3"><label>Description</label><textarea name="description" class="form-control" rows="2"></textarea></div>
                <button type="submit" class="btn btn-primary">Add</button>
            </form>
        </div></div>
    </div>
    <div class="col-md-8">
        <div class="table-responsive"><table class="table table-hover">
            <thead><tr><th>Name</th><th>Description</th><th>Actions</th></tr></thead>
            <tbody>
                <?php foreach ($categories as $c): ?>
                <tr>
                    <td><?= e($c['category_name']) ?></td>
                    <td><?= e($c['description'] ?? '-') ?></td>
                    <td><a href="delete.php?id=<?= $c['category_id'] ?>" class="btn btn-sm btn-danger" data-confirm-delete>Delete</a></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table></div>
    </div>
</div>
<?php require_once __DIR__ . '/../../includes/footer.php'; ?>
