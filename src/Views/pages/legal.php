<?php $locale = $currentLocale ?? 'fr'; $s=$settings??[]; ?>
<section class="page-hero"><div class="page-hero-overlay" style="opacity:1;background:var(--ink);"></div><div class="container page-hero-inner"><div class="breadcrumb"><a href="<?= e(locale_url('', $locale)) ?>"><?= e(t('nav.home')) ?></a><span class="sep">/</span><span><?= e(t('nav.legal')) ?></span></div><p class="eyebrow"><?= e(t('nav.legal')) ?></p><h1 class="page-hero-title"><?= e(t('nav.legal')) ?></h1></div></section>
<section class="section section-ivory"><div class="container" style="max-width:860px;"><div class="prose">
  <p><strong><?= e($s['company_name'] ?? 'Atelier Bâti') ?></strong></p>
  <p><?= e($s['company_address'] ?? 'Adresse à configurer, France') ?></p>
  <p><?= e($s['company_email'] ?? '') ?> <?= e($s['company_phone'] ?? '') ?></p>
  <p><?= e($locale==='ar'?'المعلومات القانونية الكاملة (السجل التجاري، المعرف الجبائي، إلخ) قابلة للضبط من لوحة الإدارة.':($locale==='en'?'Complete legal information (registration number, tax ID, etc.) can be configured from the admin panel.':'Les informations légales complètes (matricule fiscal, RNE, etc.) sont configurables depuis le panneau d\'administration.')) ?></p>
</div></div></section>
