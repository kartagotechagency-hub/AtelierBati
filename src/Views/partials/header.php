<?php
$locale = $currentLocale ?? 'fr';
$settings = $settings ?? [];
$siteName = $settings['company_name'] ?? 'Atelier Bâti';
$phone = $settings['company_phone'] ?? '';
$whatsapp = $settings['company_whatsapp'] ?? '';
$path = request_path();
$pathWithoutLocale = preg_replace('#^/(fr|ar|en)(/|$)#', '/', $path);
$pathWithoutLocale = '/' . trim($pathWithoutLocale, '/');
if ($pathWithoutLocale === '/') $pathWithoutLocale = '';

function nav_active(string $needle, string $path): string {
    return str_contains($path, $needle) ? ' is-active' : '';
}
$servicesNav = [];
try {
    $servicesNav = (new \App\Repositories\ServiceRepository())->allPublished($locale);
} catch (\Throwable $e) { $servicesNav = []; }
?>
<header class="site-header" id="site-header">
  <div class="header-inner">
    <a class="brand" href="<?= e(locale_url('', $locale)) ?>" aria-label="<?= e($siteName) ?>">
      <span class="brand-mark" aria-hidden="true">
        <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/><path d="M9 10h.01M15 10h.01M12 10h.01"/></svg>
      </span>
      <span class="brand-name"><?= e($siteName) ?></span>
    </a>

    <button class="nav-toggle" id="nav-toggle" aria-controls="main-nav" aria-expanded="false" aria-label="<?= e(t('common.menu')) ?>">
      <span></span><span></span>
    </button>

    <nav class="main-nav" id="main-nav" aria-label="Main navigation">
      <ul class="nav-list">
        <li><a class="nav-link<?= $pathWithoutLocale === '' ? ' is-active' : '' ?>" href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a></li>
        <li class="nav-item-has-dropdown">
          <button class="nav-link nav-dropdown-toggle<?= nav_active('/services', $path) ?>" aria-expanded="false" aria-haspopup="true">
            <?= e(t('nav.services')) ?>
            <svg class="chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m6 9 6 6 6-6"/></svg>
          </button>
          <div class="nav-dropdown">
            <div class="nav-dropdown-inner">
              <a class="nav-dropdown-all" href="<?= e(locale_url('services', $locale)) ?>">
                <span><?= e(t('nav.all_services')) ?></span>
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
              </a>
              <div class="nav-dropdown-grid">
                <?php foreach ($servicesNav as $sn): ?>
                  <a class="nav-dropdown-link" href="<?= e(locale_url('services/' . $sn['slug'], $locale)) ?>"><?= e($sn['title'] ?? $sn['slug']) ?></a>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </li>
        <li><a class="nav-link<?= nav_active('/realisations', $path) ?>" href="<?= e(locale_url('realisations', $locale)) ?>"><?= e(t('nav.projects')) ?></a></li>
        <li><a class="nav-link<?= nav_active('/a-propos', $path) ?>" href="<?= e(locale_url('a-propos', $locale)) ?>"><?= e(t('nav.about')) ?></a></li>
        <li><a class="nav-link<?= nav_active('/contact', $path) ?>" href="<?= e(locale_url('contact', $locale)) ?>"><?= e(t('nav.contact')) ?></a></li>
      </ul>
      <div class="nav-mobile-extra">
        <a class="btn btn-primary btn-full" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a>
      </div>
    </nav>

    <div class="header-actions">
      <div class="lang-switcher" id="lang-switcher">
        <button class="lang-toggle" aria-haspopup="true" aria-expanded="false" aria-label="Language">
          <span class="lang-current"><?= strtoupper($locale) ?></span>
          <svg class="chevron" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m6 9 6 6 6-6"/></svg>
        </button>
        <div class="lang-menu" role="menu">
          <?php foreach (['fr'=>'Français','ar'=>'العربية','en'=>'English'] as $code=>$label): ?>
            <a role="menuitem" class="lang-option<?= $code===$locale ? ' is-current':'' ?>" href="<?= e(base_url('/' . $code . ($pathWithoutLocale ? $pathWithoutLocale : ''))) ?>" hreflang="<?= e($code) ?>" lang="<?= e($code) ?>"><?= e($label) ?></a>
          <?php endforeach; ?>
        </div>
      </div>
      <a class="btn btn-primary btn-header" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a>
    </div>
  </div>
</header>
