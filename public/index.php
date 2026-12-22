<?php
declare(strict_types=1);

$root = dirname(__DIR__);

require_once $root . '/src/Core/helpers.php';

spl_autoload_register(function (string $class) use ($root) {
    $prefix = 'App\\';
    $baseDir = $root . '/src/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});

// If composer autoload exists, load it too (for PHPUnit/dev deps)
$composer = $root . '/vendor/autoload.php';
if (is_file($composer)) {
    require_once $composer;
}

$app = new \App\Core\App($root);
$app->run();
