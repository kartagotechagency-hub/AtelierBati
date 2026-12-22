<?php
$locale = $currentLocale ?? 'fr';
$ref = $quote['reference'] ?? '';
?>
<section class="page-hero" style="min-height:40vh;">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <p class="eyebrow"><?= e(t('quote.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('quote.success_title')) ?></h1>
  </div>
</section>
<section class="section section-ivory">
  <div class="container" style="max-width:760px;">
    <div style="background:#FBF9F5; border:1px solid var(--line); padding:48px;">
      <div style="width:56px;height:56px;border:1px solid var(--bronze);color:var(--bronze);display:flex;align-items:center;justify-content:center;margin-bottom:24px;">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="m5 12 4 4 10-10"/></svg>
      </div>
      <p class="section-lead" style="margin-bottom:24px;"><?= e(t('quote.success_text')) ?></p>
      <div style="padding:20px 0;border-top:1px solid var(--line);border-bottom:1px solid var(--line);margin-bottom:28px;">
        <span class="fc-label" style="color:var(--muted);"><?= e(t('quote.reference')) ?></span>
        <div style="font-family:var(--serif);font-size:32px;color:var(--ink);margin-top:6px;" dir="ltr"><?= e($ref) ?></div>
      </div>
      <div style="display:flex;gap:16px;flex-wrap:wrap;">
        <a class="btn btn-primary" href="<?= e(locale_url('', $locale)) ?>"><?= e(t('quote.back_home')) ?></a>
        <a class="btn btn-outline" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('quote.new_request')) ?></a>
      </div>
    </div>
  </div>
</section>
