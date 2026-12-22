<?php
$locale = $currentLocale ?? 'fr';
$services = $services ?? [];
?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.services')) ?></span></div>
    <p class="eyebrow"><?= e(t('services.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('services.title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('services.subtitle')) ?></p>
  </div>
</section>
<section class="section section-white">
  <div class="container">
    <div class="services-grid">
      <?php foreach ($services as $i => $s): ?>
        <a class="service-card reveal" href="<?= e(locale_url('services/' . $s['slug'], $locale)) ?>">
          <span class="service-card-num"><?= e(str_pad((string)($i+1), 2, '0', STR_PAD_LEFT)) ?></span>
          <div class="service-icon"><svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg></div>
          <h3 class="service-card-title"><?= e($s['title'] ?? '') ?></h3>
          <p class="service-card-text"><?= e($s['excerpt'] ?? '') ?></p>
          <span class="service-card-link"><span><?= e(t('services.learn_more')) ?></span><svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="cta-band">
  <div class="cta-band-bg"><img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80&auto=format&fit=crop" alt="" loading="lazy"></div>
  <div class="container cta-band-inner">
    <div>
      <p class="eyebrow eyebrow-light"><?= e(t('home.cta_eyebrow')) ?></p>
      <h2 class="section-title"><?= e(t('home.cta_title')) ?></h2>
      <p class="section-lead"><?= e(t('home.cta_text')) ?></p>
    </div>
    <div><a class="btn btn-primary btn-lg" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('home.cta_button')) ?></a></div>
  </div>
</section>
