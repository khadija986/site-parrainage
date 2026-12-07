<?php
declare(strict_types=1);

require_once __DIR__ . '/../php/includes/auth.php';
require_once __DIR__ . '/../php/config/db.php';
demarrerSession();
header('Cache-Control: no-store');

$erreur = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $saisie = $_POST['telephone'] ?? '';
    $telephone = is_string($saisie) ? preg_replace('/[\s.-]/', '', $saisie) : '';
    $telephone = preg_replace('/^(?:\+221|221)(?=\d{9}$)/', '', $telephone);
    $motDePasse = $_POST['password'] ?? '';
    $maintenant = time();
    $tentatives = $_SESSION['tentatives_admin'] ?? ['jusqua' => 0, 'nombre' => 0];
    if ($tentatives['jusqua'] <= $maintenant) {
        $tentatives = ['jusqua' => $maintenant + 300, 'nombre' => 0];
    }

    if (!jetonValide($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $erreur = 'Recharge la page avant de te connecter.';
    } elseif ($tentatives['nombre'] >= 5) {
        http_response_code(429);
        header('Retry-After: ' . ($tentatives['jusqua'] - $maintenant));
        $erreur = 'Trop de tentatives. Réessaie dans quelques minutes.';
    } elseif (!preg_match('/^\d{9}$/D', $telephone) || !is_string($motDePasse) || $motDePasse === '' || strlen($motDePasse) > 1024) {
        $erreur = 'Saisis un numéro de téléphone et un mot de passe valides.';
    } else {
        try {
            $requete = pdo()->prepare('SELECT telephone, mot_de_passe FROM administrateur WHERE telephone = ?');
            $requete->execute([$telephone]);
            $admin = $requete->fetch();
            if ($admin && password_verify($motDePasse, $admin['mot_de_passe'])) {
                session_regenerate_id(true);
                unset($_SESSION['csrf'], $_SESSION['tentatives_admin'], $_SESSION['tentatives_reset']);
                $_SESSION['admin_telephone'] = $admin['telephone'];
                header('Location: ../resultats/', true, 303);
                exit;
            }
            $tentatives['nombre']++;
            $_SESSION['tentatives_admin'] = $tentatives;
            $erreur = 'Téléphone ou mot de passe incorrect.';
        } catch (PDOException $e) {
            error_log($e->getMessage());
            http_response_code(503);
            $erreur = 'La connexion a échoué. Réessaie plus tard.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion administrateur · Parrainage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/login4.css">
</head>
<body>
    <aside class="panneau">
        <p class="oeil" id="h1_login">Espace administration</p>
        <p class="texte">Pilote le parrainage : inscriptions, tirage en direct et résultats, au même endroit.</p>
    </aside>
    <main class="droite">
        <p class="oeil sombre">Accès réservé</p>
        <h1>Connexion administrateur.</h1>
        <p class="sous">Saisis ton numéro et ton mot de passe pour continuer.</p>
        <form action="./" method="post">
            <input type="hidden" name="csrf" value="<?= jetonSession() ?>">
            <?php if($erreur !== ''): ?>
                <p class="message-erreur" role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p>
            <?php endif; ?>
            <div class="champ">
                <label for="telephone">Téléphone</label>
                <input type="tel" name="telephone" id="telephone" placeholder="Ex. : 77 777 77 77" maxlength="20" autocomplete="username" required>
            </div>
            <div class="champ">
                <label for="password">Mot de passe</label>
                <input type="password" name="password" id="password" autocomplete="current-password" required>
            </div>
            <button type="submit" id="connect">Connexion</button>
        </form>
        <p class="retour"><a href="../connexion/">← Espace participant</a></p>
    </main>
    <script src="../shared/js/config.js"></script>
    <script src="js/login.js"></script>
</body>
</html>
