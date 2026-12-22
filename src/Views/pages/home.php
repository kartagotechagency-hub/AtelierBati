<?php
$locale = $currentLocale ?? 'fr';
$settings = $settings ?? [];
$services = $services ?? [];
$projects = $projects ?? [];
$faqs = $faqs ?? [];
$heroImg = 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1800&q=80&auto=format&fit=crop';
$introImg = 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80&auto=format&fit=crop';
$ctaImg = 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1600&q=80&auto=format&fit=crop';

$icons = [
    'building' => '<svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/><path d="M9 10h.01M15 10h.01M12 10h.01"/></svg>',
    'wall' => '<svg viewBox="0 0 24 24"><path d="M3 7h18v10H3z"/><path d="M3 12h18M9 7v5m6 0v5M6 12v5m12-5v5"/></svg>',
    'layers' => '<svg viewBox="0 0 24 24"><path d="m12 2 9 5-9 5-9-5 9-5Z"/><path d="m3 12 9 5 9-5"/><path d="m3 17 9 5 9-5"/></svg>',
    'ceiling' => '<svg viewBox="0 0 24 24"><path d="M4 6h16M7 6v3m10-3v3M5 9h14v2l-2 2v2a3 3 0 0 1-6 0v-2l-2-2V9Z"/></svg>',
    'insulation' => '<svg viewBox="0 0 24 24"><path d="M3 7h18M3 12h18M3 17h18"/><path d="M7 7v10m5-10v10m5-10v10"/></svg>',
    'renovation' => '<svg viewBox="0 0 24 24"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76Z"/></svg>',
    'paint' => '<svg viewBox="0 0 24 24"><path d="M14 4h6v4h-6z"/><path d="M14 6H9a2 2 0 0 0-2 2v1a2 2 0 0 0 2 2h4a2 2 0 0 1 2 2v1"/><path d="M13 14h4v6a1 1 0 0 1-1 1h-2a1 1 0 0 1-1-1v-6Z"/></svg>',
    'decor' => '<svg viewBox="0 0 24 24"><path d="M12 2 9 9l-7 1 5 5-1 7 6-3.5 6 3.5-1-7 5-5-7-1-3-7Z"/></svg>',
    'tile' => '<svg viewBox="0 0 24 24"><path d="M3 3h8v8H3zm10 0h8v8h-8zM3 13h8v8H3zm10 0h8v8h-8z"/></svg>',
    'electric' => '<svg viewBox="0 0 24 24"><path d="M13 2 3 14h9l-1 8 10-12h-9l1-8Z"/></svg>',
    'plumbing' => '<svg viewBox="0 0 24 24"><path d="M7 4h4v4H7zM15 14h4v4h-4z"/><path d="M11 6h4a2 2 0 0 1 2 2v6"/><path d="M7 8v4a2 2 0 0 0 2 2h6"/></svg>',
    'landscape' => '<svg viewBox="0 0 24 24"><path d="M3 20h18"/><path d="M7 20c0-4 2-7 5-9 3 2 5 5 5 9"/><path d="M12 4v3m-5 2 2 2m10-2-2 2"/></svg>',
    'extension' => '<svg viewBox="0 0 24 24"><path d="M3 21h18M4 21V10l6-4v15M10 21V6l6-3 4 2v16"/><path d="M14 10h2m-2 4h2"/></svg>',
    'default' => '<svg viewBox="0 0 24 24"><path d="M3 21h18M5 21V7l7-4 7 4v14"/><path d="M9 21v-6h6v6"/></svg>',
];
?>

