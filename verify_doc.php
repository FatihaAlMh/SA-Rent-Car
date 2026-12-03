<?php
/**
 * SA Rent Car — Public Cryptographic Document Verification Page (Devis & Factures)
 * Opened when scanning the QR code printed on any Devis or Facture.
 */
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/connection_BD/index.php';
require_once __DIR__ . '/function/qr_doc_helper.php';

$type = strtolower(trim((string)($_GET['type'] ?? '')));
$ref  = trim((string)($_GET['ref'] ?? ''));
$tid  = (int)($_GET['t'] ?? 0);
$sig  = trim((string)($_GET['sig'] ?? ''));

$validSig = gp_doc_qr_verify($type, $ref, $tid, $sig);
$doc = null;
$company = null;
$errorMsg = '';

if (!$validSig) {
    $errorMsg = 'Signature QR invalide ou lien corrompu. Ce document ne peut pas être authentifié.';
} else {
    // Load tenant company profile
    $cSt = $conn->prepare("SELECT * FROM compte WHERE tenant_id = ? ORDER BY id ASC LIMIT 1");
    $cSt->execute([$tid]);
    $company = $cSt->fetch(PDO::FETCH_ASSOC) ?: [];

    $tvaRate = (float)($company['tva'] ?? 20);
    $currency = !empty($company['devis']) ? $company['devis'] : 'MAD';

    if ($type === 'devis') {
        $st = $conn->prepare("
            SELECT d.id, d.num_devis, d.lieu_livraison, d.date_livraison, d.lieu_reception, d.date_reception,
                   d.prix_jour, d.duree_validite, d.mode_reglm, d.condiction_reglm, d.dateinsert,
                   DATEDIFF(d.date_reception, d.date_livraison) AS duree,
                   UPPER(c.nom) AS nom, c.prenom, c.type AS client_type, c.nom_ste_client, c.ice_client,
                   UPPER(v.matricule) AS matricule, v.marque, v.modele, v.Carburant,
                   g.ville AS ville_agence, g.tel AS tel_agence, g.email AS email_agence
            FROM devis d
            INNER JOIN client c ON d.id_client = c.id
            INNER JOIN vehicule v ON d.id_vehicule = v.id
            INNER JOIN agence g ON d.id_agence = g.id
            WHERE d.tenant_id = ? AND (d.id = ? OR d.num_devis = ?)
            LIMIT 1
        ");
        $st->execute([$tid, ctype_digit($ref) ? (int)$ref : -1, $ref]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $days = max(1, (int)$row['duree']);
            $ht = $days * (float)$row['prix_jour'];
            $tvaAmt = ($ht * $tvaRate) / 100.0;
            $ttc = $ht + $tvaAmt;
            $validUntil = date('d/m/Y', strtotime(((int)$row['duree_validite']) . ' days', strtotime((string)$row['dateinsert'])));
            $doc = [
                'badge'       => 'DEVIS',
                'number'      => $row['num_devis'],
                'issued_at'   => date('d/m/Y', strtotime((string)$row['dateinsert'])),
                'extra_date'  => 'Valable jusqu\'au ' . $validUntil,
                'client'      => ($row['client_type'] === 'Professionnel' && !empty($row['nom_ste_client']))
                                 ? $row['nom_ste_client'] . (!empty($row['ice_client']) ? ' (ICE: ' . $row['ice_client'] . ')' : '')
                                 : trim($row['nom'] . ' ' . $row['prenom']),
                'vehicle'     => trim($row['marque'] . ' ' . $row['modele']) . ' — ' . $row['matricule'],
                'period'      => date('d/m/Y', strtotime((string)$row['date_livraison'])) . ' → ' . date('d/m/Y', strtotime((string)$row['date_reception'])) . " ({$days} j)",
                'payment'     => trim(($row['mode_reglm'] ?? '') . ' · ' . ($row['condiction_reglm'] ?? ''), ' ·'),
                'ht'          => $ht,
                'tva_rate'    => $tvaRate,
                'tva_amount'  => $tvaAmt,
                'ttc'         => $ttc,
                'currency'    => $currency,
                'agency_city' => $row['ville_agence'] ?? '',
                'agency_tel'  => $row['tel_agence'] ?? ($company['tel'] ?? ''),
                'agency_mail' => $row['email_agence'] ?? ($company['email'] ?? ''),
            ];
        } else {
            $errorMsg = 'Devis introuvable dans le registre de cette agence.';
        }
    } elseif ($type === 'facture') {
        $st = $conn->prepare("
            SELECT f.id AS id_facture, f.num_facture, f.date_facture, f.frais_retard, f.frais_supl,
                   t.num_contrat, t.date_livraison, t.date_reception, t.prix_jour, t.frais_assurance, t.mode_reglm,
                   DATEDIFF(t.date_reception, t.date_livraison) AS duree,
                   UPPER(c.nom) AS nom, c.prenom, c.type AS client_type, c.nom_ste_client, c.ice_client,
                   UPPER(v.matricule) AS matricule, v.marque, v.modele,
                   g.ville AS ville_agence, g.tel AS tel_agence, g.email AS email_agence
            FROM facture f
            INNER JOIN contrat t ON t.num_contrat = f.num_contrat AND t.tenant_id = f.tenant_id
            INNER JOIN client c ON t.id_client = c.id
            INNER JOIN vehicule v ON t.id_vehicule = v.id
            INNER JOIN agence g ON t.id_agence = g.id
            WHERE f.tenant_id = ? AND f.num_facture = ?
            LIMIT 1
        ");
        $st->execute([$tid, $ref]);
        $row = $st->fetch(PDO::FETCH_ASSOC);
        if ($row) {
            $days = max(1, (int)$row['duree']);
            $ht = ($days * (float)$row['prix_jour']) + (float)($row['frais_assurance'] ?? 0) + (float)($row['frais_retard'] ?? 0) + (float)($row['frais_supl'] ?? 0);
            $tvaAmt = ($ht * $tvaRate) / 100.0;
            $ttc = $ht + $tvaAmt;
            $doc = [
                'badge'       => 'FACTURE',
                'number'      => $row['num_facture'],
                'issued_at'   => date('d/m/Y', strtotime((string)$row['date_facture'])),
                'extra_date'  => 'Contrat N° ' . $row['num_contrat'],
                'client'      => ($row['client_type'] === 'Professionnel' && !empty($row['nom_ste_client']))
                                 ? $row['nom_ste_client'] . (!empty($row['ice_client']) ? ' (ICE: ' . $row['ice_client'] . ')' : '')
                                 : trim($row['nom'] . ' ' . $row['prenom']),
                'vehicle'     => trim($row['marque'] . ' ' . $row['modele']) . ' — ' . $row['matricule'],
                'period'      => date('d/m/Y', strtotime((string)$row['date_livraison'])) . ' → ' . date('d/m/Y', strtotime((string)$row['date_reception'])) . " ({$days} j)",
                'payment'     => (string)($row['mode_reglm'] ?? ''),
                'ht'          => $ht,
                'tva_rate'    => $tvaRate,
                'tva_amount'  => $tvaAmt,
                'ttc'         => $ttc,
                'currency'    => $currency,
                'agency_city' => $row['ville_agence'] ?? '',
                'agency_tel'  => $row['tel_agence'] ?? ($company['tel'] ?? ''),
                'agency_mail' => $row['email_agence'] ?? ($company['email'] ?? ''),
            ];
        } else {
            $errorMsg = 'Facture introuvable dans le registre de cette agence.';
        }
    }
}

$logoRel = (!empty($company['image']) && is_file(__DIR__ . '/image/logo/' . $company['image']))
    ? 'image/logo/' . $company['image']
    : 'img/geoparc-logo.svg';
$companyName = !empty($company['nom_ste']) ? $company['nom_ste'] : 'SA Rent Car';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Vérification Document — <?php echo e($companyName); ?></title>
    <link rel="shortcut icon" href="img/fav.png">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0; min-height: 100vh; padding: 20px 14px;
            font-family: 'Plus Jakarta Sans', -apple-system, sans-serif;
            background: linear-gradient(160deg, #f2f5fa 0%, #e6eef8 100%);
            color: #0b2a52;
            display: flex; align-items: center; justify-content: center;
        }
        .v-card {
            width: 100%; max-width: 560px; background: #ffffff;
            border-radius: 22px; border: 1px solid rgba(11, 42, 82, 0.10);
            box-shadow: 0 24px 54px -20px rgba(11, 42, 82, 0.22);
            overflow: hidden;
        }
        .v-head {
            background: #0b2a52; color: #ffffff; padding: 22px 24px;
            display: flex; align-items: center; justify-content: space-between; gap: 14px;
        }
        .v-brand { display: flex; align-items: center; gap: 12px; min-width: 0; }
        .v-brand img { width: 42px; height: 42px; object-fit: contain; background: #fff; border-radius: 10px; padding: 4px; flex-shrink: 0; }
        .v-brand h1 { margin: 0; font-size: 1.05rem; font-weight: 800; }
        .v-brand span { font-size: 0.74rem; color: #cbd5e1; }
        .v-status {
            padding: 14px 24px; font-weight: 800; font-size: 0.88rem;
            display: flex; align-items: center; gap: 10px;
        }
        .v-status.ok { background: #ecfdf5; color: #065f46; border-bottom: 1px solid #a7f3d0; }
        .v-status.bad { background: #fef2f2; color: #991b1b; border-bottom: 1px solid #fecaca; }
        .v-body { padding: 22px 24px; }
        .v-row {
            display: flex; justify-content: space-between; align-items: baseline; gap: 12px;
            padding: 9px 0; border-bottom: 1px solid #f1f5f9; font-size: 0.88rem;
        }
        .v-row:last-child { border-bottom: none; }
        .v-lbl { color: #64748b; font-weight: 600; flex-shrink: 0; }
        .v-val { font-weight: 700; text-align: right; color: #0f172a; }
        .v-totals {
            margin-top: 16px; background: #f8fafc; border: 1px solid #e2e8f0;
            border-radius: 14px; padding: 14px 16px;
        }
        .v-ttc { font-size: 1.15rem; font-weight: 800; color: #0b2a52; }
        .v-foot {
            background: #f8fafc; border-top: 1px solid #e2e8f0;
            padding: 14px 24px; font-size: 0.74rem; color: #64748b; line-height: 1.55;
        }
        .v-btn {
            display: inline-flex; align-items: center; gap: 8px; margin-top: 16px;
            background: #0b2a52; color: #fff; border: none; border-radius: 10px;
            padding: 10px 18px; font-weight: 700; font-size: 0.84rem; cursor: pointer;
        }
        @media print { .v-btn { display: none; } body { background: #fff; padding: 0; } .v-card { box-shadow: none; } }
    </style>
</head>
<body>
    <div class="v-card">
        <div class="v-head">
            <div class="v-brand">
                <img src="<?php echo e($logoRel); ?>" alt="<?php echo e($companyName); ?>">
                <div>
                    <h1><?php echo e($companyName); ?></h1>
                    <span>Vérification Officielle QR</span>
                </div>
            </div>
            <?php if ($doc): ?>
                <span style="background:rgba(255,255,255,0.16); padding:5px 12px; border-radius:999px; font-size:0.74rem; font-weight:800;">
                    <?php echo e($doc['badge']); ?>
                </span>
            <?php endif; ?>
        </div>

        <?php if ($doc): ?>
            <div class="v-status ok">
                <i class="fa-solid fa-circle-check" style="font-size:1.15rem;"></i>
                <span>Document Authentique &amp; Vérifié dans le système</span>
            </div>
            <div class="v-body">
                <div class="v-row"><span class="v-lbl">Numéro</span><span class="v-val"><?php echo e($doc['number']); ?></span></div>
                <div class="v-row"><span class="v-lbl">Date d'émission</span><span class="v-val"><?php echo e($doc['issued_at']); ?></span></div>
                <div class="v-row"><span class="v-lbl">Référence / Validité</span><span class="v-val"><?php echo e($doc['extra_date']); ?></span></div>
                <div class="v-row"><span class="v-lbl">Client</span><span class="v-val"><?php echo e($doc['client']); ?></span></div>
                <div class="v-row"><span class="v-lbl">Véhicule</span><span class="v-val"><?php echo e($doc['vehicle']); ?></span></div>
                <div class="v-row"><span class="v-lbl">Période</span><span class="v-val"><?php echo e($doc['period']); ?></span></div>
                <?php if ($doc['payment'] !== ''): ?>
                <div class="v-row"><span class="v-lbl">Règlement</span><span class="v-val"><?php echo e($doc['payment']); ?></span></div>
                <?php endif; ?>

                <div class="v-totals">
                    <div class="v-row" style="padding:4px 0;"><span class="v-lbl">Total HT</span><span class="v-val"><?php echo number_format($doc['ht'], 2, ',', ' ') . ' ' . e($doc['currency']); ?></span></div>
                    <div class="v-row" style="padding:4px 0;"><span class="v-lbl">TVA (<?php echo e($doc['tva_rate']); ?>%)</span><span class="v-val"><?php echo number_format($doc['tva_amount'], 2, ',', ' ') . ' ' . e($doc['currency']); ?></span></div>
                    <div class="v-row" style="padding:8px 0 0; border-top:1px dashed #cbd5e1; border-bottom:none;">
                        <span class="v-lbl" style="color:#0b2a52; font-weight:800;">Total TTC</span>
                        <span class="v-ttc"><?php echo number_format($doc['ttc'], 2, ',', ' ') . ' ' . e($doc['currency']); ?></span>
                    </div>
                </div>

                <button type="button" class="v-btn" onclick="window.print()">
                    <i class="fa-solid fa-print"></i> Imprimer le justificatif
                </button>
            </div>
            <div class="v-foot">
                <strong><?php echo e($companyName); ?></strong>
                <?php if (!empty($company['ice'])): ?> · ICE: <?php echo e($company['ice']); ?><?php endif; ?>
                <?php if (!empty($company['rc'])): ?> · RC: <?php echo e($company['rc']); ?><?php endif; ?>
                <?php if (!empty($company['idf'])): ?> · IF: <?php echo e($company['idf']); ?><?php endif; ?>
                <?php if (!empty($doc['agency_tel'])): ?><br>Tél: <?php echo e($doc['agency_tel']); ?><?php endif; ?>
                <?php if (!empty($doc['agency_mail'])): ?> · <?php echo e($doc['agency_mail']); ?><?php endif; ?>
                <br>Empreinte cryptographique : <code><?php echo e(strtoupper($sig)); ?></code>
            </div>
        <?php else: ?>
            <div class="v-status bad">
                <i class="fa-solid fa-triangle-exclamation" style="font-size:1.15rem;"></i>
                <span>Échec de vérification</span>
            </div>
            <div class="v-body">
                <p style="margin:0; font-size:0.9rem; color:#475569; line-height:1.6;">
                    <?php echo e($errorMsg); ?>
                </p>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
