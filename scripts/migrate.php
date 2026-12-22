<?php
declare(strict_types=1);
// scripts/migrate.php
$root = dirname(__DIR__);
require $root . '/src/Core/helpers.php';
spl_autoload_register(function (string $class) use ($root) {
    $prefix = 'App\\';
    $baseDir = $root . '/src/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});
App\Core\Config::load($root);
$pdo = App\Core\Database::pdo();
$pdo->exec("CREATE TABLE IF NOT EXISTS migrations (id SERIAL PRIMARY KEY, filename VARCHAR(255) NOT NULL UNIQUE, executed_at TIMESTAMP NOT NULL DEFAULT NOW())");
$dir = $root . '/database/migrations';
$files = glob($dir . '/*.sql');
sort($files);
$done = $pdo->query('SELECT filename FROM migrations')->fetchAll(PDO::FETCH_COLUMN) ?: [];
$count = 0;
foreach ($files as $file) {
    $name = basename($file);
    if (in_array($name, $done, true)) continue;
    $sql = file_get_contents($file);
    if ($sql === false) throw new RuntimeException("Cannot read $name");
    $pdo->beginTransaction();
    try {
        $pdo->exec($sql);
        $stmt = $pdo->prepare('INSERT INTO migrations (filename, executed_at) VALUES (:f, NOW())');
        $stmt->execute(['f' => $name]);
        $pdo->commit();
        echo "Migrated: $name\n";
        $count++;
    } catch (Throwable $e) {
        $pdo->rollBack();
        echo "FAILED: $name\n" . $e->getMessage() . "\n";
        exit(1);
    }
}
echo "Migrations complete. New: $count\n";
