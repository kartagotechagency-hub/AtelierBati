<?php
declare(strict_types=1);
$root = dirname(__DIR__);
$rii = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
$errors = 0;
foreach ($rii as $file) {
    if ($file->isDir()) continue;
    $path = $file->getPathname();
    if (pathinfo($path, PATHINFO_EXTENSION) !== 'php') continue;
    if (str_contains($path, DIRECTORY_SEPARATOR . 'vendor' . DIRECTORY_SEPARATOR)) continue;
    $out = []; $code = 0;
    exec('php -l ' . escapeshellarg($path), $out, $code);
    if ($code !== 0) { $errors++; echo implode("\n", $out) . "\n"; }
}
if ($errors === 0) { echo "PHP lint OK\n"; exit(0); }
echo "PHP lint failed: $errors file(s)\n"; exit(1);
