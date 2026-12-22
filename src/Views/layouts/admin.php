<?php
$adminTitle = $adminTitle ?? t('admin.dashboard.title');
$adminUser = admin_user();
$activeAdmin = $activeAdmin ?? '';
$flash_success = $flash_success ?? flash('success');
$flash_error = $flash_error ?? flash('error');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($adminTitle) ?> — Atelier Bâti</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="admin-body">
  <div class="admin-shell">
    <aside class="admin-sidebar">
      <div class="admin-brand">
        <a href="<?= e(base_url('/admin')) ?>">Atelier Bâti</a>
        <small><?= e(t('admin.brand')) ?></small>
      </div>
      <nav class="admin-nav">
        <a href="<?= e(base_url('/admin')) ?>" class="<?= $activeAdmin==='dashboard'?'is-active':'' ?>"><?= e(t('admin.nav.dashboard')) ?></a>
        <a href="<?= e(base_url('/admin/quotes')) ?>" class="<?= $activeAdmin==='quotes'?'is-active':'' ?>"><?= e(t('admin.nav.quotes')) ?></a>
        <a href="<?= e(base_url('/admin/customers')) ?>" class="<?= $activeAdmin==='customers'?'is-active':'' ?>"><?= e(t('admin.nav.customers')) ?></a>
        <a href="<?= e(base_url('/admin/services')) ?>" class="<?= $activeAdmin==='services'?'is-active':'' ?>"><?= e(t('admin.nav.services')) ?></a>
        <a href="<?= e(base_url('/admin/projects')) ?>" class="<?= $activeAdmin==='projects'?'is-active':'' ?>"><?= e(t('admin.nav.projects')) ?></a>
        <a href="<?= e(base_url('/admin/content/faqs')) ?>" class="<?= $activeAdmin==='content'?'is-active':'' ?>"><?= e(t('admin.nav.content')) ?></a>
        <a href="<?= e(base_url('/admin/users')) ?>" class="<?= $activeAdmin==='users'?'is-active':'' ?>"><?= e(t('admin.nav.users')) ?></a>
        <a href="<?= e(base_url('/admin/settings')) ?>" class="<?= $activeAdmin==='settings'?'is-active':'' ?>"><?= e(t('admin.nav.settings')) ?></a>
        <a href="<?= e(base_url('/admin/logs')) ?>" class="<?= $activeAdmin==='logs'?'is-active':'' ?>"><?= e(t('admin.nav.logs')) ?></a>
        <div class="nav-sep"></div>
        <a href="<?= e(base_url('/fr')) ?>" target="_blank"><?= e(t('admin.nav.view_site')) ?></a>
      </nav>
    </aside>
    <div class="admin-main">
      <header class="admin-topbar">
        <div class="admin-topbar-title"><?= e($adminTitle) ?></div>
        <div class="admin-user">
          <span><?= e($adminUser['name'] ?? '') ?> (<?= e($adminUser['role_name'] ?? '') ?>)</span>
          <form action="<?= e(base_url('/admin/logout')) ?>" method="post" style="margin:0;">
            <?= csrf_field() ?>
            <button type="submit" class="btn btn-outline btn-sm"><?= e(t('admin.nav.logout')) ?></button>
          </form>
        </div>
      </header>
      <?php if ($flash_success): ?><div class="flash flash-success"><div class="admin-content" style="padding-top:14px;padding-bottom:14px;"><?= e($flash_success) ?></div></div><?php endif; ?>
      <?php if ($flash_error): ?><div class="flash flash-error"><div class="admin-content" style="padding-top:14px;padding-bottom:14px;"><?= e($flash_error) ?></div></div><?php endif; ?>
      <main class="admin-content">
        <?= $content ?>
      </main>
    </div>
  </div>
</body>
</html>