<section class="hero">
  <div class="hero-media">
    <img src="<?= e($heroImg) ?>" alt="Architecture construction France" fetchpriority="high" decoding="async" width="1800" height="1200">
    <div class="hero-overlay"></div>
  </div>
  <div class="hero-content">
    <p class="eyebrow eyebrow-light hero-eyebrow"><?= e(t('home.eyebrow')) ?></p>
    <h1 class="hero-title"><?= e(t('home.hero_title', [], $locale)) !== 'home.hero_title' ? e(t('home.hero_title', [], $locale)) : e($settings['home_hero_title_'.$locale] ?? 'Bâtir l\'exceptionnel, rénover avec exigence.') ?></h1>
    <p class="hero-lead"><?= e($settings['home_hero_subtitle_'.$locale] ?? t('home.intro_text')) ?></p>
    <div class="hero-actions">
      <a class="btn btn-primary btn-lg" href="<?= e(locale_url('devis', $locale)) ?>">
        <span><?= e(t('home.hero_primary')) ?></span>
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
      </a>
      <a class="btn btn-outline-light btn-lg" href="<?= e(locale_url('realisations', $locale)) ?>"><?= e(t('home.hero_secondary')) ?></a>
    </div>
    <div class="hero-stats">
      <div class="hero-stat">
        <span class="hero-stat-value">13+</span>
        <span class="hero-stat-label"><?= e($locale==='ar'?'خدمات متخصصة':($locale==='en'?'Specialized services':'Services spécialisés')) ?></span>
      </div>
      <div class="hero-stat">
        <span class="hero-stat-value">A-Z</span>
        <span class="hero-stat-label"><?= e(t('home.stats_support')) ?></span>
      </div>
      <div class="hero-stat">
        <span class="hero-stat-value">100%</span>
        <span class="hero-stat-label"><?= e(t('home.stats_quality')) ?></span>
      </div>
    </div>
  </div>
</section>

<section class="section section-ivory intro">
  <div class="container intro-grid">
    <div class="intro-media reveal">
      <img src="<?= e($introImg) ?>" alt="<?= e(t('about.title')) ?>" loading="lazy" width="900" height="1200">
      <div class="intro-media-accent">
        <span class="intro-accent-value">A.B</span>
        <span class="intro-accent-label"><?= e($locale==='ar'?'البناء، التجديد والتهيئة في تونس':($locale==='en'?'Construction, renovation & fit-out in France':'Construction, rénovation & aménagement en France')) ?></span>
      </div>
    </div>
    <div class="intro-content reveal">
      <p class="eyebrow"><?= e(t('home.intro_eyebrow')) ?></p>
      <h2 class="section-title"><?= e(t('home.intro_title')) ?></h2>
      <p class="section-lead"><?= e(t('home.intro_text')) ?></p>
      <div class="signature-line"><?= e($siteName ?? 'Atelier Bâti') ?></div>
      <a class="btn-link" href="<?= e(locale_url('a-propos', $locale)) ?>">
        <span><?= e(t('home.intro_link')) ?></span>
        <svg class="arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
      </a>
    </div>
  </div>
</section>

<section class="section section-white" id="services">
  <div class="container">
    <div class="section-header split">
      <div>
        <p class="eyebrow"><?= e(t('home.services_eyebrow')) ?></p>
        <h2 class="section-title"><?= e(t('home.services_title')) ?></h2>
      </div>
      <p class="section-lead"><?= e(t('home.services_text')) ?></p>
    </div>

    <div class="services-grid">
      <?php foreach (array_slice($services, 0, 6) as $i => $s): 
        $icon = $icons[$s['icon'] ?? 'default'] ?? $icons['default'];
      ?>
        <a class="service-card reveal" href="<?= e(locale_url('services/' . $s['slug'], $locale)) ?>">
          <span class="service-card-num"><?= e(str_pad((string)($i+1), 2, '0', STR_PAD_LEFT)) ?></span>
          <div class="service-icon"><?= $icon ?></div>
          <h3 class="service-card-title"><?= e($s['title'] ?? '') ?></h3>
          <p class="service-card-text"><?= e($s['excerpt'] ?? '') ?></p>
          <span class="service-card-link">
            <span><?= e(t('services.learn_more')) ?></span>
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg>
          </span>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="section-actions">
      <a class="btn btn-outline" href="<?= e(locale_url('services', $locale)) ?>"><?= e(t('nav.all_services')) ?></a>
    </div>
  </div>
</section>

