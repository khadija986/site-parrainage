<?php
declare(strict_types=1);

require __DIR__ . '/../../php/includes/api-admin.php';

const DOSSIER_PHOTOS = __DIR__ . '/../../uploads/';

function supprimerPhoto(?string $photo): void
{
    if ($photo !== null && preg_match('~^uploads/[a-f0-9]{32}\.(jpg|png|webp)$~D', $photo)) {
        $fichier = DOSSIER_PHOTOS . basename($photo);
        if (is_file($fichier)) {
            unlink($fichier);
        }
    }
}

function enregistrerPhoto(): ?string
{
    $photo = $_FILES['photo'] ?? null;
    if ($photo === null || $photo['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    if ($photo['error'] !== UPLOAD_ERR_OK || $photo['size'] > 2 * 1024 * 1024) {
        throw new DomainException('La photo doit peser au maximum 2 Mo.');
    }
    $types = [IMAGETYPE_JPEG => 'jpg', IMAGETYPE_PNG => 'png', IMAGETYPE_WEBP => 'webp'];
    $image = @getimagesize($photo['tmp_name']);
    $extension = $types[$image[2] ?? 0] ?? null;
    if ($extension === null) {
        throw new DomainException('Choisis une photo JPG, PNG ou WEBP.');
    }
    $nom = bin2hex(random_bytes(16)) . '.' . $extension;
    if (!move_uploaded_file($photo['tmp_name'], DOSSIER_PHOTOS . $nom)) {
        throw new RuntimeException('Impossible d’enregistrer la photo.');
    }
    return 'uploads/' . $nom;
}

$action = $_GET['action'] ?? '';
$nouvellePhoto = null;
try {
    $db = pdo();
    if ($_SERVER['REQUEST_METHOD'] === 'GET' && $action === 'lister') {
        $participants = $db->query('SELECT telephone, nom, prenom, sous_departement, role, photo, accepte_plusieurs
            FROM participant ORDER BY nom, prenom, telephone')->fetchAll();
        reponseApi(['participants' => $participants]);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !in_array($action, ['ajouter', 'modifier', 'supprimer'], true)) {
        reponseApi(['erreur' => 'Action inconnue.'], 405);
    }

    $ancienNumero = (string) ($_POST['ancien_telephone'] ?? '');
    $ancien = null;
    verrouillerParticipants($db);
    if ($action !== 'ajouter') {
        $requete = $db->prepare('SELECT telephone, role, sous_departement, photo, accepte_plusieurs FROM participant WHERE telephone = ?');
        $requete->execute([$ancienNumero]);
        $ancien = $requete->fetch();
        if (!$ancien) {
            throw new DomainException('Ce participant est introuvable.');
        }
        $requete = $db->prepare('SELECT COUNT(*) FROM association WHERE telephone_filleul = ? OR telephone_parrain = ?');
        $requete->execute([$ancienNumero, $ancienNumero]);
        $associations = (int) $requete->fetchColumn();
        if ($action === 'supprimer') {
            if ($associations > 0) {
                throw new DomainException('Ce participant est déjà associé. Réinitialise le tirage de son option avant de le supprimer.');
            }
            $db->prepare('DELETE FROM participant WHERE telephone = ?')->execute([$ancienNumero]);
            $db->commit();
            supprimerPhoto($ancien['photo']);
            reponseApi(['ok' => true]);
        }
    }

    $nom = trim((string) ($_POST['nom'] ?? ''));
    $prenom = trim((string) ($_POST['prenom'] ?? ''));
    $numero = preg_replace('/[\s.-]/', '', (string) ($_POST['telephone'] ?? ''));
    $option = $_POST['departement'] ?? '';
    $role = $_POST['role'] ?? '';
    $plusieurs = (int) ($role !== 'filleul' && ($_POST['accepte_plusieurs'] ?? '') === '1');
    if ($nom === '' || $prenom === '' || mb_strlen($nom) > 50 || mb_strlen($prenom) > 50
        || !preg_match('/^(?:\+221|221)?(7[05678]\d{7})$/D', $numero, $telephone)
        || !in_array($option, ['INF', 'TR'], true) || !in_array($role, ['filleul', 'parrain', 'marraine'], true)) {
        throw new DomainException('Vérifie les noms, le numéro, le rôle et l’option.');
    }
    if ($ancien && $associations > 0
        && ($role !== $ancien['role'] || $option !== $ancien['sous_departement'] || (!$plusieurs && $associations > 1))) {
        throw new DomainException('Ce changement contredit le tirage. Réinitialise le tirage de son option avant de continuer.');
    }

    $nouvellePhoto = enregistrerPhoto();
    $photo = $nouvellePhoto ?? $ancien['photo'] ?? 'uploads/defaut.svg';
    $champs = [$telephone[1], $nom, $prenom, $option, $role, $photo, $plusieurs];
    $reponse = ['ok' => true];
    if ($action === 'ajouter') {
        $temporaire = bin2hex(random_bytes(6));
        $db->prepare('INSERT INTO participant
            (telephone, nom, prenom, sous_departement, role, photo, accepte_plusieurs, mot_de_passe, mot_de_passe_temporaire)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, 1)')->execute([...$champs, password_hash($temporaire, PASSWORD_DEFAULT)]);
        $reponse['mot_de_passe_temporaire'] = $temporaire;
    } else {
        $db->prepare('UPDATE participant SET telephone = ?, nom = ?, prenom = ?, sous_departement = ?,
            role = ?, photo = ?, accepte_plusieurs = ? WHERE telephone = ?')->execute([...$champs, $ancienNumero]);
    }
    $db->commit();
    if ($nouvellePhoto !== null && $ancien) {
        supprimerPhoto($ancien['photo']);
    }
    reponseApi($reponse, $action === 'ajouter' ? 201 : 200);
} catch (Throwable $erreur) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    supprimerPhoto($nouvellePhoto);
    if ($erreur instanceof DomainException) {
        reponseApi(['erreur' => $erreur->getMessage()], 422);
    }
    if ($erreur instanceof PDOException && ($erreur->errorInfo[1] ?? null) === 1062) {
        reponseApi(['erreur' => 'Ce numéro est déjà utilisé.'], 409);
    }
    error_log($erreur->getMessage());
    reponseApi(['erreur' => 'Impossible d’effectuer cette opération.'], 500);
}
