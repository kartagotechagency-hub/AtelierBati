<?php
$locale = $currentLocale ?? 'fr';
$s = $settings ?? [];
$formData = $formData ?? [];
$formErrors = $formErrors ?? [];
$old = fn($k,$d='') => $formData[$k] ?? $d;
$err = fn($k) => $formErrors[$k][0] ?? null;
$wa = $s['company_whatsapp'] ?? '';
$waLink = $wa ? 'https://wa.me/' . preg_replace('/\D+/', '', $wa) : '';
?>
<section class="page-hero">
  <div class="page-hero-bg"><img src="https://images.unsplash.com/photo-1497366216548-37526070297c?w=1600&q=80&auto=format&fit=crop" alt=""></div>
  <div class="page-hero-overlay"></div>
  <div class="container page-hero-inner">
    <div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.contact')) ?></span></div>
    <p class="eyebrow"><?= e(t('contact.eyebrow')) ?></p>
    <h1 class="page-hero-title"><?= e(t('contact.title')) ?></h1>
    <p class="page-hero-lead"><?= e(t('contact.subtitle')) ?></p>
  </div>
</section>
<section class="section section-ivory">
  <div class="container content-grid" style="align-items:start;">
    <div>
      <p class="eyebrow"><?= e(t('contact.form_title')) ?></p>
      <h2 class="section-title" style="font-size:clamp(1.8rem,4vw,2.8rem);"><?= e(t('contact.form_title')) ?></h2>
      <form action="<?= e(locale_url('contact', $locale)) ?>" method="post" class="contact-form" style="margin-top:24px;">
        <?= csrf_field() ?>
        <div class="form-grid">
          <div class="field"><label class="field-label" for="name"><?= e(t('contact.name')) ?> <span class="req">*</span></label><input class="input<?= $err('name')?' has-error':'' ?>" id="name" name="name" required value="<?= e((string)$old('name')) ?>"><?php if($err('name')):?><div class="field-error"><?= e($err('name')) ?></div><?php endif; ?></div>
          <div class="field"><label class="field-label" for="phone"><?= e(t('contact.phone')) ?></label><input class="input" id="phone" name="phone" value="<?= e((string)$old('phone')) ?>" dir="ltr"></div>
          <div class="field"><label class="field-label" for="email"><?= e(t('contact.email')) ?></label><input class="input<?= $err('email')?' has-error':'' ?>" id="email" name="email" type="email" value="<?= e((string)$old('email')) ?>"><?php if($err('email')):?><div class="field-error"><?= e($err('email')) ?></div><?php endif; ?></div>
          <div class="field"><label class="field-label" for="subject"><?= e(t('contact.subject')) ?></label><input class="input" id="subject" name="subject" value="<?= e((string)$old('subject')) ?>"></div>
          <div class="field full"><label class="field-label" for="message"><?= e(t('contact.message')) ?> <span class="req">*</span></label><textarea class="input<?= $err('message')?' has-error':'' ?>" id="message" name="message" required style="min-height:180px;"><?= e((string)$old('message')) ?></textarea><?php if($err('message')):?><div class="field-error"><?= e($err('message')) ?></div><?php endif; ?></div>
        </div>
        <div style="margin-top:24px;"><button type="submit" class="btn btn-primary"><?= e(t('contact.send')) ?></button></div>
      </form>
    </div>
    <div>
      <div class="aside-card">
        <h3 class="aside-title"><?= e(t('contact.info_title')) ?></h3>
        <ul class="footer-contact" style="color:var(--text);">
          <?php if (!empty($s['company_address'])): ?><li><span class="fc-label" style="color:var(--muted);"><?= e(t('common.address')) ?></span><span class="fc-value" style="color:var(--text);"><?= e($s['company_address']) ?></span></li><?php endif; ?>
          <?php if (!empty($s['company_phone'])): ?><li><span class="fc-label" style="color:var(--muted);"><?= e(t('common.phone')) ?></span><a class="fc-value" style="color:var(--ink);" dir="ltr" href="tel:<?= e(preg_replace('/\s+/', '', $s['company_phone'])) ?>"><?= e($s['company_phone']) ?></a></li><?php endif; ?>
          <?php if (!empty($s['company_email'])): ?><li><span class="fc-label" style="color:var(--muted);"><?= e(t('common.email')) ?></span><a class="fc-value" style="color:var(--ink);" href="mailto:<?= e($s['company_email']) ?>"><?= e($s['company_email']) ?></a></li><?php endif; ?>
          <?php $hours = $s['company_hours_'.$locale] ?? ($s['company_hours_fr'] ?? ''); if ($hours): ?><li><span class="fc-label" style="color:var(--muted);"><?= e(t('common.hours')) ?></span><span class="fc-value" style="color:var(--text);"><?= e($hours) ?></span></li><?php endif; ?>
        </ul>
        <?php if ($waLink): ?><a class="btn btn-outline" style="margin-top:16px;" href="<?= e($waLink) ?>" target="_blank" rel="noopener"><?= e(t('contact.whatsapp')) ?></a><?php endif; ?>
      </div>
      <div class="aside-card" style="background:var(--ivory-2);">
        <h3 class="aside-title"><?= e($locale==='ar'?'طلب عرض سعر':($locale==='en'?'Need a quote?':'Besoin d\'un devis ?')) ?></h3>
        <p style="font-size:14px; line-height:1.8; color:var(--muted); margin-bottom:20px;"><?= e($locale==='ar'?'للحصول على تقدير مفصل، استخدموا استمارة طلب عرض السعر.':($locale==='en'?'For a detailed estimate, use our quote request form.':'Pour une estimation détaillée, utilisez notre formulaire de demande de devis.')) ?></p>
        <a class="btn btn-primary" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a>
      </div>
    </div>
  </div>
</section>
