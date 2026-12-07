<?php 
declare(strict_types=1);

require_once __DIR__ . '/../php/includes/auth.php';
exigerAdmin();
header('Cache-Control: no-store');

require_once __DIR__ . '/../php/config/db.php';

try {
    $db = pdo();
    $db->beginTransaction();
    $sql = "
        SELECT
            a.telephone_filleul,
            p.telephone AS telephone_parrain,
            a.date_tirage,
            f.nom AS nom_filleul,
            f.`prenom` AS prenom_filleul,
            f.sous_departement AS departement_filleul,
            f.photo AS photo_filleul,
            p.nom AS nom_parrain,
            p.`prenom` AS prenom_parrain,
            p.sous_departement AS departement_parrain,
            p.photo AS photo_parrain,
            p.role AS role_parrain
        FROM participant p
        LEFT JOIN association a ON a.telephone_parrain = p.telephone
            AND EXISTS (SELECT 1 FROM revelation r WHERE r.telephone_filleul = a.telephone_filleul AND r.revelee = 1)
        LEFT JOIN participant f
            ON f.`telephone` = a.telephone_filleul
        WHERE p.role IN ('parrain', 'marraine')
        ORDER BY a.date_tirage DESC
    ";

    $resultats = $db->query($sql)->fetchAll();
    // La base garde « uploads/xxx.jpg » : on ajoute « / » pour que la photo s'affiche depuis /resultats/.
    foreach ($resultats as &$ligne) {
        foreach (['photo_filleul', 'photo_parrain'] as $cle) {
            if (!empty($ligne[$cle])) {
                $ligne[$cle] = '/' . ltrim((string) $ligne[$cle], '/');
            }
        }
    }
    unset($ligne);
    $bilan = $db->query("SELECT COUNT(*) AS total, COUNT(r.telephone_filleul) AS tires
        FROM participant f LEFT JOIN revelation r ON r.telephone_filleul = f.telephone AND r.revelee = 1
        WHERE f.role = 'filleul'")->fetch();
    $tirageTermine = (int) $bilan['total'] > 0 && (int) $bilan['tires'] === (int) $bilan['total'];
    $db->commit();

} catch (PDOException $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log($e->getMessage());
    http_response_code(500);
    exit('Erreur lors du chargement des résultats.');
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats du parrainage</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../shared/css/admin.css">
    <!-- Socle visuel admin (boutons, cartes) partagé avec la page gestion-utilisateurs -->
    <link rel="stylesheet" href="../gestion-utilisateurs/css/gestion-utilisateurs.css">
    <link rel="stylesheet" href="css/resultats.css">
</head>
<body>
<?php $pageAdmin = 'resultats'; $titreAdmin = 'Résultats'; require __DIR__ . '/../php/includes/navigation-admin.php'; ?>
  <main id="contenu-admin" tabindex="-1">
        <h1>Résultats du parrainage</h1>
        <p class="aide" id="intro">Chaque filleul avec son parrain ou sa marraine, tels que le tirage les a associés. Les participants ne voient que leur propre résultat dans leur espace.</p>
        <p class="demo" id="demo" hidden>Données de démonstration : les vrais résultats s'afficheront une fois PHP branché.</p>

        <div class="outils">
            <div class="onglets" role="group" aria-label="Choix de l'option">
                <button type="button" class="onglet actif" data-option="TOUS" aria-pressed="true">Tous</button>
                <button type="button" class="onglet" data-option="INF" aria-pressed="false">Informatique</button>
                <button type="button" class="onglet" data-option="TR" aria-pressed="false">Télécoms &amp; Réseaux</button>
            </div>
            <div class="telechargements">
                <button type="button" id="btn-csv">Télécharger (CSV)</button>
                <button type="button" id="btn-imprimer">Imprimer / PDF</button>
            </div>
        </div>

        <p id="message" class="info" role="status"></p>
        <section id="liste" class="liste" aria-live="polite"></section>
    </main>
    </div>
    </div>

   <script> 
    window.resultatsParrainage = <?= json_encode(
        ['lignes' => $resultats, 'termine' => $tirageTermine],
        JSON_UNESCAPED_UNICODE
        | JSON_HEX_TAG
        | JSON_HEX_APOS
        | JSON_HEX_QUOT
        | JSON_HEX_AMP
    ) ?>;
    </script> 
    <script src="../shared/js/config.js"></script>
    <script src="js/resultats.js"></script>
    <script src="../shared/js/admin-nav.js"></script>
</body>
</html>
