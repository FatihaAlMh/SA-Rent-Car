<?php
require_once __DIR__ . '/function/security.php';
require_once __DIR__ . '/function/saas.php';
gp_start_session();

if (!empty($_SESSION['saas_owner_id']) && empty($_SESSION['saas_impersonating'])) {
    header('Location: saas_dashboard.php');
    exit;
}
if (!empty($_SESSION['id_Gbutkm'])) {
    header('Location: index.php');
    exit;
}

require_once __DIR__ . '/function/connection_BD/index.php';
require_once __DIR__ . '/function/select/select_setting.php';

$message = '';
$emailInput = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    gp_rate_limit($conn, 'login', 12, 300);
    $emailInput = trim((string)($_POST['user_name'] ?? ''));
    $passwordInput = (string)($_POST['password'] ?? '');

    if (!gp_verify_csrf($_POST['_csrf'] ?? null)) {
        $message = 'Session expirée. Veuillez réessayer.';
    } elseif ($emailInput === '' || $passwordInput === '') {
        $message = 'Veuillez renseigner votre e-mail et votre mot de passe.';
    } else {
        // 1. Check SaaS Platform Owner login first
        $stOwner = $conn->prepare('SELECT id, name, email, pass FROM saas_owners WHERE email = :email LIMIT 1');
        $stOwner->execute([':email' => $emailInput]);
        $owner = $stOwner->fetch();

        if ($owner && password_verify($passwordInput, (string)$owner['pass'])) {
            session_regenerate_id(true);
            unset($_SESSION['id_Gbutkm'], $_SESSION['tenant_id'], $_SESSION['saas_impersonating']);
            $_SESSION['saas_owner_id']    = (int)$owner['id'];
            $_SESSION['saas_owner_name']  = (string)$owner['name'];
            $_SESSION['saas_owner_email'] = (string)$owner['email'];
            header('Location: saas_dashboard.php');
            exit;
        }

        // 2. Check Tenant Agent login
        $stmt = $conn->prepare('SELECT id, email, pass, COALESCE(tenant_id, 1) AS tenant_id FROM agent WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $emailInput]);
        $user = $stmt->fetch();

        if ($user) {
            $check = gp_verify_password($passwordInput, (string)$user['pass']);
            if ($check['valid']) {
                // Check tenant subscription status
                $tenantAccess = gp_check_tenant_access($conn, (int)$user['tenant_id']);
                if (!$tenantAccess['allowed']) {
                    $message = $tenantAccess['reason'] === 'expired'
                        ? "L'abonnement de votre agence est expiré. Contactez le support SaaS pour renouveler."
                        : "L'espace de votre agence est suspendu. Contactez le support SaaS.";
                } else {
                    if ($check['needs_rehash']) {
                        $newHash = password_hash($passwordInput, PASSWORD_DEFAULT);
                        $upd = $conn->prepare('UPDATE agent SET pass = :pass WHERE id = :id');
                        $upd->execute([':pass' => $newHash, ':id' => $user['id']]);
                    }
                    session_regenerate_id(true);
                    unset($_SESSION['saas_owner_id'], $_SESSION['saas_impersonating']);
                    $_SESSION['id_Gbutkm'] = (int)$user['id'];
                    $_SESSION['tenant_id'] = (int)$user['tenant_id'];
                    header('Location: index.php');
                    exit;
                }
            } else {
                $message = 'E-mail ou mot de passe incorrect.';
            }
        } else {
            $message = 'E-mail ou mot de passe incorrect.';
        }
    }
}

