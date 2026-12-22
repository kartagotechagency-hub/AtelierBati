<?php
$locale = $currentLocale ?? 'fr';
$projects = $projects ?? [];
$categories = $categories ?? [];
$filters = $filters ?? [];
$pagination = $pagination ?? ['pages'=>1,'page'=>1,'total'=>0];
?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.projects')) ?></span></div>
    <p class="eyebrow"><?= e(t('projects.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('projects.title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('projects.subtitle')) ?></p>
  </div>
</section>
<section class="section section-ivory">
  <div class="container">
    <div class="filters-bar">
      <div class="filter-tabs">
        <a class="filter-tab <?= empty($filters['category']) ? 'is-active' : '' ?>" href="<?= e(locale_url('realisations', $locale)) ?>"><?= e(t('projects.all')) ?></a>
        <?php foreach ($categories as $cat): ?>
          <a class="filter-tab <?= ($filters['category'] ?? '') === $cat['slug'] ? 'is-active' : '' ?>" href="<?= e(locale_url('realisations', $locale) . '?category=' . urlencode($cat['slug'])) ?>"><?= e($cat['name'] ?? $cat['slug']) ?></a>
        <?php endforeach; ?>
      </div>
      <form class="search-input-wrap" method="get" action="<?= e(locale_url('realisations', $locale)) ?>">
        <?php if (!empty($filters['category'])): ?><input type="hidden" name="category" value="<?= e($filters['category']) ?>"><?php endif; ?>
        <input class="search-input" type="search" name="q" value="<?= e($filters['q'] ?? '') ?>" placeholder="<?= e(t('projects.search')) ?>">
      </form>
    </div>

    <?php if (empty($projects)): ?>
      <p class="section-lead"><?= e(t('projects.no_results')) ?></p>
    <?php else: ?>
      <div class="projects-grid">
        <?php foreach ($projects as $p): ?>
          <a class="project-card reveal" href="<?= e(locale_url('realisations/' . $p['slug'], $locale)) ?>">
            <div class="project-card-media">
              <img src="<?= e($p['cover_image'] ?: 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80&auto=format&fit=crop') ?>" alt="<?= e($p['title'] ?? '') ?>" loading="lazy" width="900" height="800">
              <div class="project-card-overlay"></div>
              <?php if (!empty($p['is_demo'])): ?><span class="project-card-badge"><?= e(t('projects.demo_badge')) ?></span><?php endif; ?>
            </div>
            <div class="project-card-body">
              <div>
                <span class="project-card-meta"><?= e($p['category_name'] ?? $p['project_type'] ?? '') ?></span>
                <h3 class="project-card-title"><?= e($p['title'] ?? '') ?></h3>
                <?php if (!empty($p['location'])): ?><p class="project-card-loc"><?= e($p['location']) ?></p><?php endif; ?>
              </div>
              <span class="project-card-arrow" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></span>
            </div>
          </a>
        <?php endforeach; ?>
      </div>

      <?php if (($pagination['pages'] ?? 1) > 1): ?>
        <div style="display:flex;gap:8px;justify-content:center;margin-top:48px;flex-wrap:wrap;">
          <?php for ($i=1; $i <= $pagination['pages']; $i++): 
            $q = $_GET; $q['page'] = $i; $url = locale_url('realisations', $locale) . '?' . http_build_query($q);
          ?>
            <a class="btn <?= $i === (int)$pagination['page'] ? 'btn-primary' : 'btn-outline' ?> btn-sm" href="<?= e($url) ?>"><?= $i ?></a>
          <?php endfor; ?>
        </div>
      <?php endif; ?>
    <?php endif; ?>
  </div>
</section>
