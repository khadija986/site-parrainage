<?php declare(strict_types=1); require __DIR__ . '/../php/includes/auth.php'; exigerParticipant(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon profil</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../shared/css/theme.css">
  <link rel="stylesheet" href="../shared/css/formulaire.css">
  <link rel="stylesheet" href="../shared/css/espace.css">
  <link rel="stylesheet" href="css/profil.css">
</head>
<body class="avec-barre">
  <header class="appbar">
    <a class="appbar-logo" href="../espace/">
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Parrainage
    </a>
    <a class="avatar-bouton" href="../profil/" aria-label="Mon profil">
      <span class="avatar-mini" id="avatar-mini" aria-hidden="true"></span>
    </a>
  </header>

  <main class="contenu mise-en-page">
    <aside class="resume" aria-label="Mon compte">
      <div id="resume-photo"></div>
      <h2 id="resume-nom"></h2>
      <p class="badge" id="resume-badge"></p>
    </aside>

    <div class="principal">

    <h1>Mon profil</h1>
    <p class="intro" id="intro-profil">Modifie tes informations quand tu veux.</p>

    <!-- PHP : le traitement est à écrire dans php/profil.php (voir README) -->
    <form action="php/profil.php" method="POST" enctype="multipart/form-data">

      <input type="hidden" name="csrf" id="csrf">

      <div class="ligne">
        <div class="champ">
          <label class="etiquette" for="prenom">Prénom</label>
          <div class="saisie"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><input type="text" id="prenom" name="prenom" maxlength="50" placeholder="Ex. : Awa" autocomplete="given-name" required></div>
        </div>
        <div class="champ">
          <label class="etiquette" for="nom">Nom</label>
          <div class="saisie"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><input type="text" id="nom" name="nom" maxlength="50" placeholder="Ex. : Diop" autocomplete="family-name" required></div>
        </div>
      </div>

      <div class="champ">
        <label class="etiquette" for="telephone">Numéro de téléphone</label>
        <div class="saisie"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg><input type="tel" id="telephone" name="telephone" maxlength="20" placeholder="77 123 45 67" autocomplete="tel" required></div>
      </div>

      <label class="photo" for="photo">
        <span class="photo-cercle" id="photo-cercle">
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M23 19a2 2 0 0 1-2 2H3a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h4l2-3h6l2 3h4a2 2 0 0 1 2 2z"/><circle cx="12" cy="13" r="4"/></svg>
          <img id="photo-apercu" alt="Aperçu de ta photo">
        </span>
        <span class="photo-texte">
          <strong id="photo-titre">Changer ma photo</strong>
          <small id="photo-aide">Laisse vide pour garder l'actuelle</small>
        </span>
        <input class="cache" type="file" id="photo" name="photo" accept="image/*">
      </label>

      <h2>Changer de mot de passe</h2>
      <div class="ligne">
        <div class="champ">
          <label class="etiquette" for="nouveau_mot_de_passe">Nouveau</label>
          <div class="saisie avec-oeil"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg><input type="password" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" maxlength="30" placeholder="Optionnel" autocomplete="new-password"><button type="button" class="oeil" data-cible="nouveau_mot_de_passe" aria-label="Afficher le mot de passe"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
        </div>
        <div class="champ">
          <label class="etiquette" for="confirmation">Confirmation</label>
          <div class="saisie avec-oeil"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg><input type="password" id="confirmation" name="confirmation" maxlength="30" placeholder="Retape-le" autocomplete="new-password"><button type="button" class="oeil" data-cible="confirmation" aria-label="Afficher le mot de passe"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
        </div>
      </div>

      <div class="champ">
        <label class="etiquette" for="mot_de_passe_actuel">Mot de passe actuel (pour valider)</label>
        <div class="saisie avec-oeil"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg><input type="password" id="mot_de_passe_actuel" name="mot_de_passe_actuel" maxlength="30" placeholder="Ton mot de passe actuel" autocomplete="current-password" required><button type="button" class="oeil" data-cible="mot_de_passe_actuel" aria-label="Afficher le mot de passe"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7S1 12 1 12z"/><circle cx="12" cy="12" r="3"/></svg></button></div>
      </div>

      <p id="message" role="alert"></p>

      <button class="bouton" type="submit">Enregistrer</button>
      <a class="bouton clair" href="../connexion/">Se déconnecter</a>
    </form>

    </div>
  </main>

  <nav class="onglets-bas" aria-label="Navigation principale">
    <a href="../espace/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V10"/></svg><span>Accueil</span></a>
    <a href="../profil/" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><span>Profil</span></a>
    <form action="/php/deconnexion.php" method="post" class="form-deconnexion"><input type="hidden" name="csrf" value="<?= jetonSession() ?>"><input type="hidden" name="espace" value="participant"><button type="submit" class="sortie"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg><span>Déconnexion</span></button></form>
  </nav>

  <script src="../shared/js/config.js"></script>
  <script src="../shared/js/formulaire.js"></script>
  <script src="../shared/js/espace.js"></script>
  <script src="js/profil.js"></script>
</body>
</html>
