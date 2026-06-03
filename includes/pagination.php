<?php
/**
 * Reusable pagination component
 * Expects $pagination array from paginate() helper
 */
if (!empty($pagination) && $pagination['total_pages'] > 1):
    $baseUrl = strtok($_SERVER['REQUEST_URI'], '?');
    $query = $_GET;
?>
<nav>
    <ul class="pagination justify-content-center">
        <?php for ($i = 1; $i <= $pagination['total_pages']; $i++):
            $query['page'] = $i;
        ?>
        <li class="page-item <?= $i === $pagination['page'] ? 'active' : '' ?>">
            <a class="page-link" href="<?= e($baseUrl . '?' . http_build_query($query)) ?>"><?= $i ?></a>
        </li>
        <?php endfor; ?>
    </ul>
</nav>
<p class="text-center text-muted small">Showing page <?= $pagination['page'] ?> of <?= $pagination['total_pages'] ?> (<?= $pagination['total'] ?> records)</p>
<?php endif; ?>
