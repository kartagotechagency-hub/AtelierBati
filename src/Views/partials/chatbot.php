<?php
$locale = $currentLocale ?? 'fr';
$wa = $settings['company_whatsapp'] ?? '';
$waLink = $wa ? 'https://wa.me/' . preg_replace('/\D+/', '', $wa) : '';
?>
<div class="chatbot" id="chatbot" aria-live="polite">
  <button class="chatbot-toggle" id="chatbot-toggle" aria-expanded="false" aria-controls="chatbot-panel" aria-label="Assistant">
    <svg class="icon-open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
    <svg class="icon-close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M18 6 6 18M6 6l12 12"/></svg>
  </button>
  <div class="chatbot-panel" id="chatbot-panel" role="dialog" aria-label="Assistant" aria-modal="false">
    <div class="chatbot-header">
      <div class="chatbot-header-mark">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.2"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>
      </div>
      <div>
        <p class="chatbot-title"><?= e($locale==='ar'?'مساعد أتيلييه باتي':($locale==='en'?'Atelier Bâti Assistant':'Assistant Atelier Bâti')) ?></p>
        <p class="chatbot-sub"><?= e($locale==='ar'?'نرافقكم في مشروعكم':($locale==='en'?'Here to guide your project':'À votre écoute pour votre projet')) ?></p>
      </div>
    </div>
    <div class="chatbot-messages" id="chatbot-messages"></div>
    <div class="chatbot-options" id="chatbot-options"></div>
    <div class="chatbot-footer">
      <a class="chatbot-quote-link" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('nav.quote')) ?></a>
      <?php if ($waLink): ?><a class="chatbot-wa-link" href="<?= e($waLink) ?>" target="_blank" rel="noopener">WhatsApp</a><?php endif; ?>
    </div>
  </div>
</div>
<script>
  window.AB_CHATBOT = {
    locale: <?= json_encode($locale) ?>,
    quoteUrl: <?= json_encode(locale_url('devis', $locale)) ?>,
    whatsappUrl: <?= json_encode($waLink) ?>,
    servicesUrl: <?= json_encode(locale_url('services', $locale)) ?>,
  };
</script>
