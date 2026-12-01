<?php
/**
 * Creates/updates database tables and loads initial content (safe to re-run).
 * Use on Cloudways after uploading: php scripts/migrate.php
 * (Locally, Docker runs database/schema.sql and seed.sql automatically on first start.)
 */
declare(strict_types=1);
require dirname(__DIR__) . '/app/bootstrap.php';

foreach (['schema.sql', 'seed.sql'] as $file) {
    // Drop full-line comments, then split on semicolons at line ends (no procedures in our SQL)
    $sql = preg_replace('/^\s*--.*$/m', '', file_get_contents(BASE_PATH . '/database/' . $file));
    $n = 0;
    foreach (preg_split('/;\s*(\n|$)/', $sql) as $stmt) {
        if (trim($stmt) === '') {
            continue;
        }
        DB::pdo()->exec($stmt);
        $n++;
    }
    echo "$file: $n statements OK\n";
}
