<?php
$locale = $currentLocale ?? 'fr';
$service = $service ?? [];
$services = $services ?? [];
$relatedProjects = $relatedProjects ?? [];
$scope = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)($service['scope'] ?? '')))));
$benefits = array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string)($service['benefits'] ?? '')))));
$img = $service['image_path'] ?: 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80&auto=format&fit=crop';
?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="<?= e($img) ?>" alt="<?= e($service['title'] ?? '') ?>"></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><a href="<?= e(locale_url('services', $locale)) ?>"><?= e(t('nav.services')) ?></a><span class="sep">/</span><span><?= e($service['title'] ?? '') ?></span></div>
    <p class="eyebrow"><?= e(t('services.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e($service['title'] ?? '') ?></h1>
    <p class="page-hero-lead"><?= e($service['excerpt'] ?? '') ?></p>
  </div>
</section>
<section class="section section-ivory">
  <div class="container service-detail-grid">
    <div>
      <div class="detail-block">
        <h2><?= e($service['title'] ?? '') ?></h2>
        <div class="prose"><?= nl2br(e($service['body'] ?? '')) ?></div>
      </div>
      <?php if ($scope): ?>
      <div class="detail-block">
        <h3><?= e(t('services.scope_title')) ?></h3>
        <ul class="check-list"><?php foreach ($scope as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
      </div>
      <?php endif; ?>
      <?php if ($benefits): ?>
      <div class="detail-block">
        <h3><?= e(t('services.benefits_title')) ?></h3>
        <ul class="check-list"><?php foreach ($benefits as $item): ?><li><?= e($item) ?></li><?php endforeach; ?></ul>
      </div>
      <?php endif; ?>
      <div style="margin-top:32px;">
        <a class="btn btn-primary" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('services.request_quote')) ?></a>
      </div>
    </div>
    <aside class="service-aside">
      <div class="aside-card">
        <h3 class="aside-title"><?= e(t('services.related_title')) ?></h3>
        <ul class="aside-services">
          <?php foreach ($services as $s): ?>
            <li><a class="<?= $s['slug'] === ($service['slug'] ?? '') ? 'is-active' : '' ?>" href="<?= e(locale_url('services/' . $s['slug'], $locale)) ?>"><span><?= e($s['title'] ?? '') ?></span><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div class="aside-cta">
        <h3><?= e(t('services.cta_title')) ?></h3>
        <p><?= e(t('services.cta_text')) ?></p>
        <a class="btn btn-primary" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a>
      </div>
    </aside>
  </div>
</section>
<?php if (!empty($relatedProjects)): ?>
<section class="section section-white">
  <div class="container">
    <div class="section-header split">
      <div><p class="eyebrow"><?= e(t('home.projects_eyebrow')) ?></p><h2 class="section-title"><?= e(t('services.related_projects')) ?></h2></div>
    </div>
    <div class="projects-grid">
      <?php foreach ($relatedProjects as $p): ?>
        <a class="project-card" href="<?= e(locale_url('realisations/' . $p['slug'], $locale)) ?>">
          <div class="project-card-media">
            <img src="<?= e($p['cover_image'] ?: $img) ?>" alt="<?= e($p['title'] ?? '') ?>" loading="lazy">
            <div class="project-card-overlay"></div>
          </div>
          <div class="project-card-body"><div><span class="project-card-meta"><?= e($p['category_name'] ?? '') ?></span><h3 class="project-card-title"><?= e($p['title'] ?? '') ?></h3></div><span class="project-card-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></span></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
