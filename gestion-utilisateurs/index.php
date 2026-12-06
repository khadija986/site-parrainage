<?php declare(strict_types=1); require __DIR__ . '/../php/includes/auth.php'; exigerAdmin(); ?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des utilisateurs</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../shared/css/admin.css">
    <link rel="stylesheet" href="css/gestion-utilisateurs.css">
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
      <div class="marque"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg><span>Parrainage</span></div>
      <nav aria-label="Navigation admin">
        <a href="../gestion-utilisateurs/" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>Tableau de bord</a>
        <a href="../tirage/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>Tirage</a>
        <a href="../resultats/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>Résultats</a>
        <a href="../gestion-mots-de-passe/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>Mots de passe</a>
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
      <span class="titre">Tableau de bord</span>
    </div>

    <main>
        
        <h2>Gestion des utilisateurs</h2>
        <button type="button" onclick="ouvrirForm()"><svg class="icone-admin" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>Ajouter un utilisateur</button>
        

        <section class="stats">
            <div><div class="tete"><p>Total utilisateurs</p><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></div><h2 id="total">0</h2></div>
            <div><div class="tete"><p>Parrains</p><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><polyline points="16 11 18 13 22 9"/></svg></div><h2 id="parrains">0</h2></div>
            <div><div class="tete"><p>Filleuls</p><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg></div><h2 id="filleuls">0</h2></div>
        </section>

        <div class="recherche"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg><input id="recherche" placeholder="Rechercher un utilisateur..." aria-label="Rechercher un utilisateur" oninput="afficher()"></div>

        <section id="utilisateurs" class="grille">
            <div class="carte">
                <h3> Parrains INF</h3>
                <div id="pINF"></div>
            </div>

            <div class="carte">
                <h3> Filleuls INF</h3>
                <div id="fINF"></div>
            </div>

            <div class="carte">
                <h3> Parrains TR</h3>
                <div id="pTR"></div>
            </div>

            <div class="carte">
                <h3> Filleuls TR</h3>
                <div id="fTR"></div>
            </div>
        </section>
    </main>
    </div>
    </div>

    <div id="modal">
        <form id="formulaire" data-csrf="<?= jetonSession() ?>">
            <h2 id="titreForm">Ajouter un utilisateur</h2>

            <input id="nom" placeholder="Nom" required>
            <input id="prenom" placeholder="Prénom" required>
            <input id="telephone" placeholder="Téléphone" required>
            <input type="file" id="photo" accept="image/*"> 

            <select id="role" onchange="majOptionPlusieurs()">
                <option value="parrain">Parrain</option>
                <option value="marraine">Marraine</option>
                <option value="filleul">Filleul</option>
            </select>

            <select id="departement">
                <option value="INF">INF</option>
                <option value="TR">TR</option>
            </select>

            <label class="option-plusieurs" id="bloc-plusieurs">
                <input type="checkbox" id="accepte_plusieurs" checked>
                Parrain : peut recevoir plusieurs filleuls
            </label>

            <div class="actions">
                <button type="submit">Enregistrer</button>
                <button type="button" class="annuler" onclick="fermerForm()">
                    Annuler
                </button>
            </div>
        </form>
    </div>

    <script src="js/gestion-utilisateurs.js"></script>
    <script src="../shared/js/admin-nav.js"></script>
</body>
</html>
```
