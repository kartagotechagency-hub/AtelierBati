<?php
$locale = $currentLocale ?? 'fr';
$project = $project ?? [];
$images = $images ?? [];
$otherProjects = $otherProjects ?? [];
$cover = $images[0]['path'] ?? 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80&auto=format&fit=crop';
?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="<?= e($cover) ?>" alt="<?= e($project['title'] ?? '') ?>"></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><a href="<?= e(locale_url('realisations', $locale)) ?>"><?= e(t('nav.projects')) ?></a><span class="sep">/</span><span><?= e($project['title'] ?? '') ?></span></div>
    <p class="eyebrow"><?= e($project['category_name'] ?? t('projects.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e($project['title'] ?? '') ?></h1>
    <p class="page-hero-lead"><?= e($project['excerpt'] ?? '') ?></p>
  </div>
</section>
<section class="section section-ivory">
  <div class="container">
    <?php if (!empty($project['is_demo'])): ?>
      <div class="demo-notice"><strong><?= e(t('projects.demo_badge')) ?>:</strong> <?= e(t('projects.demo_note')) ?></div>
    <?php endif; ?>

    <div class="project-meta-bar">
      <div class="meta-item"><span class="meta-item-label"><?= e(t('projects.location')) ?></span><span class="meta-item-value"><?= e($project['location'] ?: '—') ?></span></div>
      <div class="meta-item"><span class="meta-item-label"><?= e(t('projects.type')) ?></span><span class="meta-item-value"><?= e($project['project_type'] ?: ($project['category_name'] ?? '—')) ?></span></div>
      <div class="meta-item"><span class="meta-item-label"><?= e(t('projects.surface')) ?></span><span class="meta-item-value"><?= !empty($project['surface_m2']) ? e($project['surface_m2']) . ' m²' : '—' ?></span></div>
      <div class="meta-item"><span class="meta-item-label"><?= e(t('projects.date')) ?></span><span class="meta-item-value"><?= !empty($project['completed_at']) ? e(format_date($project['completed_at'], $locale)) : '—' ?></span></div>
    </div>

    <div class="content-grid" style="margin-bottom:56px;">
      <div class="content-body">
        <p class="eyebrow"><?= e(t('projects.about_project')) ?></p>
        <h2 class="section-title" style="font-size:clamp(1.8rem,4vw,3rem);"><?= e($project['title'] ?? '') ?></h2>
        <div class="prose"><?= nl2br(e($project['body'] ?? '')) ?></div>
      </div>
      <div class="content-media">
        <img src="<?= e($cover) ?>" alt="<?= e($project['title'] ?? '') ?>" loading="lazy">
      </div>
    </div>

    <?php if (count($images) > 1): ?>
      <div class="detail-block">
        <p class="eyebrow"><?= e(t('projects.gallery')) ?></p>
        <div class="gallery-grid">
          <?php foreach ($images as $i => $img): ?>
            <div class="gallery-item <?= $i === 0 ? 'wide' : '' ?>">
              <img src="<?= e($img['path']) ?>" alt="<?= e(($project['title'] ?? '') . ' - ' . ($i+1)) ?>" loading="lazy">
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php if (!empty($otherProjects)): ?>
<section class="section section-white">
  <div class="container">
    <div class="section-header split">
      <div><p class="eyebrow"><?= e(t('projects.eyebrow')) ?></p><h2 class="section-title"><?= e(t('projects.other_projects')) ?></h2></div>
      <a class="btn-link" href="<?= e(locale_url('realisations', $locale)) ?>"><span><?= e(t('common.see_all')) ?></span><svg class="arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></a>
    </div>
    <div class="projects-grid">
      <?php foreach ($otherProjects as $p): ?>
        <a class="project-card" href="<?= e(locale_url('realisations/' . $p['slug'], $locale)) ?>">
          <div class="project-card-media">
            <img src="<?= e($p['cover_image'] ?: $cover) ?>" alt="<?= e($p['title'] ?? '') ?>" loading="lazy">
            <div class="project-card-overlay"></div>
          </div>
          <div class="project-card-body"><div><span class="project-card-meta"><?= e($p['category_name'] ?? '') ?></span><h3 class="project-card-title"><?= e($p['title'] ?? '') ?></h3></div><span class="project-card-arrow"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></span></div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<?php endif; ?>
