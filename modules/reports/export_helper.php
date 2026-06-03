<?php
/**
 * REPORTS MODULE - Export helper (call BEFORE header.php)
 * Processes Excel export if requested via ?export=excel
 */
function handleReportExport($filename, $headers, $rows) {
    if (($_GET['export'] ?? '') === 'excel' && !empty($headers) && !empty($rows)) {
        exportCSV($filename, $headers, $rows);
    }
}

function reportExportToolbar() {
    $queryString = http_build_query(array_diff_key($_GET, ['export' => '']));
    ?>
    <div class="d-flex justify-content-end mb-3 no-print">
        <a href="?<?= e($queryString) ?>&export=excel" class="btn btn-success btn-sm"><i class="bi bi-file-earmark-excel"></i> Export Excel</a>
        <button onclick="window.print()" class="btn btn-danger btn-sm ms-2"><i class="bi bi-file-earmark-pdf"></i> Export PDF (Print)</button>
    </div>
    <?php
}