<section class="section section-ivory" id="projects">
  <div class="container">
    <div class="section-header split">
      <div>
        <p class="eyebrow"><?= e(t('home.projects_eyebrow')) ?></p>
        <h2 class="section-title"><?= e(t('home.projects_title')) ?></h2>
      </div>
      <p class="section-lead"><?= e(t('home.projects_text')) ?></p>
    </div>

    <div class="projects-grid">
      <?php foreach ($projects as $p): ?>
        <a class="project-card reveal" href="<?= e(locale_url('realisations/' . $p['slug'], $locale)) ?>">
          <div class="project-card-media">
            <img src="<?= e($p['cover_image'] ?: $heroImg) ?>" alt="<?= e($p['title'] ?? '') ?>" loading="lazy" width="900" height="800">
            <div class="project-card-overlay"></div>
            <?php if (!empty($p['is_demo'])): ?><span class="project-card-badge"><?= e(t('projects.demo_badge')) ?></span><?php endif; ?>
          </div>
          <div class="project-card-body">
            <div>
              <span class="project-card-meta"><?= e($p['category_name'] ?? $p['project_type'] ?? '') ?></span>
              <h3 class="project-card-title"><?= e($p['title'] ?? '') ?></h3>
              <?php if (!empty($p['location'])): ?><p class="project-card-loc"><?= e($p['location']) ?></p><?php endif; ?>
            </div>
            <span class="project-card-arrow" aria-hidden="true"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></span>
          </div>
        </a>
      <?php endforeach; ?>
    </div>
    <div class="section-actions">
      <a class="btn btn-outline" href="<?= e(locale_url('realisations', $locale)) ?>"><?= e(t('common.see_all')) ?></a>
    </div>
  </div>
</section>

<section class="section section-dark" id="why">
  <div class="container">
    <div class="section-header">
      <p class="eyebrow eyebrow-light"><?= e(t('home.why_eyebrow')) ?></p>
      <h2 class="section-title"><?= e(t('home.why_title')) ?></h2>
    </div>
    <div class="why-grid">
      <div class="why-item reveal">
        <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M12 2 3 7v6c0 5.25 3.85 8.74 9 10 5.15-1.26 9-4.75 9-10V7l-9-5Z"/><path d="m9 12 2 2 4-5"/></svg></div>
        <h3 class="why-title"><?= e(t('home.why_quality_title')) ?></h3>
        <p class="why-text"><?= e(t('home.why_quality_text')) ?></p>
      </div>
      <div class="why-item reveal">
        <div class="why-icon"><svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 3"/></svg></div>
        <h3 class="why-title"><?= e(t('home.why_planning_title')) ?></h3>
        <p class="why-text"><?= e(t('home.why_planning_text')) ?></p>
      </div>
      <div class="why-item reveal">
        <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8Z"/><path d="M14 2v6h6M16 13H8m8 4H8m2-8H8"/></svg></div>
        <h3 class="why-title"><?= e(t('home.why_transparency_title')) ?></h3>
        <p class="why-text"><?= e(t('home.why_transparency_text')) ?></p>
      </div>
      <div class="why-item reveal">
        <div class="why-icon"><svg viewBox="0 0 24 24"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg></div>
        <h3 class="why-title"><?= e(t('home.why_support_title')) ?></h3>
        <p class="why-text"><?= e(t('home.why_support_text')) ?></p>
      </div>
    </div>
  </div>
</section>

