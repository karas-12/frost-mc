<?php
// CLI: creates tables from database/schema.sql. Run once after setting DB_* env vars.
// Usage: php scripts/install.php
if (PHP_SAPI !== 'cli') { exit("CLI only\n"); }
define('ROOT', dirname(__DIR__));
$config = require ROOT . '/config/config.php';
$c = $config['db'];
$pdo = new PDO("mysql:host={$c['host']};dbname={$c['name']};charset={$c['charset']}", $c['user'], $c['pass'], [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
]);
$sql = file_get_contents(ROOT . '/database/schema.sql');
foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) {
    if ($stmt === '' || str_starts_with($stmt, '--')) continue;
    $pdo->exec($stmt);
}
echo "Schema installed.\n";
