<?php
declare(strict_types=1);

// Routeur du serveur PHP local. Les hébergements doivent appliquer les mêmes règles.
$chemin = rawurldecode((string) (parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/'));
$chemin = str_replace('\\', '/', $chemin);
$segments = array_values(array_filter(explode('/', $chemin), static fn (string $segment): bool => $segment !== ''));
$prive = preg_match('~^/(?:database|docs|php/(?:config|includes))(?:/|$)~i', '/' . implode('/', $segments));
$photoInattendue = strtolower($segments[0] ?? '') === 'uploads'
    && (count($segments) !== 2 || !preg_match('/^(?:defaut\.svg|[a-f0-9]{32}\.(?:jpg|png|webp))$/D', $segments[1]));
if ($prive || $photoInattendue || preg_match('~(?:^|/)\.~', $chemin)) {
    http_response_code(404);
    echo 'Page introuvable.';
    return true;
}
return false;
