<?php
/**
 * Surgically adds `tenant_id` scoping to all legacy select_list, list_deroulant,
 * select_planning, and Stat PHP files so tenants can NEVER see each other's rows.
 */
$root = dirname(__DIR__) . '/function';

// File => [ [search, replace], ... ]
$patches = [
    // list_deroulant
    'list_deroulant/deroulant_agence.php' => [
        ['FROM agence"', 'FROM agence WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1).""'],
        ['FROM agence "', 'FROM agence WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)." "'],
    ],
    'list_deroulant/deroulant_car.php' => [
        ['FROM vehicule "', 'FROM vehicule WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)." "'],
        ['FROM vehicule"', 'FROM vehicule WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1).""'],
    ],
    'list_deroulant/deroulant_catgs.php' => [
        ['FROM categorie"', 'FROM categorie WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1).""'],
        ['FROM categorie "', 'FROM categorie WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)." "'],
    ],
    'list_deroulant/deroulant_client.php' => [
        ['FROM client"', 'FROM client WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1).""'],
        ['FROM client "', 'FROM client WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)." "'],
    ],
    'list_deroulant/deroulant_contrats.php' => [
        ['WHERE t.id_client=c.id', 'WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND t.id_client=c.id'],
    ],
    'list_deroulant/deroulant_devis.php' => [
        ['WHERE num_contrat IS NULL', 'WHERE tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND num_contrat IS NULL'],
    ],
    'list_deroulant/deroulant_Year_stat_contrat.php' => [
        ['FROM contrat t ORDER BY', 'FROM contrat t WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1)." ORDER BY'],
    ],

    // select_planning
    'select_planning/cars.php' => [
        ['WHERE v.id=t.id_vehicule', 'WHERE v.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND v.id=t.id_vehicule'],
    ],
    'select_planning/contrats.php' => [
        ['FROM contrat t"', 'FROM contrat t WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1).""'],
        ['FROM contrat t "', 'FROM contrat t WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1)." "'],
    ],
    'select_planning/Type_car.php' => [
        ['WHERE v.id=t.id_vehicule', 'WHERE v.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND v.id=t.id_vehicule'],
    ],

    // select_list
    'select_list/list_car.php' => [
        ["FROM `vehicule` WHERE id='", "FROM `vehicule` WHERE tenant_id='\".(int)(\$_SESSION['tenant_id']??1).\"' AND id='"],
        ["FROM `vehicule`\";", "FROM `vehicule` WHERE tenant_id='\".(int)(\$_SESSION['tenant_id']??1).\"'\";"],
    ],
    'select_list/list_client.php' => [
        ["FROM `client`\"", "FROM `client` WHERE tenant_id='\".(int)(\$_SESSION['tenant_id']??1).\"'\""],
    ],
    'select_list/list_agences.php' => [
        ['GROUP BY a.id_agence,an.id', 'WHERE an.tenant_id=".(int)($_SESSION["tenant_id"]??1)." GROUP BY a.id_agence,an.id'],
    ],
    'select_list/list_agents.php' => [
        ['WHERE a.id_agence=an.id', 'WHERE a.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND a.id_agence=an.id'],
    ],
    'select_list/list_catg.php' => [
        ['GROUP BY v.id_categorie,g.id', 'WHERE g.tenant_id=".(int)($_SESSION["tenant_id"]??1)." GROUP BY v.id_categorie,g.id'],
    ],
    'select_list/list_contrats.php' => [
        ['WHERE t.id_client=c.id', 'WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND t.id_client=c.id'],
        ['ON t.num_contrat=f.num_contrat"', 'ON t.num_contrat=f.num_contrat WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1).""'],
        ['ON t.num_contrat=f.num_contrat "', 'ON t.num_contrat=f.num_contrat WHERE t.tenant_id=".(int)($_SESSION["tenant_id"]??1)." "'],
    ],
    'select_list/inprogress_contrat.php' => [
        ['t.date_reception>CURRENT_DATE()', 't.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND t.date_reception>CURRENT_DATE()'],
    ],
    'select_list/list_devis.php' => [
        ['WHERE d.id_client=c.id', 'WHERE d.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND d.id_client=c.id'],
    ],
    'select_list/list_factures.php' => [
        ['WHERE t.id_client=c.id', 'WHERE f.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND t.id_client=c.id'],
    ],
    'select_list/list_reservation.php' => [
        ['LEFT JOIN vehicule v ON r.id_vehicule=v.id', 'LEFT JOIN vehicule v ON r.id_vehicule=v.id WHERE r.tenant_id=".(int)($_SESSION["tenant_id"]??1)." '],
    ],
    'select_list/list_reparation.php' => [
        ['WHERE r.id_vehicule=v.id', 'WHERE r.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND r.id_vehicule=v.id'],
    ],
    'select_list/list_vidange.php' => [
        ["FROM `vehicule` WHERE id='", "FROM `vehicule` WHERE tenant_id='\".(int)(\$_SESSION['tenant_id']??1).\"' AND id='"],
        ["FROM `vehicule`\";", "FROM `vehicule` WHERE tenant_id='\".(int)(\$_SESSION['tenant_id']??1).\"'\";"],
    ],
    'select_list/list_chaineD.php' => [
        ["FROM `vehicule` WHERE id='", "FROM `vehicule` WHERE tenant_id='\".(int)(\$_SESSION['tenant_id']??1).\"' AND id='"],
        ["FROM `vehicule`\";", "FROM `vehicule` WHERE tenant_id='\".(int)(\$_SESSION['tenant_id']??1).\"'\";"],
    ],
    'select_list/list_traits.php' => [
        ['WHERE r.id_car=v.id', 'WHERE r.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND r.id_car=v.id'],
    ],
    'select_list/list_accident.php' => [
        ['a.num_contrat=t.num_contrat', 'a.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND a.num_contrat=t.num_contrat'],
    ],
    'select_list/list_infraction.php' => [
        ['i.id_client=c.id', 'i.tenant_id=".(int)($_SESSION["tenant_id"]??1)." AND i.id_client=c.id'],
    ],
    'select_list/check.php' => [
        ["AND `etat_car`='Park'", "AND tenant_id='\".(int)(\$_SESSION['tenant_id']??1).\"' AND `etat_car`='Park'"],
    ],
];

$ok = 0; $skip = 0;
foreach ($patches as $rel => $rules) {
    $path = $root . '/' . $rel;
    if (!file_exists($path)) { echo "MISSING: $rel\n"; continue; }
    $src = file_get_contents($path);
    if (strpos($src, 'tenant_id') !== false) { echo "ALREADY SCOPED: $rel\n"; $skip++; continue; }
    $orig = $src;
    foreach ($rules as [$find, $rep]) {
        $src = str_replace($find, $rep, $src);
    }
    if ($src !== $orig) {
        file_put_contents($path, $src);
        echo "SCOPED: $rel\n";
        $ok++;
    } else {
        echo "NO MATCH: $rel\n";
    }
}
echo "Summary: $ok scoped, $skip skipped.\n";
