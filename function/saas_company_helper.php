<?php
/**
 * SA Rent Car SaaS — Society Info, Bank/Payment Details & Public Service Requests Helper
 * Connects saas_home.php directly with the SaaS Owner account & saas_dashboard.php.
 */

if (!function_exists('gp_ensure_saas_company_schema')) {
    function gp_ensure_saas_company_schema(PDO $conn): void
    {
        static $done = false;
        if ($done) return;
        $done = true;

        $conn->exec("
            CREATE TABLE IF NOT EXISTS saas_company_profile (
                id INT PRIMARY KEY DEFAULT 1,
                company_name VARCHAR(160) NOT NULL DEFAULT 'SA Rent Car SaaS',
                legal_form VARCHAR(60) NOT NULL DEFAULT 'SARL',
                tagline VARCHAR(255) NOT NULL DEFAULT 'Plateforme Cloud ERP & Site Vitrine Multi-Agences',
                phone VARCHAR(60) NOT NULL DEFAULT '+212 6 61 41 23 63',
                whatsapp VARCHAR(60) NOT NULL DEFAULT '+212 6 61 41 23 63',
                email VARCHAR(160) NOT NULL DEFAULT 'contact@sarentcar.ma',
                address VARCHAR(255) NOT NULL DEFAULT 'Avenue Mohammed V, Tétouan, Maroc',
                support_hours VARCHAR(120) NOT NULL DEFAULT 'Lun – Sam · 08h30 – 20h00',
                ice VARCHAR(80) NOT NULL DEFAULT '002948571000084',
                rc VARCHAR(80) NOT NULL DEFAULT 'RC 48291 — Tétouan',
                patente VARCHAR(80) NOT NULL DEFAULT 'PAT 51209481',
                if_fiscal VARCHAR(80) NOT NULL DEFAULT 'IF 40291847',
                bank_name VARCHAR(120) NOT NULL DEFAULT 'Attijariwafa Bank / CIH Bank',
                rib VARCHAR(120) NOT NULL DEFAULT '230 780 4129850120004500 88',
                iban_swift VARCHAR(120) NOT NULL DEFAULT 'MA64 2307 8041 2985 0120 0045 0088 · CIHMMAMC',
                payment_note TEXT NULL,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $exists = (int)$conn->query("SELECT COUNT(*) FROM saas_company_profile WHERE id = 1")->fetchColumn();
        if ($exists === 0) {
            $conn->prepare("
                INSERT INTO saas_company_profile (id, payment_note)
                VALUES (1, :note)
            ")->execute([
                ':note' => "Effectuez votre virement bancaire ou versement, puis joignez votre reçu / facture ci-dessous. Le propriétaire SaaS valide votre paiement et active votre espace agence sous 15 minutes.",
            ]);
        }

        $conn->exec("
            CREATE TABLE IF NOT EXISTS saas_service_requests (
                id INT AUTO_INCREMENT PRIMARY KEY,
                request_type VARCHAR(30) NOT NULL DEFAULT 'payment_order',
                ref_code VARCHAR(40) NOT NULL UNIQUE,
                agency_name VARCHAR(160) NOT NULL,
                contact_name VARCHAR(140) NOT NULL,
                phone VARCHAR(60) NOT NULL,
                email VARCHAR(160) NOT NULL,
                city VARCHAR(100) NULL,
                plan_id INT NULL,
                plan_name VARCHAR(120) NULL,
                billing_cycle VARCHAR(20) NOT NULL DEFAULT 'monthly',
                amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
                payment_method VARCHAR(60) NULL,
                receipt_file VARCHAR(255) NULL,
                message TEXT NULL,
                status VARCHAR(30) NOT NULL DEFAULT 'pending',
                owner_note VARCHAR(255) NULL,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                handled_at DATETIME NULL,
                INDEX idx_ssr_status (status, created_at)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $dir = dirname(__DIR__) . '/image/saas_receipts';
        if (!is_dir($dir)) {
            @mkdir($dir, 0775, true);
        }
    }
}

if (!function_exists('gp_get_saas_company')) {
    function gp_get_saas_company(PDO $conn): array
    {
        gp_ensure_saas_company_schema($conn);
        $row = $conn->query("SELECT * FROM saas_company_profile WHERE id = 1 LIMIT 1")->fetch(PDO::FETCH_ASSOC);
        return $row ?: [
            'company_name'  => 'SA Rent Car SaaS',
            'legal_form'    => 'SARL',
            'tagline'       => 'Plateforme Cloud ERP & Site Vitrine Multi-Agences',
            'phone'         => '+212 6 61 41 23 63',
            'whatsapp'      => '+212 6 61 41 23 63',
            'email'         => 'contact@sarentcar.ma',
            'address'       => 'Avenue Mohammed V, Tétouan, Maroc',
            'support_hours' => 'Lun – Sam · 08h30 – 20h00',
            'ice'           => '002948571000084',
            'rc'            => 'RC 48291 — Tétouan',
            'patente'       => 'PAT 51209481',
            'if_fiscal'     => 'IF 40291847',
            'bank_name'     => 'Attijariwafa Bank / CIH Bank',
            'rib'           => '230 780 4129850120004500 88',
            'iban_swift'    => 'MA64 2307 8041 2985 0120 0045 0088',
            'payment_note'  => 'Effectuez votre virement puis joignez votre reçu pour activation rapide.',
        ];
    }
}
