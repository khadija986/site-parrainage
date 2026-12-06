<?php
declare(strict_types=1);

require __DIR__ . '/../../php/includes/api-admin.php';
require __DIR__ . '/ceremonie.php';

$action = $_GET['action'] ?? 'etat';
$methode = $_SERVER['REQUEST_METHOD'];

try {
    $db = pdo();
    if ($methode === 'GET' && $action === 'etat') {
        $db->beginTransaction();
        $etat = lireCeremonie($db);
        $bilan = bilanCeremonie($db);
        $vue = instantaneCeremonie($db, $etat, $bilan);
        $db->commit();
        reponseApi(['scene' => $vue, 'options' => $bilan]);
    }
    if ($methode !== 'POST' || !in_array($action, ['suivant', 'reveler', 'pause', 'rejouer', 'terminer', 'projection', 'reinitialiser'], true)) {
        reponseApi(['erreur' => 'Action inconnue.'], 405);
    }
    $option = $_POST['option'] ?? '';
    if ($action === 'reinitialiser' && !in_array($option, ['INF', 'TR'], true)) {
        reponseApi(['erreur' => 'Choisis une option INF ou TR.'], 422);
    }

    if ($action === 'reinitialiser' && ($_POST['confirmation'] ?? '') !== 'OUI') {
        reponseApi(['erreur' => 'Confirmation requise.'], 422);
    }
    if ($action === 'reinitialiser') {
        $motDePasse = $_POST['mot_de_passe'] ?? null;
        if (!is_string($motDePasse) || $motDePasse === '' || strlen($motDePasse) > 1024) {
            reponseApi(['erreur' => 'Saisis le mot de passe administrateur.'], 422);
        }
        $maintenant = time();
        $limite = $_SESSION['tentatives_reset'] ?? ['jusqua' => 0, 'nombre' => 0];
        if ($limite['jusqua'] <= $maintenant) {
            $limite = ['jusqua' => $maintenant + 300, 'nombre' => 0];
        }
        if ($limite['nombre'] >= 5) {
            header('Retry-After: ' . ($limite['jusqua'] - $maintenant));
            reponseApi(['erreur' => 'Trop de tentatives. Réessaie dans quelques minutes.'], 429);
        }
        $requete = $db->prepare('SELECT mot_de_passe FROM administrateur WHERE telephone = ?');
        $requete->execute([$_SESSION['admin_telephone']]);
        $hash = $requete->fetchColumn();
        if (!is_string($hash) || !password_verify($motDePasse, $hash)) {
            $limite['nombre']++;
            $_SESSION['tentatives_reset'] = $limite;
            reponseApi(['erreur' => 'Mot de passe administrateur incorrect.'], 403);
        }
        unset($_SESSION['tentatives_reset']);
    }

    verrouillerParticipants($db);
    $etat = lireCeremonie($db, true);
    if ($action === 'projection') {
        $cle = bin2hex(random_bytes(32));
        $db->prepare('UPDATE ceremonie SET projection_hash = ? WHERE id = 1')->execute([hash('sha256', $cle)]);
        $db->commit();
        reponseApi(['cle' => $cle]);
    }
    if ((string) $etat['version'] !== ($_POST['version'] ?? null)) {
        throw new DomainException('Le tirage a changé dans un autre onglet. L’état va être actualisé.');
    }
    if ($etat['pause'] && in_array($action, ['suivant', 'reveler', 'terminer'], true)) {
        throw new DomainException('Reprends la cérémonie avant de continuer.');
    }

    $phase = $etat['phase'];
    $active = $etat['revelation_id'];
    $pause = (int) $etat['pause'];
    switch ($action) {
        case 'suivant':
            if ($phase === 'filleul' || $phase === 'fin') {
                throw new DomainException('Révèle l’association en cours ou réinitialise une option.');
            }
            foreach (bilanCeremonie($db) as $nom => $capacite) {
                if ($capacite['manquantes'] > 0) {
                    throw new DomainException("Capacité insuffisante pour l’option $nom.");
                }
            }
            $active = tirerAssociation($db);
            $phase = 'filleul';
            break;
        case 'reveler':
            if ($phase !== 'filleul' || !$active) {
                throw new DomainException('Aucune association n’attend de révélation.');
            }
            $db->prepare('UPDATE revelation SET revelee = 1 WHERE id = ?')->execute([$active]);
            $phase = 'association';
            break;
        case 'pause':
            $pause = 1 - $pause;
            break;
        case 'rejouer':
            if ($phase !== 'association' || !$active) {
                throw new DomainException('Aucune révélation terminée à rejouer.');
            }
            break;
        case 'terminer':
            $bilan = bilanCeremonie($db);
            $total = array_sum(array_column($bilan, 'filleuls'));
            if ($total === 0 || $total !== array_sum(array_column($bilan, 'revelees'))) {
                throw new DomainException('Il reste des associations à révéler.');
            }
            $phase = 'fin';
            $active = null;
            break;
        case 'reinitialiser':
            $db->prepare('DELETE a FROM association a JOIN participant p ON p.telephone = a.telephone_filleul
                WHERE p.sous_departement = ?')->execute([$option]);
            $active = lireCeremonie($db, true)['revelation_id'];
            if ($active === null) {
                $phase = 'attente';
                $pause = 0;
            }
            break;
    }
    $db->prepare('UPDATE ceremonie SET version = version + 1, phase = ?, revelation_id = ?, pause = ?, replay = replay + ? WHERE id = 1')
        ->execute([$phase, $active, $pause, (int) ($action === 'rejouer')]);
    $etat = lireCeremonie($db);
    $bilan = bilanCeremonie($db);
    $vue = instantaneCeremonie($db, $etat, $bilan);
    $db->commit();
    reponseApi(['scene' => $vue, 'options' => $bilan]);
} catch (Throwable $erreur) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    if ($erreur instanceof DomainException) {
        reponseApi(['erreur' => $erreur->getMessage()], 409);
    }
    error_log($erreur->getMessage());
    reponseApi(['erreur' => 'Impossible de charger la cérémonie. Vérifie la base et réessaie.'], 500);
}
