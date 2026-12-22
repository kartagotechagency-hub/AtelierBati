<?php
$locale = $currentLocale ?? 'fr';
?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('estimator.eyebrow')) ?></span></div>
    <p class="eyebrow"><?= e(t('estimator.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('estimator.title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('estimator.subtitle')) ?></p>
  </div>
</section>
<section class="section section-ivory">
  <div class="container content-grid" style="align-items:start;">
    <div>
      <div class="aside-card">
        <form id="estimator-form" method="post" action="<?= e(locale_url('estimation/calc', $locale)) ?>">
          <?= csrf_field() ?>
          <div class="field" style="margin-bottom:18px;">
            <label class="field-label" for="est_service"><?= e(t('estimator.service')) ?></label>
            <select class="input" id="est_service" name="service" required>
              <option value="construction"><?= e($locale==='ar'?'بناء / هيكل':($locale==='en'?'Construction / Structural':'Construction / Gros œuvre')) ?></option>
              <option value="renovation"><?= e($locale==='ar'?'تجديد كامل':($locale==='en'?'Complete renovation':'Rénovation complète')) ?></option>
              <option value="painting"><?= e($locale==='ar'?'طلاء':($locale==='en'?'Painting':'Peinture')) ?></option>
              <option value="tiling"><?= e($locale==='ar'?'بلاط / كسوة':($locale==='en'?'Tiling / Flooring':'Carrelage / Revêtements')) ?></option>
              <option value="electrical"><?= e($locale==='ar'?'كهرباء':($locale==='en'?'Electrical':'Électricité')) ?></option>
              <option value="plumbing"><?= e($locale==='ar'?'سباكة':($locale==='en'?'Plumbing':'Plomberie')) ?></option>
              <option value="drywall"><?= e($locale==='ar'?'جبس / بلاكو':($locale==='en'?'Drywall':'Placoplâtre')) ?></option>
              <option value="insulation"><?= e($locale==='ar'?'عزل':($locale==='en'?'Insulation':'Isolation')) ?></option>
            </select>
          </div>
          <div class="field" style="margin-bottom:18px;">
            <label class="field-label" for="est_surface"><?= e(t('estimator.surface')) ?></label>
            <input class="input" type="number" min="1" step="1" id="est_surface" name="surface" required value="100">
          </div>
          <div class="field" style="margin-bottom:18px;">
            <label class="field-label" for="est_quality"><?= e(t('estimator.quality')) ?></label>
            <select class="input" id="est_quality" name="quality">
              <option value="standard"><?= e(t('estimator.quality_standard')) ?></option>
              <option value="premium"><?= e(t('estimator.quality_premium')) ?></option>
              <option value="luxe"><?= e(t('estimator.quality_luxe')) ?></option>
            </select>
          </div>
          <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;"><?= e(t('estimator.calculate')) ?></button>
        </form>
      </div>
    </div>
    <div>
      <div class="aside-card" id="estimator-result" style="min-height:220px;">
        <p class="eyebrow"><?= e(t('estimator.result_title')) ?></p>
        <h2 class="section-title" style="font-size:clamp(1.8rem,4vw,2.8rem); margin-bottom:12px;"><?= e(t('estimator.result_title')) ?></h2>
        <p class="section-lead" id="estimator-placeholder"><?= e($locale==='ar'?'املأوا النموذج للحصول على تقدير إرشادي.':($locale==='en'?'Fill out the form to get an indicative estimate.':'Remplissez le formulaire pour obtenir une estimation indicative.')) ?></p>
        <div id="estimator-values" style="display:none;">
          <div style="display:flex;gap:32px;flex-wrap:wrap;margin:24px 0;">
            <div><span class="fc-label" style="color:var(--muted);"><?= e(t('estimator.min')) ?></span><div style="font-family:var(--serif);font-size:40px;color:var(--ink);" id="est-min">—</div></div>
            <div><span class="fc-label" style="color:var(--muted);"><?= e(t('estimator.max')) ?></span><div style="font-family:var(--serif);font-size:40px;color:var(--bronze);" id="est-max">—</div></div>
          </div>
          <p style="font-size:14px;line-height:1.8;color:var(--muted);" id="est-note"><?= e(t('estimator.result_note')) ?></p>
          <div style="margin-top:24px;"><a class="btn btn-primary" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('estimator.cta')) ?></a></div>
        </div>
      </div>
    </div>
  </div>
</section>
