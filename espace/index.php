<?php declare(strict_types=1); require __DIR__ . '/../php/includes/auth.php'; exigerParticipant(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Mon espace · Parrainage</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../shared/css/theme.css">
  <link rel="stylesheet" href="../shared/css/espace.css">
  <link rel="stylesheet" href="css/espace.css">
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

  <main class="page mise-en-page">
    <aside class="resume" aria-label="Mon compte">
      <div id="resume-photo"></div>
      <h2 id="resume-nom"></h2>
      <p class="badge" id="resume-badge"></p>
      <a class="bouton clair" href="../profil/">Modifier mon profil</a>
    </aside>

    <div class="principal">
      <h1 id="titre" class="titre-page">Bonjour</h1>
      <p class="intro" id="sous-titre"></p>

      <p id="message" class="info" role="status"></p>
      <section id="contenu" class="contenu-espace" aria-live="polite"></section>
    </div>
  </main>

  <!-- Carte affichée tant que le tirage n'a pas eu lieu -->
  <template id="modele-attente">
    <div class="carte attente">
      <svg class="duo" viewBox="0 0 120 70" aria-hidden="true">
        <circle cx="45" cy="35" r="30" fill="#4a3329"/>
        <circle cx="45" cy="26" r="9" fill="#f3dccd"/>
        <path d="M28 53c3-10 9-14 17-14s14 4 17 14a30 30 0 0 1-34 0z" fill="#f3dccd"/>
        <circle cx="82" cy="40" r="24" fill="#d4957a" stroke="#fbf5ef" stroke-width="4"/>
        <circle cx="82" cy="33" r="7.5" fill="#ffffff"/>
        <path d="M68 57c2-8 7-11 14-11s12 3 14 11a24 24 0 0 1-28 0z" fill="#ffffff"/>
      </svg>
      <h2>Parrainage pas encore effectué</h2>
      <p class="intro">Le tirage au sort n'a pas encore eu lieu. Reviens après la cérémonie : ton résultat apparaîtra ici.</p>
    </div>
  </template>

  <nav class="onglets-bas" aria-label="Navigation principale">
    <a href="../espace/" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 11l9-8 9 8"/><path d="M5 10v10a1 1 0 0 0 1 1h4v-6h4v6h4a1 1 0 0 0 1-1V10"/></svg><span>Accueil</span></a>
    <a href="../profil/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg><span>Profil</span></a>
    <form action="/php/deconnexion.php" method="post" class="form-deconnexion"><input type="hidden" name="csrf" value="<?= jetonSession() ?>"><input type="hidden" name="espace" value="participant"><button type="submit" class="sortie"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg><span>Déconnexion</span></button></form>
  </nav>

  <script src="../shared/js/config.js"></script>
  <script src="../shared/js/formulaire.js"></script>
  <script src="../shared/js/espace.js"></script>
  <script src="js/espace.js"></script>
</body>
</html>