// Live fleet snapshot
$fleetCount = (int)$conn->query('SELECT COUNT(*) FROM vehicule')->fetchColumn();
$clientCount = (int)$conn->query('SELECT COUNT(*) FROM client')->fetchColumn();
$contractCount = (int)$conn->query('SELECT COUNT(*) FROM contrat')->fetchColumn();
$companyName = 'SA Rent Car SaaS';
$logoFile = 'img/geoparc-logo.svg';
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="Application Gestion Location Voiture">
    <link rel="shortcut icon" href="img/fav.png" />
    <title>Connexion — <?php echo e($companyName); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
    <style>
        :root {
            --gp-navy: #0b2a52;
            --gp-navy-mid: #164682;
            --gp-ink: #0f172a;
            --gp-muted: #64748b;
            --gp-border: #e2e8f0;
        }
        * { box-sizing: border-box; }
        html, body {
            margin: 0;
            padding: 0;
            min-height: 100vh;
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #ffffff;
            color: var(--gp-ink);
            overflow-x: hidden;
        }
        .split-auth {
            position: relative;
            min-height: 100vh;
            width: 100%;
            display: flex;
            flex-direction: column;
            background: linear-gradient(90deg, #0b2a52 0%, #0b2a52 72%, #ffffff 72%, #ffffff 100%);
        }
        .split-top {
            position: relative;
            z-index: 10;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 24px 36px 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }
        .split-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            color: #ffffff !important;
            text-decoration: none !important;
            font-weight: 800;
            font-size: 1.02rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .split-brand img {
            width: 30px;
            height: 30px;
            object-fit: contain;
            background: #ffffff;
            border-radius: 8px;
            padding: 3px;
        }
        .split-nav-links {
            display: flex;
            align-items: center;
            gap: 28px;
        }
        .split-nav-links a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none !important;
            font-size: 0.82rem;
            font-weight: 600;
        }
        .split-nav-links a:hover { color: #ffffff; }
        .split-top-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--gp-navy);
            color: #ffffff !important;
            text-decoration: none !important;
            padding: 10px 22px;
            border-radius: 8px;
            font-size: 0.8rem;
            font-weight: 700;
            box-shadow: 0 10px 24px -10px rgba(11, 42, 82, 0.5);
            transition: background 0.15s ease, transform 0.15s ease;
        }
        .split-top-btn:hover { background: var(--gp-navy-mid); transform: translateY(-1px); }

        .split-stage {
            flex: 1;
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 30px 36px 36px;
            display: grid;
            grid-template-columns: 375px 1fr;
            align-items: center;
            gap: 40px;
            position: relative;
            z-index: 5;
        }
        .auth-frame {
            padding: 10px;
            background: rgba(255, 255, 255, 0.14);
            border-radius: 14px;
            backdrop-filter: blur(4px);
        }
        .auth-card {
            background: #ffffff;
            border-radius: 10px;
            padding: 32px 28px 26px;
            box-shadow: 0 26px 55px -20px rgba(7, 29, 58, 0.45);
        }
        .auth-card h1 {
            margin: 0 0 22px;
            font-size: 1.5rem;
            font-weight: 800;
            line-height: 1.22;
            letter-spacing: -0.02em;
            color: var(--gp-navy);
        }
        .auth-card h1 span {
            font-weight: 500;
            color: #475569;
            display: block;
            font-size: 1.25rem;
        }
        .alert-modern {
            background: #fef2f2;
            border: 1px solid #fecaca;
            color: #b91c1c;
            border-radius: 8px;
            padding: 10px 12px;
            font-size: 0.82rem;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .field-wrap {
            position: relative;
            margin-bottom: 14px;
        }
        .field-wrap input {
            width: 100%;
            height: 46px;
            border: 1px solid var(--gp-border);
            border-radius: 6px;
            padding: 0 40px 0 14px;
            font-size: 0.86rem;
            color: var(--gp-ink);
            background: #ffffff;
            outline: none;
            transition: border-color 0.16s ease, box-shadow 0.16s ease;
        }
        .field-wrap input::placeholder { color: #94a3b8; }
        .field-wrap input:focus {
            border-color: var(--gp-navy);
            box-shadow: 0 0 0 3px rgba(11, 42, 82, 0.10);
        }
        .field-wrap .field-ic {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 0.88rem;
            background: none;
            border: none;
            padding: 0;
            cursor: pointer;
        }
        .btn-submit {
            width: 100%;
            height: 46px;
            margin-top: 6px;
            border: none;
            border-radius: 6px;
            background: var(--gp-navy);
            color: #ffffff;
            font-size: 0.88rem;
            font-weight: 700;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            box-shadow: 0 12px 24px -10px rgba(11, 42, 82, 0.55);
            transition: background 0.16s ease, transform 0.15s ease;
        }
        .btn-submit:hover { background: var(--gp-navy-mid); transform: translateY(-1px); }
        .auth-meta {
            margin-top: 16px;
            padding-top: 14px;
            border-top: 1px solid #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.74rem;
            color: var(--gp-muted);
        }
        .car-stage {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 360px;
            perspective: 1200px;
        }
        .car-overlap-wrap {
            position: relative;
            width: 100%;
            max-width: 680px;
            transform: translateX(48px);
            animation: authCarFloat 5s ease-in-out infinite;
        }
        .car-overlap-wrap img {
            width: 100%;
            max-height: 340px;
            object-fit: contain;
            filter: drop-shadow(0 36px 26px rgba(7, 29, 58, 0.36));
            user-select: none;
        }
        @keyframes authCarFloat {
            0%, 100% { transform: translateX(48px) translateY(0px) rotate(-1.5deg); }
            50%      { transform: translateX(38px) translateY(-10px) rotate(0.5deg); }
        }
        .split-bottom {
            max-width: 1280px;
            width: 100%;
            margin: 0 auto;
            padding: 0 36px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 0.78rem;
        }
        .split-copy { color: rgba(255, 255, 255, 0.65); }
        .split-dots { display: flex; align-items: center; gap: 8px; }
        .split-dot { width: 8px; height: 8px; border-radius: 50%; background: #cbd5e1; }
        .split-dot.active { background: var(--gp-navy); width: 10px; height: 10px; }

        @media (max-width: 960px) {
            .split-auth { background: linear-gradient(180deg, #0b2a52 0%, #0b2a52 58%, #ffffff 58%, #ffffff 100%); }
            .split-nav-links { display: none; }
            .split-top-btn { background: #ffffff; color: var(--gp-navy) !important; }
            .split-stage { grid-template-columns: 1fr; padding: 24px 20px; }
            .car-stage { min-height: 180px; order: -1; }
            .car-overlap-wrap { transform: none; max-width: 320px; animation: none; }
            .split-copy { color: var(--gp-muted); }
        }
    </style>
</head>
<body>
<div class="split-auth">
    <header class="split-top">
        <a href="saas_home.php" class="split-brand">
            <img src="<?php echo e($logoFile); ?>" alt="<?php echo e($companyName); ?>">
            <span>SA RENT CAR</span>
        </a>
        <nav class="split-nav-links">
            <a href="saas_home.php">Accueil</a>
            <a href="saas_home.php#plans">Tarifs</a>
            <a href="site.php?tenant=geoparc">Site Vitrine</a>
        </nav>
        <div>
            <a href="saas_home.php#signup" class="split-top-btn">Créer une agence</a>
        </div>
    </header>

    <main class="split-stage">
        <div class="auth-frame">
            <div class="auth-card">
                <h1>
                    <span>Connexion à votre</span>
                    espace SA Rent Car
                </h1>

                <?php if ($message !== ''): ?>
                    <div class="alert-modern" role="alert">
                        <i class="fa-solid fa-circle-exclamation"></i>
                        <span><?php echo e($message); ?></span>
                    </div>
                <?php endif; ?>

                <form method="post" action="login.php" autocomplete="on" novalidate>
                    <?php echo gp_csrf_field(); ?>
                    <div class="field-wrap">
                        <input type="email" id="user_email" name="user_name" value="<?php echo e($emailInput); ?>"
                               placeholder="Adresse e-mail" required autofocus>
                        <i class="fa-regular fa-envelope field-ic" style="pointer-events:none;"></i>
                    </div>

                    <div class="field-wrap">
                        <input type="password" id="password" name="password" placeholder="Mot de passe" required>
                        <button type="button" class="field-ic" id="togglePass" aria-label="Afficher le mot de passe">
                            <i class="fa-regular fa-eye"></i>
                        </button>
                    </div>

                    <button type="submit" class="btn-submit" name="submit">
                        <span>Se connecter</span>
                    </button>
                </form>

                <div class="auth-meta">
                    <span><i class="fa-solid fa-shield-halved mr-1" style="color:var(--gp-navy);"></i> Accès sécurisé</span>
                    <span><?php echo $fleetCount; ?> véh · <?php echo $clientCount; ?> clients</span>
                </div>
            </div>
        </div>

        <div class="car-stage">
            <div class="car-overlap-wrap">
                <img src="img/hero-car-topdown.png" alt="SA Rent Car">
            </div>
        </div>
    </main>

    <footer class="split-bottom">
        <div class="split-copy">&copy; <?php echo date('Y'); ?> <?php echo e($companyName); ?> · Multi-Tenant Cloud ERP</div>
        <div class="split-dots" aria-hidden="true">
            <span class="split-dot"></span>
            <span class="split-dot active"></span>
            <span class="split-dot"></span>
            <span class="split-dot"></span>
        </div>
    </footer>
</div>
<script>
document.getElementById('togglePass').addEventListener('click', function () {
    var inp = document.getElementById('password');
    var icon = this.querySelector('i');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.classList.replace('fa-eye', 'fa-eye-slash');
    } else {
        inp.type = 'password';
        icon.classList.replace('fa-eye-slash', 'fa-eye');
    }
});
</script>
</body>
</html>
