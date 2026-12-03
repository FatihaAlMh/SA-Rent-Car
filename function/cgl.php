<?php
/**
 * Multi-Tenant Conditions Générales de Location (CGL) Engine
 * Supports creating, editing, personalizing, activating, and rendering CGL templates per tenant.
 */

if (!function_exists('gp_default_cgl_articles')) {
    function gp_default_cgl_articles(): array
    {
        return [
            [
                'title' => 'Art. 1 - UTILISATION DE LA VOITURE',
                'body'  => "Le locataire s'engage à ne pas laisser conduire la voiture par d'autres personnes que lui-même ou celles agréées par le loueur et dont il se porte garant, et à n'utiliser le véhicule que pour ses besoins personnels. Il est interdit de participer à toute compétition, quelle qu'elle soit, et d'utiliser le véhicule à des fins illicites ou pour le transport rémunéré de marchandises ou de passagers. Le locataire s'engage à ne pas solliciter directement des documents douaniers. Il est interdit au locataire de surcharger le véhicule loué en transportant un nombre de passagers supérieur à celui porté sur le contrat, sous peine d'être déchu de l'assurance.",
            ],
            [
                'title' => 'Art. 2 - ÉTAT DE LA VOITURE',
                'body'  => "La voiture est livrée en parfait état de marche et de propreté. Les compteurs et leurs prises sont plombés, et les plombs ne pourront être enlevés ou violés sous peine de devoir payer la location sur la base de 350 kilomètres par jour. La voiture sera rendue dans le même état de propreté ; à défaut, le locataire devra acquitter le montant des nettoyages et remises en état. Les 5 pneus sont en bon état sans coupures et d'usure normale. En cas de détérioration de l'un d'eux pour une cause autre que l'usure normale, le locataire s'engage à le remplacer immédiatement par un pneu de mêmes dimensions et d'usure sensiblement égale, ou d'en payer le montant.",
            ],
            [
                'title' => 'Art. 3 - ESSENCE ET HUILE',
                'body'  => "Le carburant est à la charge du locataire. Le locataire doit vérifier en permanence les niveaux d'huile moteur et d'eau de refroidissement, ainsi que les niveaux de boîte de vitesses et de pont tous les 300 kilomètres. Il justifiera de ces opérations par les factures correspondantes (qui lui seront remboursées) sous peine d'avoir à payer une indemnité pour usure anormale.",
            ],
            [
                'title' => 'Art. 4 - ENTRETIEN ET RÉPARATION',
                'body'  => "L'usure mécanique normale est à la charge du loueur. Toutes les réparations provenant soit d'une usure anormale, soit d'une négligence de la part du locataire ou d'une cause accidentelle, seront à sa charge et exécutées par nos soins. Dans le cas où le véhicule serait immobilisé en dehors de la région, les réparations ne seront exécutées qu'après accord écrit du loueur ou par l'agent régional de la marque du véhicule. Elles devront faire l'objet d'une facture acquittée et détaillée accompagnée des pièces défectueuses remplacées. En aucun cas le locataire ne pourra réclamer des dommages et intérêts pour retard de remise du véhicule ou immobilisation.",
            ],
            [
                'title' => 'Art. 5 - ASSURANCE ET RESPONSABILITÉ',
                'body'  => "Le locataire est le seul conducteur autorisé du véhicule et s'engage à ne pas le céder à autrui, sauf stipulation expresse sur le présent contrat. Les frais de rapatriement et d'immobilisation restent toujours à la charge du locataire, quelle que soit la formule d'assurance contractée. L'assurance responsabilité civile tiers illimitée, vol et incendie est incluse dans le tarif ; en cas d'accident fautif ou fortuit, une franchise reste à la charge du client. La voiture n'est assurée que pour la durée de la location. Passé ce délai, le loueur décline toute responsabilité. Aucune assurance ne s'applique aux conducteurs non munis d'un permis valide ou datant de moins d'un an, ni en cas de fausses informations fournies au loueur.",
            ],
            [
                'title' => 'Art. 6 - LOCATION, CAUTION ET PROLONGATION',
                'body'  => "Le prix de la location ainsi que la caution sont payables d'avance. La caution ne pourra en aucun cas servir à prolonger la location en cours. Afin d'éviter toute contestation, si le locataire souhaite conserver le véhicule au-delà de la durée prévue au contrat, il devra obtenir l'accord préalable du loueur et régler le montant correspondant, sous peine de poursuites pour détournement de véhicule ou abus de confiance. Toute journée entamée au-delà de l'heure de retour prévue entraîne la facturation d'une journée supplémentaire.",
            ],
            [
                'title' => 'Art. 7 - RAPATRIEMENT DE LA VOITURE',
                'body'  => "Le locataire s'interdit formellement d'abandonner le véhicule. En cas d'impossibilité matérielle, celui-ci sera rapatrié aux frais et par les soins du locataire, la location restant due jusqu'à la restitution effective du véhicule à l'agence {{COMPANY_NAME}}.",
            ],
            [
                'title' => 'Art. 8 - PAPIERS DE LA VOITURE',
                'body'  => "Le locataire remettra dès la fin de la location et à la restitution du véhicule la carte grise, l'attestation d'assurance, la vignette et tous les documents nécessaires à sa circulation. Faute de quoi, ces pièces étant indispensables à de nouvelles locations, la location continuera à être facturée au tarif initial jusqu'à leur remise à {{COMPANY_NAME}}, outre les frais de duplicata en cas de perte.",
            ],
        ];
    }
}

