<?php
// database/seeds/services_seed.php
// expects $pdo, $catIds in scope
$services = [
    [
        'slug' => 'construction-gros-oeuvre',
        'category' => 'construction',
        'icon' => 'building',
        'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?w=1200&q=80&auto=format&fit=crop',
        'sort' => 1, 'featured' => true,
        'fr' => ['title' => 'Construction & Gros œuvre', 'excerpt' => 'Des fondations aux structures porteuses, nous réalisons des ouvrages solides et durables.', 'body' => "Notre équipe prend en charge les travaux de construction et de gros œuvre avec une rigueur technique absolue. Nous assurons la maîtrise des fondations, des élévations, des dalles et des structures en béton armé, en respectant les normes en vigueur et les délais convenus.\n\nChaque chantier bénéficie d'un suivi précis, d'une coordination des corps de métier et d'un contrôle qualité à chaque étape.", 'scope' => "Fondations et terrassements\nStructures en béton armé\nDalles et planchers\nMurs porteurs et maçonnerie structurelle\nCoordination de chantier", 'benefits' => "Solidité structurelle\nRespect des normes\nSuivi de chantier rigoureux\nDélais maîtrisés"],
        'ar' => ['title' => 'البناء والأشغال الكبرى', 'excerpt' => 'من الأساسات إلى الهياكل الحاملة، ننجز أشغالاً متينة ودائمة.', 'body' => "يتولى فريقنا أعمال البناء والأشغال الكبرى بدقة تقنية عالية. نضمن إنجاز الأساسات والرفعات والبلاطات والهياكل الخرسانية المسلحة مع احترام المعايير المعمول بها والآجال المتفق عليها.\n\nيستفيد كل مشروع من متابعة دقيقة وتنسيق بين مختلف الاختصاصات ومراقبة للجودة في كل مرحلة.", 'scope' => "الأساسات وأشغال الحفر\nالهياكل الخرسانية المسلحة\nالبلاطات والأرضيات\nالجدران الحاملة\nتنسيق أشغال الورش", 'benefits' => "متانة هيكلية\nاحترام المعايير\nمتابعة دقيقة للورشة\nالتحكم في الآجال"],
        'en' => ['title' => 'Construction & Structural Works', 'excerpt' => 'From foundations to load-bearing structures, we deliver solid and durable works.', 'body' => "Our team handles construction and structural works with absolute technical rigor. We master foundations, elevations, slabs and reinforced concrete structures, complying with applicable standards and agreed timelines.\n\nEvery site benefits from precise supervision, trade coordination, and quality control at each stage.", 'scope' => "Foundations and earthworks\nReinforced concrete structures\nSlabs and floors\nLoad-bearing walls\nSite coordination", 'benefits' => "Structural durability\nStandards compliance\nRigorous site supervision\nControlled timelines"],
    ],
    [
        'slug' => 'maconnerie',
        'category' => 'construction',
        'icon' => 'wall',
        'image' => 'https://images.unsplash.com/photo-1621905252507-b35492cc74b4?w=1200&q=80&auto=format&fit=crop',
        'sort' => 2, 'featured' => false,
        'fr' => ['title' => 'Maçonnerie', 'excerpt' => 'Travaux de maçonnerie précis pour bâtir, cloisonner et structurer vos espaces.', 'body' => "Nous réalisons tous vos travaux de maçonnerie, du montage de murs à la création d'ouvertures, en passant par les ouvrages en briques, parpaings et pierre. Notre savoir-faire garantit des réalisations propres, alignées et durables.", 'scope' => "Montage de murs et cloisons\nCréation d'ouvertures\nOuvrages en briques/parpaings\nEnduits traditionnels\nReprises et modifications", 'benefits' => "Exécution précise\nMatériaux adaptés\nFinitions propres\nSolidité durable"],
        'ar' => ['title' => 'أشغال البناء', 'excerpt' => 'أعمال بناء دقيقة لبناء المساحات وتقسيمها وهيكلتها.', 'body' => "ننجز جميع أعمال البناء، من تشييد الجدران إلى فتح الفتحات، مروراً بالأشغال بالآجر والبلوك والحجر. تضمن خبرتنا إنجازات نظيفة ومتوازنة ودائمة.", 'scope' => "بناء الجدران والفواصل\nفتح الفتحات\nأشغال الآجر والبلوك\nالتلييس التقليدي\nالإصلاحات والتعديلات", 'benefits' => "تنفيذ دقيق\nمواد مناسبة\nتشطيبات نظيفة\nمتانة طويلة الأمد"],
        'en' => ['title' => 'Masonry', 'excerpt' => 'Precise masonry work to build, partition and structure your spaces.', 'body' => "We carry out all your masonry work, from wall construction to creating openings, including brick, block and stone work. Our expertise guarantees clean, aligned and durable results.", 'scope' => "Wall and partition construction\nOpening creation\nBrick/block work\nTraditional rendering\nRepairs and alterations", 'benefits' => "Precise execution\nSuitable materials\nClean finishes\nLasting strength"],
    ],
    [
        'slug' => 'placoplatre-cloisons-seches',
        'category' => 'amenagement',
        'icon' => 'layers',
        'image' => 'https://images.unsplash.com/photo-1517581177682-a085bb7ffb15?w=1200&q=80&auto=format&fit=crop',
        'sort' => 3, 'featured' => false,
        'fr' => ['title' => 'Placoplâtre & Cloisons sèches', 'excerpt' => 'Aménagement intérieur flexible et esthétique grâce aux solutions de cloisons sèches.', 'body' => "Nous concevons et installons des cloisons en placoplâtre pour structurer vos espaces avec rapidité et propreté. Idéal pour les bureaux, commerces et habitats, le placoplâtre offre une grande liberté d'aménagement et une finition impeccable.", 'scope' => "Cloisons de distribution\nDoublage des murs\nHabillage sur ossature métallique\nCoffrages et niches décoratives\nCorrections acoustiques", 'benefits' => "Pose rapide et propre\nFlexibilité d'aménagement\nFinition lisse prête à peindre\nBonne performance acoustique"],
        'ar' => ['title' => 'الجبس والبلاكو', 'excerpt' => 'تهيئة داخلية مرنة وجمالية بفضل حلول القواطع الجافة.', 'body' => "نصمم ونركب قواطع الجبس (البلاكو) لهيكلة مساحاتكم بسرعة ونظافة. مثالي للمكاتب والمحلات والمساكن، يوفر البلاكو حرية كبيرة في التهيئة وتشطيباً مثالياً.", 'scope' => "قواطع التوزيع\nتدعيم الجدران\nالتغطية بهياكل معدنية\nأقفاص ونيشات ديكورية\nتحسينات صوتية", 'benefits' => "تركيب سريع ونظيف\nمرونة في التهيئة\nتشطيب أملس جاهز للطلاء\nأداء صوتي جيد"],
        'en' => ['title' => 'Plasterboard & Drywall', 'excerpt' => 'Flexible and aesthetic interior layouts with drywall solutions.', 'body' => "We design and install plasterboard partitions to structure your spaces quickly and cleanly. Ideal for offices, retail and homes, drywall offers great layout freedom and an impeccable finish.", 'scope' => "Partition walls\nWall lining\nMetal frame cladding\nBulkheads and decorative niches\nAcoustic improvements", 'benefits' => "Fast, clean installation\nLayout flexibility\nSmooth paint-ready finish\nGood acoustic performance"],
    ],
    [
        'slug' => 'faux-plafonds',
        'category' => 'amenagement',
        'icon' => 'ceiling',
        'image' => 'https://images.unsplash.com/photo-1600607687939-ce8a6c25118c?w=1200&q=80&auto=format&fit=crop',
        'sort' => 4, 'featured' => true,
        'fr' => ['title' => 'Faux plafonds', 'excerpt' => 'Des plafonds élégants qui valorisent vos volumes et intègrent l\'éclairage.', 'body' => "Nous réalisons des faux plafonds en placoplâtre, dalles ou designs sur mesure pour sublimer vos intérieurs. Ils permettent d'intégrer l'éclairage, de masquer les réseaux techniques et d'améliorer le confort acoustique et thermique.", 'scope' => "Faux plafonds en placoplâtre\nPlafonds démontables\nPlafonds décoratifs avec LED\nIsolation intégrée\nTrappes de visite", 'benefits' => "Esthétique soignée\nIntégration d'éclairage\nIsolation thermique/acoustique\nFinitions sur mesure"],
        'ar' => ['title' => 'الأسقف المعلقة', 'excerpt' => 'أسقف أنيقة تُبرز مساحاتكم وتدمج الإضاءة.', 'body' => "ننجز أسقفاً معلقة من الجبس أو الألواح أو بتصاميم مخصصة لإضفاء جمال على interiorsكم. تتيح دمج الإضاءة وإخفاء الشبكات التقنية وتحسين الراحة الصوتية والحرارية.", 'scope' => "أسقف جبسية معلقة\nأسقف قابلة للفك\nأسقف ديكورية مع LED\nعزل مدمج\nفتحات صيانة", 'benefits' => "جمالية متقنة\nدمج الإضاءة\nعزل حراري وصوتي\nتشطيبات حسب الطلب"],
        'en' => ['title' => 'Suspended Ceilings', 'excerpt' => 'Elegant ceilings that enhance your spaces and integrate lighting.', 'body' => "We create suspended ceilings in plasterboard, tiles or custom designs to elevate your interiors. They integrate lighting, conceal technical networks and improve acoustic and thermal comfort.", 'scope' => "Plasterboard suspended ceilings\nModular ceilings\nDecorative ceilings with LED\nIntegrated insulation\nAccess hatches", 'benefits' => "Refined aesthetics\nLighting integration\nThermal/acoustic insulation\nCustom finishes"],
    ],
    [
        'slug' => 'cloisons-isolation',
        'category' => 'amenagement',
        'icon' => 'insulation',
        'image' => 'https://images.unsplash.com/photo-1600585154526-990dced4db0d?w=1200&q=80&auto=format&fit=crop',
        'sort' => 5, 'featured' => false,
        'fr' => ['title' => 'Cloisons & Isolation', 'excerpt' => 'Confort thermique et acoustique grâce à des solutions d\'isolation performantes.', 'body' => "Nous améliorons le confort de votre habitat ou de vos locaux grâce à des solutions d'isolation thermique et acoustique adaptées. Cloisons séparatives, doublages isolants et traitements acoustiques sont réalisés avec des matériaux performants.", 'scope' => "Isolation thermique intérieure\nIsolation acoustique\nCloisons séparatives\nDoublage avec isolant\nTraitement des ponts thermiques", 'benefits' => "Économies d'énergie\nConfort acoustique\nMeilleur confort quotidien\nValorisation du bien"],
        'ar' => ['title' => 'القواطع والعزل', 'excerpt' => 'راحة حرارية وصوتية بفضل حلول عزل فعّالة.', 'body' => "نحسّن راحة مسكنكم أو مقراتكم عبر حلول عزل حراري وصوتي ملائمة. يتم تنفيذ القواطع الفاصلة والتدعيم العازل والمعالجات الصوتية بمواد عالية الأداء.", 'scope' => "عزل حراري داخلي\nعزل صوتي\nقواطع فاصلة\nتدعيم مع عازل\nمعالجة الجسور الحرارية", 'benefits' => "توفير الطاقة\nراحة صوتية\nراحة يومية أفضل\nتثمين العقار"],
        'en' => ['title' => 'Partitions & Insulation', 'excerpt' => 'Thermal and acoustic comfort through high-performance insulation solutions.', 'body' => "We improve the comfort of your home or premises with suitable thermal and acoustic insulation solutions. Partition walls, insulated linings and acoustic treatments are carried out with high-performance materials.", 'scope' => "Interior thermal insulation\nAcoustic insulation\nPartition walls\nInsulated lining\nThermal bridge treatment", 'benefits' => "Energy savings\nAcoustic comfort\nBetter daily comfort\nProperty value enhancement"],
    ],
    [
        'slug' => 'renovation-complete',
        'category' => 'renovation',
        'icon' => 'renovation',
        'image' => 'https://images.unsplash.com/photo-1484154218962-a197022b5858?w=1200&q=80&auto=format&fit=crop',
        'sort' => 6, 'featured' => true,
        'fr' => ['title' => 'Rénovation complète', 'excerpt' => 'Transformez votre bien avec une rénovation maîtrisée de A à Z.', 'body' => "Nous prenons en charge la rénovation complète de maisons, appartements et locaux professionnels. De la démolition à la finition, nous coordonnons tous les corps de métier pour livrer un espace repensé, fonctionnel et élégant.", 'scope' => "Diagnostic et planification\nDémolition et préparation\nRénovation tous corps d'état\nMise aux normes\nFinitions haut de gamme", 'benefits' => "Un seul interlocuteur\nCoordination complète\nBudget maîtrisé\nRésultat clé en main"],
        'ar' => ['title' => 'التجديد الكامل', 'excerpt' => 'حوّلوا عقاركم مع تجديد متقن من الألف إلى الياء.', 'body' => "نتولى التجديد الكامل للمنازل والشقق والمحلات المهنية. من الهدم إلى التشطيب، ننسق جميع الاختصاصات لتسليم فضاء معاد التفكير فيه، وظيفي وأنيق.", 'scope' => "التشخيص والتخطيط\nالهدم والتحضير\nتجديد شامل\nالمطابقة للمعايير\nتشطيبات راقية", 'benefits' => "محاور واحد\nتنسيق كامل\nميزانية مضبوطة\nنتيجة جاهزة للسكن"],
        'en' => ['title' => 'Complete Renovation', 'excerpt' => 'Transform your property with a fully managed renovation from A to Z.', 'body' => "We handle complete renovation of houses, apartments and professional premises. From demolition to finishing, we coordinate all trades to deliver a reimagined, functional and elegant space.", 'scope' => "Assessment and planning\nDemolition and preparation\nAll-trades renovation\nStandards compliance\nHigh-end finishes", 'benefits' => "Single point of contact\nFull coordination\nControlled budget\nTurnkey result"],
    ],
    [
        'slug' => 'peinture',
        'category' => 'renovation',
        'icon' => 'paint',
        'image' => 'https://images.unsplash.com/photo-1562259949-e8e7689d7828?w=1200&q=80&auto=format&fit=crop',
        'sort' => 7, 'featured' => false,
        'fr' => ['title' => 'Peinture', 'excerpt' => 'Des finitions peinture impeccables pour sublimer vos murs et façades.', 'body' => "Nos peintres appliquent des finitions soignées en intérieur comme en extérieur. Préparation des supports, choix des teintes, application précise : nous garantissons un rendu durable et esthétique.", 'scope' => "Peinture intérieure\nPeinture extérieure\nPréparation des supports\nEffets décoratifs\nTraitement anti-humidité", 'benefits' => "Finitions impeccables\nPeintures durables\nConseil couleurs\nChantier propre"],
        'ar' => ['title' => 'الطلاء', 'excerpt' => 'تشطيبات طلاء متقنة لإبراز جمال جدرانكم وواجهاتكم.', 'body' => "يطبق رسامونا تشطيبات دقيقة داخل المباني وخارجها. تحضير الأسطح، اختيار الألوان، تطبيق دقيق: نضمن نتيجة دائمة وجمالية.", 'scope' => "طلاء داخلي\nطلاء خارجي\nتحضير الأسطح\nتأثيرات ديكورية\nمعالجة الرطوبة", 'benefits' => "تشطيبات مثالية\nطلاءات دائمة\nاستشارة في الألوان\nورشة نظيفة"],
        'en' => ['title' => 'Painting', 'excerpt' => 'Impeccable paint finishes to enhance your walls and facades.', 'body' => "Our painters apply careful finishes indoors and outdoors. Surface preparation, color selection, precise application: we guarantee a durable and aesthetic result.", 'scope' => "Interior painting\nExterior painting\nSurface preparation\nDecorative effects\nAnti-moisture treatment", 'benefits' => "Impeccable finishes\nDurable paints\nColor advice\nClean worksite"],
    ],
    [
        'slug' => 'decoration-finitions',
        'category' => 'amenagement',
        'icon' => 'decor',
        'image' => 'https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?w=1200&q=80&auto=format&fit=crop',
        'sort' => 8, 'featured' => false,
        'fr' => ['title' => 'Décoration & Finitions', 'excerpt' => 'Le détail qui fait la différence : des finitions haut de gamme pour un rendu unique.', 'body' => "Nous apportons la touche finale qui transforme un espace en lieu d'exception. Moulures, revêtements, éclairages décoratifs et finitions sur mesure : chaque détail est pensé pour refléter votre style.", 'scope' => "Finitions décoratives\nRevêtements muraux\nMoulures et corniches\nAgencements sur mesure\nConseil esthétique", 'benefits' => "Rendu haut de gamme\nAttention aux détails\nPersonnalisation\nCohérence esthétique"],
        'ar' => ['title' => 'الديكور والتشطيبات', 'excerpt' => 'التفاصيل التي تصنع الفرق: تشطيبات راقية لنتيجة فريدة.', 'body' => "نضيف اللمسة الأخيرة التي تحول الفضاء إلى مكان استثنائي. القوالب، الكسوات الجدارية، الإضاءات الديكورية والتشطيبات حسب الطلب: كل تفصيل مدروس ليعكس أسلوبكم.", 'scope' => "تشطيبات ديكورية\nكسوات جدارية\nقوالب وكرانيش\nتجهيزات حسب الطلب\nاستشارة جمالية", 'benefits' => "نتيجة راقية\nاهتمام بالتفاصيل\nتخصيص\nانسجام جمالي"],
        'en' => ['title' => 'Decoration & Finishing', 'excerpt' => 'The detail that makes the difference: premium finishes for a unique result.', 'body' => "We bring the final touch that transforms a space into something exceptional. Moldings, wall coverings, decorative lighting and custom finishes: every detail is designed to reflect your style.", 'scope' => "Decorative finishes\nWall coverings\nMoldings and cornices\nCustom fittings\nAesthetic advice", 'benefits' => "Premium result\nAttention to detail\nPersonalization\nAesthetic coherence"],
    ],
    [
        'slug' => 'carrelage-revetements',
        'category' => 'renovation',
        'icon' => 'tile',
        'image' => 'https://images.unsplash.com/photo-1600566753086-00f18fb6b3ea?w=1200&q=80&auto=format&fit=crop',
        'sort' => 9, 'featured' => false,
        'fr' => ['title' => 'Carrelage & Revêtements', 'excerpt' => 'Pose précise de carrelage et revêtements pour sols et murs durables.', 'body' => "Nous posons tous types de carrelage et revêtements de sol et mur : grès cérame, faïence, marbre, parquet et revêtements modernes. La préparation des supports et la précision de la pose garantissent un résultat durable.", 'scope' => "Carrelage sol et mur\nFaïence salle de bain/cuisine\nPose marbre et pierre\nParquet et sols modernes\nJoints et finitions", 'benefits' => "Pose précise\nLarge choix de matériaux\nDurabilité\nEntretien facilité"],
        'ar' => ['title' => 'البلاط والكسوات', 'excerpt' => 'تركيب دقيق للبلاط والكسوات لأرضيات وجدران متينة.', 'body' => "نركب جميع أنواع البلاط وكسوات الأرضيات والجدران: غريس، فايونس، رخام، باركيه وكسوات عصرية. تحضير الأسطح ودقة التركيب يضمنان نتيجة دائمة.", 'scope' => "بلاط الأرضيات والجدران\nفايونس الحمام والمطبخ\nتركيب الرخام والحجر\nباركيه وأرضيات عصرية\nالحشوات والتشطيبات", 'benefits' => "تركيب دقيق\nاختيار واسع للمواد\nمتانة\nسهولة الصيانة"],
        'en' => ['title' => 'Tiling & Flooring', 'excerpt' => 'Precise installation of tiles and coverings for durable floors and walls.', 'body' => "We install all types of tiles and floor/wall coverings: porcelain stoneware, ceramic, marble, parquet and modern coverings. Surface preparation and precise installation guarantee a durable result.", 'scope' => "Floor and wall tiling\nBathroom/kitchen ceramic\nMarble and stone installation\nParquet and modern floors\nGrouting and finishing", 'benefits' => "Precise installation\nWide material choice\nDurability\nEasy maintenance"],
    ],
    [
        'slug' => 'electricite',
        'category' => 'technique',
        'icon' => 'electric',
        'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?w=1200&q=80&auto=format&fit=crop',
        'sort' => 10, 'featured' => false,
        'fr' => ['title' => 'Électricité', 'excerpt' => 'Installations électriques sûres, conformes et adaptées à vos usages.', 'body' => "Nous réalisons vos installations électriques neuves et en rénovation : tableaux, câblage, éclairage, prises et mises aux normes. La sécurité et la fiabilité sont au cœur de chaque intervention.", 'scope' => "Installation électrique complète\nTableaux et protection\nÉclairage intérieur/extérieur\nPrises et réseaux\nMise aux normes", 'benefits' => "Sécurité garantie\nConformité\nFiabilité\nSolutions adaptées"],
        'ar' => ['title' => 'الكهرباء', 'excerpt' => 'تركيبات كهربائية آمنة ومطابقة ومكيفة مع استعمالاتكم.', 'body' => "ننجز تركيباتكم الكهربائية الجديدة وعند التجديد: اللوحات، الكابلات، الإضاءة، المقابس والمطابقة للمعايير. السلامة والموثوقية في صميم كل تدخل.", 'scope' => "تركيب كهربائي كامل\nاللوحات والحماية\nإضاءة داخلية/خارجية\nالمقابس والشبكات\nالمطابقة للمعايير", 'benefits' => "سلامة مضمونة\nمطابقة\nموثوقية\nحلول ملائمة"],
        'en' => ['title' => 'Electrical Installation', 'excerpt' => 'Safe, compliant electrical installations adapted to your needs.', 'body' => "We carry out new and renovation electrical installations: panels, wiring, lighting, outlets and compliance upgrades. Safety and reliability are at the heart of every intervention.", 'scope' => "Complete electrical installation\nPanels and protection\nIndoor/outdoor lighting\nOutlets and networks\nStandards compliance", 'benefits' => "Guaranteed safety\nCompliance\nReliability\nTailored solutions"],
    ],
    [
        'slug' => 'plomberie',
        'category' => 'technique',
        'icon' => 'plumbing',
        'image' => 'https://images.unsplash.com/photo-1585704032915-c3400ca199e7?w=1200&q=80&auto=format&fit=crop',
        'sort' => 11, 'featured' => false,
        'fr' => ['title' => 'Plomberie', 'excerpt' => 'Des réseaux de plomberie fiables pour cuisine, salle de bain et sanitaires.', 'body' => "Nous assurons l'installation et la rénovation de vos réseaux de plomberie. Alimentation, évacuation, sanitaires et équipements : nous garantissons des installations étanches, durables et conformes.", 'scope' => "Réseaux d'alimentation et évacuation\nInstallation sanitaire\nSalle de bain et cuisine\nChauffe-eau\nRecherche et réparation de fuites", 'benefits' => "Installations étanches\nMatériaux de qualité\nIntervention soignée\nDurabilité"],
        'ar' => ['title' => 'السباكة', 'excerpt' => 'شبكات سباكة موثوقة للمطبخ والحمام والمرافق الصحية.', 'body' => "نضمن تركيب وتجديد شبكات السباكة لديكم. التغذية، التصريف، المعدات الصحية والتجهيزات: نضمن تركيبات محكمة ومتينة ومطابقة.", 'scope' => "شبكات التغذية والتصريف\nتركيب المعدات الصحية\nالحمام والمطبخ\nسخانات الماء\nالبحث عن التسريبات وإصلاحها", 'benefits' => "تركيبات محكمة\nمواد عالية الجودة\nتدخل متقن\nمتانة"],
        'en' => ['title' => 'Plumbing', 'excerpt' => 'Reliable plumbing networks for kitchens, bathrooms and sanitary facilities.', 'body' => "We handle installation and renovation of your plumbing networks. Supply, drainage, sanitary fixtures and equipment: we guarantee watertight, durable and compliant installations.", 'scope' => "Supply and drainage networks\nSanitary installation\nBathroom and kitchen\nWater heaters\nLeak detection and repair", 'benefits' => "Watertight installations\nQuality materials\nCareful workmanship\nDurability"],
    ],
    [
        'slug' => 'amenagement-interieur-exterieur',
        'category' => 'amenagement',
        'icon' => 'landscape',
        'image' => 'https://images.unsplash.com/photo-1600607687644-c7171b42498f?w=1200&q=80&auto=format&fit=crop',
        'sort' => 12, 'featured' => true,
        'fr' => ['title' => 'Aménagement intérieur & extérieur', 'excerpt' => 'Concevez des espaces de vie harmonieux, dedans comme dehors.', 'body' => "Nous aménageons vos espaces intérieurs et extérieurs pour créer des lieux fonctionnels, esthétiques et accueillants. Terrasses, jardins, façades, espaces de vie : nous donnons cohérence et caractère à votre propriété.", 'scope' => "Aménagement intérieur\nTerrasses et extérieurs\nFaçades et clôtures\nEspaces verts et durs\nAgencement sur mesure", 'benefits' => "Vision globale\nCohérence esthétique\nEspaces valorisés\nConfort de vie"],
        'ar' => ['title' => 'التهيئة الداخلية والخارجية', 'excerpt' => 'صمموا فضاءات عيش متناغمة داخلها وخارجها.', 'body' => "نهيئ فضاءاتكم الداخلية والخارجية لخلق أماكن وظيفية وجمالية ومرحبة. الشرفات، الحدائق، الواجهات، فضاءات العيش: نمنح عقاركم انسجاماً وشخصية.", 'scope' => "تهيئة داخلية\nشرفات ومساحات خارجية\nواجهات وسياجات\nمساحات خضراء وصلبة\nتجهيز حسب الطلب", 'benefits' => "رؤية شاملة\nانسجام جمالي\nتثمين الفضاءات\nراحة العيش"],
        'en' => ['title' => 'Interior & Exterior Fit-out', 'excerpt' => 'Design harmonious living spaces, inside and out.', 'body' => "We fit out your interior and exterior spaces to create functional, aesthetic and welcoming places. Terraces, gardens, facades, living spaces: we bring coherence and character to your property.", 'scope' => "Interior fit-out\nTerraces and outdoors\nFacades and fencing\nGreen and hard landscaping\nCustom layout", 'benefits' => "Holistic vision\nAesthetic coherence\nEnhanced spaces\nLiving comfort"],
    ],
    [
        'slug' => 'extensions-rehabilitation',
        'category' => 'construction',
        'icon' => 'extension',
        'image' => 'https://images.unsplash.com/photo-1600585154340-be6161a56a0c?w=1200&q=80&auto=format&fit=crop',
        'sort' => 13, 'featured' => false,
        'fr' => ['title' => 'Extensions & Réhabilitation', 'excerpt' => 'Agrandissez et redonnez vie à vos bâtiments avec des solutions sur mesure.', 'body' => "Nous réalisons des extensions et des projets de réhabilitation pour adapter vos bâtiments à vos nouveaux besoins. Surélévation, agrandissement ou remise en état : nous intégrons les nouvelles structures avec harmonie et solidité.", 'scope' => "Extensions de maison\nSurélévations\nRéhabilitation de bâtiments\nMise aux normes\nRenforcement structurel", 'benefits' => "Plus d'espace\nValorisation du patrimoine\nSolutions sur mesure\nIntégration harmonieuse"],
        'ar' => ['title' => 'التوسعات وإعادة التأهيل', 'excerpt' => 'وسّعوا مبانيكم وأعيدوا لها الحياة بحلول مخصصة.', 'body' => "ننجز التوسعات ومشاريع إعادة التأهيل لتكييف مبانيكم مع احتياجاتكم الجديدة. الرفع، التوسيع أو إعادة التهيئة: ندمج الهياكل الجديدة بتناغم ومتانة.", 'scope' => "توسعة المنازل\nالرفع العلوي\nإعادة تأهيل المباني\nالمطابقة للمعايير\nالتدعيم الهيكلي", 'benefits' => "مساحة أكبر\nتثمين الموروث\nحلول مخصصة\nاندماج متناغم"],
        'en' => ['title' => 'Extensions & Rehabilitation', 'excerpt' => 'Expand and revive your buildings with tailored solutions.', 'body' => "We carry out extensions and rehabilitation projects to adapt your buildings to your new needs. Elevation, expansion or refurbishment: we integrate new structures with harmony and strength.", 'scope' => "House extensions\nElevations\nBuilding rehabilitation\nStandards compliance\nStructural reinforcement", 'benefits' => "More space\nAsset value enhancement\nTailored solutions\nHarmonious integration"],
    ],
];

