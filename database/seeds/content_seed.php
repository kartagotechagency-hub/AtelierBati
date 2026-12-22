<?php
// database/seeds/content_seed.php
// expects $pdo, $catIds
$projects = [
    [
        'slug' => 'villa-contemporaine-lyon',
        'category' => 'residentiel',
        'location' => 'Lyon',
        'project_type' => 'Villa',
        'surface_m2' => 320,
        'completed_at' => '2025-06-15',
        'featured' => true,
        'image' => 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1400&q=80&auto=format&fit=crop',
        'images' => [
            'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?w=1400&q=80&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1400&q=80&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1600566753190-17f0baa2a6c3?w=1400&q=80&auto=format&fit=crop',
        ],
        'fr' => ['title' => 'Villa contemporaine (démo)', 'excerpt' => 'Projet de démonstration : construction et finitions haut de gamme pour une villa familiale lumineuse.', 'body' => "Projet de démonstration / sample project. Construction complète d'une villa contemporaine mettant en valeur les volumes, la lumière naturelle et des finitions raffinées. Les travaux ont inclus le gros œuvre, les menuiseries, le revêtement, l'électricité, la plomberie et l'aménagement extérieur."],
        'ar' => ['title' => 'فيلا عصرية (نموذج)', 'excerpt' => 'مشروع توضيحي: بناء وتشطيبات راقية لفيلا عائلية مضيئة.', 'body' => "مشروع توضيحي / Sample project. بناء كامل لفيلا عصرية تبرز المساحات والإضاءة الطبيعية والتشطيبات الراقية. شملت الأشغال الهيكل والألمنيوم والتكسية والكهرباء والسباكة والتجهيز الخارجي."],
        'en' => ['title' => 'Contemporary Villa (Sample)', 'excerpt' => 'Sample project: high-end construction and finishes for a bright family villa.', 'body' => "Sample project / projet de démonstration. Complete construction of a contemporary villa highlighting volumes, natural light and refined finishes. Works included structural work, joinery, cladding, electrical, plumbing and outdoor fit-out."],
    ],
    [
        'slug' => 'renovation-appartement-sousse',
        'category' => 'residentiel',
        'location' => 'Bordeaux',
        'project_type' => 'Appartement',
        'surface_m2' => 140,
        'completed_at' => '2025-03-10',
        'featured' => true,
        'image' => 'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1400&q=80&auto=format&fit=crop',
        'images' => [
            'https://images.unsplash.com/photo-1600210492486-724fe5c67fb0?w=1400&q=80&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1400&q=80&auto=format&fit=crop',
        ],
        'fr' => ['title' => "Rénovation d'appartement (démo)", 'excerpt' => "Projet de démonstration : transformation complète d'un appartement avec une palette minérale et chaleureuse.", 'body' => "Projet de démonstration / sample project. Rénovation complète d'un appartement familial. Redistribution des espaces, faux plafonds, éclairage intégré, peinture, carrelage et menuiserie sur mesure pour un résultat moderne et confortable."],
        'ar' => ['title' => 'تجديد شقة (نموذج)', 'excerpt' => 'مشروع توضيحي: تحويل كامل لشقة بألوان معدنية ودافئة.', 'body' => "مشروع توضيحي / Sample project. تجديد كامل لشقة عائلية. إعادة توزيع المساحات، أسقف معلقة، إضاءة مدمجة، طلاء، بلاط ونجارة حسب الطلب لنتيجة عصرية ومريحة."],
        'en' => ['title' => 'Apartment Renovation (Sample)', 'excerpt' => 'Sample project: complete transformation of an apartment with a warm mineral palette.', 'body' => "Sample project / projet de démonstration. Complete renovation of a family apartment. Space redistribution, suspended ceilings, integrated lighting, painting, tiling and custom joinery for a modern, comfortable result."],
    ],
    [
        'slug' => 'espace-commercial-la-marsa',
        'category' => 'commercial',
        'location' => 'Paris',
        'project_type' => 'Commercial',
        'surface_m2' => 210,
        'completed_at' => '2024-11-20',
        'featured' => true,
        'image' => 'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1400&q=80&auto=format&fit=crop',
        'images' => [
            'https://images.unsplash.com/photo-1497366216548-37526070297c?w=1400&q=80&auto=format&fit=crop',
            'https://images.unsplash.com/photo-1497366811353-6870744d04b2?w=1400&q=80&auto=format&fit=crop',
        ],
        'fr' => ['title' => 'Espace commercial (démo)', 'excerpt' => "Projet de démonstration : aménagement d'un espace professionnel sobre et accueillant.", 'body' => "Projet de démonstration / sample project. Aménagement d'un local commercial avec optimisation des circulations, cloisons sèches, éclairage architectural et finitions premium adaptées à l'image de marque."],
        'ar' => ['title' => 'فضاء تجاري (نموذج)', 'excerpt' => 'مشروع توضيحي: تهيئة فضاء مهني أنيق ومرحّب.', 'body' => "مشروع توضيحي / Sample project. تهيئة محل تجاري مع تحسين مسارات الحركة، قواطع جبسية، إضاءة معمارية وتشطيبات راقية ملائمة لصورة العلامة."],
        'en' => ['title' => 'Commercial Space (Sample)', 'excerpt' => 'Sample project: fit-out of a clean and welcoming professional space.', 'body' => "Sample project / projet de démonstration. Fit-out of a commercial space with optimized circulation, drywall partitions, architectural lighting and premium finishes aligned with the brand image."],
    ],
];

