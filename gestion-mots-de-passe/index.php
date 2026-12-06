<?php declare(strict_types=1); require __DIR__ . '/../php/includes/auth.php'; exigerAdmin(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mots de passe oubliés</title>
    <!-- Le socle visuel admin (en-tête, boutons, cartes) vient de la page gestion-utilisateurs -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../shared/css/admin.css">
    <link rel="stylesheet" href="../gestion-utilisateurs/css/gestion-utilisateurs.css">
    <link rel="stylesheet" href="css/gestion-mots-de-passe.css">
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
      <div class="marque"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg><span>Parrainage</span></div>
      <nav aria-label="Navigation admin">
        <a href="../gestion-utilisateurs/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>Tableau de bord</a>
        <a href="../tirage/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>Tirage</a>
        <a href="../resultats/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>Résultats</a>
        <a href="../gestion-mots-de-passe/" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>Mots de passe</a>
      </nav>
      <div class="bas">
        <nav aria-label="Compte">
          <form action="/php/deconnexion.php" method="post" class="form-deconnexion"><input type="hidden" name="csrf" value="<?= jetonSession() ?>"><input type="hidden" name="espace" value="admin"><button type="submit" class="sortie"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Déconnexion</button></form>
        </nav>
      </div>
    </aside>
    <div class="fond-menu" id="fond-menu"></div>
    <div class="zone">
    <div class="topbar">
      <button type="button" class="burger" id="burger" aria-label="Ouvrir le menu" aria-controls="sidebar" aria-expanded="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
      <span class="titre">Mots de passe</span>
    </div>

    <main>
        <h2>Mots de passe oubliés</h2>
        <p class="aide">Un utilisateur te contacte sur WhatsApp ? Ajoute son numéro, vérifie le mot de passe temporaire proposé, puis envoie-le-lui d'un clic. Il pourra le changer dans son profil.</p>

        <div class="ajout">
            <input id="telephone" type="tel" placeholder="Numéro de l'utilisateur (ex. 77 123 45 67)" maxlength="20">
            <button type="button" id="ajouter"><svg class="icone-admin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Ajouter la demande</button>
        </div>
        <p id="erreur" class="erreur" role="alert"></p>

        <section class="stats">
            <div><p>Demandes en attente</p><h2 id="attente">0</h2></div>
            <div><p>Traitées</p><h2 id="traitees">0</h2></div>
        </section>

        <section id="demandes" class="grille"></section>
    </main>
    </div>
    </div>

    <script src="../shared/js/config.js"></script>
    <script src="../shared/js/formulaire.js"></script>
    <script src="js/gestion-mots-de-passe.js"></script>
    <script src="../shared/js/admin-nav.js"></script>
</body>
</html>
