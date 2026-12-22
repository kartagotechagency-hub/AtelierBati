<?php
$locale = $currentLocale ?? 'fr';
$services = $services ?? [];
$formData = $formData ?? [];
$formErrors = $formErrors ?? [];
$old = function(string $key, $default='') use ($formData) { return $formData[$key] ?? $default; };
$err = function(string $key) use ($formErrors) { return $formErrors[$key][0] ?? null; };
$selectedServices = array_map('intval', (array)($formData['services'] ?? []));
$govs = ["Île-de-France","Auvergne-Rhône-Alpes","Provence-Alpes-Côte d'Azur","Nouvelle-Aquitaine","Occitanie","Hauts-de-France","Grand Est","Pays de la Loire","Bretagne","Normandie","Bourgogne-Franche-Comté","Centre-Val de Loire","Corse","Paris (75)","Hauts-de-Seine (92)","Seine-Saint-Denis (93)","Yvelines (78)","Rhône (69)","Bouches-du-Rhône (13)","Nord (59)","Gironde (33)","Haute-Garonne (31)","Alpes-Maritimes (06)","Loire-Atlantique (44)","Bas-Rhin (67)","Hérault (34)","Autre (à préciser)"];
?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.quote')) ?></span></div>
    <p class="eyebrow"><?= e(t('quote.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('quote.title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('quote.subtitle')) ?></p>
  </div>
</section>

<section class="section section-ivory">
  <div class="container quote-layout">
    <div class="quote-main">
      <?php if (!empty($formErrors)): ?>
        <div class="alert alert-error"><?= e(t('errors.generic')) ?></div>
      <?php endif; ?>

      <div class="quote-steps" id="quote-steps">
        <?php $steps = ['service'=>t('quote.step_service'),'location'=>t('quote.step_location'),'details'=>t('quote.step_details'),'budget'=>t('quote.step_budget'),'contact'=>t('quote.step_contact'),'files'=>t('quote.step_files'),'review'=>t('quote.step_review')]; $si=0; foreach($steps as $k=>$label): $si++; ?>
          <div class="quote-step-indicator<?= $si===1?' is-active':'' ?>" data-step="<?= $si ?>">
            <span class="num"><?= $si ?></span><span class="lbl"><?= e($label) ?></span>
          </div>
        <?php endforeach; ?>
      </div>

      <form id="quote-form" action="<?= e(locale_url('devis', $locale)) ?>" method="post" enctype="multipart/form-data" novalidate>
        <?= csrf_field() ?>
        <input type="hidden" name="locale" value="<?= e($locale) ?>">

        <div class="quote-panel is-active" data-step="1">
          <h2 class="quote-panel-title"><?= e(t('quote.select_services')) ?></h2>
          <p class="quote-panel-help"><?= e(t('quote.select_services_help')) ?></p>
          <?php if ($err('services')): ?><div class="field-error" style="margin-bottom:16px;"><?= e($err('services')) ?></div><?php endif; ?>
          <div class="choice-cards">
            <?php foreach ($services as $s): ?>
              <label class="choice-card">
                <input type="checkbox" name="services[]" value="<?= e((string)$s['id']) ?>" <?= in_array((int)$s['id'], $selectedServices, true) ? 'checked' : '' ?>>
                <span class="choice-card-body">
                  <span class="choice-card-check" aria-hidden="true"></span>
                  <span class="choice-card-title"><?= e($s['title'] ?? $s['slug']) ?></span>
                </span>
              </label>
            <?php endforeach; ?>
          </div>
        </div>

        <div class="quote-panel" data-step="2">
          <h2 class="quote-panel-title"><?= e(t('quote.location_title')) ?></h2>
          <p class="quote-panel-help">&nbsp;</p>
          <div class="form-grid">
            <div class="field">
              <label class="field-label" for="governorate"><?= e(t('quote.governorate')) ?></label>
              <select class="input" id="governorate" name="governorate">
                <option value=""><?= e($locale==='ar'?'اختر المنطقة / المقاطعة':($locale==='en'?'Select region / department':'Sélectionner une région / département')) ?></option>
                <?php foreach ($govs as $g): ?>
                  <option value="<?= e($g) ?>" <?= $old('governorate')===$g?'selected':'' ?>><?= e($g) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="field">
              <label class="field-label" for="city"><?= e(t('quote.city')) ?></label>
              <input class="input" type="text" id="city" name="city" value="<?= e((string)$old('city')) ?>">
            </div>
            <div class="field full">
              <label class="field-label" for="address"><?= e(t('quote.address')) ?></label>
              <input class="input" type="text" id="address" name="address" value="<?= e((string)$old('address')) ?>">
            </div>
            <div class="field full">
              <label class="field-label" for="map_location"><?= e(t('quote.map_location')) ?></label>
              <input class="input" type="text" id="map_location" name="map_location" value="<?= e((string)$old('map_location')) ?>" placeholder="https://maps.google.com/...">
              <p class="field-hint"><?= e($locale==='ar'?'يمكنكم لصق رابط Google Maps (اختياري).':($locale==='en'?'You can paste a Google Maps link (optional).':'Vous pouvez coller un lien Google Maps (optionnel).')) ?></p>
            </div>
          </div>
        </div>

        <div class="quote-panel" data-step="3">
          <h2 class="quote-panel-title"><?= e(t('quote.details_title')) ?></h2>
          <p class="quote-panel-help">&nbsp;</p>
          <div class="form-grid">
            <div class="field">
              <label class="field-label" for="building_type"><?= e(t('quote.building_type')) ?></label>
              <select class="input" id="building_type" name="building_type">
                <option value="">—</option>
                <option value="house" <?= $old('building_type')==='house'?'selected':'' ?>><?= e(t('quote.building_house')) ?></option>
                <option value="apartment" <?= $old('building_type')==='apartment'?'selected':'' ?>><?= e(t('quote.building_apartment')) ?></option>
                <option value="villa" <?= $old('building_type')==='villa'?'selected':'' ?>><?= e(t('quote.building_villa')) ?></option>
                <option value="office" <?= $old('building_type')==='office'?'selected':'' ?>><?= e(t('quote.building_office')) ?></option>
                <option value="other" <?= $old('building_type')==='other'?'selected':'' ?>><?= e(t('quote.building_other')) ?></option>
              </select>
            </div>
            <div class="field">
              <label class="field-label" for="property_status"><?= e(t('quote.property_status')) ?></label>
              <select class="input" id="property_status" name="property_status">
                <option value="">—</option>
                <option value="new" <?= $old('property_status')==='new'?'selected':'' ?>><?= e(t('quote.status_new')) ?></option>
                <option value="existing" <?= $old('property_status')==='existing'?'selected':'' ?>><?= e(t('quote.status_existing')) ?></option>
              </select>
            </div>
            <div class="field">
              <label class="field-label" for="surface_m2"><?= e(t('quote.surface')) ?></label>
              <input class="input<?= $err('surface_m2')?' has-error':'' ?>" type="number" min="1" step="0.1" id="surface_m2" name="surface_m2" value="<?= e((string)$old('surface_m2')) ?>">
              <?php if ($err('surface_m2')): ?><div class="field-error"><?= e($err('surface_m2')) ?></div><?php endif; ?>
            </div>
            <div class="field">
              <label class="field-label" for="rooms_count"><?= e(t('quote.rooms')) ?></label>
              <input class="input" type="number" min="0" step="1" id="rooms_count" name="rooms_count" value="<?= e((string)$old('rooms_count')) ?>">
            </div>
            <div class="field full">
              <label class="field-label" for="description"><?= e(t('quote.description')) ?> <span class="req">*</span></label>
              <textarea class="input<?= $err('description')?' has-error':'' ?>" id="description" name="description" required><?= e((string)$old('description')) ?></textarea>
              <?php if ($err('description')): ?><div class="field-error"><?= e($err('description')) ?></div><?php endif; ?>
            </div>
            <div class="field">
              <label class="field-label" for="desired_start_date"><?= e(t('quote.desired_start')) ?></label>
              <input class="input" type="date" id="desired_start_date" name="desired_start_date" value="<?= e((string)$old('desired_start_date')) ?>">
            </div>
          </div>
        </div>

        <div class="quote-panel" data-step="4">
          <h2 class="quote-panel-title"><?= e(t('quote.budget_title')) ?></h2>
          <p class="quote-panel-help"><?= e(t('quote.budget_help')) ?></p>
          <div class="form-grid">
            <div class="field">
              <label class="field-label" for="budget_min"><?= e(t('quote.budget_min')) ?></label>
              <input class="input" type="number" min="0" step="100" id="budget_min" name="budget_min" value="<?= e((string)$old('budget_min')) ?>">
            </div>
            <div class="field">
              <label class="field-label" for="budget_max"><?= e(t('quote.budget_max')) ?></label>
              <input class="input<?= $err('budget_max')?' has-error':'' ?>" type="number" min="0" step="100" id="budget_max" name="budget_max" value="<?= e((string)$old('budget_max')) ?>">
              <?php if ($err('budget_max')): ?><div class="field-error"><?= e($err('budget_max')) ?></div><?php endif; ?>
            </div>
            <div class="field full">
              <label class="checkbox-label">
                <input type="checkbox" name="budget_unknown" value="1" id="budget_unknown" <?= $old('budget_unknown') ? 'checked' : '' ?>>
                <span><?= e(t('quote.budget_unknown')) ?></span>
              </label>
            </div>
          </div>
        </div>

        <div class="quote-panel" data-step="5">
          <h2 class="quote-panel-title"><?= e(t('quote.contact_title')) ?></h2>
          <p class="quote-panel-help">&nbsp;</p>
          <div class="form-grid">
            <div class="field">
              <label class="field-label" for="full_name"><?= e(t('quote.full_name')) ?> <span class="req">*</span></label>
              <input class="input<?= $err('full_name')?' has-error':'' ?>" type="text" id="full_name" name="full_name" required value="<?= e((string)$old('full_name')) ?>">
              <?php if ($err('full_name')): ?><div class="field-error"><?= e($err('full_name')) ?></div><?php endif; ?>
            </div>
            <div class="field">
              <label class="field-label" for="phone"><?= e(t('quote.phone')) ?> <span class="req">*</span></label>
              <input class="input<?= $err('phone')?' has-error':'' ?>" type="tel" id="phone" name="phone" required value="<?= e((string)$old('phone')) ?>" dir="ltr">
              <?php if ($err('phone')): ?><div class="field-error"><?= e($err('phone')) ?></div><?php endif; ?>
            </div>
            <div class="field">
              <label class="field-label" for="email"><?= e(t('quote.email')) ?></label>
              <input class="input<?= $err('email')?' has-error':'' ?>" type="email" id="email" name="email" value="<?= e((string)$old('email')) ?>">
              <?php if ($err('email')): ?><div class="field-error"><?= e($err('email')) ?></div><?php endif; ?>
            </div>
            <div class="field">
              <label class="field-label" for="preferred_contact"><?= e(t('quote.preferred_contact')) ?></label>
              <select class="input" id="preferred_contact" name="preferred_contact">
                <option value="phone" <?= $old('preferred_contact','phone')==='phone'?'selected':'' ?>><?= e(t('quote.contact_phone')) ?></option>
                <option value="whatsapp" <?= $old('preferred_contact')==='whatsapp'?'selected':'' ?>><?= e(t('quote.contact_whatsapp')) ?></option>
                <option value="email" <?= $old('preferred_contact')==='email'?'selected':'' ?>><?= e(t('quote.contact_email')) ?></option>
              </select>
            </div>
            <div class="field">
              <label class="field-label" for="preferred_language"><?= e(t('quote.preferred_language')) ?></label>
              <select class="input" id="preferred_language" name="preferred_language">
                <option value="fr" <?= $old('preferred_language',$locale)==='fr'?'selected':'' ?>>Français</option>
                <option value="ar" <?= $old('preferred_language',$locale)==='ar'?'selected':'' ?>>العربية</option>
                <option value="en" <?= $old('preferred_language',$locale)==='en'?'selected':'' ?>>English</option>
              </select>
            </div>
          </div>
        </div>

        <div class="quote-panel" data-step="6">
          <h2 class="quote-panel-title"><?= e(t('quote.files_title')) ?></h2>
          <p class="quote-panel-help"><?= e(t('quote.files_help')) ?></p>
          <div class="file-drop" id="file-drop">
            <input type="file" id="attachments" name="attachments[]" multiple accept=".jpg,.jpeg,.png,.webp,.pdf">
            <div class="file-drop-icon"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M12 16V4m0 0 4 4m-4-4L8 8"/><path d="M4 20h16"/></svg></div>
            <p class="file-drop-text"><?= e(t('quote.drag_drop')) ?></p>
            <p class="field-hint" style="margin-top:8px;">JPG, PNG, WEBP, PDF — max 5 Mo</p>
          </div>
          <div class="file-list" id="file-list"></div>
        </div>

        <div class="quote-panel" data-step="7">
          <h2 class="quote-panel-title"><?= e(t('quote.review_title')) ?></h2>
          <p class="quote-panel-help"><?= e($locale==='ar'?'تحققوا من معلوماتكم قبل الإرسال.':($locale==='en'?'Check your information before sending.':'Vérifiez vos informations avant l\'envoi.')) ?></p>
          <div id="review-content" class="review-content"></div>
        </div>

        <div class="quote-nav">
          <button type="button" class="btn btn-outline" id="quote-prev" style="visibility:hidden;"><?= e(t('quote.prev')) ?></button>
          <button type="button" class="btn btn-primary" id="quote-next"><?= e(t('quote.next')) ?></button>
          <button type="submit" class="btn btn-primary" id="quote-submit" style="display:none;"><?= e(t('quote.submit')) ?></button>
        </div>
      </form>
    </div>

    <aside class="quote-aside">
      <div class="aside-card">
        <h3 class="aside-title"><?= e($locale==='ar'?'مرافقة شخصية':($locale==='en'?'Personal support':'Un accompagnement sur mesure')) ?></h3>
        <p style="font-size:14px; line-height:1.8; color:var(--muted); margin-bottom:20px;"><?= e($locale==='ar'?'كل مشروع فريد. شاركونا رؤيتكم، وسنساعدكم على تحديد الحل الأنسب.':($locale==='en'?'Every project is unique. Share your vision and we will help define the right solution.':'Chaque projet est unique. Partagez votre vision, nous vous aiderons à définir la solution la plus adaptée.')) ?></p>
        <ul class="check-list" style="margin:0;">
          <li><?= e($locale==='ar'?'رد سريع':($locale==='en'?'Fast response':'Réponse rapide')) ?></li>
          <li><?= e($locale==='ar'?'عرض سعر واضح':($locale==='en'?'Clear quote':'Devis clair')) ?></li>
          <li><?= e($locale==='ar'?'متابعة مخصصة':($locale==='en'?'Dedicated follow-up':'Suivi personnalisé')) ?></li>
        </ul>
        <?php if (!empty($settings['company_phone'])): ?>
          <div style="margin-top:24px; padding-top:20px; border-top:1px solid var(--line);">
            <span class="fc-label" style="color:var(--muted);"><?= e(t('common.phone')) ?></span>
            <a href="tel:<?= e(preg_replace('/\s+/', '', $settings['company_phone'])) ?>" style="font-family:var(--serif); font-size:26px; color:var(--ink);" dir="ltr"><?= e($settings['company_phone']) ?></a>
          </div>
        <?php endif; ?>
      </div>
    </aside>
  </div>
</section>

<script>
  window.AB_QUOTE_I18N = {
    required: <?= json_encode(t('validation.required')) ?>,
    reviewServices: <?= json_encode(t('quote.review_services')) ?>,
    reviewLocation: <?= json_encode(t('quote.review_location')) ?>,
    reviewDetails: <?= json_encode(t('quote.review_details')) ?>,
    reviewBudget: <?= json_encode(t('quote.review_budget')) ?>,
    reviewContact: <?= json_encode(t('quote.review_contact')) ?>,
    reviewFiles: <?= json_encode(t('quote.review_files')) ?>,
    noFiles: <?= json_encode(t('quote.no_files')) ?>,
    budgetUnknown: <?= json_encode(t('quote.budget_unknown')) ?>,
  };
</script>
