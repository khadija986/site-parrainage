<?php
declare(strict_types=1);

function exigerCodeInscription(string $classe, mixed $code): void
{
    header('Referrer-Policy: no-referrer');
    header('Cache-Control: no-store');
    $codes = require __DIR__ . '/../config/codes.php';
    $attendu = $codes[$classe] ?? '';
    if ($attendu === '' || $attendu === 'A_REMPLACER' || !is_string($code) || !hash_equals($attendu, $code)) {
        http_response_code(403);
        exit("Lien d'inscription invalide. Demande le lien de ta classe à l'administrateur.");
    }
}
