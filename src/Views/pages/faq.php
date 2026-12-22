<?php $locale = $currentLocale ?? 'fr'; $faqs = $faqs ?? []; ?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.faq')) ?></span></div>
    <p class="eyebrow"><?= e(t('faq.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('faq.title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('faq.subtitle')) ?></p>
  </div>
</section>
<section class="section section-white">
  <div class="container">
    <div class="faq-list">
      <?php foreach ($faqs as $i => $faq): ?>
        <div class="faq-item<?= $i===0?' open':'' ?>">
          <button class="faq-question" aria-expanded="<?= $i===0?'true':'false' ?>"><span><?= e($faq['question'] ?? '') ?></span><span class="faq-icon" aria-hidden="true"></span></button>
          <div class="faq-answer" style="<?= $i===0?'max-height:300px':'' ?>"><div class="faq-answer-inner"><?= nl2br(e($faq['answer'] ?? '')) ?></div></div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
