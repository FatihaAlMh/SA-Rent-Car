<?php
/**
 * SA Rent Car — Rich Product Showcase Partial for saas_home.php
 * 1) Interactive Gestion ERP Screens (5 real app module tabs)
 * 2) Complete Web + Mobile + Storefront + Link Page Ecosystem
 * 3) Admin Space & Granular Roles (RBAC) Breakdown
 * 4) Full Service Deliverables Matrix
 * Supports FR / EN / AR (RTL).
 */
$rLang = $lang ?? 'fr';
$R = [
    'fr' => [
        'erp_kicker' => 'APERÇU RÉEL DE VOTRE BACK-OFFICE ERP',
        'erp_h2'     => 'Explorez les écrans de gestion de votre agence',
        'erp_p'      => 'Cliquez sur chaque module pour découvrir l\'interface de gestion utilisée au quotidien par vos équipes au comptoir et sur mobile.',
        't1' => 'Tableau de bord', 't2' => 'Flotte & Alertes', 't3' => 'Planning Anti-Doublon', 't4' => 'Contrats & E-Sign', 't5' => 'IA Dégâts & Factures',
        'eco_h2' => 'Un écosystème complet : Web, Vitrine, Lien Bio & Mobile',
        'eco_p'  => 'Une seule base de données synchronisée en temps réel pour gérer votre agence et attirer vos clients sans commission.',
        'eco' => [
            ['ic' => 'fa-laptop-code', 'tag' => 'Back-Office Web', 'h3' => 'ERP Cloud Multi-Agences', 'p' => 'Flotte, planning, réservations, devis, contrats PDF, factures TVA, entretiens, traites, chèques, sinistres, infractions et liste noire.'],
            ['ic' => 'fa-globe', 'tag' => 'Site Web B2C', 'h3' => 'Site Vitrine SEO & Réservation', 'p' => 'Votre propre site vitrine synchronisé avec vos disponibilités réelles, référencé sur Google par ville et connectable à votre nom de domaine.'],
            ['ic' => 'fa-link', 'tag' => 'Instagram / TikTok / QR', 'h3' => 'Page de Liens (/l/votre-agence)', 'p' => 'Page mobile personnalisable avec WhatsApp, Appel, Google Maps, Réservation et réseaux sociaux + QR Code imprimable pour vos comptoirs et voitures.'],
            ['ic' => 'fa-mobile-screen-button', 'tag' => 'iOS & Android', 'h3' => 'Application Mobile Terrain', 'p' => 'Application Flutter pour vos agents : livraisons aéroport, scan OCR CIN & Permis, état des lieux photo IA et signature client sur smartphone.'],
        ],
        'adm_h2' => "Tout le détail de votre Espace Admin & des Rôles",
        'adm_p'  => "Gardez un contrôle total sur vos équipes, vos agences et la confidentialité de votre portefeuille clients.",
        'adm' => [
            ['ic' => 'fa-crown', 'h3' => "Manager d'Entreprise (Admin)", 'items' => ['Vue globale multi-agences, chiffre d\'affaires et rentabilité par voiture', 'Personnalisation complète du Site Vitrine et de la Page de Liens (/l/slug)', 'Paramètres légaux (ICE, RC, IF, Patente, TVA, logo, conditions générales)', 'Gestion des accès, rôles granulaires, sauvegardes et exports']],
            ['ic' => 'fa-store', 'h3' => "Manager d'Agence", 'items' => ['Pilotage des véhicules et départs/retours de son agence', 'Validation des réservations web et création des contrats PDF', 'Suivi des entretiens, vidanges, visites techniques et assurances', 'Contrôle de caisse et encaissements quotidiens']],
            ['ic' => 'fa-user-tie', 'h3' => 'Rôle Commercial & Leads', 'items' => ['Portefeuille clients strictement isolé par commercial', 'Prise en charge instantanée des nouveaux leads web (1er arrivé, 1er servi)', 'Envoi de devis PDF avec QR code et suivi des conversions', 'Aucune visibilité sur les clients des autres commerciaux']],
        ],
        'srv_h2' => 'Ce que le service SA Rent Car inclut dès le jour 1',
        'srv_items' => [
            ['ic' => 'fa-server', 't' => 'Hébergement Cloud & SSL', 'd' => 'Serveur sécurisé HTTPS inclus, aucune installation technique requise.'],
            ['ic' => 'fa-bolt', 't' => 'Activation en 15 minutes', 'd' => 'Votre espace agence, logo et vitrine configurés immédiatement.'],
            ['ic' => 'fa-percent', 't' => '0 % de commission', 'd' => 'Vous gardez 100 % du revenu de vos réservations en ligne.'],
            ['ic' => 'fa-shield-halved', 't' => 'Sécurité & Isolation', 'd' => 'Données isolées par agence, documents CIN/Permis protégés.'],
            ['ic' => 'fa-arrows-rotate', 't' => 'Mises à jour incluses', 'd' => 'Nouvelles fonctionnalités (IA, OCR, SEO) déployées automatiquement.'],
            ['ic' => 'fa-headset', 't' => 'Support Direct 6j/7', 'd' => 'Accompagnement par téléphone et WhatsApp en Français & Arabe.'],
        ],
    ],
    'en' => [
        'erp_kicker' => 'INSIDE YOUR CLOUD BACK-OFFICE ERP',
        'erp_h2'     => 'Explore the Real Management Screens of Your Agency',
        'erp_p'      => 'Click each tab to preview the operational workspace your team uses daily at the counter and in the field.',
        't1' => 'Dashboard KPIs', 't2' => 'Fleet & Alerts', 't3' => 'Anti-Overbooking', 't4' => 'Contracts & E-Sign', 't5' => 'AI Damage & Billing',
        'eco_h2' => 'Complete Ecosystem: Web ERP, Storefront, Link Page & Mobile',
        'eco_p'  => 'One live database powering your back-office, commission-free booking site, bio link page, and mobile field app.',
        'eco' => [
            ['ic' => 'fa-laptop-code', 'tag' => 'Web Back-Office', 'h3' => 'Multi-Branch Cloud ERP', 'p' => 'Fleet, calendar, bookings, PDF quotes/contracts/invoices, maintenance alerts, loan instalments, fines, claims & blacklist.'],
            ['ic' => 'fa-globe', 'tag' => 'B2C Website', 'h3' => 'SEO Booking Storefront', 'p' => 'Branded booking website synced live with your fleet availability, indexed on Google by city, with custom domain support.'],
            ['ic' => 'fa-link', 'tag' => 'Instagram / TikTok / QR', 'h3' => 'Agency Link Page (/l/slug)', 'p' => 'Mobile bio-link hub with WhatsApp, Call, Google Maps, Booking & Socials plus downloadable PNG/SVG QR code.'],
            ['ic' => 'fa-mobile-screen-button', 'tag' => 'iOS & Android', 'h3' => 'Field Agent Mobile App', 'p' => 'Flutter app for airport handovers: ID & license OCR scan, AI damage photo check-in, and remote client e-signature.'],
        ],
        'adm_h2' => 'Inside the Admin Space & Granular Role Control (RBAC)',
        'adm_p'  => 'Stay in complete control of branches, staff permissions, and client portfolio privacy.',
        'adm' => [
            ['ic' => 'fa-crown', 'h3' => 'Company Manager (Super Admin)', 'items' => ['Global multi-branch KPIs, revenue & net profit per car', 'Full customization of your Booking Storefront & Link Page (/l/slug)', 'Legal & billing settings (tax IDs, VAT, logo, rental terms)', 'Granular staff permissions, roles, backups & exports']],
            ['ic' => 'fa-store', 'h3' => 'Branch Manager', 'items' => ['Daily pickups, returns, and branch fleet readiness', 'Approve online bookings and issue PDF rental agreements', 'Oil-change, insurance, and technical inspection alerts', 'Daily cashflow and payment tracking']],
            ['ic' => 'fa-user-tie', 'h3' => 'Sales Rep & Web Leads', 'items' => ['Strictly isolated client portfolio per sales rep', 'Instant claiming of incoming web leads (first-come, first-served)', 'Branded PDF quotes with QR verification', 'Zero cross-visibility into other reps\' clients']],
        ],
        'srv_h2' => 'Everything Included in SA Rent Car From Day 1',
        'srv_items' => [
            ['ic' => 'fa-server', 't' => 'Cloud Hosting & SSL', 'd' => 'Managed HTTPS hosting included—zero server setup required.'],
            ['ic' => 'fa-bolt', 't' => '15-Minute Onboarding', 'd' => 'Your agency workspace, logo & storefront live right away.'],
            ['ic' => 'fa-percent', 't' => '0% Booking Commission', 'd' => 'Keep 100% of your direct online rental revenue.'],
            ['ic' => 'fa-shield-halved', 't' => 'Isolated & Secure', 'd' => 'Strict tenant isolation and authenticated ID/license storage.'],
            ['ic' => 'fa-arrows-rotate', 't' => 'Free Continuous Updates', 'd' => 'AI inspection, OCR & SEO upgrades rolled out automatically.'],
            ['ic' => 'fa-headset', 't' => 'Direct Support 6d/7', 'd' => 'Phone & WhatsApp support in French, English & Arabic.'],
        ],
    ],
    'ar' => [
        'erp_kicker' => 'نظرة حقيقية داخل نظام التسيير ERP',
        'erp_h2'     => 'اكتشف شاشات إدارة وكالتك اليومية',
        'erp_p'      => 'اضغط على كل وحدة لمعاينة واجهات التسيير التي يعتمدها فريقك في المكتب وعبر الهاتف.',
        't1' => 'لوحة القيادة', 't2' => 'الأسطول والتنبيهات', 't3' => 'جدول الحجوزات', 't4' => 'العقود والتوقيع', 't5' => 'الذكاء الاصطناعي والفواتير',
        'eco_h2' => 'منظومة متكاملة: نظام الويب، موقع الحجز، صفحة الروابط وتطبيق الجوال',
        'eco_p'  => 'قاعدة بيانات واحدة متزامنة لحظياً لإدارة أسطولك وجلب الحجوزات المباشرة دون أي عمولة.',
        'eco' => [
            ['ic' => 'fa-laptop-code', 'tag' => 'نظام الويب', 'h3' => 'نظام ERP متعدد الفروع', 'p' => 'الأسطول، الحجوزات، العقود والفواتير بصيغة PDF، تنبيهات الصيانة، الكمبيالات، الشيكات، المخالفات والقائمة السوداء.'],
            ['ic' => 'fa-globe', 'tag' => 'موقع إلكتروني', 'h3' => 'موقع حجز مهيأ لمحركات البحث', 'p' => 'موقع خاص بوكالتك متزامن مع السيارات المتاحة فعلياً ويظهر في نتائج جوجل مع إمكانية ربط اسم نطاقك.'],
            ['ic' => 'fa-link', 'tag' => 'إنستغرام / تيك توك / QR', 'h3' => 'صفحة الروابط (/l/slug)', 'p' => 'صفحة روابط احترافية لواتساب، الاتصال، خرائط جوجل، الحجز ومواقع التواصل مع رمز QR قابل للطباعة.'],
            ['ic' => 'fa-mobile-screen-button', 'tag' => 'iOS و Android', 'h3' => 'تطبيق الجوال للميدان', 'p' => 'تطبيق Flutter لتسليم السيارات في المطار: مسح البطاقة والرخصة، فحص الأضرار بالذكاء الاصطناعي وتوقيع العقد.'],
        ],
        'adm_h2' => 'تفاصيل فضاء الإدارة والصلاحيات المتقدمة',
        'adm_p'  => 'تحكم كامل في فروعك وموظفيك وحماية تامة لمحفظة زبنائك.',
        'adm' => [
            ['ic' => 'fa-crown', 'h3' => 'المدير العام للوكالة (Admin)', 'items' => ['رؤية شاملة لجميع الفروع والمداخيل وصافي الربح لكل سيارة', 'تخصيص كامل لموقع الحجز وصفحة الروابط (/l/slug)', 'إعداد البيانات القانونية (ICE، RC، الضريبة، الشعار والشروط)', 'إدارة الصلاحيات الدقيقة، النسخ الاحتياطي وتصدير البيانات']],
            ['ic' => 'fa-store', 'h3' => 'مسؤول الفرع', 'items' => ['تتبع تسليم واسترجاع السيارات اليومية للفرع', 'تأكيد حجوزات الموقع وإصدار عقود الكراء PDF', 'متابعة تنبيهات تغيير الزيت والتأمين والفحص التقني', 'مراقبة الصندوق والمداخيل اليومية']],
            ['ic' => 'fa-user-tie', 'h3' => 'دور التجاري والزبناء', 'items' => ['محفظة زبناء معزولة تماماً لكل موظف تجاري', 'استقبال فوري لطلبات الزبناء الجدد من الموقع', 'إرسال عروض أسعار PDF برمز QR وتتبع التحويلات', 'عدم إمكانية الاطلاع على زبناء التجاريين الآخرين']],
        ],
        'srv_h2' => 'كل ما يشمله اشتراك SA Rent Car منذ اليوم الأول',
        'srv_items' => [
            ['ic' => 'fa-server', 't' => 'استضافة سحابية و SSL', 'd' => 'خادم آمن ومشفر مشمول بدون أي إعداد تقني.'],
            ['ic' => 'fa-bolt', 't' => 'تفعيل خلال 15 دقيقة', 'd' => 'تجهيز مساحة وكالتك وشعارك وموقعك فوراً.'],
            ['ic' => 'fa-percent', 't' => '0% عمولة على الحجوزات', 'd' => 'احتفظ بنسبة 100% من أرباح حجوزاتك المباشرة.'],
            ['ic' => 'fa-shield-halved', 't' => 'أمان وعزل كامل', 'd' => 'بيانات معزولة لكل وكالة وحماية وثائق الزبناء.'],
            ['ic' => 'fa-arrows-rotate', 't' => 'تحديثات مجانية مستمرة', 'd' => 'مزايا الذكاء الاصطناعي ومسح الوثائق تُضاف تلقائياً.'],
            ['ic' => 'fa-headset', 't' => 'دعم مباشر 6 أيام/7', 'd' => 'مواكبة عبر الهاتف وواتساب بالعربية والفرنسية.'],
        ],
    ],
];
$rt = $R[$rLang] ?? $R['fr'];
?>
<style>
    .gp-rich-sec { padding: 42px 0; }
    .gp-erp-tabs { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 22px; }
    .gp-erp-tab {
        border: 1px solid var(--gp-border-strong); background: var(--gp-surface); color: var(--gp-muted);
        padding: 9px 18px; border-radius: 999px; font-size: 0.82rem; font-weight: 700; cursor: pointer;
        transition: all 0.16s ease;
    }
    .gp-erp-tab.active, .gp-erp-tab:hover { background: var(--gp-navy); color: #ffffff; border-color: transparent; }
    .gp-erp-stage {
        display: grid; grid-template-columns: minmax(0, 1fr) 285px; gap: 22px; align-items: stretch;
    }
    .gp-erp-browser {
        background: var(--gp-surface); border: 1px solid var(--gp-border-strong); border-radius: 22px;
        overflow: hidden; box-shadow: var(--gp-shadow); display: flex; flex-direction: column;
    }
    .gp-erp-topbar {
        background: #0b2a52; color: #e2e8f0; padding: 11px 18px;
        display: flex; align-items: center; justify-content: space-between; font-size: 0.78rem; font-weight: 700;
    }
    .gp-erp-dots { display: inline-flex; gap: 6px; }
    .gp-erp-dots span { width: 10px; height: 10px; border-radius: 50%; display: inline-block; }
    .gp-erp-shell { display: grid; grid-template-columns: 190px 1fr; min-height: 360px; flex: 1; }
    .gp-erp-side {
        background: var(--gp-mist); border-inline-end: 1px solid var(--gp-border);
        padding: 16px 10px; display: flex; flex-direction: column; gap: 6px; font-size: 0.76rem; font-weight: 700;
    }
    .gp-erp-side-item {
        padding: 8px 10px; border-radius: 10px; color: var(--gp-muted); display: flex; align-items: center; gap: 8px;
        cursor: pointer; transition: background 0.15s ease, color 0.15s ease;
    }
    .gp-erp-side-item:hover { background: rgba(11,42,82,0.08); color: var(--gp-text); }
    .gp-erp-side-item.active { background: var(--gp-navy); color: #ffffff; }
    .gp-erp-main { padding: 20px; overflow-x: auto; }
    .gp-erp-pane { display: none; }
    .gp-erp-pane.active { display: block; }

    /* Synchronized Mobile App Mockup alongside Web ERP */
    .gp-mob-frame {
        background: #0b1220; border-radius: 34px; padding: 10px;
        box-shadow: 0 24px 50px -18px rgba(11, 42, 82, 0.45);
        border: 2px solid #1e293b; display: flex; flex-direction: column;
    }
    .gp-mob-screen {
        background: var(--gp-surface); border-radius: 25px; overflow: hidden;
        display: flex; flex-direction: column; flex: 1; min-height: 410px;
    }
    .gp-mob-statusbar {
        background: #0b2a52; color: #fff; padding: 8px 14px 10px;
        display: flex; flex-direction: column; gap: 6px;
    }
    .gp-mob-notch {
        width: 72px; height: 12px; background: #020617; border-radius: 999px; margin: 0 auto;
    }
    .gp-mob-head {
        display: flex; align-items: center; justify-content: space-between; font-size: 0.72rem; font-weight: 800;
    }
    .gp-mob-body {
        padding: 12px; flex: 1; font-size: 0.73rem; background: var(--gp-mist);
    }
    .gp-mob-pane { display: none; }
    .gp-mob-pane.active { display: block; }
    .gp-mob-card {
        background: var(--gp-surface); border: 1px solid var(--gp-border); border-radius: 12px;
        padding: 9px 10px; margin-bottom: 8px;
    }
    .gp-mob-kpi-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 7px; margin-bottom: 8px; }
    .gp-mob-kpi {
        background: var(--gp-surface); border: 1px solid var(--gp-border); border-radius: 11px; padding: 8px;
    }
    .gp-mob-kpi small { display: block; font-size: 0.62rem; color: var(--gp-muted); font-weight: 700; }
    .gp-mob-kpi strong { font-size: 0.9rem; font-weight: 800; color: var(--gp-text); }
    .gp-mob-nav {
        background: var(--gp-surface); border-top: 1px solid var(--gp-border);
        display: grid; grid-template-columns: repeat(5, 1fr); padding: 6px 4px;
    }
    .gp-mob-nav-btn {
        border: none; background: transparent; color: var(--gp-muted); font-size: 0.78rem;
        padding: 5px 2px; border-radius: 8px; cursor: pointer; display: flex; flex-direction: column;
        align-items: center; gap: 2px; transition: color 0.15s ease, background 0.15s ease;
    }
    .gp-mob-nav-btn span { font-size: 0.52rem; font-weight: 700; }
    .gp-mob-nav-btn.active { color: var(--gp-navy); background: var(--gp-mist); }
    .gp-kpi-row { display: grid; grid-template-columns: repeat(4, 1fr); gap: 12px; margin-bottom: 18px; }
    .gp-kpi-box { background: var(--gp-mist); border: 1px solid var(--gp-border); border-radius: 12px; padding: 12px; }
    .gp-kpi-box small { display: block; font-size: 0.7rem; color: var(--gp-muted); font-weight: 700; }
    .gp-kpi-box strong { font-size: 1.25rem; font-weight: 800; color: var(--gp-text); }
    .gp-mock-table { width: 100%; border-collapse: collapse; font-size: 0.8rem; }
    .gp-mock-table th, .gp-mock-table td { padding: 9px 10px; border-bottom: 1px solid var(--gp-border); text-align: start; }
    .gp-mock-table th { color: var(--gp-muted); font-size: 0.72rem; text-transform: uppercase; }
    .gp-badge-ok { background: #dcfce7; color: #166534; padding: 3px 9px; border-radius: 999px; font-size: 0.7rem; font-weight: 800; }
    .gp-badge-warn { background: #fef3c7; color: #92400e; padding: 3px 9px; border-radius: 999px; font-size: 0.7rem; font-weight: 800; }
    .gp-badge-blue { background: #dbeafe; color: #1e40af; padding: 3px 9px; border-radius: 999px; font-size: 0.7rem; font-weight: 800; }
    .gp-gantt-row { display: grid; grid-template-columns: 140px repeat(7, 1fr); gap: 4px; align-items: center; margin-bottom: 8px; font-size: 0.75rem; }
    .gp-gantt-bar { height: 26px; border-radius: 7px; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.68rem; color: #fff; }
    .gp-eco-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; }
    .gp-adm-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px; }
    .gp-adm-list { list-style: none; padding: 0; margin: 12px 0 0; font-size: 0.84rem; color: var(--gp-muted); }
    .gp-adm-list li { display: flex; gap: 8px; margin-bottom: 8px; line-height: 1.45; }
    .gp-adm-list i { color: var(--gp-success); margin-top: 3px; flex-shrink: 0; }
    .gp-srv-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; }
    .gp-srv-item {
        background: var(--gp-surface); border: 1px solid var(--gp-border); border-radius: 14px;
        padding: 16px; display: flex; gap: 12px; align-items: flex-start;
    }
    .gp-srv-ic {
        width: 38px; height: 38px; border-radius: 10px; background: var(--gp-mist); color: var(--gp-navy);
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    @media (max-width: 1100px) {
        .gp-erp-stage { grid-template-columns: 1fr; }
        .gp-mob-frame { max-width: 310px; width: 100%; margin: 0 auto; }
    }
    @media (max-width: 991px) {
        .gp-erp-shell { grid-template-columns: 1fr; }
        .gp-erp-side { display: none; }
        .gp-kpi-row, .gp-eco-grid { grid-template-columns: repeat(2, 1fr); }
        .gp-adm-grid, .gp-srv-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 600px) {
        .gp-kpi-row, .gp-eco-grid { grid-template-columns: 1fr; }
    }
</style>

<!-- A. INTERACTIVE REAL GESTION ERP SCREENS -->
<section class="gp-rich-sec" id="erp-screens">
    <div class="cb-sec-head">
        <div style="font-size:0.74rem; font-weight:800; letter-spacing:0.08em; color:var(--gp-navy); margin-bottom:6px;"><?php echo e($rt['erp_kicker']); ?></div>
        <h2><?php echo e($rt['erp_h2']); ?></h2>
        <p><?php echo e($rt['erp_p']); ?></p>
    </div>

    <div class="gp-erp-tabs" role="tablist">
        <button type="button" class="gp-erp-tab active" data-tab="dash" onclick="gpSwitchErpTab(this, 'dash')"><i class="fa-solid fa-gauge-high mr-1"></i> <?php echo e($rt['t1']); ?></button>
        <button type="button" class="gp-erp-tab" data-tab="fleet" onclick="gpSwitchErpTab(this, 'fleet')"><i class="fa-solid fa-car-side mr-1"></i> <?php echo e($rt['t2']); ?></button>
        <button type="button" class="gp-erp-tab" data-tab="plan" onclick="gpSwitchErpTab(this, 'plan')"><i class="fa-solid fa-calendar-days mr-1"></i> <?php echo e($rt['t3']); ?></button>
        <button type="button" class="gp-erp-tab" data-tab="contract" onclick="gpSwitchErpTab(this, 'contract')"><i class="fa-solid fa-file-signature mr-1"></i> <?php echo e($rt['t4']); ?></button>
        <button type="button" class="gp-erp-tab" data-tab="ai" onclick="gpSwitchErpTab(this, 'ai')"><i class="fa-solid fa-wand-magic-sparkles mr-1"></i> <?php echo e($rt['t5']); ?></button>
    </div>

    <div class="gp-erp-stage">
    <div class="gp-erp-browser">
        <div class="gp-erp-topbar">
            <span class="gp-erp-dots">
                <span style="background:#ef4444;"></span><span style="background:#f59e0b;"></span><span style="background:#22c55e;"></span>
            </span>
            <span>sarentcar.ma / ERP Cloud (Web)</span>
            <span style="font-size:0.7rem; background:rgba(34,197,94,0.2); color:#86efac; padding:2px 9px; border-radius:999px;">● LIVE</span>
        </div>
        <div class="gp-erp-shell">
            <aside class="gp-erp-side" aria-hidden="true">
                <div class="gp-erp-side-item active" data-side="dash" onclick="gpSwitchErpTab(null, 'dash')"><i class="fa-solid fa-gauge-high"></i> <?php echo e($rt['t1']); ?></div>
                <div class="gp-erp-side-item" data-side="fleet" onclick="gpSwitchErpTab(null, 'fleet')"><i class="fa-solid fa-car-side"></i> <?php echo e($rt['t2']); ?></div>
                <div class="gp-erp-side-item" data-side="plan" onclick="gpSwitchErpTab(null, 'plan')"><i class="fa-solid fa-calendar-days"></i> <?php echo e($rt['t3']); ?></div>
                <div class="gp-erp-side-item" data-side="contract" onclick="gpSwitchErpTab(null, 'contract')"><i class="fa-solid fa-file-signature"></i> <?php echo e($rt['t4']); ?></div>
                <div class="gp-erp-side-item" data-side="ai" onclick="gpSwitchErpTab(null, 'ai')"><i class="fa-solid fa-wand-magic-sparkles"></i> <?php echo e($rt['t5']); ?></div>
            </aside>
            <div class="gp-erp-main">
                <!-- Pane 1: Dashboard -->
                <div class="gp-erp-pane active" id="gpErp-dash">
                    <div class="gp-kpi-row">
                        <div class="gp-kpi-box"><small>Revenus du mois</small><strong>148 500 MAD</strong></div>
                        <div class="gp-kpi-box"><small>Taux d'occupation</small><strong style="color:#059669;">84 %</strong></div>
                        <div class="gp-kpi-box"><small>Contrats actifs</small><strong>21 / 25</strong></div>
                        <div class="gp-kpi-box"><small>Alertes entretien</small><strong style="color:#d97706;">2 à prévoir</strong></div>
                    </div>
                    <table class="gp-mock-table">
                        <thead><tr><th>Derniers contrats</th><th>Véhicule</th><th>Période</th><th>Statut</th></tr></thead>
                        <tbody>
                            <tr><td><strong>#CTR-2026-114</strong></td><td>Dacia Duster Auto</td><td>10/12 → 15/12</td><td><span class="gp-badge-ok">Signé WhatsApp ✓</span></td></tr>
                            <tr><td><strong>#CTR-2026-113</strong></td><td>Renault Clio 5</td><td>09/12 → 12/12</td><td><span class="gp-badge-blue">En cours</span></td></tr>
                            <tr><td><strong>#CTR-2026-112</strong></td><td>Hyundai Tucson</td><td>11/12 → 18/12</td><td><span class="gp-badge-warn">Réservation Web</span></td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pane 2: Fleet & Maintenance -->
                <div class="gp-erp-pane" id="gpErp-fleet">
                    <table class="gp-mock-table">
                        <thead><tr><th>Véhicule</th><th>Catégorie</th><th>Tarif/j</th><th>Vidange &amp; Assurance</th><th>État</th></tr></thead>
                        <tbody>
                            <tr><td><strong>Peugeot 208 GT</strong></td><td>Citadine</td><td>300 MAD</td><td><span class="gp-badge-ok">OK · 4 200 km</span></td><td><span class="gp-badge-ok">En parc</span></td></tr>
                            <tr><td><strong>Dacia Duster 2025</strong></td><td>SUV</td><td>450 MAD</td><td><span class="gp-badge-warn">Vidange à 350 km</span></td><td><span class="gp-badge-blue">Louée</span></td></tr>
                            <tr><td><strong>VW T-Roc R-Line</strong></td><td>SUV Auto</td><td>650 MAD</td><td><span class="gp-badge-ok">Assurance 08/2027</span></td><td><span class="gp-badge-ok">En parc</span></td></tr>
                            <tr><td><strong>Renault Clio 5</strong></td><td>Économique</td><td>250 MAD</td><td><span class="gp-badge-warn">Visite tech. J-12</span></td><td><span class="gp-badge-blue">Louée</span></td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pane 3: Planning Anti-Doublon -->
                <div class="gp-erp-pane" id="gpErp-plan">
                    <div style="font-size:0.8rem; color:var(--gp-muted); margin-bottom:12px;">Synchronisation automatique entre comptoir, mobile et site vitrine — 0 double réservation.</div>
                    <div class="gp-gantt-row">
                        <strong>Dacia Duster</strong>
                        <div class="gp-gantt-bar" style="grid-column:span 3; background:#1d4ed8;">#CTR-114 (Confirmé)</div>
                        <div class="gp-gantt-bar" style="grid-column:span 2; background:#e2e8f0; color:#475569;">Libre</div>
                        <div class="gp-gantt-bar" style="grid-column:span 2; background:#059669;">Web #RES-48</div>
                    </div>
                    <div class="gp-gantt-row">
                        <strong>Renault Clio 5</strong>
                        <div class="gp-gantt-bar" style="grid-column:span 2; background:#e2e8f0; color:#475569;">Libre</div>
                        <div class="gp-gantt-bar" style="grid-column:span 4; background:#0b2a52;">#CTR-113 (Aéroport)</div>
                        <div class="gp-gantt-bar" style="grid-column:span 1; background:#e2e8f0; color:#475569;">Libre</div>
                    </div>
                    <div class="gp-gantt-row">
                        <strong>Hyundai Tucson</strong>
                        <div class="gp-gantt-bar" style="grid-column:span 1; background:#f59e0b;">Entretien</div>
                        <div class="gp-gantt-bar" style="grid-column:span 6; background:#164682;">#CTR-112 (Longue durée)</div>
                    </div>
                </div>

                <!-- Pane 4: Contracts & E-Sign -->
                <div class="gp-erp-pane" id="gpErp-contract">
                    <div class="row" style="row-gap:14px;">
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:var(--gp-mist); border:1px dashed var(--gp-border-strong);">
                                <div style="font-weight:800; font-size:0.86rem; margin-bottom:8px;"><i class="fa-solid fa-id-card mr-1"></i> Scan OCR CIN &amp; Permis</div>
                                <div style="font-size:0.78rem; color:var(--gp-muted); line-height:1.7;">
                                    <div><strong>CIN :</strong> <span style="filter:blur(3px);">XX000000</span> · <em>Extrait auto ✓</em></div>
                                    <div><strong>Permis :</strong> Recto / Verso archivés (ZIP)</div>
                                    <div><strong>Client :</strong> Créé en 3 secondes</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:var(--gp-mist); border:1px solid var(--gp-border);">
                                <div style="font-weight:800; font-size:0.86rem; margin-bottom:8px;"><i class="fa-brands fa-whatsapp text-success mr-1"></i> Signature Électronique + QR</div>
                                <div style="font-size:0.78rem; color:var(--gp-muted); line-height:1.7;">
                                    <div>✓ Lien sécurisé envoyé sur WhatsApp</div>
                                    <div>✓ Horodatage, IP &amp; preuve légale PDF</div>
                                    <div>✓ QR code d'authenticité sur contrat &amp; facture</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pane 5: AI Damage & Invoices -->
                <div class="gp-erp-pane" id="gpErp-ai">
                    <div class="row" style="row-gap:14px;">
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:var(--gp-mist); border:1px solid var(--gp-border);">
                                <div style="font-weight:800; font-size:0.86rem; margin-bottom:8px;"><i class="fa-solid fa-camera mr-1"></i> Inspection Dégâts IA (Départ / Retour)</div>
                                <div style="font-size:0.78rem; color:var(--gp-muted); line-height:1.7;">
                                    <div>• Détection automatique rayures &amp; chocs</div>
                                    <div>• Comparaison horodatée avant / après</div>
                                    <div>• Zéro litige lors de la restitution caution</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="p-3 rounded" style="background:var(--gp-mist); border:1px solid var(--gp-border);">
                                <div style="font-weight:800; font-size:0.86rem; margin-bottom:8px;"><i class="fa-solid fa-file-invoice-dollar mr-1"></i> Facturation TVA, Chèques &amp; Traites</div>
                                <div style="font-size:0.78rem; color:var(--gp-muted); line-height:1.7;">
                                    <div>• Factures PDF conformes (ICE, RC, IF, TVA)</div>
                                    <div>• Suivi des traites bancaires &amp; chèques impayés</div>
                                    <div>• Calcul automatique du bénéfice net par voiture</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Synchronized Mobile App Screen (iOS / Android) -->
    <div class="gp-mob-frame" aria-label="Application Mobile SA Rent Car">
        <div class="gp-mob-screen">
            <div class="gp-mob-statusbar">
                <div class="gp-mob-notch"></div>
                <div class="gp-mob-head">
                    <span><i class="fa-solid fa-mobile-screen-button mr-1"></i>SA Rent Car App</span>
                    <span style="font-size:0.62rem; background:rgba(34,197,94,0.22); color:#86efac; padding:1px 7px; border-radius:999px;">iOS · Android</span>
                </div>
            </div>
            <div class="gp-mob-body">
                <!-- Mobile Pane 1: Dashboard -->
                <div class="gp-mob-pane active" id="gpMob-dash">
                    <div class="gp-mob-kpi-grid">
                        <div class="gp-mob-kpi"><small>CA Mois</small><strong>148.5k</strong></div>
                        <div class="gp-mob-kpi"><small>Flotte</small><strong style="color:#059669;">21/25</strong></div>
                    </div>
                    <div class="gp-mob-card">
                        <div style="font-weight:800; color:var(--gp-navy); margin-bottom:4px;"><i class="fa-solid fa-bell mr-1 text-warning"></i>Nouvelle Rés. Web</div>
                        <div style="font-size:0.68rem; color:var(--gp-muted);">Hyundai Tucson · 11/12 → 18/12</div>
                        <div class="mt-2"><span class="gp-badge-ok" style="font-size:0.62rem;">Appeler / WhatsApp</span></div>
                    </div>
                    <div class="gp-mob-card" style="margin-bottom:0;">
                        <div style="font-weight:800; font-size:0.7rem;">Départs aujourd'hui</div>
                        <div style="font-size:0.67rem; color:var(--gp-muted); margin-top:3px;">• 10:30 Aéroport — Dacia Duster<br>• 14:00 Agence — Clio 5</div>
                    </div>
                </div>

                <!-- Mobile Pane 2: Fleet & Alerts -->
                <div class="gp-mob-pane" id="gpMob-fleet">
                    <div class="gp-mob-card">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Peugeot 208 GT</strong><span class="gp-badge-ok" style="font-size:0.6rem;">Parc</span>
                        </div>
                        <div style="font-size:0.66rem; color:var(--gp-muted); margin-top:2px;">300 MAD/j · Vidange OK</div>
                    </div>
                    <div class="gp-mob-card" style="border-color:#f59e0b;">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>Dacia Duster 2025</strong><span class="gp-badge-warn" style="font-size:0.6rem;">Vidange</span>
                        </div>
                        <div style="font-size:0.66rem; color:#92400e; margin-top:2px;">⚠ Alerte à 350 km</div>
                    </div>
                    <div class="gp-mob-card" style="margin-bottom:0;">
                        <div class="d-flex justify-content-between align-items-center">
                            <strong>VW T-Roc R-Line</strong><span class="gp-badge-ok" style="font-size:0.6rem;">Parc</span>
                        </div>
                        <div style="font-size:0.66rem; color:var(--gp-muted); margin-top:2px;">650 MAD/j · Assurance 2027</div>
                    </div>
                </div>

                <!-- Mobile Pane 3: Planning -->
                <div class="gp-mob-pane" id="gpMob-plan">
                    <div class="gp-mob-card">
                        <div style="font-weight:800; margin-bottom:5px;"><i class="fa-solid fa-calendar-check mr-1 text-primary"></i>Planning Mobile Live</div>
                        <div style="background:#1d4ed8; color:#fff; border-radius:7px; padding:5px 8px; font-size:0.66rem; font-weight:700; margin-bottom:5px;">Duster · 10→15/12 (#CTR-114)</div>
                        <div style="background:#059669; color:#fff; border-radius:7px; padding:5px 8px; font-size:0.66rem; font-weight:700; margin-bottom:5px;">Clio 5 · 12→16/12 (Aéroport)</div>
                        <div style="background:#dc2626; color:#fff; border-radius:7px; padding:5px 8px; font-size:0.66rem; font-weight:700;">⚠ Alerte Conflit · Proposer alt.</div>
                    </div>
                    <div class="gp-mob-card" style="margin-bottom:0; text-align:center; font-size:0.66rem; color:var(--gp-muted);">
                        Synchro temps réel Web ↔ Mobile
                    </div>
                </div>

                <!-- Mobile Pane 4: Contracts & E-Sign -->
                <div class="gp-mob-pane" id="gpMob-contract">
                    <div class="gp-mob-card" style="border-style:dashed; border-color:var(--gp-navy);">
                        <div style="font-weight:800; color:var(--gp-navy); margin-bottom:4px;"><i class="fa-solid fa-camera mr-1"></i>Scan Permis / CIN (OCR)</div>
                        <div style="font-size:0.66rem; color:var(--gp-muted);">Nom, N° Permis, CIN &amp; Date extraits automatiquement</div>
                    </div>
                    <div class="gp-mob-card" style="margin-bottom:0;">
                        <div style="font-weight:800; margin-bottom:4px;"><i class="fa-brands fa-whatsapp text-success mr-1"></i>E-Sign WhatsApp</div>
                        <div style="border:1px dashed var(--gp-border-strong); border-radius:8px; padding:10px; text-align:center; font-style:italic; font-size:0.68rem; color:var(--gp-navy);">✍️ Signé + GPS &amp; IP vérifiés</div>
                    </div>
                </div>

                <!-- Mobile Pane 5: AI Damage & Billing -->
                <div class="gp-mob-pane" id="gpMob-ai">
                    <div class="gp-mob-card">
                        <div style="font-weight:800; color:var(--gp-navy); margin-bottom:4px;"><i class="fa-solid fa-wand-magic-sparkles mr-1"></i>Photo Avant / Après (IA)</div>
                        <div style="display:flex; gap:5px; margin-bottom:6px;">
                            <span style="flex:1; background:#dcfce7; color:#166534; text-align:center; padding:6px 4px; border-radius:7px; font-size:0.62rem; font-weight:800;">AVANT ✓</span>
                            <span style="flex:1; background:#fee2e2; color:#b91c1c; text-align:center; padding:6px 4px; border-radius:7px; font-size:0.62rem; font-weight:800;">APRÈS (1 rayure)</span>
                        </div>
                    </div>
                    <div class="gp-mob-card" style="margin-bottom:0;">
                        <div style="font-weight:800; margin-bottom:3px;"><i class="fa-solid fa-qrcode mr-1"></i>Facture PDF + QR Code</div>
                        <div style="font-size:0.66rem; color:var(--gp-muted);">Partage WhatsApp en 1 clic</div>
                    </div>
                </div>
            </div>
            <div class="gp-mob-nav" role="tablist">
                <button type="button" class="gp-mob-nav-btn active" data-mob="dash" onclick="gpSwitchErpTab(null, 'dash')"><i class="fa-solid fa-gauge-high"></i><span>Board</span></button>
                <button type="button" class="gp-mob-nav-btn" data-mob="fleet" onclick="gpSwitchErpTab(null, 'fleet')"><i class="fa-solid fa-car-side"></i><span>Flotte</span></button>
                <button type="button" class="gp-mob-nav-btn" data-mob="plan" onclick="gpSwitchErpTab(null, 'plan')"><i class="fa-solid fa-calendar-days"></i><span>Plan</span></button>
                <button type="button" class="gp-mob-nav-btn" data-mob="contract" onclick="gpSwitchErpTab(null, 'contract')"><i class="fa-solid fa-file-signature"></i><span>Sign</span></button>
                <button type="button" class="gp-mob-nav-btn" data-mob="ai" onclick="gpSwitchErpTab(null, 'ai')"><i class="fa-solid fa-wand-magic-sparkles"></i><span>IA</span></button>
            </div>
        </div>
    </div>
    </div>
</section>

<!-- B. WEB + STOREFRONT + LINK PAGE + MOBILE ECOSYSTEM -->
<section class="gp-rich-sec" style="padding-top:10px;">
    <div class="cb-sec-head">
        <h2><?php echo e($rt['eco_h2']); ?></h2>
        <p><?php echo e($rt['eco_p']); ?></p>
    </div>
    <div class="gp-eco-grid">
        <?php foreach ($rt['eco'] as $ec): ?>
        <div class="cb-card">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="cb-ic mb-0"><i class="fa-solid <?php echo e($ec['ic']); ?>"></i></div>
                <span style="font-size:0.7rem; font-weight:800; background:var(--gp-mist); color:var(--gp-navy); padding:4px 10px; border-radius:999px;"><?php echo e($ec['tag']); ?></span>
            </div>
            <h3><?php echo e($ec['h3']); ?></h3>
            <p><?php echo e($ec['p']); ?></p>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- C. ADMIN SPACE & GRANULAR ROLES (RBAC) -->
<section class="gp-rich-sec" style="padding-top:10px;">
    <div class="cb-sec-head">
        <h2><?php echo e($rt['adm_h2']); ?></h2>
        <p><?php echo e($rt['adm_p']); ?></p>
    </div>
    <div class="gp-adm-grid">
        <?php foreach ($rt['adm'] as $ad): ?>
        <div class="cb-card">
            <div class="cb-ic"><i class="fa-solid <?php echo e($ad['ic']); ?>"></i></div>
            <h3><?php echo e($ad['h3']); ?></h3>
            <ul class="gp-adm-list">
                <?php foreach ($ad['items'] as $item): ?>
                    <li><i class="fa-solid fa-circle-check"></i><span><?php echo e($item); ?></span></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- D. COMPLETE SERVICE DELIVERABLES -->
<section class="gp-rich-sec" style="padding-top:10px;">
    <div class="cb-sec-head">
        <h2><?php echo e($rt['srv_h2']); ?></h2>
    </div>
    <div class="gp-srv-grid">
        <?php foreach ($rt['srv_items'] as $sv): ?>
        <div class="gp-srv-item">
            <span class="gp-srv-ic"><i class="fa-solid <?php echo e($sv['ic']); ?>"></i></span>
            <div>
                <div style="font-weight:800; font-size:0.9rem; margin-bottom:3px;"><?php echo e($sv['t']); ?></div>
                <div style="font-size:0.8rem; color:var(--gp-muted); line-height:1.5;"><?php echo e($sv['d']); ?></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</section>

<script>
function gpSwitchErpTab(btn, key) {
    document.querySelectorAll('.gp-erp-tab').forEach(function(b){
        b.classList.toggle('active', btn ? (b === btn) : (b.getAttribute('data-tab') === key));
    });
    document.querySelectorAll('.gp-erp-pane').forEach(function(p){ p.classList.remove('active'); });
    var pane = document.getElementById('gpErp-' + key);
    if (pane) pane.classList.add('active');
    document.querySelectorAll('.gp-erp-side-item').forEach(function(s){
        s.classList.toggle('active', s.getAttribute('data-side') === key);
    });
    document.querySelectorAll('.gp-mob-pane').forEach(function(p){ p.classList.remove('active'); });
    var mobPane = document.getElementById('gpMob-' + key);
    if (mobPane) mobPane.classList.add('active');
    document.querySelectorAll('.gp-mob-nav-btn').forEach(function(n){
        n.classList.toggle('active', n.getAttribute('data-mob') === key);
    });
}
</script>
