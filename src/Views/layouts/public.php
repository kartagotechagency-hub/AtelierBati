<?php
$locale = $currentLocale ?? 'fr';
$dir = ($locale === 'ar') ? 'rtl' : 'ltr';
$siteName = $settings['company_name'] ?? 'Atelier Bâti';
$pageTitle = isset($pageTitle) ? $pageTitle . ' | ' . $siteName : ($settings['seo_meta_title_' . $locale] ?? $siteName);
$metaDescription = $metaDescription ?? ($settings['seo_meta_description_' . $locale] ?? '');
$canonical = $canonical ?? (isset($_SERVER['REQUEST_URI']) ? base_url($_SERVER['REQUEST_URI']) : base_url('/' . $locale));
$ogImage = $ogImage ?? asset('images/og-default.jpg');
$bodyClass = $bodyClass ?? '';
$altLocales = $altLocales ?? ['fr','ar','en'];
?>
<!DOCTYPE html>
<html lang="<?= e($locale) ?>" dir="<?= e($dir) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="<?= e($metaDescription) ?>">
  <meta name="robots" content="index,follow">
  <link rel="canonical" href="<?= e($canonical) ?>">
  <meta property="og:type" content="website">
  <meta property="og:site_name" content="<?= e($siteName) ?>">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($metaDescription) ?>">
  <meta property="og:url" content="<?= e($canonical) ?>">
  <meta property="og:image" content="<?= e($ogImage) ?>">
  <meta name="twitter:card" content="summary_large_image">
  <meta name="twitter:title" content="<?= e($pageTitle) ?>">
  <meta name="twitter:description" content="<?= e($metaDescription) ?>">
  <title><?= e($pageTitle) ?></title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Outfit:wght@300;400;500;600;700&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="<?= asset('css/style.css') ?>">
  <?php if ($locale === 'ar'): ?>
  <link rel="stylesheet" href="<?= asset('css/rtl.css') ?>">
  <?php endif; ?>
  <link rel="icon" href="<?= asset('images/favicon.svg') ?>" type="image/svg+xml">
  <script type="application/ld+json">
  <?= json_encode([
    '@context' => 'https://schema.org',
    '@type' => 'LocalBusiness',
    'name' => $siteName,
    'description' => $metaDescription,
    'url' => base_url('/' . $locale),
    'telephone' => $settings['company_phone'] ?? '',
    'email' => $settings['company_email'] ?? '',
    'address' => ['@type' => 'PostalAddress', 'addressCountry' => 'FR', 'streetAddress' => $settings['company_address'] ?? 'France'],
    'areaServed' => 'France',
  ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) ?>
  </script>
</head>
<body class="<?= e($bodyClass) ?>" data-locale="<?= e($locale) ?>" data-dir="<?= e($dir) ?>">
  <a class="skip-link" href="#main-content"><?= e($locale==='ar'?'تخطي إلى المحتوى':($locale==='en'?'Skip to content':'Aller au contenu')) ?></a>
  <?php require __DIR__ . '/../partials/header.php'; ?>

  <main id="main-content">
    <?php if (!empty($flash_success)): ?>
      <div class="flash flash-success" role="status"><div class="container"><?= e($flash_success) ?></div></div>
    <?php endif; ?>
    <?php if (!empty($flash_error)): ?>
      <div class="flash flash-error" role="alert"><div class="container"><?= e($flash_error) ?></div></div>
    <?php endif; ?>
    <?= $content ?? '' ?>
  </main>

  <?php require __DIR__ . '/../partials/footer.php'; ?>
  <?php require __DIR__ . '/../partials/chatbot.php'; ?>

  <script src="<?= asset('js/main.js') ?>" defer></script>
  <?php if (!empty($pageScripts)): ?>
    <?php foreach ($pageScripts as $ps): ?><script src="<?= asset('js/' . $ps) ?>" defer></script><?php endforeach; ?>
  <?php endif; ?>
</body>
</html>
