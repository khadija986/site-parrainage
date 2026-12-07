<?php
declare(strict_types=1);

require_once __DIR__ . '/../../php/includes/auth.php';

function lireCeremonie(PDO $db, bool $verrou = false): array
{
    $etat = $db->query('SELECT * FROM ceremonie WHERE id = 1' . ($verrou ? ' FOR UPDATE' : ''))->fetch();
    if (!$etat) {
        throw new RuntimeException('État de la cérémonie absent.');
    }
    return $etat;
}

function bilanCeremonie(PDO $db): array
{
    $lignes = $db->query("SELECT p.telephone, p.sous_departement AS option_tirage, p.role, p.accepte_plusieurs,
            p.nom, p.prenom, p.photo, a.telephone_parrain, r.revelee
        FROM participant p
        LEFT JOIN association a ON a.telephone_filleul = p.telephone
        LEFT JOIN revelation r ON r.telephone_filleul = a.telephone_filleul")->fetchAll();
    $defaut = ['filleuls' => 0, 'parrains' => 0, 'associes' => 0, 'revelees' => 0, 'places' => 0,
        'manquantes' => 0, 'portraits_manquants' => 0];
    $options = ['INF' => $defaut, 'TR' => $defaut];
    $charges = [];
    $parrains = [];
    foreach ($lignes as $personne) {
        $option = $personne['option_tirage'];
        if (!$personne['photo'] || $personne['photo'] === 'uploads/defaut.svg'
            || !is_file(__DIR__ . '/../../uploads/' . basename($personne['photo']))) {
            $options[$option]['portraits_manquants']++;
        }
        if ($personne['role'] !== 'filleul') {
            $options[$option]['parrains']++;
            $parrains[] = $personne;
            continue;
        }
        $options[$option]['filleuls']++;
        if ($personne['telephone_parrain'] !== null) {
            $options[$option]['associes']++;
            $options[$option]['revelees'] += (int) $personne['revelee'];
            $telephone = $personne['telephone_parrain'];
            $charges[$telephone] = ($charges[$telephone] ?? 0) + 1;
        }
    }
    foreach ($parrains as $parrain) {
        $option = $parrain['option_tirage'];
        $options[$option]['places'] += (int) $parrain['accepte_plusieurs'] === 1
            ? $options[$option]['filleuls'] - $options[$option]['associes']
            : (int) !isset($charges[$parrain['telephone']]);
    }
    foreach ($options as &$option) {
        $option['manquantes'] = max(0, $option['filleuls'] - $option['associes'] - $option['places']);
    }
    return $options;
}

function profilProjection(array $ligne, string $prefixe): array
{
    $photo = $ligne[$prefixe . '_photo'];
    return [
        'prenom' => $ligne[$prefixe . '_prenom'],
        'nom' => $ligne[$prefixe . '_nom'],
        'role' => $ligne[$prefixe . '_role'],
        'photo' => preg_match('~^uploads/(?:[a-f0-9]{32}\.(?:jpg|png|webp)|defaut\.svg)$~D', $photo)
            ? urlPhoto($photo) : urlPhoto('uploads/defaut.svg'),
    ];
}

function instantaneCeremonie(PDO $db, array $etat, ?array $bilan = null): array
{
    $comptes = $bilan === null
        ? $db->query("SELECT COUNT(*) AS total, COALESCE(SUM(r.revelee), 0) AS revelees
            FROM participant p LEFT JOIN revelation r ON r.telephone_filleul = p.telephone
            WHERE p.role = 'filleul'")->fetch()
        : ['total' => array_sum(array_column($bilan, 'filleuls')), 'revelees' => array_sum(array_column($bilan, 'revelees'))];
    $public = [
        'version' => (int) $etat['version'], 'phase' => $etat['phase'], 'pause' => (bool) $etat['pause'],
        'passage' => (int) ($etat['revelation_id'] ?? 0),
        'son_revelation' => (bool) ($etat['son_revelation'] ?? false),
        'automatique' => ($etat['auto_echeance'] ?? null) !== null,
        'replay' => (int) $etat['replay'], 'total' => (int) $comptes['total'], 'revelees' => (int) $comptes['revelees'],
    ];
    if ($etat['revelation_id'] === null || !in_array($etat['phase'], ['filleul', 'association'], true)) {
        return $public;
    }
    $requete = $db->prepare('SELECT
        f.nom AS f_nom, f.prenom AS f_prenom, f.photo AS f_photo, f.role AS f_role,
        p.nom AS p_nom, p.prenom AS p_prenom, p.photo AS p_photo, p.role AS p_role
        FROM revelation r JOIN association a ON a.telephone_filleul = r.telephone_filleul
        JOIN participant f ON f.telephone = a.telephone_filleul
        JOIN participant p ON p.telephone = a.telephone_parrain WHERE r.id = ?');
    $requete->execute([$etat['revelation_id']]);
    $ligne = $requete->fetch();
    if ($ligne) {
        $public['filleul'] = profilProjection($ligne, 'f');
        if ($etat['phase'] === 'association') {
            $public['parrain'] = profilProjection($ligne, 'p');
        }
    }
    return $public;
}

function millisecondesCeremonie(): int
{
    return (int) floor(microtime(true) * 1000);
}

function parametresCeremonie(array $etat): array
{
    return [
        'delai_revelation' => (int) $etat['delai_revelation'],
        'delai_paires' => (int) $etat['delai_paires'],
        'automatique' => $etat['auto_echeance'] !== null,
        'attente_ms' => max(0, (int) $etat['auto_echeance'] - millisecondesCeremonie()),
    ];
}

function tirerAssociation(PDO $db): int
{
    // L’ordre global est aléatoire. Le parrainage reste strictement limité à l’option piochée.
    $filleul = $db->query("SELECT f.telephone, f.sous_departement
        FROM participant f LEFT JOIN association a ON a.telephone_filleul = f.telephone
        WHERE f.role = 'filleul' AND a.telephone_filleul IS NULL ORDER BY RAND() LIMIT 1")->fetch();
    if (!$filleul) {
        throw new DomainException('Tous les filleuls ont été associés.');
    }
    $requete = $db->prepare("SELECT p.telephone
        FROM participant p LEFT JOIN association a ON a.telephone_parrain = p.telephone
        WHERE p.sous_departement = ? AND p.role IN ('parrain', 'marraine')
        GROUP BY p.telephone, p.accepte_plusieurs
        HAVING p.accepte_plusieurs = 1 OR COUNT(a.telephone_filleul) = 0
        ORDER BY COUNT(a.telephone_filleul), RAND() LIMIT 1");
    $requete->execute([$filleul['sous_departement']]);
    $parrain = $requete->fetchColumn();
    if (!$parrain) {
        throw new DomainException('Aucun parrain disponible pour cette option.');
    }
    $db->prepare('INSERT INTO association (telephone_filleul, telephone_parrain) VALUES (?, ?)')
        ->execute([$filleul['telephone'], $parrain]);
    $db->prepare('INSERT INTO revelation (telephone_filleul) VALUES (?)')->execute([$filleul['telephone']]);
    return (int) $db->lastInsertId();
}
