<?php
declare(strict_types=1);

require __DIR__ . '/includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !jetonValide($_POST['csrf'] ?? null)) {
    http_response_code(403);
    exit;
}

$admin = ($_POST['espace'] ?? '') === 'admin';
unset($_SESSION[$admin ? 'admin_telephone' : 'participant_telephone']);
unset($_SESSION['csrf'], $_SESSION['csrf_profil']);
session_regenerate_id(true);
header('Location: ' . ($admin ? PAGE_CONNEXION_ADMIN : PAGE_CONNEXION), true, 303);
