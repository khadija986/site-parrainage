<?php
// RÉPARATION DE LA BASE (à lancer une fois ; à supprimer avant toute mise en ligne) :
//   C:\xampp\php\php.exe php\dev\reparer-base.php
// - crée les tables / colonnes manquantes (revelation, ceremonie, demande_mot_de_passe, colonnes de participant) ;
// - hache avec password_hash() tous les mots de passe encore en clair (administrateur et participant) ;
// - crée le compte admin 770000000 / admin1234 si la table administrateur est vide (à changer ensuite dans « Mon compte »).
declare(strict_types=1);

// Autorisé : terminal, ou navigateur ouvert sur CETTE machine (http://localhost/php/dev/reparer-base.php).
$local = in_array($_SERVER['REMOTE_ADDR'] ?? '', ['127.0.0.1', '::1'], true);
if (PHP_SAPI !== 'cli' && !$local) {
    http_response_code(403);
    exit('Accès refusé.');
}
if (PHP_SAPI !== 'cli') {
    header('Content-Type: text/plain; charset=utf-8');
}

require __DIR__ . '/../config/db.php';
$db = pdo();

function colonneExiste(PDO $db, string $table, string $colonne): bool
{
    $r = $db->prepare('SELECT COUNT(*) FROM information_schema.columns WHERE table_schema = DATABASE() AND table_name = ? AND column_name = ?');
    $r->execute([$table, $colonne]);
    return (int) $r->fetchColumn() > 0;
}

function tableExiste(PDO $db, string $table): bool
{
    $r = $db->prepare('SELECT COUNT(*) FROM information_schema.tables WHERE table_schema = DATABASE() AND table_name = ?');
    $r->execute([$table]);
    return (int) $r->fetchColumn() > 0;
}

echo "== 1. Structure ==\n";
foreach (['participant', 'association', 'administrateur'] as $table) {
    if (!tableExiste($db, $table)) {
        exit("La table « $table » manque : importe d'abord database/site_de_parrainage.sql dans phpMyAdmin.\n");
    }
}
if (!tableExiste($db, 'demande_mot_de_passe')) {
    $db->exec('CREATE TABLE demande_mot_de_passe (
        id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
        telephone VARCHAR(20) NOT NULL,
        date_demande TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        traitee TINYINT(1) NOT NULL DEFAULT 0
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci');
    echo "  table demande_mot_de_passe créée\n";
}
if (!colonneExiste($db, 'participant', 'mot_de_passe_temporaire')) {
    $db->exec('ALTER TABLE participant ADD COLUMN mot_de_passe_temporaire TINYINT(1) NOT NULL DEFAULT 0');
    echo "  colonne participant.mot_de_passe_temporaire ajoutée\n";
}
if (!colonneExiste($db, 'participant', 'accepte_plusieurs')) {
    $db->exec('ALTER TABLE participant ADD COLUMN accepte_plusieurs TINYINT(1) NOT NULL DEFAULT 1');
    echo "  colonne participant.accepte_plusieurs ajoutée\n";
}
// Un hash fait 60 caractères : les colonnes doivent en accepter au moins 255.
$db->exec('ALTER TABLE participant MODIFY mot_de_passe VARCHAR(255) NOT NULL');
$db->exec('ALTER TABLE administrateur MODIFY mot_de_passe VARCHAR(255) NOT NULL');

if (!tableExiste($db, 'revelation') || !tableExiste($db, 'ceremonie')) {
    $db->exec((string) file_get_contents(__DIR__ . '/../../database/ceremonie.sql'));
    echo "  tables revelation et ceremonie créées (database/ceremonie.sql)\n";
}
if (!colonneExiste($db, 'ceremonie', 'auto_echeance')) {
    $db->exec('ALTER TABLE ceremonie
        ADD COLUMN delai_revelation TINYINT UNSIGNED NOT NULL DEFAULT 3,
        ADD COLUMN delai_paires TINYINT UNSIGNED NOT NULL DEFAULT 5,
        ADD COLUMN son_revelation TINYINT(1) NOT NULL DEFAULT 0,
        ADD COLUMN auto_echeance BIGINT UNSIGNED NULL');
    echo "  colonnes du tirage automatique ajoutées (database/tirage-automatique.sql)\n";
}
$db->exec('INSERT IGNORE INTO ceremonie (id) VALUES (1)');

echo "== 2. Mots de passe ==\n";
function estHache(string $valeur): bool
{
    return preg_match('/^\$(2[aby]|argon2id?)\$/', $valeur) === 1;
}
foreach ([['administrateur', 'telephone'], ['participant', 'telephone']] as [$table, $cle]) {
    $lignes = $db->query("SELECT $cle AS cle, mot_de_passe FROM $table")->fetchAll();
    $maj = $db->prepare("UPDATE $table SET mot_de_passe = ? WHERE $cle = ?");
    $nb = 0;
    foreach ($lignes as $ligne) {
        if (!estHache((string) $ligne['mot_de_passe'])) {
            $maj->execute([password_hash((string) $ligne['mot_de_passe'], PASSWORD_DEFAULT), $ligne['cle']]);
            $nb++;
        }
    }
    echo "  $table : $nb mot(s) de passe haché(s) sur " . count($lignes) . "\n";
}

echo "== 3. Compte administrateur ==\n";
if ((int) $db->query('SELECT COUNT(*) FROM administrateur')->fetchColumn() === 0) {
    $db->prepare('INSERT INTO administrateur (telephone, mot_de_passe) VALUES (?, ?)')
        ->execute(['770000000', password_hash('admin1234', PASSWORD_DEFAULT)]);
    echo "  compte créé : 770000000 / admin1234  (change ce mot de passe dans « Mon compte »)\n";
} else {
    echo "  un compte administrateur existe déjà\n";
}
echo "Terminé.\n";
