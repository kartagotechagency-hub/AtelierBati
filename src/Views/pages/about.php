<?php $locale = $currentLocale ?? 'fr'; ?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.about')) ?></span></div>
    <p class="eyebrow"><?= e(t('about.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('about.title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('about.subtitle')) ?></p>
  </div>
</section>
<section class="section section-ivory">
  <div class="container content-grid">
    <div class="content-media reveal"><img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1200&q=80&auto=format&fit=crop" alt="<?= e(t('about.title')) ?>" loading="lazy"></div>
    <div class="content-body reveal">
      <p class="eyebrow"><?= e(t('about.mission_title')) ?></p>
      <h2 class="section-title" style="font-size:clamp(1.8rem,4vw,3rem);"><?= e(t('about.title')) ?></h2>
      <p class="section-lead" style="margin-bottom:20px;"><?= e(t('about.mission_text')) ?></p>
      <p class="section-lead"><?= e(t('about.team_text')) ?></p>
    </div>
  </div>
</section>
<section class="section section-dark">
  <div class="container">
    <div class="section-header centered">
      <p class="eyebrow eyebrow-light"><?= e(t('about.values_title')) ?></p>
      <h2 class="section-title"><?= e(t('about.values_title')) ?></h2>
    </div>
    <div class="why-grid" style="grid-template-columns:repeat(3,1fr);">
      <div class="why-item"><div class="why-icon"><svg viewBox="0 0 24 24"><path d="M12 2 3 7v6c0 5.25 3.85 8.74 9 10 5.15-1.26 9-4.75 9-10V7l-9-5Z"/><path d="m9 12 2 2 4-5"/></svg></div><h3 class="why-title"><?= e(t('about.value_1_title')) ?></h3><p class="why-text"><?= e(t('about.value_1_text')) ?></p></div>
      <div class="why-item"><div class="why-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg></div><h3 class="why-title"><?= e(t('about.value_2_title')) ?></h3><p class="why-text"><?= e(t('about.value_2_text')) ?></p></div>
      <div class="why-item"><div class="why-icon"><svg viewBox="0 0 24 24"><path d="M12 2 9 9l-7 1 5 5-1 7 6-3.5 6 3.5-1-7 5-5-7-1-3-7Z"/></svg></div><h3 class="why-title"><?= e(t('about.value_3_title')) ?></h3><p class="why-text"><?= e(t('about.value_3_text')) ?></p></div>
    </div>
  </div>
</section>
<section class="cta-band">
  <div class="cta-band-bg"><img src="https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80&auto=format&fit=crop" alt="" loading="lazy"></div>
  <div class="container cta-band-inner"><div><p class="eyebrow eyebrow-light"><?= e(t('home.cta_eyebrow')) ?></p><h2 class="section-title"><?= e(t('home.cta_title')) ?></h2></div><div><a class="btn btn-primary btn-lg" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a></div></div>
</section>
