<?php $locale = $currentLocale ?? 'fr'; $steps = [['01',t('home.process_1_title'),t('home.process_1_text')],['02',t('home.process_2_title'),t('home.process_2_text')],['03',t('home.process_3_title'),t('home.process_3_text')],['04',t('home.process_4_title'),t('home.process_4_text')],['05',t('home.process_5_title'),t('home.process_5_text')]]; ?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.process')) ?></span></div>
    <p class="eyebrow"><?= e(t('process.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('process.title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('process.subtitle')) ?></p>
  </div>
</section>
<section class="section section-ivory">
  <div class="container">
    <div class="process-grid">
      <?php foreach ($steps as $s): ?>
        <div class="process-step reveal"><div class="process-num"><?= e($s[0]) ?></div><h3 class="process-title"><?= e($s[1]) ?></h3><p class="process-text"><?= e($s[2]) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<section class="cta-band"><div class="cta-band-bg"><img src="https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1600&q=80&auto=format&fit=crop" alt="" loading="lazy"></div><div class="container cta-band-inner"><div><p class="eyebrow eyebrow-light"><?= e(t('home.cta_eyebrow')) ?></p><h2 class="section-title"><?= e(t('home.cta_title')) ?></h2></div><div><a class="btn btn-primary btn-lg" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a></div></div></section>
