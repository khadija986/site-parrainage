<?php
declare(strict_types=1);

require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/../config/db.php';

function reponseApi(array $donnees, int $statut = 200): never
{
    http_response_code($statut);
    echo json_encode($donnees, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
    exit;
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
demarrerSession();
if (empty($_SESSION['admin_telephone'])) {
    reponseApi(['erreur' => 'Session administrateur expirée.'], 401);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !jetonValide($_POST['csrf'] ?? null)) {
    reponseApi(['erreur' => 'Recharge la page avant de réessayer.'], 403);
}

// Les mutations du tirage et de ses participants prennent les mêmes verrous.
function verrouillerParticipants(PDO $db): void
{
    $db->beginTransaction();
    $db->query('SELECT telephone FROM participant ORDER BY telephone FOR UPDATE')->fetchAll();
}