<section class="section section-ivory" id="process">
  <div class="container">
    <div class="section-header centered">
      <p class="eyebrow"><?= e(t('home.process_eyebrow')) ?></p>
      <h2 class="section-title"><?= e(t('home.process_title')) ?></h2>
    </div>
    <div class="process-grid">
      <?php
      $steps = [
        ['num'=>'01','title'=>t('home.process_1_title'),'text'=>t('home.process_1_text')],
        ['num'=>'02','title'=>t('home.process_2_title'),'text'=>t('home.process_2_text')],
        ['num'=>'03','title'=>t('home.process_3_title'),'text'=>t('home.process_3_text')],
        ['num'=>'04','title'=>t('home.process_4_title'),'text'=>t('home.process_4_text')],
        ['num'=>'05','title'=>t('home.process_5_title'),'text'=>t('home.process_5_text')],
      ];
      foreach ($steps as $step): ?>
        <div class="process-step reveal">
          <div class="process-num"><?= e($step['num']) ?></div>
          <h3 class="process-title"><?= e($step['title']) ?></h3>
          <p class="process-text"><?= e($step['text']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="cta-band">
  <div class="cta-band-bg">
    <img src="<?= e($ctaImg) ?>" alt="" loading="lazy" aria-hidden="true">
  </div>
  <div class="container cta-band-inner">
    <div>
      <p class="eyebrow eyebrow-light"><?= e(t('home.cta_eyebrow')) ?></p>
      <h2 class="section-title"><?= e(t('home.cta_title')) ?></h2>
      <p class="section-lead"><?= e(t('home.cta_text')) ?></p>
    </div>
    <div>
      <a class="btn btn-primary btn-lg" href="<?= e(locale_url('devis', $locale)) ?>"><?= e(t('home.cta_button')) ?></a>
    </div>
  </div>
</section>

<?php if (!empty($faqs)): ?>
<section class="section section-white" id="faq">
  <div class="container">
    <div class="section-header centered">
      <p class="eyebrow"><?= e(t('home.faq_eyebrow')) ?></p>
      <h2 class="section-title"><?= e(t('home.faq_title')) ?></h2>
    </div>
    <div class="faq-list">
      <?php foreach ($faqs as $i => $faq): ?>
        <div class="faq-item<?= $i === 0 ? ' open' : '' ?>">
          <button class="faq-question" aria-expanded="<?= $i === 0 ? 'true' : 'false' ?>">
            <span><?= e($faq['question'] ?? '') ?></span>
            <span class="faq-icon" aria-hidden="true"></span>
          </button>
          <div class="faq-answer" style="<?= $i === 0 ? 'max-height:300px' : '' ?>">
            <div class="faq-answer-inner"><?= nl2br(e($faq['answer'] ?? '')) ?></div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
    <div class="section-actions">
      <a class="btn-link" href="<?= e(locale_url('faq', $locale)) ?>"><span><?= e(t('common.see_all')) ?></span><svg class="arrow" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M5 12h14m-7-7 7 7-7 7"/></svg></a>
    </div>
  </div>
</section>
<?php endif; ?>

<section class="section section-ivory" id="contact-preview">
  <div class="container content-grid">
    <div class="content-body reveal">
      <p class="eyebrow"><?= e(t('home.contact_eyebrow')) ?></p>
      <h2 class="section-title"><?= e(t('home.contact_title')) ?></h2>
      <p class="section-lead" style="margin-bottom:28px;"><?= e(t('home.contact_text')) ?></p>
      <div style="display:flex; flex-direction:column; gap:16px; margin-bottom:32px;">
        <?php if (!empty($settings['company_phone'])): ?>
          <div><span class="fc-label" style="color:var(--muted);"><?= e(t('common.phone')) ?></span><a href="tel:<?= e(preg_replace('/\s+/', '', $settings['company_phone'])) ?>" style="font-family:var(--serif); font-size:28px; color:var(--ink);" dir="ltr"><?= e($settings['company_phone']) ?></a></div>
        <?php endif; ?>
        <?php if (!empty($settings['company_email'])): ?>
          <div><span class="fc-label" style="color:var(--muted);"><?= e(t('common.email')) ?></span><a href="mailto:<?= e($settings['company_email']) ?>" style="font-size:17px; color:var(--ink);"><?= e($settings['company_email']) ?></a></div>
        <?php endif; ?>
      </div>
      <a class="btn btn-outline" href="<?= e(locale_url('contact', $locale)) ?>"><?= e(t('home.contact_button')) ?></a>
    </div>
    <div class="content-media reveal">
      <img src="https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=1200&q=80&auto=format&fit=crop" alt="<?= e(t('nav.contact')) ?>" loading="lazy" width="900" height="1000">
    </div>
  </div>
</section>
