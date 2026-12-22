<?php $locale = $currentLocale ?? 'fr'; ?>
<section class="page-hero">
  <div class="page-hero-overlay" style="opacity:1;background:var(--ink);"></div>
  <div class="container page-hero-inner">
    <p class="eyebrow">404</p>
    <h1 class="page-hero-title"><?= e(t('errors.404_title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('errors.404_text')) ?></p>
    <div style="margin-top:32px;">
      <a class="btn btn-primary" href="<?= e(locale_url('', $locale)) ?>"><?= e(t('errors.404_back')) ?></a>
    </div>
  </div>
</section>
