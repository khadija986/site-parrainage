<?php declare(strict_types=1); require __DIR__ . '/../../php/includes/codes-inscription.php'; exigerCodeInscription('parrain-TR', $_GET['code'] ?? null); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Parrainage — parrain option TR</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Lora:wght@700&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../../shared/css/theme.css">
  <link rel="stylesheet" href="../../shared/css/formulaire.css">
  <link rel="stylesheet" href="../css/accueil.css">
</head>
<body>
  <main class="contenu">
    <div class="carte">

      <svg class="duo" viewBox="0 0 120 70" aria-hidden="true">
        <circle cx="45" cy="35" r="30" fill="#4a3329"/>
        <circle cx="45" cy="26" r="9" fill="#f3dccd"/>
        <path d="M28 53c3-10 9-14 17-14s14 4 17 14a30 30 0 0 1-34 0z" fill="#f3dccd"/>
        <circle cx="82" cy="40" r="24" fill="#d4957a" stroke="#fbf5ef" stroke-width="4"/>
        <circle cx="82" cy="33" r="7.5" fill="#ffffff"/>
        <path d="M68 57c2-8 7-11 14-11s12 3 14 11a24 24 0 0 1-28 0z" fill="#ffffff"/>
      </svg>

      <p class="badge">Parrain / Marraine · Option Télécoms &amp; Réseaux</p>
      <h1>Et si tu devenais le meilleur allié d'un nouveau&nbsp;?</h1>
      <p class="intro">Tu es passé·e par là il y a un an. Aujourd'hui, c'est ton tour d'accueillir la nouvelle promo : un conseil, une astuce, un sourire.</p>

      <ol class="etapes">
        <li>
          <span class="icone"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg></span>
          <div><strong>Inscris-toi</strong><span>Une minute suffit.</span></div>
        </li>
        <li>
          <span class="icone"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg></span>
          <div><strong>Le tirage au sort te désigne tes filleuls</strong><span>Tu peux en recevoir un, plusieurs ou aucun.</span></div>
        </li>
        <li>
          <span class="icone"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg></span>
          <div><strong>Accompagne-les</strong><span>Partage ton expérience à chaque étape.</span></div>
        </li>
      </ol>

      <a class="bouton" href="../inscription/" data-garde-code>Je m'inscris</a>
      <p class="pied">Déjà inscrit·e ? <a class="lien" href="../../connexion/">Se connecter</a></p>

    </div>
  </main>
  <script src="../../shared/js/formulaire.js"></script>
  <script src="../js/accueil.js"></script>
</body>
</html>
