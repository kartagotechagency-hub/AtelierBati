<?php
declare(strict_types=1);
// scripts/seed.php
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

echo "Seeding...\n";

// Roles
$pdo->exec("INSERT INTO roles (name, label) VALUES ('admin','Administrateur'),('manager','Gestionnaire') ON CONFLICT (name) DO NOTHING");
$roles = [];
foreach ($pdo->query('SELECT id,name FROM roles') as $r) $roles[$r['name']] = (int)$r['id'];

// Permissions
$perms = [
    ['*','Accès total'],
    ['quotes.view','Voir demandes de devis'],['quotes.edit','Gérer demandes de devis'],['quotes.delete','Supprimer demandes de devis'],
    ['customers.view','Voir clients'],['customers.edit','Gérer clients'],
    ['services.view','Voir services'],['services.edit','Gérer services'],['services.delete','Supprimer services'],
    ['projects.view','Voir réalisations'],['projects.edit','Gérer réalisations'],['projects.delete','Supprimer réalisations'],
    ['content.view','Voir contenu'],['content.edit','Gérer contenu'],
    ['users.view','Voir utilisateurs'],['users.edit','Gérer utilisateurs'],
    ['settings.edit','Gérer paramètres'],
    ['logs.view','Voir journaux'],
];
$stmt = $pdo->prepare('INSERT INTO permissions (key,label) VALUES (:k,:l) ON CONFLICT (key) DO NOTHING');
foreach ($perms as [$k,$l]) $stmt->execute(['k'=>$k,'l'=>$l]);
$permIds = [];
foreach ($pdo->query('SELECT id,key FROM permissions') as $p) $permIds[$p['key']] = (int)$p['id'];

// Admin gets *
$pdo->prepare('INSERT INTO role_permissions (role_id,permission_id) VALUES (:r,:p) ON CONFLICT DO NOTHING')
    ->execute(['r'=>$roles['admin'], 'p'=>$permIds['*']]);
// Manager gets common perms
$managerPerms = ['quotes.view','quotes.edit','customers.view','customers.edit','services.view','services.edit','projects.view','projects.edit','content.view','content.edit','logs.view'];
foreach ($managerPerms as $k) {
    if (isset($permIds[$k])) {
        $pdo->prepare('INSERT INTO role_permissions (role_id,permission_id) VALUES (:r,:p) ON CONFLICT DO NOTHING')
            ->execute(['r'=>$roles['manager'], 'p'=>$permIds[$k]]);
    }
}

// Admin user
$adminEmail = strtolower((string)(App\Core\Config::get('ADMIN_SEED_EMAIL','admin@atelierbati.fr')));
$adminPass = (string)(App\Core\Config::get('ADMIN_SEED_PASSWORD','Admin@2026!'));
$adminName = (string)(App\Core\Config::get('ADMIN_SEED_NAME','Administrateur'));
$exists = $pdo->prepare('SELECT id FROM users WHERE email=:e');
$exists->execute(['e'=>$adminEmail]);
if (!$exists->fetch()) {
    $pdo->prepare('INSERT INTO users (role_id,name,email,password_hash,is_active,created_at,updated_at) VALUES (:r,:n,:e,:p,true,NOW(),NOW())')
        ->execute(['r'=>$roles['admin'],'n'=>$adminName,'e'=>$adminEmail,'p'=>password_hash($adminPass, PASSWORD_DEFAULT)]);
    echo "Admin created: $adminEmail\n";
} else {
    echo "Admin exists: $adminEmail\n";
}

