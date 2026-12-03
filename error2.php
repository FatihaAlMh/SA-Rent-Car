<?php
require_once __DIR__ . '/function/security.php';
gp_start_session();
$deniedPage = isset($_GET['denied']) ? (string)$_GET['denied'] : '';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="shortcut icon" href="img/fav.png" />
    <title>Accès refusé — GeoParc</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #17131c radial-gradient(ellipse 70% 50% at 50% 0%, rgba(168,122,174,0.24), transparent 70%);
            color: #f5f2f8;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .box {
            max-width: 460px;
            width: 100%;
            background: #0c0a0f;
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 24px;
            padding: 2.5rem 2rem;
            text-align: center;
            box-shadow: 0 20px 50px rgba(0,0,0,0.55);
        }
        .icon {
            width: 68px;
            height: 68px;
            margin: 0 auto 1.25rem;
            border-radius: 50%;
            background: rgba(251,113,133,0.14);
            border: 1px solid rgba(251,113,133,0.3);
            color: #fb7185;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.75rem;
        }
        h1 { font-size: 1.55rem; font-weight: 800; margin: 0 0 0.5rem; }
        p { color: #9c92a6; font-size: 0.9rem; line-height: 1.6; margin: 0 0 1.6rem; }
        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 11px 22px;
            border-radius: 999px;
            background: linear-gradient(135deg, #1e3a8a, #1d4ed8, #0ea5e9);
            color: #fff;
            text-decoration: none;
            font-weight: 600;
            font-size: 0.88rem;
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="icon"><i class="fa-solid fa-shield-halved"></i></div>
        <h1>403 — Accès refusé</h1>
        <p>
            Votre rôle actuel ne dispose pas des autorisations nécessaires pour accéder à ce module<?php echo $deniedPage !== '' ? ' (<strong>' . e($deniedPage) . '</strong>)' : ''; ?>.
            Contactez le Manager d'entreprise si vous avez besoin d'un accès supplémentaire.
        </p>
        <a href="index.php" class="btn-back"><i class="fa-solid fa-arrow-left"></i> Retour au tableau de bord</a>
    </div>
</body>
</html>
