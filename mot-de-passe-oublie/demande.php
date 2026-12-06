<?php
declare(strict_types=1);

// Toujours renvoyer du JSON
header('Content-Type: application/json; charset=utf-8');

require __DIR__ . '/../php/config/db.php';

// Accepter seulement les requêtes POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false]);
    exit;
}

// Récupérer les données envoyées (depuis $_POST ou via JSON brut)
$input = json_decode(file_get_contents('php://input'), true);
$telephoneBrut = $input['telephone'] ?? $_POST['telephone'] ?? '';

// Normaliser le numéro de téléphone (9 chiffres)
$telephone = preg_replace(
    '/^(\+221|221)/',
    '',
    preg_replace(
        '/[\s.-]/',
        '',
        (string) $telephoneBrut
    )
);

// Si le numéro n'est pas valide (pas 9 chiffres), on renvoie quand même ok:true pour la sécurité
if (!preg_match('/^\d{9}$/', $telephone)) {
    echo json_encode(['ok' => true]);
    exit;
}

try {
    $pdo = pdo();
    $pdo->beginTransaction();
    $participant = $pdo->prepare('SELECT telephone FROM participant WHERE telephone = :tel FOR UPDATE');
    $participant->execute([':tel' => $telephone]);
    if ($participant->fetchColumn() !== false) {
        $demandes = $pdo->prepare('SELECT
            COUNT(CASE WHEN date_demande > NOW() - INTERVAL 1 HOUR THEN 1 END) AS recentes,
            COUNT(CASE WHEN traitee = 0 THEN 1 END) AS en_attente
            FROM demande_mot_de_passe WHERE telephone = :tel');
        $demandes->execute([':tel' => $telephone]);
        $bilan = $demandes->fetch();
        if ((int) $bilan['recentes'] < 3 && (int) $bilan['en_attente'] === 0) {
            $pdo->prepare('INSERT INTO demande_mot_de_passe (telephone) VALUES (:tel)')
                ->execute([':tel' => $telephone]);
        }
    }
    $pdo->commit();
} catch (Throwable $erreur) {
    if (isset($pdo) && $pdo->inTransaction()) {
        $pdo->rollBack();
    }
    error_log($erreur->getMessage());
    http_response_code(503);
    echo json_encode(['ok' => false]);
    exit;
}

// Répondre toujours la même chose (code 200, ok: true)
echo json_encode(['ok' => true]);
exit;