$stmtService = $pdo->prepare('INSERT INTO services (category_id, slug, icon, image_path, sort_order, is_published, is_featured, created_at, updated_at)
    VALUES (:cat, :slug, :icon, :img, :sort, true, :feat, NOW(), NOW()) ON CONFLICT (slug) DO NOTHING');
$stmtTrans = $pdo->prepare('INSERT INTO service_translations (service_id, locale, title, excerpt, body, scope, benefits, seo_title, seo_description)
    VALUES (:sid, :loc, :title, :excerpt, :body, :scope, :benefits, :seo_title, :seo_desc)
    ON CONFLICT (service_id, locale) DO NOTHING');

foreach ($services as $s) {
    $catId = $catIds[$s['category']] ?? null;
    $stmtService->execute([
        'cat' => $catId,
        'slug' => $s['slug'],
        'icon' => $s['icon'],
        'img' => $s['image'],
        'sort' => $s['sort'],
        'feat' => $s['featured'] ? 'true' : 'false',
    ]);
    $sid = (int)$pdo->query('SELECT id FROM services WHERE slug=' . $pdo->quote($s['slug']))->fetchColumn();
    foreach (['fr','ar','en'] as $loc) {
        $t = $s[$loc];
        $stmtTrans->execute([
            'sid' => $sid,
            'loc' => $loc,
            'title' => $t['title'],
            'excerpt' => $t['excerpt'],
            'body' => $t['body'],
            'scope' => $t['scope'],
            'benefits' => $t['benefits'],
            'seo_title' => $t['title'] . ' — Atelier Bâti',
            'seo_desc' => $t['excerpt'],
        ]);
    }
}
echo "Services seeded.\n";
