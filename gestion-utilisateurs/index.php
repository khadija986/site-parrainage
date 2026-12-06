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
<?php $pageAdmin = 'gestion-utilisateurs'; $titreAdmin = 'Tableau de bord'; require __DIR__ . '/../php/includes/navigation-admin.php'; ?>
  <main id="contenu-admin" tabindex="-1">
        
        <h1>Gestion des utilisateurs</h1>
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

    <dialog id="modal" aria-labelledby="titreForm">
        <form id="formulaire" data-csrf="<?= jetonSession() ?>">
            <h2 id="titreForm">Ajouter un utilisateur</h2>

            <label for="nom">Nom</label>
            <input id="nom" autocomplete="family-name" maxlength="50" autofocus required>
            <label for="prenom">Prénom</label>
            <input id="prenom" autocomplete="given-name" maxlength="50" required>
            <label for="telephone">Téléphone</label>
            <input id="telephone" type="tel" autocomplete="tel" maxlength="20" required>
            <label for="photo">Photo</label>
            <input type="file" id="photo" accept="image/jpeg,image/png,image/webp">

            <label for="role">Rôle</label>
            <select id="role" onchange="majOptionPlusieurs()">
                <option value="parrain">Parrain</option>
                <option value="marraine">Marraine</option>
                <option value="filleul">Filleul</option>
            </select>

            <label for="departement">Option</label>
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
    </dialog>

    <script src="js/gestion-utilisateurs.js"></script>
    <script src="../shared/js/admin-nav.js"></script>
</body>
</html>
```
