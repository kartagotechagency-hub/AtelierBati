<?php $s = $settings ?? []; $v = fn($k,$d='') => $s[$k] ?? $d; ?>
<form method="post" action="<?= e(base_url('/admin/settings')) ?>">
  <?= csrf_field() ?>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title">Entreprise</h2><button class="btn btn-primary btn-sm" type="submit"><?= e(t('admin.common.save')) ?></button></div>
    <div class="admin-form">
      <div class="field"><label>Nom</label><input class="input" name="company_name" value="<?= e((string)$v('company_name')) ?>"></div>
      <div class="field"><label>Email</label><input class="input" name="company_email" value="<?= e((string)$v('company_email')) ?>"></div>
      <div class="field"><label>Téléphone</label><input class="input" name="company_phone" value="<?= e((string)$v('company_phone')) ?>"></div>
      <div class="field"><label>WhatsApp (numéro international)</label><input class="input" name="company_whatsapp" value="<?= e((string)$v('company_whatsapp')) ?>" placeholder="+33..."></div>
      <div class="field full"><label>Adresse</label><input class="input" name="company_address" value="<?= e((string)$v('company_address')) ?>"></div>
      <div class="field"><label>Horaires (FR)</label><input class="input" name="company_hours_fr" value="<?= e((string)$v('company_hours_fr')) ?>"></div>
      <div class="field"><label>Horaires (EN)</label><input class="input" name="company_hours_en" value="<?= e((string)$v('company_hours_en')) ?>"></div>
      <div class="field full"><label>Horaires (AR)</label><input class="input" name="company_hours_ar" value="<?= e((string)$v('company_hours_ar')) ?>"></div>
      <div class="field"><label>Slogan (FR)</label><input class="input" name="company_tagline_fr" value="<?= e((string)$v('company_tagline_fr')) ?>"></div>
      <div class="field"><label>Slogan (EN)</label><input class="input" name="company_tagline_en" value="<?= e((string)$v('company_tagline_en')) ?>"></div>
      <div class="field full"><label>Slogan (AR)</label><input class="input" name="company_tagline_ar" value="<?= e((string)$v('company_tagline_ar')) ?>"></div>
    </div>
  </div>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title">Réseaux sociaux</h2></div>
    <div class="admin-form">
      <div class="field"><label>Facebook URL</label><input class="input" name="social_facebook" value="<?= e((string)$v('social_facebook')) ?>"></div>
      <div class="field"><label>Instagram URL</label><input class="input" name="social_instagram" value="<?= e((string)$v('social_instagram')) ?>"></div>
      <div class="field"><label>LinkedIn URL</label><input class="input" name="social_linkedin" value="<?= e((string)$v('social_linkedin')) ?>"></div>
    </div>
  </div>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title">Accueil (Hero)</h2></div>
    <div class="admin-form">
      <div class="field"><label>Titre hero (FR)</label><input class="input" name="home_hero_title_fr" value="<?= e((string)$v('home_hero_title_fr')) ?>"></div>
      <div class="field"><label>Titre hero (EN)</label><input class="input" name="home_hero_title_en" value="<?= e((string)$v('home_hero_title_en')) ?>"></div>
      <div class="field full"><label>Titre hero (AR)</label><input class="input" name="home_hero_title_ar" value="<?= e((string)$v('home_hero_title_ar')) ?>"></div>
      <div class="field full"><label>Sous-titre hero (FR)</label><textarea class="input" name="home_hero_subtitle_fr" rows="3"><?= e((string)$v('home_hero_subtitle_fr')) ?></textarea></div>
      <div class="field full"><label>Sous-titre hero (EN)</label><textarea class="input" name="home_hero_subtitle_en" rows="3"><?= e((string)$v('home_hero_subtitle_en')) ?></textarea></div>
      <div class="field full"><label>Sous-titre hero (AR)</label><textarea class="input" name="home_hero_subtitle_ar" rows="3"><?= e((string)$v('home_hero_subtitle_ar')) ?></textarea></div>
    </div>
  </div>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title">SEO par défaut</h2></div>
    <div class="admin-form">
      <div class="field"><label>Meta title (FR)</label><input class="input" name="seo_meta_title_fr" value="<?= e((string)$v('seo_meta_title_fr')) ?>"></div>
      <div class="field"><label>Meta title (EN)</label><input class="input" name="seo_meta_title_en" value="<?= e((string)$v('seo_meta_title_en')) ?>"></div>
      <div class="field full"><label>Meta title (AR)</label><input class="input" name="seo_meta_title_ar" value="<?= e((string)$v('seo_meta_title_ar')) ?>"></div>
      <div class="field full"><label>Meta description (FR)</label><textarea class="input" name="seo_meta_description_fr" rows="2"><?= e((string)$v('seo_meta_description_fr')) ?></textarea></div>
      <div class="field full"><label>Meta description (EN)</label><textarea class="input" name="seo_meta_description_en" rows="2"><?= e((string)$v('seo_meta_description_en')) ?></textarea></div>
      <div class="field full"><label>Meta description (AR)</label><textarea class="input" name="seo_meta_description_ar" rows="2"><?= e((string)$v('seo_meta_description_ar')) ?></textarea></div>
    </div>
  </div>
  <div class="admin-panel">
    <div class="admin-panel-header"><h2 class="admin-panel-title">Estimateur (EUR)</h2></div>
    <div class="admin-form">
      <div class="field"><label>Taux construction (TND/m²)</label><input class="input" name="estimator_rate_construction" value="<?= e((string)$v('estimator_rate_construction')) ?>"></div>
      <div class="field"><label>Taux rénovation (TND/m²)</label><input class="input" name="estimator_rate_renovation" value="<?= e((string)$v('estimator_rate_renovation')) ?>"></div>
      <div class="field"><label>Taux peinture (TND/m²)</label><input class="input" name="estimator_rate_painting" value="<?= e((string)$v('estimator_rate_painting')) ?>"></div>
      <div class="field"><label>Taux carrelage (TND/m²)</label><input class="input" name="estimator_rate_tiling" value="<?= e((string)$v('estimator_rate_tiling')) ?>"></div>
      <div class="field"><label>Taux électricité (TND/m²)</label><input class="input" name="estimator_rate_electrical" value="<?= e((string)$v('estimator_rate_electrical')) ?>"></div>
      <div class="field"><label>Taux plomberie (TND/m²)</label><input class="input" name="estimator_rate_plumbing" value="<?= e((string)$v('estimator_rate_plumbing')) ?>"></div>
      <div class="field"><label>Taux placo (TND/m²)</label><input class="input" name="estimator_rate_drywall" value="<?= e((string)$v('estimator_rate_drywall')) ?>"></div>
      <div class="field"><label>Taux isolation (TND/m²)</label><input class="input" name="estimator_rate_insulation" value="<?= e((string)$v('estimator_rate_insulation')) ?>"></div>
      <div class="field"><label>Marge min (ex: 0.9)</label><input class="input" name="estimator_min_margin" value="<?= e((string)$v('estimator_min_margin')) ?>"></div>
      <div class="field"><label>Marge max (ex: 1.25)</label><input class="input" name="estimator_max_margin" value="<?= e((string)$v('estimator_max_margin')) ?>"></div>
    </div>
  </div>
  <button class="btn btn-primary" type="submit"><?= e(t('admin.common.save')) ?></button>
</form>
