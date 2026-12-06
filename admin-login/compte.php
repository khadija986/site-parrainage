<?php
declare(strict_types=1);

require __DIR__ . '/../php/includes/auth.php';
require __DIR__ . '/../php/config/db.php';
$telephone = exigerAdmin();
header('Cache-Control: no-store');

$erreur = '';
$succes = !empty($_SESSION['mot_de_passe_admin_modifie']);
unset($_SESSION['mot_de_passe_admin_modifie']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $actuel = $_POST['actuel'] ?? null;
    $nouveau = $_POST['nouveau'] ?? null;
    $confirmation = $_POST['confirmation'] ?? null;
    if (!jetonValide($_POST['csrf'] ?? null)) {
        http_response_code(403);
        $erreur = 'Recharge la page avant de continuer.';
    } elseif (!is_string($actuel) || $actuel === '' || strlen($actuel) > 1024
        || !is_string($nouveau) || strlen($nouveau) < 10 || strlen($nouveau) > 72 || str_contains($nouveau, "\0")) {
        $erreur = 'Le nouveau mot de passe doit contenir au moins 10 caractères et tenir sur 72 octets.';
    } elseif ($nouveau !== $confirmation || $nouveau === $actuel) {
        $erreur = 'Choisis un mot de passe différent de l’actuel et saisis-le deux fois.';
    } else {
        $maintenant = time();
        $limite = $_SESSION['tentatives_compte_admin'] ?? ['jusqua' => 0, 'nombre' => 0];
        if ($limite['jusqua'] <= $maintenant) {
            $limite = ['jusqua' => $maintenant + 300, 'nombre' => 0];
        }
        if ($limite['nombre'] >= 5) {
            http_response_code(429);
            header('Retry-After: ' . ($limite['jusqua'] - $maintenant));
            $erreur = 'Trop de tentatives. Réessaie dans quelques minutes.';
        } else {
            try {
                $db = pdo();
                $requete = $db->prepare('SELECT mot_de_passe FROM administrateur WHERE telephone = ?');
                $requete->execute([$telephone]);
                $hash = $requete->fetchColumn();
                if (!is_string($hash) || !password_verify($actuel, $hash)) {
                    $limite['nombre']++;
                    $_SESSION['tentatives_compte_admin'] = $limite;
                    $erreur = 'Le mot de passe actuel est incorrect.';
                } else {
                    $miseAJour = $db->prepare('UPDATE administrateur SET mot_de_passe = ? WHERE telephone = ? AND BINARY mot_de_passe = ?');
                    $miseAJour->execute([password_hash($nouveau, PASSWORD_DEFAULT), $telephone, $hash]);
                    if ($miseAJour->rowCount() === 1) {
                        session_regenerate_id(true);
                        unset($_SESSION['csrf'], $_SESSION['tentatives_compte_admin'], $_SESSION['tentatives_reset']);
                        $_SESSION['mot_de_passe_admin_modifie'] = true;
                        header('Location: compte.php', true, 303);
                        exit;
                    }
                    $erreur = 'Le compte a changé. Recharge la page et réessaie.';
                }
            } catch (PDOException $exception) {
                error_log($exception->getMessage());
                http_response_code(503);
                $erreur = 'Impossible d’enregistrer le nouveau mot de passe pour le moment.';
            }
        }
    }
}
?>
<!doctype html>
<html lang="fr">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Compte administrateur</title>
  <link rel="stylesheet" href="../shared/css/admin.css">
  <link rel="stylesheet" href="css/compte.css">
</head>
<body class="compte-admin">
<?php $pageAdmin = 'admin-login/compte.php'; $titreAdmin = 'Mon compte'; require __DIR__ . '/../php/includes/navigation-admin.php'; ?>
  <main id="contenu-admin" tabindex="-1">
    <h1>Compte administrateur</h1>
    <form method="post" class="formulaire-compte">
      <input type="hidden" name="csrf" value="<?= jetonSession() ?>">
      <label for="actuel">Mot de passe actuel</label>
      <input type="password" id="actuel" name="actuel" autocomplete="current-password" required>
      <label for="nouveau">Nouveau mot de passe</label>
      <input type="password" id="nouveau" name="nouveau" autocomplete="new-password" minlength="10" maxlength="72" required>
      <label for="confirmation">Confirmer le nouveau mot de passe</label>
      <input type="password" id="confirmation" name="confirmation" autocomplete="new-password" minlength="10" maxlength="72" required>
      <?php if ($erreur !== ''): ?><p role="alert"><?= htmlspecialchars($erreur, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
      <?php if ($succes): ?><p role="status">Mot de passe administrateur modifié.</p><?php endif; ?>
      <button type="submit">Modifier le mot de passe</button>
    </form>
  </main>
  </div>
</div>
<script src="../shared/js/admin-nav.js"></script>
</body>
</html>
