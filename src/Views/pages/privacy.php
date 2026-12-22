<?php $locale = $currentLocale ?? 'fr'; ?>
<section class="page-hero"><div class="page-hero-overlay" style="opacity:1;background:var(--ink);"></div><div class="container page-hero-inner"><div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.privacy')) ?></span></div><p class="eyebrow"><?= e(t('nav.privacy')) ?></p><h1 class="page-hero-title"><?= e(t('nav.privacy')) ?></h1></div></section>
<section class="section section-ivory"><div class="container" style="max-width:860px;">
  <div class="prose">
    <p><?= e($locale==='ar'?'تحترم أتيلييه باتي خصوصيتكم. تُستخدم البيانات التي ترسلونها عبر نماذج الاتصال أو طلب عرض السعر فقط لمعالجة طلبكم والرد عليكم.':($locale==='en'?'Atelier Bâti respects your privacy. Data sent through contact or quote forms is used only to process your request and respond to you.':'Atelier Bâti respecte votre vie privée. Les données transmises via les formulaires de contact ou de devis sont utilisées uniquement pour traiter votre demande et vous répondre.')) ?></p>
    <p><?= e($locale==='ar'?'لا يتم بيع بياناتكم لأطراف ثالثة. يمكنكم طلب تعديل أو حذف بياناتكم عبر التواصل معنا.':($locale==='en'?'Your data is not sold to third parties. You may request access, correction or deletion by contacting us.':'Vos données ne sont pas vendues à des tiers. Vous pouvez demander l\'accès, la rectification ou la suppression de vos données en nous contactant.')) ?></p>
    <p><?= e($locale==='ar'?'يستخدم هذا الموقع ملفات تعريف ارتباط تقنية ضرورية لعمله السليم.':($locale==='en'?'This website uses technical cookies necessary for proper operation.':'Ce site utilise des cookies techniques nécessaires à son bon fonctionnement.')) ?></p>
  </div>
</div></section>