$insP = $pdo->prepare("INSERT INTO projects (category_id,slug,location,project_type,surface_m2,completed_at,is_published,is_featured,is_demo,created_at,updated_at)
VALUES (:cat,:slug,:loc,:type,:surface,:completed,true,:featured,true,NOW(),NOW())
ON CONFLICT (slug) DO UPDATE SET category_id=EXCLUDED.category_id,location=EXCLUDED.location,project_type=EXCLUDED.project_type,surface_m2=EXCLUDED.surface_m2,completed_at=EXCLUDED.completed_at,is_published=true,is_featured=EXCLUDED.is_featured,is_demo=true,updated_at=NOW()");
$findP = $pdo->prepare('SELECT id FROM projects WHERE slug=:s');
$upsertPT = $pdo->prepare("INSERT INTO project_translations (project_id,locale,title,excerpt,body) VALUES (:pid,:loc,:title,:excerpt,:body)
ON CONFLICT (project_id,locale) DO UPDATE SET title=EXCLUDED.title,excerpt=EXCLUDED.excerpt,body=EXCLUDED.body");
$checkImg = $pdo->prepare('SELECT id FROM project_images WHERE project_id=:pid AND path=:path LIMIT 1');
$insImg = $pdo->prepare('INSERT INTO project_images (project_id,path,kind,sort_order,created_at) VALUES (:pid,:path,:kind,:sort,NOW())');
$hasCover = $pdo->prepare("SELECT id FROM project_images WHERE project_id=:pid AND kind='cover' LIMIT 1");

foreach ($projects as $p) {
    $insP->execute([
        'cat'=>$catIds[$p['category']] ?? null,
        'slug'=>$p['slug'],
        'loc'=>$p['location'],
        'type'=>$p['project_type'],
        'surface'=>$p['surface_m2'],
        'completed'=>$p['completed_at'],
        'featured'=>$p['featured'] ? 'true':'false',
    ]);
    $findP->execute(['s'=>$p['slug']]);
    $pid = (int)$findP->fetchColumn();
    foreach (['fr','ar','en'] as $loc) {
        $t = $p[$loc];
        $upsertPT->execute(['pid'=>$pid,'loc'=>$loc,'title'=>$t['title'],'excerpt'=>$t['excerpt'],'body'=>$t['body']]);
    }
    $hasCover->execute(['pid'=>$pid]);
    $coverExists = (bool)$hasCover->fetchColumn();
    foreach ($p['images'] as $i => $imgUrl) {
        $checkImg->execute(['pid'=>$pid,'path'=>$imgUrl]);
        if ($checkImg->fetchColumn()) continue;
        $kind = (!$coverExists && $i === 0) ? 'cover' : 'gallery';
        $insImg->execute(['pid'=>$pid,'path'=>$imgUrl,'kind'=>$kind,'sort'=>$i]);
        if ($kind === 'cover') $coverExists = true;
    }
}

// FAQs
$faqs = [
    ['page'=>'home','sort'=>1,'fr'=>['q'=>"Quels types de projets prenez-vous en charge ?",'a'=>"Nous prenons en charge les projets de construction, rénovation, aménagement intérieur et travaux techniques pour les particuliers et les professionnels."],'ar'=>['q'=>"ما أنواع المشاريع التي تتكفلون بها؟",'a'=>"نتكفل بمشاريع البناء والتجديد والتهيئة الداخلية والأشغال التقنية للأفراد والمهنيين."],'en'=>['q'=>"What types of projects do you handle?",'a'=>"We handle construction, renovation, interior fit-out and technical works for both residential and professional clients."]],
    ['page'=>'home','sort'=>2,'fr'=>['q'=>"Le devis est-il gratuit ?",'a'=>"Oui. La demande de devis via notre site est gratuite et sans engagement. Nous revenons vers vous après analyse de votre besoin."],'ar'=>['q'=>"هل عرض السعر مجاني؟",'a'=>"نعم. طلب عرض السعر عبر موقعنا مجاني وبدون التزام. نتواصل معكم بعد دراسة طلبكم."],'en'=>['q'=>"Is the quote free?",'a'=>"Yes. Requesting a quote through our website is free and without obligation. We get back to you after reviewing your needs."]],
    ['page'=>'home','sort'=>3,'fr'=>['q'=>"Intervenez-vous partout en France ?",'a'=>"Nous étudions les projets selon leur localisation et leur nature. Indiquez votre d?partement/r?gion dans le formulaire de devis pour que nous puissions vous répondre précisément."],'ar'=>['q'=>"هل تتدخلون في كامل تونس؟",'a'=>"ندرس المشاريع حسب موقعها وطبيعتها. اذكروا الولاية في نموذج طلب السعر لنجيبكم بدقة."],'en'=>['q'=>"Do you operate across France?",'a'=>"We review projects based on location and scope. Indicate your city and region/department in the quote form so we can respond accurately."]],
    ['page'=>'faq','sort'=>4,'fr'=>['q'=>"Quels sont les délais moyens pour un devis ?",'a'=>"Les délais dépendent de la complexité du projet. Nous vous contactons rapidement pour clarifier les détails puis vous transmettre une estimation ou un devis."],'ar'=>['q'=>"ما هي المدة المعتادة للحصول على عرض سعر؟",'a'=>"تعتمد المدة على تعقيد المشروع. نتصل بكم بسرعة لتوضيح التفاصيل ثم نرسل لكم تقديرا أو عرض سعر."],'en'=>['q'=>"How long does it take to receive a quote?",'a'=>"Timelines depend on project complexity. We contact you quickly to clarify details, then provide an estimate or quote."]],
    ['page'=>'faq','sort'=>5,'fr'=>['q'=>"Puis-je joindre des plans ou des photos ?",'a'=>"Oui. Le formulaire de devis accepte les images et documents (PDF, images). Les fichiers sont transmis de manière sécurisée."],'ar'=>['q'=>"هل يمكنني إرفاق مخططات أو صور؟",'a'=>"نعم. يقبل نموذج طلب السعر الصور والملفات (PDF وصور). يتم إرسال الملفات بشكل آمن."],'en'=>['q'=>"Can I attach plans or photos?",'a'=>"Yes. The quote form accepts images and documents (PDF, images). Files are transmitted securely."]],
];
$insF = $pdo->prepare("INSERT INTO faqs (page,sort_order,is_published,created_at) VALUES (:p,:s,true,NOW()) RETURNING id");
$checkF = $pdo->prepare("SELECT f.id FROM faqs f JOIN faq_translations ft ON ft.faq_id=f.id AND ft.locale='fr' WHERE ft.question=:q LIMIT 1");
$upsertFT = $pdo->prepare("INSERT INTO faq_translations (faq_id,locale,question,answer) VALUES (:id,:loc,:q,:a) ON CONFLICT (faq_id,locale) DO UPDATE SET question=EXCLUDED.question, answer=EXCLUDED.answer");
foreach ($faqs as $f) {
    $checkF->execute(['q'=>$f['fr']['q']]);
    $fid = (int)$checkF->fetchColumn();
    if (!$fid) {
        $insF->execute(['p'=>$f['page'],'s'=>$f['sort']]);
        $fid = (int)$insF->fetchColumn();
    }
    foreach (['fr','ar','en'] as $loc) {
        $upsertFT->execute(['id'=>$fid,'loc'=>$loc,'q'=>$f[$loc]['q'],'a'=>$f[$loc]['a']]);
    }
}
