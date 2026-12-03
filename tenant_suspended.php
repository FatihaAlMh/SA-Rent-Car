<?php
require_once __DIR__ . '/function/security.php';
gp_start_session();
$reason = $_GET['reason'] ?? 'suspended';
$isExpired = ($reason === 'expired');
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="img/fav.png" />
    <title><?php echo $isExpired ? 'Abonnement expiré' : 'Compte suspendu'; ?> — GeoParc SaaS</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            margin: 0; min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #17131c radial-gradient(ellipse 70% 50% at 50% 0%, rgba(168,122,174,0.24), transparent 70%);
            color: #f5f2f8; display: flex; align-items: center; justify-content: center; padding: 24px;
        }
        .box {
            max-width: 480px; width: 100%; background: #0c0a0f;
            border: 1px solid rgba(255,255,255,0.09); border-radius: 24px;
            padding: 2.5rem 2rem; text-align: center; box-shadow: 0 24px 54px rgba(0,0,0,0.6);
        }
        .ic {
            width: 70px; height: 70px; margin: 0 auto 1.25rem; border-radius: 50%;
            background: rgba(251,113,133,0.14); border: 1px solid rgba(251,113,133,0.32);
            color: #fb7185; display: flex; align-items: center; justify-content: center; font-size: 1.8rem;
        }
        h1 { font-size: 1.5rem; font-weight: 800; margin: 0 0 0.6rem; }
        p { color: #9c92a6; font-size: 0.9rem; line-height: 1.65; margin: 0 0 1.6rem; }
        .btn-back {
            display: inline-flex; align-items: center; gap: 8px; padding: 11px 22px;
            border-radius: 999px; background: linear-gradient(135deg, #1e3a8a, #1d4ed8, #0ea5e9);
            color: #fff; text-decoration: none; font-weight: 600; font-size: 0.88rem;
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="ic"><i class="fa-solid <?php echo $isExpired ? 'fa-hourglass-end' : 'fa-ban'; ?>"></i></div>
        <h1><?php echo $isExpired ? 'Abonnement expiré' : 'Espace temporairement suspendu'; ?></h1>
        <p>
            <?php if ($isExpired): ?>
                L'abonnement SaaS de votre agence est arrivé à échéance. Veuillez contacter l'administrateur de la plateforme pour renouveler votre plan et réactiver l'accès instantanément.
            <?php else: ?>
                L'accès à l'espace de votre agence a été suspendu par l'administrateur de la plateforme. Contactez le support SaaS pour plus d'informations.
            <?php endif; ?>
        </p>
        <a href="logout.php" class="btn-back"><i class="fa-solid fa-right-from-bracket"></i> Retour à la connexion</a>
    </div>
</body>
</html>
