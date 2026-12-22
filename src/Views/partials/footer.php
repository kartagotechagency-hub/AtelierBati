<?php
$locale = $currentLocale ?? 'fr';
$settings = $settings ?? [];
$siteName = $settings['company_name'] ?? 'Atelier Bâti';
$phone = $settings['company_phone'] ?? '+33 X XX XX XX XX';
$email = $settings['company_email'] ?? 'contact@atelierbati.fr';
$address = $settings['company_address'] ?? 'France';
$whatsapp = $settings['company_whatsapp'] ?? '';
$hours = $settings['company_hours_' . $locale] ?? ($settings['company_hours_fr'] ?? '');
$fb = $settings['social_facebook'] ?? '';
$ig = $settings['social_instagram'] ?? '';
$li = $settings['social_linkedin'] ?? '';
$servicesFooter = [];
try { $servicesFooter = array_slice((new \App\Repositories\ServiceRepository())->allPublished($locale), 0, 6); } catch (\Throwable $e) {}
$year = date('Y');
$waLink = $whatsapp ? 'https://wa.me/' . preg_replace('/\D+/', '', $whatsapp) : '';
?>
<footer class="site-footer">
  <div class="footer-cta">
    <div class="container footer-cta-inner">
      <div>
        <p class="eyebrow eyebrow-light"><?= e(t('footer.cta_title')) ?></p>
        <h2 class="footer-cta-title"><?= e(t('footer.cta_text')) ?></h2>
      </div>
      <div class="footer-cta-actions">
        <a class="btn btn-primary btn-lg" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a>
        <?php if ($phone): ?>
          <a class="footer-phone" href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>">
            <span class="footer-phone-label"><?= e(t('contact.call_us')) ?></span>
            <span class="footer-phone-value" dir="ltr"><?= e($phone) ?></span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="footer-main">
    <div class="container footer-grid">
      <div class="footer-brand-col">
        <a class="brand brand-footer" href="<?= e(locale_url('', $locale)) ?>">
          <span class="brand-mark" aria-hidden="true">
            <svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/><path d="M9 10h.01M15 10h.01M12 10h.01"/></svg>
          </span>
          <span class="brand-name"><?= e($siteName) ?></span>
        </a>
        <p class="footer-about"><?= e(t('footer.about')) ?></p>
        <div class="footer-socials">
          <?php if ($fb): ?><a class="social-link" href="<?= e($fb) ?>" target="_blank" rel="noopener noreferrer" aria-label="Facebook"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M22 12a10 10 0 1 0-11.56 9.88v-6.99H7.9V12h2.54V9.8c0-2.5 1.49-3.89 3.77-3.89 1.09 0 2.24.2 2.24.2v2.46H15.2c-1.24 0-1.63.77-1.63 1.56V12h2.78l-.44 2.89h-2.34v6.99A10 10 0 0 0 22 12z"/></svg></a><?php endif; ?>
          <?php if ($ig): ?><a class="social-link" href="<?= e($ig) ?>" target="_blank" rel="noopener noreferrer" aria-label="Instagram"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="currentColor" stroke="none"/></svg></a><?php endif; ?>
          <?php if ($li): ?><a class="social-link" href="<?= e($li) ?>" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn"><svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor"><path d="M20.45 20.45h-3.55v-5.57c0-1.33-.02-3.04-1.85-3.04-1.86 0-2.14 1.45-2.14 2.94v5.67H9.36V9h3.41v1.56h.05c.47-.9 1.64-1.85 3.37-1.85 3.61 0 4.27 2.37 4.27 5.45v6.29zM5.34 7.43a2.06 2.06 0 1 1 0-4.12 2.06 2.06 0 0 1 0 4.12zM7.12 20.45H3.56V9h3.56v11.45z"/></svg></a><?php endif; ?>
        </div>
      </div>

      <div class="footer-col">
        <h4 class="footer-title"><?= e(t('footer.quick_links')) ?></h4>
        <ul class="footer-links">
          <li><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a></li>
          <li><a href="<?= e(locale_url('services', $locale)) ?>"><?= e(t('nav.services')) ?></a></li>
          <li><a href="<?= e(locale_url('realisations', $locale)) ?>"><?= e(t('nav.projects')) ?></a></li>
          <li><a href="<?= e(locale_url('a-propos', $locale)) ?>"><?= e(t('nav.about')) ?></a></li>
          <li><a href="<?= e(locale_url('processus', $locale)) ?>"><?= e(t('nav.process')) ?></a></li>
          <li><a href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a></li>
          <li><a href="<?= e(locale_url('contact', $locale)) ?>"><?= e(t('nav.contact')) ?></a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4 class="footer-title"><?= e(t('footer.services')) ?></h4>
        <ul class="footer-links">
          <?php foreach ($servicesFooter as $sf): ?>
            <li><a href="<?= e(locale_url('services/' . $sf['slug'], $locale)) ?>"><?= e($sf['title'] ?? $sf['slug']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>

      <div class="footer-col">
        <h4 class="footer-title"><?= e(t('footer.contact')) ?></h4>
        <ul class="footer-contact">
          <?php if ($address): ?><li><span class="fc-label"><?= e(t('common.address')) ?></span><span class="fc-value"><?= e($address) ?></span></li><?php endif; ?>
          <?php if ($phone): ?><li><span class="fc-label"><?= e(t('common.phone')) ?></span><a class="fc-value" dir="ltr" href="tel:<?= e(preg_replace('/\s+/', '', $phone)) ?>"><?= e($phone) ?></a></li><?php endif; ?>
          <?php if ($email): ?><li><span class="fc-label"><?= e(t('common.email')) ?></span><a class="fc-value" href="mailto:<?= e($email) ?>"><?= e($email) ?></a></li><?php endif; ?>
          <?php if ($hours): ?><li><span class="fc-label"><?= e(t('common.hours')) ?></span><span class="fc-value"><?= e($hours) ?></span></li><?php endif; ?>
        </ul>
        <?php if ($waLink): ?>
          <a class="btn btn-outline-light btn-sm footer-wa" href="<?= e($waLink) ?>" target="_blank" rel="noopener noreferrer">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884Z"/></svg>
            <span><?= e(t('contact.whatsapp')) ?></span>
          </a>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <div class="footer-bottom">
    <div class="container footer-bottom-inner">
      <p class="footer-copy">&copy; <?= $year ?> <?= e($siteName) ?>. <?= e(t('footer.rights')) ?></p>
      <ul class="footer-legal">
        <li><a href="<?= e(locale_url('mentions-legales', $locale)) ?>"><?= e(t('nav.legal')) ?></a></li>
        <li><a href="<?= e(locale_url('politique-confidentialite', $locale)) ?>"><?= e(t('nav.privacy')) ?></a></li>
      </ul>
    </div>
  </div>
</footer>
