<?php
declare(strict_types=1);

require __DIR__ . '/../../php/includes/api-admin.php';

$option = $_POST['option'] ?? $_GET['option'] ?? '';
$action = $_GET['action'] ?? 'etat';
$method = $_SERVER['REQUEST_METHOD'];
if (!in_array($option, ['INF', 'TR'], true)) {
    reponseApi(['erreur' => 'Choisis une option INF ou TR.'], 400);
}

try {
    $db = pdo();
    if ($method === 'GET' && in_array($action, ['etat', 'verifier'], true)) {
        $requete = $db->prepare("SELECT p.telephone, p.role, p.accepte_plusieurs,
            CONCAT_WS(' ', p.prenom, p.nom) AS nom, CONCAT('/', p.photo) AS photo,
            a.telephone_parrain
            FROM participant p LEFT JOIN association a ON a.telephone_filleul = p.telephone
            WHERE p.sous_departement = ? ORDER BY p.nom, p.prenom");
        $requete->execute([$option]);
        $parrains = $filleuls = [];
        foreach ($requete->fetchAll() as $personne) {
            if ($personne['role'] === 'filleul') {
                $filleuls[] = $personne;
            } else {
                $parrains[$personne['telephone']] = $personne;
            }
        }
        $couples = [];
        $charges = array_fill_keys(array_keys($parrains), 0);
        foreach ($filleuls as $filleul) {
            $parrain = $parrains[$filleul['telephone_parrain'] ?? ''] ?? null;
            if ($parrain !== null) {
                $couples[] = ['filleul' => $filleul['nom'], 'parrain' => $parrain['nom']];
                $charges[$parrain['telephone']]++;
            }
        }
        $restants = count($filleuls) - count($couples);
        $places = 0;
        foreach ($parrains as $numero => $parrain) {
            $places += (int) $parrain['accepte_plusieurs'] === 1 ? $restants : (int) ($charges[$numero] === 0);
        }
        reponseApi([
            'total' => count($filleuls), 'couples' => $couples, 'parrains' => array_values($parrains),
            'pause' => $_SESSION['tirage_pause'][$option] ?? false,
            'places_manquantes' => max(0, $restants - $places),
        ]);
    }
    if ($method !== 'POST' || !in_array($action, ['pause', 'piocher', 'attribuer', 'reinitialiser'], true)) {
        reponseApi(['erreur' => 'Action inconnue.'], 405);
    }
    if ($action === 'pause') {
        $_SESSION['tirage_pause'][$option] = ($_POST['pause'] ?? '') === '1';
        reponseApi(['ok' => true]);
    }
    if ($action !== 'reinitialiser' && !empty($_SESSION['tirage_pause'][$option])) {
        reponseApi(['erreur' => 'Cette manche est en pause.'], 409);
    }
    if ($action === 'piocher') {
        $requete = $db->prepare("SELECT p.telephone, CONCAT_WS(' ', p.prenom, p.nom) AS nom, CONCAT('/', p.photo) AS photo
            FROM participant p LEFT JOIN association a ON a.telephone_filleul = p.telephone
            WHERE p.role = 'filleul' AND p.sous_departement = ? AND a.telephone_filleul IS NULL ORDER BY RAND() LIMIT 1");
        $requete->execute([$option]);
        $filleul = $requete->fetch() ?: null;
        $_SESSION['tirage_filleul'][$option] = $filleul['telephone'] ?? null;
        reponseApi(['filleul' => $filleul]);
    }
    if ($action === 'reinitialiser' && ($_POST['confirmation'] ?? '') !== 'OUI') {
        reponseApi(['erreur' => 'Confirmation requise.'], 422);
    }

    verrouillerParticipants($db);
    if ($action === 'reinitialiser') {
        $db->prepare('DELETE a FROM association a JOIN participant p ON p.telephone = a.telephone_filleul
            WHERE p.sous_departement = ?')->execute([$option]);
        $db->commit();
        unset($_SESSION['tirage_filleul'][$option], $_SESSION['tirage_pause'][$option]);
        reponseApi(['ok' => true]);
    }

    $numero = $_SESSION['tirage_filleul'][$option] ?? null;
    if ($numero === null || $numero !== ($_POST['filleul'] ?? null)) {
        throw new DomainException('Pioche d’abord un filleul de cette manche.');
    }
    $requete = $db->prepare("SELECT telephone FROM participant WHERE telephone = ? AND role = 'filleul' AND sous_departement = ?");
    $requete->execute([$numero, $option]);
    if (!$requete->fetchColumn()) {
        throw new DomainException('Ce filleul a changé. Pioche un autre participant.');
    }
    $requete = $db->prepare("SELECT p.telephone, CONCAT_WS(' ', p.prenom, p.nom) AS nom, CONCAT('/', p.photo) AS photo
        FROM association a JOIN participant p ON p.telephone = a.telephone_parrain WHERE a.telephone_filleul = ?");
    $requete->execute([$numero]);
    $parrain = $requete->fetch();
    if (!$parrain) {
        $requete = $db->prepare("SELECT p.telephone, CONCAT_WS(' ', p.prenom, p.nom) AS nom, CONCAT('/', p.photo) AS photo
            FROM participant p LEFT JOIN association a ON a.telephone_parrain = p.telephone
            WHERE p.sous_departement = ? AND p.role IN ('parrain', 'marraine')
            GROUP BY p.telephone, p.prenom, p.nom, p.photo, p.accepte_plusieurs
            HAVING p.accepte_plusieurs = 1 OR COUNT(a.telephone_filleul) = 0
            ORDER BY COUNT(a.telephone_filleul), RAND() LIMIT 1");
        $requete->execute([$option]);
        $parrain = $requete->fetch();
        if (!$parrain) {
            throw new DomainException('Aucun parrain disponible pour cette option.');
        }
        $db->prepare('INSERT INTO association (telephone_filleul, telephone_parrain) VALUES (?, ?)')
            ->execute([$numero, $parrain['telephone']]);
    }
    $db->commit();
    reponseApi(['parrain' => $parrain]);
} catch (Throwable $erreur) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    if ($erreur instanceof DomainException) {
        reponseApi(['erreur' => $erreur->getMessage()], 409);
    }
    error_log($erreur->getMessage());
    reponseApi(['erreur' => 'Impossible de mettre à jour le tirage.'], 500);
}