// Settings defaults
$defaults = [
    'company_name' => 'Atelier Bâti',
    'company_tagline_fr' => 'Construction & rénovation haut de gamme en France',
    'company_tagline_ar' => 'البناء والتجديد الراقي في تونس',
    'company_tagline_en' => 'Premium construction & renovation in France',
    'company_phone' => '+33 X XX XX XX XX',
    'company_whatsapp' => '',
    'company_email' => 'contact@atelierbati.fr',
    'company_address' => 'Adresse à configurer, Tunisie',
    'company_hours_fr' => 'Lundi - Vendredi : 8h00 - 18h00 | Samedi : 9h00 - 13h00',
    'company_hours_ar' => 'الاثنين - الجمعة: 8:00 - 18:00 | السبت: 9:00 - 13:00',
    'company_hours_en' => 'Monday - Friday: 8:00 AM - 6:00 PM | Saturday: 9:00 AM - 1:00 PM',
    'social_facebook' => '',
    'social_instagram' => '',
    'social_linkedin' => '',
    'currency' => 'EUR',
    'default_locale' => 'fr',
    'seo_meta_title_fr' => 'Atelier Bâti - Construction & Rénovation en France',
    'seo_meta_title_ar' => 'أتيلييه باتي - البناء والتجديد في تونس',
    'seo_meta_title_en' => 'Atelier Bâti - Construction & Renovation in France',
    'seo_meta_description_fr' => 'Entreprise de construction et rénovation en France. Qualité, transparence et accompagnement sur mesure pour vos projets résidentiels et professionnels.',
    'seo_meta_description_ar' => 'شركة بناء وتجديد في تونس. جودة وشفافية ومرافقة مخصصة لمشاريعكم السكنية والمهنية.',
    'seo_meta_description_en' => 'Construction and renovation company in France. Quality, transparency and tailored support for residential and professional projects.',
    'estimator_rate_construction' => '1200',
    'estimator_rate_renovation' => '900',
    'estimator_rate_painting' => '45',
    'estimator_rate_tiling' => '85',
    'estimator_rate_electrical' => '120',
    'estimator_rate_plumbing' => '120',
    'estimator_rate_drywall' => '75',
    'estimator_rate_insulation' => '65',
    'estimator_min_margin' => '0.9',
    'estimator_max_margin' => '1.25',
    'home_hero_title_fr' => "Bâtir l'exceptionnel, rénover avec exigence.",
    'home_hero_title_ar' => 'نبني التميز، ونجدّد بإتقان.',
    'home_hero_title_en' => 'Building excellence, renovating with precision.',
    'home_hero_subtitle_fr' => "Atelier Bâti accompagne vos projets de construction et de rénovation en France avec une approche rigoureuse, des finitions soignées et un suivi transparent.",
    'home_hero_subtitle_ar' => 'يرافق أتيلييه باتي مشاريعكم في البناء والتجديد في تونس بمنهجية دقيقة وتشطيبات متقنة ومتابعة شفافة.',
    'home_hero_subtitle_en' => 'Atelier Bâti supports your construction and renovation projects in Tunisia with a rigorous approach, refined finishes, and transparent follow-up.',
];
$ins = $pdo->prepare('INSERT INTO settings (key,value,updated_at) VALUES (:k,:v,NOW()) ON CONFLICT (key) DO NOTHING');
foreach ($defaults as $k=>$v) $ins->execute(['k'=>$k,'v'=>$v]);

// Categories
$cats = [
    ['construction','service',1,['fr'=>'Construction','ar'=>'البناء','en'=>'Construction']],
    ['renovation','service',2,['fr'=>'Rénovation','ar'=>'التجديد','en'=>'Renovation']],
    ['amenagement','service',3,['fr'=>'Aménagement','ar'=>'التهيئة','en'=>'Fit-out']],
    ['technique','service',4,['fr'=>'Lots techniques','ar'=>'الأشغال التقنية','en'=>'Technical works']],
    ['residentiel','project',1,['fr'=>'Résidentiel','ar'=>'سكني','en'=>'Residential']],
    ['commercial','project',2,['fr'=>'Commercial','ar'=>'تجاري','en'=>'Commercial']],
];
foreach ($cats as [$slug,$type,$sort,$names]) {
    $pdo->prepare('INSERT INTO categories (slug,type,sort_order) VALUES (:s,:t,:o) ON CONFLICT (slug) DO NOTHING')->execute(['s'=>$slug,'t'=>$type,'o'=>$sort]);
    $cid = (int)$pdo->query("SELECT id FROM categories WHERE slug=" . $pdo->quote($slug))->fetchColumn();
    foreach (['fr','ar','en'] as $loc) {
        $pdo->prepare('INSERT INTO category_translations (category_id,locale,name) VALUES (:c,:l,:n) ON CONFLICT (category_id,locale) DO NOTHING')
            ->execute(['c'=>$cid,'l'=>$loc,'n'=>$names[$loc]]);
    }
}
$catIds = [];
foreach ($pdo->query('SELECT id,slug FROM categories') as $c) $catIds[$c['slug']] = (int)$c['id'];

echo "Seeding services...\n";
require $root . '/database/seeds/services_seed.php';
echo "Seeding projects/faqs...\n";
require $root . '/database/seeds/content_seed.php';

echo "Seed complete.\n";