if (!function_exists('gp_ensure_cgl_table')) {
    function gp_ensure_cgl_table(PDO $conn): void
    {
        static $done = false;
        if ($done) {
            return;
        }
        $conn->exec("
            CREATE TABLE IF NOT EXISTS tenant_conditions_generales (
                id INT AUTO_INCREMENT PRIMARY KEY,
                tenant_id INT NOT NULL,
                template_name VARCHAR(120) NOT NULL,
                title VARCHAR(180) NOT NULL DEFAULT 'CONDITIONS GÉNÉRALES DE LOCATION',
                intro_text TEXT NULL,
                articles_json LONGTEXT NOT NULL,
                footer_note TEXT NULL,
                layout_mode VARCHAR(20) NOT NULL DEFAULT 'two_col',
                accent_color VARCHAR(20) NOT NULL DEFAULT '#1f2937',
                font_size TINYINT NOT NULL DEFAULT 8,
                show_company_header TINYINT(1) NOT NULL DEFAULT 1,
                show_signature_box TINYINT(1) NOT NULL DEFAULT 1,
                render_source VARCHAR(20) NOT NULL DEFAULT 'custom',
                is_active TINYINT(1) NOT NULL DEFAULT 1,
                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY uq_cgl_tenant_name (tenant_id, template_name),
                KEY idx_cgl_tenant_active (tenant_id, is_active)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");
        $done = true;
    }
}

if (!function_exists('gp_get_tenant_company_vars')) {
    function gp_get_tenant_company_vars(PDO $conn, int $tenantId): array
    {
        $stmt = $conn->prepare("SELECT nom_ste, adresse, ville, pays, tel, email, devis, image, condition_img FROM compte WHERE tenant_id = ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$tenantId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $devisRaw = (string)($row['devis'] ?? 'MAD');
        $currency = substr($devisRaw, 0, 3) ?: 'MAD';

        return [
            'company_name'    => trim((string)($row['nom_ste'] ?? 'GeoParc')) ?: 'GeoParc',
            'company_address' => trim((string)($row['adresse'] ?? '')),
            'company_city'    => trim((string)($row['ville'] ?? '')),
            'company_country' => trim((string)($row['pays'] ?? 'Maroc')),
            'company_phone'   => trim((string)($row['tel'] ?? '')),
            'company_email'   => trim((string)($row['email'] ?? '')),
            'currency'        => $currency,
            'logo'            => trim((string)($row['image'] ?? '')),
            'condition_img'   => trim((string)($row['condition_img'] ?? '')),
        ];
    }
}

if (!function_exists('gp_seed_default_cgl')) {
    function gp_seed_default_cgl(PDO $conn, int $tenantId): int
    {
        gp_ensure_cgl_table($conn);
        $chk = $conn->prepare("SELECT id FROM tenant_conditions_generales WHERE tenant_id = ? LIMIT 1");
        $chk->execute([$tenantId]);
        $existingId = $chk->fetchColumn();
        if ($existingId) {
            return (int)$existingId;
        }

        $intro = "Le présent contrat a été établi et prend date comme indiqué au verso. Il engage {{COMPANY_NAME}} qui sera appelé « le loueur » et la personne, société ou compagnie par qui est signé ce contrat, qui sera dénommée « le locataire ».";
        $footer = "Lu et approuvé par le locataire — Fait à {{COMPANY_CITY}}";
        $articlesJson = json_encode(gp_default_cgl_articles(), JSON_UNESCAPED_UNICODE);

        $stmt = $conn->prepare("
            INSERT INTO tenant_conditions_generales
                (tenant_id, template_name, title, intro_text, articles_json, footer_note, layout_mode, accent_color, font_size, show_company_header, show_signature_box, render_source, is_active)
            VALUES
                (?, 'Standard Location Voiture', 'CONDITIONS GÉNÉRALES DE LOCATION', ?, ?, ?, 'two_col', '#1f2937', 8, 1, 1, 'custom', 1)
        ");
        $stmt->execute([$tenantId, $intro, $articlesJson, $footer]);
        return (int)$conn->lastInsertId();
    }
}

if (!function_exists('gp_list_cgl_templates')) {
    function gp_list_cgl_templates(PDO $conn, int $tenantId): array
    {
        gp_ensure_cgl_table($conn);
        gp_seed_default_cgl($conn, $tenantId);

        $stmt = $conn->prepare("SELECT * FROM tenant_conditions_generales WHERE tenant_id = ? ORDER BY is_active DESC, updated_at DESC, id ASC");
        $stmt->execute([$tenantId]);
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
        foreach ($rows as &$r) {
            $decoded = json_decode((string)$r['articles_json'], true);
            $r['articles'] = is_array($decoded) ? $decoded : [];
        }
        unset($r);
        return $rows;
    }
}

if (!function_exists('gp_get_active_cgl')) {
    function gp_get_active_cgl(PDO $conn, int $tenantId, ?int $templateId = null): array
    {
        gp_ensure_cgl_table($conn);
        gp_seed_default_cgl($conn, $tenantId);

        if ($templateId !== null && $templateId > 0) {
            $stmt = $conn->prepare("SELECT * FROM tenant_conditions_generales WHERE tenant_id = ? AND id = ? LIMIT 1");
            $stmt->execute([$tenantId, $templateId]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row) {
                $decoded = json_decode((string)$row['articles_json'], true);
                $row['articles'] = is_array($decoded) ? $decoded : [];
                return $row;
            }
        }

        $stmt = $conn->prepare("SELECT * FROM tenant_conditions_generales WHERE tenant_id = ? ORDER BY is_active DESC, id ASC LIMIT 1");
        $stmt->execute([$tenantId]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];
        $decoded = json_decode((string)($row['articles_json'] ?? '[]'), true);
        $row['articles'] = is_array($decoded) ? $decoded : gp_default_cgl_articles();
        return $row;
    }
}

if (!function_exists('gp_render_cgl_placeholders')) {
    function gp_render_cgl_placeholders(string $text, array $vars): string
    {
        $map = [
            '{{COMPANY_NAME}}'    => $vars['company_name'] ?? 'GeoParc',
            '{{COMPANY_ADDRESS}}' => $vars['company_address'] ?? '',
            '{{COMPANY_CITY}}'    => $vars['company_city'] ?? '',
            '{{COMPANY_COUNTRY}}' => $vars['company_country'] ?? 'Maroc',
            '{{COMPANY_PHONE}}'   => $vars['company_phone'] ?? '',
            '{{COMPANY_EMAIL}}'   => $vars['company_email'] ?? '',
            '{{CURRENCY}}'        => $vars['currency'] ?? 'MAD',
        ];
        return strtr($text, $map);
    }
}
