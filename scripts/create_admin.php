<?php
declare(strict_types=1);
// scripts/create_admin.php
$root = dirname(__DIR__);
require $root . '/src/Core/helpers.php';
spl_autoload_register(function (string $class) use ($root) {
    $prefix = 'App\\'; $baseDir = $root . '/src/';
    if (strncmp($prefix, $class, strlen($prefix)) !== 0) return;
    $relative = substr($class, strlen($prefix));
    $file = $baseDir . str_replace('\\', '/', $relative) . '.php';
    if (is_file($file)) require $file;
});
App\Core\Config::load($root);
$name = $argv[1] ?? 'Administrateur';
$email = strtolower($argv[2] ?? (App\Core\Config::get('ADMIN_SEED_EMAIL','admin@atelierbati.fr')));
$pass = $argv[3] ?? (App\Core\Config::get('ADMIN_SEED_PASSWORD','Admin@2026!'));
$pdo = App\Core\Database::pdo();
$role = $pdo->query("SELECT id FROM roles WHERE name='admin' LIMIT 1")->fetch();
if (!$role) { echo "Admin role missing. Run seed first.\n"; exit(1); }
$exists = $pdo->prepare('SELECT id FROM users WHERE email=:e'); $exists->execute(['e'=>$email]); $u=$exists->fetch();
if ($u) {
    $pdo->prepare('UPDATE users SET name=:n, password_hash=:p, role_id=:r, is_active=true, updated_at=NOW() WHERE id=:id')->execute(['n'=>$name,'p'=>password_hash($pass,PASSWORD_DEFAULT),'r'=>$role['id'],'id'=>$u['id']]);
    echo "Admin updated: $email\n";
} else {
    $pdo->prepare('INSERT INTO users (role_id,name,email,password_hash,is_active,created_at,updated_at) VALUES (:r,:n,:e,:p,true,NOW(),NOW())')->execute(['r'=>$role['id'],'n'=>$name,'e'=>$email,'p'=>password_hash($pass,PASSWORD_DEFAULT)]);
    echo "Admin created: $email\n";
}
