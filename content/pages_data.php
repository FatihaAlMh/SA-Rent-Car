<?php
/**
 * SA Rent Car — Multilingual Commercial, Feature & Regional SEO Pages Data
 * Keys map logical page groups -> alternates (hreflang) -> localized content.
 */
return [
    'home' => [
        'priority'   => '1.0',
        'alternates' => ['fr' => '/', 'en' => '/en/', 'ar' => '/ar/'],
        'langs'      => [
            'en' => [
                'path'        => '/en/',
                'title'       => 'Car Rental Management Software | SA Rent Car SaaS',
                'description' => 'Cloud car rental management software: fleet tracking, double-booking prevention, e-signed PDF contracts, ID/license OCR, online booking website & mobile app.',
                'h1'          => 'All-in-One Car Rental Management Software for Modern Agencies',
                'lead'        => 'Run your rental fleet, prevent double bookings, generate e-signed PDF contracts in seconds, and launch an SEO-ready online booking website with SA Rent Car.',
                'cta_label'   => 'View Pricing',
                'cta_url'     => '/en/pricing/',
                'sections'    => [
                    ['h2' => 'Fleet & Maintenance Control', 'body' => 'Track every vehicle in real time: availability calendar, mileage alerts, oil changes, insurance and technical inspection expiry reminders, and profitability per car.'],
                    ['h2' => 'Online Booking Website Connected to Your ERP', 'body' => 'Give customers a branded, mobile-friendly booking storefront synced live with your fleet availability so you never overbook.'],
                    ['h2' => 'Mobile App, ID/License OCR & AI Damage Inspection', 'body' => 'Scan driver licenses and ID cards on iOS/Android to auto-fill rental contracts, capture WhatsApp e-signatures, and document vehicle condition with AI damage inspection.'],
                ],
                'faq' => [
                    ['q' => 'What is SA Rent Car?', 'a' => 'SA Rent Car is a multi-tenant cloud ERP, online booking engine, and mobile app built specifically for car rental agencies.'],
                    ['q' => 'Can I manage multiple branches and currencies?', 'a' => 'Yes. Manage multiple branches, staff roles, and local currencies (MAD, EUR, USD, DZD, TND, XOF) from one dashboard.'],
                ],
            ],
            'ar' => [
                'path'        => '/ar/',
                'title'       => 'برنامج تسيير وكالة كراء السيارات | SA Rent Car',
                'description' => 'برنامج سحابي متكامل لإدارة وكالات كراء السيارات: تتبع الأسطول، منع تداخل الحجوزات، عقود PDF بالتوقيع الإلكتروني، مسح رخصة السياقة وموقع حجز إلكتروني.',
                'h1'          => 'برنامج متكامل لتسيير وكالات كراء السيارات',
                'lead'        => 'أدر أسطولك، امنع تداخل الحجوزات، أنشئ عقود كراء PDF بالتوقيع الإلكتروني في ثوانٍ، وامتلك موقع حجز إلكتروني مرتبط بأسطولك مباشرة.',
                'cta_label'   => 'عرض الأسعار',
                'cta_url'     => '/ar/pricing/',
                'sections'    => [
                    ['h2' => 'إدارة الأسطول والصيانة والتنبيهات', 'body' => 'تتبع حالة كل سيارة لحظياً: الحجوزات، عداد الكيلومترات، مواعيد تغيير الزيت، انتهاء التأمين والفحص التقني، وصافي الربح لكل مركبة.'],
                    ['h2' => 'موقع حجز إلكتروني متصل بالنظام', 'body' => 'احصل على موقع احترافي لوكالتك يعرض السيارات المتاحة فعلياً مع الأسعار والحجز المباشر دون عمولات وسطاء.'],
                    ['h2' => 'تطبيق جوال ومسح البطاقة الوطنية ورخصة السياقة', 'body' => 'امسح البطاقة الوطنية ورخصة السياقة لتعبئة العقد تلقائياً، ووثّق حالة السيارة قبل وبعد الكراء بتقنية الذكاء الاصطناعي.'],
                ],
                'faq' => [
                    ['q' => 'هل يدعم البرنامج عدة فروع ومستخدمين؟', 'a' => 'نعم، يمكنك إدارة عدة وكالات وتحديد صلاحيات دقيقة لكل موظف أو تجاري مع عزل كامل للبيانات.'],
                    ['q' => 'كم يستغرق تفعيل حساب الوكالة؟', 'a' => 'يتم تفعيل حسابك وربط موقعك الإلكتروني في أقل من 15 دقيقة بعد اختيار الباقة المناسبة.'],
                ],
            ],
        ],
    ],

    'pricing' => [
        'priority'   => '0.9',
        'show_plans' => true,
        'alternates' => ['fr' => '/tarifs/', 'en' => '/en/pricing/', 'ar' => '/ar/pricing/'],
        'langs'      => [
            'fr' => [
                'path'        => '/tarifs/',
                'title'       => 'Tarifs Logiciel Location Voiture | SA Rent Car',
                'description' => 'Découvrez les abonnements SA Rent Car pour agences de location de voitures : ERP cloud, contrats PDF e-signés, site de réservation et app mobile sans commission.',
                'h1'          => 'Tarifs transparents pour votre agence de location',
                'lead'        => 'Choisissez le forfait adapté à la taille de votre flotte. Zéro commission sur vos réservations en ligne, support réactif et mise en service en 15 minutes.',
                'cta_label'   => 'Activer mon agence',
                'cta_url'     => '/#contact-society',
                'sections'    => [
                    ['h2' => 'Tout inclus, sans commission par réservation', 'body' => 'Contrairement aux plateformes intermédiaires qui prélèvent 15 % à 25 % par location, SA Rent Car fonctionne par abonnement fixe mensuel ou annuel.'],
                ],
                'faq' => [
                    ['q' => 'Puis-je changer de plan quand ma flotte grandit ?', 'a' => 'Oui, vous pouvez passer au plan supérieur à tout moment sans perdre vos contrats, clients ni historique de flotte.'],
                    ['q' => 'Le site vitrine de réservation est-il inclus ?', 'a' => 'Le site vitrine connecté à votre flotte en temps réel est inclus dès le plan Business Pro, avec option de nom de domaine personnalisé.'],
                ],
            ],
            'en' => [
                'path'        => '/en/pricing/',
                'title'       => 'Car Rental Software Pricing & Plans | SA Rent Car',
                'description' => 'Simple monthly and yearly plans for car rental agencies. Includes cloud fleet ERP, e-signed PDF contracts, online booking site, and zero booking commissions.',
                'h1'          => 'Transparent Car Rental Software Pricing',
                'lead'        => 'Pick a plan that matches your fleet size. Zero commission on direct bookings and fast onboarding.',
                'cta_label'   => 'Activate Your Agency',
                'cta_url'     => '/#contact-society',
                'sections'    => [
                    ['h2' => 'Zero Commission on Direct Bookings', 'body' => 'Keep 100% of your rental revenue with predictable monthly or annual subscription pricing.'],
                ],
                'faq' => [
                    ['q' => 'Can I upgrade as my fleet grows?', 'a' => 'Yes, upgrade anytime with zero data loss or downtime.'],
                ],
            ],
            'ar' => [
                'path'        => '/ar/pricing/',
                'title'       => 'أسعار برنامج تسيير كراء السيارات | SA Rent Car',
                'description' => 'باقات شهرية وسنوية مرنة لوكالات كراء السيارات بدون عمولات على الحجوزات، تشمل نظام ERP، العقود الإلكترونية وموقع الحجز.',
                'h1'          => 'باقات وأسعار واضحة لوكالة كراء السيارات',
                'lead'        => 'اختر الباقة المناسبة لعدد سياراتك بدون أي عمولة على حجوزات الزبناء.',
                'cta_label'   => 'تفعيل الوكالة الآن',
                'cta_url'     => '/#contact-society',
                'sections'    => [
                    ['h2' => 'بدون عمولة على الحجوزات', 'body' => 'احتفظ بنسبة 100% من أرباحك مع اشتراك ثابت ومزايا متكاملة.'],
                ],
                'faq' => [
                    ['q' => 'هل يمكنني الترقية لاحقاً عند زيادة عدد السيارات؟', 'a' => 'نعم، يمكنك الترقية في أي وقت مع الاحتفاظ بجميع بياناتك وعقودك.'],
                ],
            ],
        ],
    ],

    'fleet' => [
        'priority'   => '0.9',
        'alternates' => ['fr' => '/logiciel-gestion-flotte/', 'en' => '/en/fleet-management-software/', 'ar' => '/ar/fleet-management/'],
        'langs'      => [
            'fr' => [
                'path'        => '/logiciel-gestion-flotte/',
                'title'       => 'Logiciel de Gestion de Flotte Location | SA Rent Car',
                'description' => 'Pilotez votre parc automobile de location : planning visuel anti-doublon, alertes vidange/assurance/visite technique, traites et rentabilité par véhicule.',
                'h1'          => 'Logiciel de gestion de flotte pour agences de location',
                'lead'        => 'Centralisez chaque véhicule, anticipez les entretiens obligatoires et mesurez la rentabilité nette de votre parc en un coup d\'œil.',
                'cta_label'   => 'Voir les tarifs',
                'cta_url'     => '/tarifs/',
                'sections'    => [
                    ['h2' => 'Planning de disponibilité anti-doublon', 'body' => 'Visualisez en temps réel les véhicules en parc, loués, réservés ou en maintenance. Le moteur vérifie automatiquement les chevauchements de dates avant toute confirmation.'],
                    ['h2' => 'Alertes automatiques entretien, assurance et visite technique', 'body' => 'Recevez des alertes avant chaque échéance : vidange, chaîne de distribution, assurance, visite technique, autorisation de circulation et traites bancaires.'],
                    ['h2' => 'Rentabilité réelle par voiture', 'body' => 'Comparez les revenus locatifs générés face aux coûts de réparations, sinistres, infractions et mensualités pour identifier vos modèles les plus rentables.'],
                ],
                'faq' => [
                    ['q' => 'Combien de véhicules puis-je gérer ?', 'a' => 'De 10 véhicules pour une agence indépendante jusqu\'à une flotte illimitée en multi-agences sur le plan Enterprise.'],
                    ['q' => 'Puis-je suivre les infractions et accidents ?', 'a' => 'Oui, chaque infraction et sinistre est rattaché au véhicule et au contrat concerné pour identifier immédiatement le conducteur responsable.'],
                ],
            ],
            'en' => [
                'path'        => '/en/fleet-management-software/',
                'title'       => 'Car Rental Fleet Management Software | SA Rent Car',
                'description' => 'Manage rental vehicles, prevent double bookings, automate maintenance & insurance alerts, and track profitability per car in real time.',
                'h1'          => 'Car Rental Fleet Management Software',
                'lead'        => 'Keep every vehicle profitable, compliant, and ready to rent with automated maintenance alerts and live availability calendars.',
                'cta_label'   => 'See Pricing',
                'cta_url'     => '/en/pricing/',
                'sections'    => [
                    ['h2' => 'Live Availability & Anti-Overbooking Engine', 'body' => 'Every booking and contract checks live availability across all branches so you never double-book a car.'],
                    ['h2' => 'Automated Maintenance & Compliance Alerts', 'body' => 'Track oil changes, timing belts, insurance renewals, inspections, and loan instalments automatically.'],
                ],
                'faq' => [
                    ['q' => 'Does it support multiple branches?', 'a' => 'Yes, assign vehicles and staff per branch with centralized reporting.'],
                ],
            ],
            'ar' => [
                'path'        => '/ar/fleet-management/',
                'title'       => 'برنامج إدارة أسطول كراء السيارات | SA Rent Car',
                'description' => 'تتبع أسطول سياراتك، جدول الحجوزات، تنبيهات الصيانة والتأمين والفحص التقني وربحية كل سيارة بدقة.',
                'h1'          => 'برنامج إدارة أسطول كراء السيارات',
                'lead'        => 'تحكم كامل في سياراتك وصيانتها وربحيتها من لوحة تحكم واحدة.',
                'cta_label'   => 'عرض الأسعار',
                'cta_url'     => '/ar/pricing/',
                'sections'    => [
                    ['h2' => 'منع تداخل الحجوزات وتنبيهات الصيانة', 'body' => 'تنبيهات تلقائية قبل انتهاء التأمين والفحص التقني ومواعيد تغيير الزيت.'],
                ],
                'faq' => [],
            ],
        ],
    ],

    'storefront_feature' => [
        'priority'   => '0.8',
        'alternates' => ['fr' => '/site-reservation-location-voiture/', 'en' => '/en/car-rental-booking-website/'],
        'langs'      => [
            'fr' => [
                'path'        => '/site-reservation-location-voiture/',
                'title'       => 'Site de Réservation Location de Voitures | SA Rent Car',
                'description' => 'Créez un site vitrine de location de voitures optimisé SEO et connecté à votre ERP : disponibilités en direct, devis garanti et réservations sans commission.',
                'h1'          => 'Site vitrine de réservation en ligne connecté à votre flotte',
                'lead'        => 'Transformez vos visiteurs Google en réservations directes grâce à une vitrine rapide, optimisée pour le référencement local et synchronisée en temps réel.',
                'cta_label'   => 'Voir une démo vitrine',
                'cta_url'     => '/agences/geoparc/',
                'sections'    => [
                    ['h2' => 'Synchronisation instantanée avec votre ERP', 'body' => 'Dès qu\'un véhicule est loué au comptoir, il disparaît automatiquement des créneaux disponibles sur votre site web.'],
                    ['h2' => 'Conçu pour le SEO local (Google)', 'body' => 'URLs propres, balises structurées AutoRental et Car, visibilité dans l\'annuaire SA Rent Car par ville et compatibilité nom de domaine personnalisé.'],
                ],
                'faq' => [
                    ['q' => 'Puis-je utiliser mon propre nom de domaine ?', 'a' => 'Oui, votre vitrine est accessible immédiatement sur sarentcar.ma/agences/votre-agence/ et peut aussi être déployée sur votre propre domaine.'],
                ],
            ],
            'en' => [
                'path'        => '/en/car-rental-booking-website/',
                'title'       => 'Car Rental Booking Website Builder | SA Rent Car',
                'description' => 'Launch an SEO-ready car rental booking website synced live with your fleet ERP. Capture commission-free direct bookings 24/7.',
                'h1'          => 'SEO-Ready Car Rental Booking Website',
                'lead'        => 'Turn local search traffic into direct bookings with a storefront synced live with your fleet availability.',
                'cta_label'   => 'View Live Demo',
                'cta_url'     => '/agences/geoparc/',
                'sections'    => [
                    ['h2' => 'Real-Time Fleet Sync & Structured Data', 'body' => 'Automatic AutoRental and Car JSON-LD schema helps your agency rank in local Google searches.'],
                ],
                'faq' => [],
            ],
        ],
    ],

    'contracts' => [
        'priority'   => '0.8',
        'alternates' => ['fr' => '/contrat-location-voiture-pdf-signature/', 'en' => '/en/digital-car-rental-contracts/'],
        'langs'      => [
            'fr' => [
                'path'        => '/contrat-location-voiture-pdf-signature/',
                'title'       => 'Contrat Location Voiture PDF & E-Signature | SA Rent Car',
                'description' => 'Générez vos contrats de location PDF en 1 clic avec scan CIN/Permis OCR, QR code de vérification et signature électronique à valeur probante via WhatsApp.',
                'h1'          => 'Contrats de location PDF, scan CIN/Permis & signature électronique',
                'lead'        => 'Éliminez la saisie manuelle et les litiges : scannez le permis, envoyez le lien de signature sur WhatsApp et archivez un PDF horodaté.',
                'cta_label'   => 'Découvrir les tarifs',
                'cta_url'     => '/tarifs/',
                'sections'    => [
                    ['h2' => 'Scan OCR CIN & Permis de conduire', 'body' => 'Remplissez automatiquement la fiche client et le contrat à partir d\'une photo de la CIN ou du permis.'],
                    ['h2' => 'Signature électronique & piste d\'audit légale', 'body' => 'Le client signe depuis son smartphone via lien sécurisé WhatsApp avec horodatage, IP et QR code d\'authenticité sur le PDF.'],
                ],
                'faq' => [
                    ['q' => 'Les devis et factures sont-ils aussi générés en PDF ?', 'a' => 'Oui, devis, contrats et factures avec TVA sont générés au format PDF avec QR code de vérification.'],
                ],
            ],
            'en' => [
                'path'        => '/en/digital-car-rental-contracts/',
                'title'       => 'Digital Car Rental Contracts & E-Signature | SA Rent Car',
                'description' => 'Generate PDF rental agreements in seconds with ID/license OCR, WhatsApp e-signature audit trail, and QR document verification.',
                'h1'          => 'Digital Car Rental Agreements & E-Signature',
                'lead'        => 'Automate contract creation with driver license OCR and legally auditable WhatsApp e-signatures.',
                'cta_label'   => 'See Pricing',
                'cta_url'     => '/en/pricing/',
                'sections'    => [
                    ['h2' => 'Zero Paperwork at Pickup', 'body' => 'Auto-fill agreements from ID scans and let renters sign on their phone in seconds.'],
                ],
                'faq' => [],
            ],
        ],
    ],

    'mobile_app' => [
        'priority'   => '0.8',
        'alternates' => ['fr' => '/application-mobile-location-voiture/', 'en' => '/en/car-rental-mobile-app/'],
        'langs'      => [
            'fr' => [
                'path'        => '/application-mobile-location-voiture/',
                'title'       => 'Application Mobile Location de Voitures | SA Rent Car',
                'description' => 'Gérez vos livraisons aéroport et retours véhicules depuis l\'application mobile iOS/Android SA Rent Car : scan permis, état des lieux photo et contrats.',
                'h1'          => 'Application mobile iOS & Android pour vos agents terrain',
                'lead'        => 'Livrez un véhicule à l\'aéroport ou en gare en 2 minutes : scannez le permis, faites l\'état des lieux photo et clôturez le contrat sur mobile.',
                'cta_label'   => 'Activer mon agence',
                'cta_url'     => '/tarifs/',
                'sections'    => [
                    ['h2' => 'Pensée pour les livraisons hors agence', 'body' => 'Vos agents disposent des réservations du jour, du scan OCR et de la signature client directement sur smartphone.'],
                ],
                'faq' => [],
            ],
            'en' => [
                'path'        => '/en/car-rental-mobile-app/',
                'title'       => 'Car Rental Mobile App (iOS & Android) | SA Rent Car',
                'description' => 'Handle airport handovers, license scanning, photo check-ins, and contract signing on iOS & Android with the SA Rent Car mobile app.',
                'h1'          => 'Mobile App for Car Rental Field Agents',
                'lead'        => 'Complete vehicle handovers and returns anywhere from iOS or Android.',
                'cta_label'   => 'See Pricing',
                'cta_url'     => '/en/pricing/',
                'sections'    => [
                    ['h2' => 'Fast Airport & Hotel Handovers', 'body' => 'Real-time sync with your back-office ERP and instant PDF contract delivery.'],
                ],
                'faq' => [],
            ],
        ],
    ],

    'ai_damage' => [
        'priority'   => '0.8',
        'alternates' => ['fr' => '/inspection-degats-ia/', 'en' => '/en/ai-vehicle-damage-inspection/'],
        'langs'      => [
            'fr' => [
                'path'        => '/inspection-degats-ia/',
                'title'       => 'Inspection Dégâts Voiture par IA | SA Rent Car',
                'description' => 'Détectez rayures, chocs et dommages au départ et au retour grâce à l\'inspection véhicule par intelligence artificielle intégrée à SA Rent Car.',
                'h1'          => 'État des lieux et inspection des dégâts par IA',
                'lead'        => 'Protégez votre flotte contre les litiges de restitution grâce à l\'analyse photo assistée par IA avant départ et au retour.',
                'cta_label'   => 'Découvrir les tarifs',
                'cta_url'     => '/tarifs/',
                'sections'    => [
                    ['h2' => 'Comparaison départ / retour horodatée', 'body' => 'Chaque photo d\'inspection est archivée avec le contrat correspondant pour prouver objectivement tout nouveau dommage.'],
                ],
                'faq' => [],
            ],
            'en' => [
                'path'        => '/en/ai-vehicle-damage-inspection/',
                'title'       => 'AI Car Rental Damage Inspection | SA Rent Car',
                'description' => 'Detect scratches and dents at check-out and check-in with built-in AI vehicle inspection to eliminate rental return disputes.',
                'h1'          => 'AI-Powered Vehicle Damage Inspection',
                'lead'        => 'Document vehicle condition objectively before and after every rental.',
                'cta_label'   => 'See Pricing',
                'cta_url'     => '/en/pricing/',
                'sections'    => [
                    ['h2' => 'Timestamped Proof Linked to Every Contract', 'body' => 'Reduce damage disputes and speed up turnarounds between rentals.'],
                ],
                'faq' => [],
            ],
        ],
    ],

    // Regional B2B Landing Pages (Francophone expansion)
    'maroc' => [
        'priority'   => '0.8',
        'alternates' => ['fr' => '/logiciel-location-voiture-maroc/'],
        'langs'      => [
            'fr' => [
                'path'        => '/logiciel-location-voiture-maroc/',
                'title'       => 'Logiciel Location de Voiture au Maroc | SA Rent Car',
                'description' => 'Le logiciel SaaS conçu pour les agences de location de voitures au Maroc : facturation MAD/TVA, scan CIN marocaine, contrats PDF, site vitrine et support local.',
                'h1'          => 'Logiciel de gestion de location de voitures au Maroc',
                'lead'        => 'Adapté aux réalités des loueurs marocains (Casablanca, Marrakech, Tanger, Rabat, Agadir, Tétouan) : facturation en MAD, scan CIN Marocaine, gestion des traites et chèques.',
                'cta_label'   => 'Voir les tarifs en MAD',
                'cta_url'     => '/tarifs/',
                'sections'    => [
                    ['h2' => 'Pensé pour la réglementation et la pratique marocaine', 'body' => 'Mentions légales ICE, RC, IF, Patente sur vos factures, TVA configurable, suivi des chèques clients/impayés, liste noire et scan OCR de la CIN marocaine.'],
                    ['h2' => 'Attirez les touristes et MRE avec votre site vitrine', 'body' => 'Votre agence apparaît dans notre annuaire par ville marocaine et dispose d\'une vitrine optimisée pour les recherches Google.'],
                ],
                'faq' => [
                    ['q' => 'Le support est-il basé au Maroc ?', 'a' => 'Oui, notre équipe basée à Tétouan vous accompagne par téléphone et WhatsApp 6j/7 en français et en arabe.'],
                ],
            ],
        ],
    ],

    'algerie' => [
        'priority'   => '0.7',
        'alternates' => ['fr' => '/logiciel-location-voiture-algerie/'],
        'langs'      => [
            'fr' => [
                'path'        => '/logiciel-location-voiture-algerie/',
                'title'       => 'Logiciel Location de Voiture en Algérie | SA Rent Car',
                'description' => 'Digitalisez votre agence de location de voitures en Algérie (Alger, Oran, Constantine) : gestion de flotte en DZD, contrats PDF, réservations en ligne et app mobile.',
                'h1'          => 'Logiciel de gestion de location de voitures en Algérie',
                'lead'        => 'Pilotez votre parc automobile en Algérie avec devise DZD, planning anti-doublon, contrats PDF rapides et site de réservation pour la diaspora et les clients locaux.',
                'cta_label'   => 'Demander une démo',
                'cta_url'     => '/#contact-society',
                'sections'    => [
                    ['h2' => 'Multi-devises (DZD / EUR) & gestion des cautions', 'body' => 'Configurez vos tarifs en Dinar Algérien ou Euro, suivez les cautions, prolongations et entretiens depuis n\'importe quel appareil.'],
                ],
                'faq' => [],
            ],
        ],
    ],

    'tunisie' => [
        'priority'   => '0.7',
        'alternates' => ['fr' => '/logiciel-location-voiture-tunisie/'],
        'langs'      => [
            'fr' => [
                'path'        => '/logiciel-location-voiture-tunisie/',
                'title'       => 'Logiciel Location de Voiture en Tunisie | SA Rent Car',
                'description' => 'Logiciel cloud pour agences de location de voitures en Tunisie (Tunis, Hammamet, Sousse, Djerba) : flotte en TND/EUR, réservations aéroport et contrats PDF.',
                'h1'          => 'Logiciel de gestion de location de voitures en Tunisie',
                'lead'        => 'Optimisez vos pics saisonniers et livraisons aéroport (Tunis-Carthage, Enfidha, Djerba) grâce au planning cloud et au site de réservation en ligne.',
                'cta_label'   => 'Demander une démo',
                'cta_url'     => '/#contact-society',
                'sections'    => [
                    ['h2' => 'Saisonnalité, livraisons aéroport et devis rapide', 'body' => 'Gérez vos tarifs haute/basse saison en TND ou EUR et confirmez vos réservations clients sur WhatsApp en un clic.'],
                ],
                'faq' => [],
            ],
        ],
    ],

    'france' => [
        'priority'   => '0.7',
        'alternates' => ['fr' => '/logiciel-location-voiture-france/'],
        'langs'      => [
            'fr' => [
                'path'        => '/logiciel-location-voiture-france/',
                'title'       => 'Logiciel Location Voiture France (EUR) | SA Rent Car',
                'description' => 'Alternative moderne et accessible aux ERP lourds pour loueurs indépendants en France : flotte en EUR, contrats e-signés, inspection IA et site vitrine.',
                'h1'          => 'Logiciel de location de voitures pour loueurs indépendants en France',
                'lead'        => 'Une plateforme complète en EUR, sans frais d\'installation lourds, pour gérer votre flotte courte ou moyenne durée et développer vos réservations directes.',
                'cta_label'   => 'Voir les tarifs',
                'cta_url'     => '/tarifs/',
                'sections'    => [
                    ['h2' => 'État des lieux IA et e-signature intégrés', 'body' => 'Sécurisez chaque location avec un contrat PDF signé électroniquement et un état des lieux photo horodaté.'],
                ],
                'faq' => [],
            ],
        ],
    ],

    'afrique' => [
        'priority'   => '0.7',
        'alternates' => ['fr' => '/logiciel-location-voiture-afrique/'],
        'langs'      => [
            'fr' => [
                'path'        => '/logiciel-location-voiture-afrique/',
                'title'       => 'Logiciel Location Voiture Afrique (FCFA) | SA Rent Car',
                'description' => 'Logiciel SaaS pour agences de location de véhicules en Afrique de l\'Ouest (Sénégal, Côte d\'Ivoire, Cameroun) : gestion de flotte XOF/XAF, mobile et contrats PDF.',
                'h1'          => 'Logiciel de gestion de location de voitures en Afrique francophone',
                'lead'        => 'Dakar, Abidjan, Douala : gérez votre flotte, vos chauffeurs/agents et vos encaissements en FCFA (XOF/XAF) sur web et mobile.',
                'cta_label'   => 'Demander une démo',
                'cta_url'     => '/#contact-society',
                'sections'    => [
                    ['h2' => 'Léger, rapide sur mobile et multi-agences', 'body' => 'Conçu pour fonctionner de manière fluide même sur connexion mobile, avec suivi des commerciaux et rapports de rentabilité.'],
                ],
                'faq' => [],
            ],
        ],
    ],
];
