<?php
declare(strict_types=1);

require __DIR__ . '/../../php/config/db.php';
require __DIR__ . '/ceremonie.php';

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');
header('Referrer-Policy: no-referrer');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit;
}
$autorisation = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
if (!preg_match('/^Bearer ([a-f0-9]{64})$/D', $autorisation, $jeton)) {
    http_response_code(401);
    exit;
}

try {
    $db = pdo();
    $db->beginTransaction();
    $etat = lireCeremonie($db);
    if (!is_string($etat['projection_hash']) || !hash_equals($etat['projection_hash'], hash('sha256', $jeton[1]))) {
        $db->rollBack();
        http_response_code(401);
        exit;
    }
    $scene = instantaneCeremonie($db, $etat);
    $db->commit();
    echo json_encode($scene, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
} catch (Throwable $erreur) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    error_log($erreur->getMessage());
    http_response_code(503);
}
