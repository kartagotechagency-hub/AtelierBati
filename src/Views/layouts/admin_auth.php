<?php
$adminTitle = $adminTitle ?? t('admin.auth.login_title');
$flash_success = $flash_success ?? flash('success');
$flash_error = $flash_error ?? flash('error');
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($adminTitle) ?> - Atelier Bâti</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@500;600&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= e(asset('css/style.css')) ?>">
</head>
<body class="admin-body">
  <div class="admin-login-wrap">
    <div class="admin-login-card">
      <div class="admin-login-brand">Atelier Bâti</div>
      <?php if ($flash_success): ?><div class="alert alert-success"><?= e($flash_success) ?></div><?php endif; ?>
      <?php if ($flash_error): ?><div class="alert alert-error"><?= e($flash_error) ?></div><?php endif; ?>
      <?= $content ?>
      <p style="margin-top:24px;font-size:13px;"><a href="<?= e(base_url('/fr')) ?>" style="color:var(--muted);">← <?= e(t('admin.nav.view_site')) ?></a></p>
    </div>
  </div>
</body>
</html>
