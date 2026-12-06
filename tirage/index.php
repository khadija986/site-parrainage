<?php declare(strict_types=1); require __DIR__ . '/../php/includes/auth.php'; exigerAdmin(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Tirage en direct</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="../shared/css/admin.css">
  <link rel="stylesheet" href="css/tirage.css">
</head>
<body>
<div class="app">
    <aside class="sidebar" id="sidebar">
      <div class="marque"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg><span>Parrainage</span></div>
      <nav aria-label="Navigation admin">
        <a href="../gestion-utilisateurs/"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>Tableau de bord</a>
        <a href="../tirage/" aria-current="page"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>Tirage</a>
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
      <span class="titre">Tirage</span>
    </div>

  <main class="tirage">

    <details class="regles" open>
      <summary>Règles du tirage à garder en tête</summary>
      <ul>
        <li><strong>Même option obligatoire</strong> : un filleul INF reçoit un parrain INF, un filleul TR un parrain TR. Les deux options passent dans un ordre mélangé.</li>
        <li><strong>Un seul parrain par filleul</strong>, et chaque filleul doit en recevoir un.</li>
        <li><strong>Un parrain peut avoir plusieurs filleuls</strong>, mais la répartition doit rester équilibrée : éviter qu'un parrain en ait 3 pendant qu'un autre n'en a qu'un. L'écart maximal conseillé est de 1 filleul.</li>
        <li><strong>Choisir en amont qui peut recevoir plusieurs filleuls</strong> (page Tableau de bord, option « accepte plusieurs filleuls ») : on évite ainsi de confier plusieurs filleuls à quelqu'un qui ne s'en occupera pas.</li>
        <li><strong>Le hasard décide seul</strong> : personne ne choisit ni ne change une association pendant le tirage. Le tirage se fait devant les participants.</li>
      </ul>
    </details>

    <div class="entete">
      <h2>Conduite de la cérémonie</h2>
      <div class="action">
        <button type="button" class="pastille" id="ouvrir-projection" disabled>Préparer la projection</button>
        <a id="lien-projection" target="_blank" rel="noopener noreferrer" hidden>Ouvrir la projection</a>
      </div>
    </div>
    <p class="compteurs"><strong id="nb-tires">0</strong> / <strong id="nb-total">0</strong> associations révélées</p>
    <div class="progression" aria-hidden="true"><div id="barre"></div></div>
    <div class="bilan-options" id="bilan-options"></div>
    <div class="action">
      <button type="button" class="btn-tirage" id="btn-suivant" data-csrf="<?= jetonSession() ?>" disabled>Présenter le filleul</button>
      <button type="button" class="pastille" id="btn-pause" disabled>Pause</button>
      <button type="button" class="pastille" id="btn-rejouer" disabled>Rejouer</button>
      <label>Révélation <select id="rythme"><option value="manuel">Manuelle</option><option value="ceremonie">Après 3 secondes</option><option value="rapide">Après 1,5 seconde</option></select></label>
    </div>
    <p id="etat-tirage" role="status"></p>
    <p id="apercu-tirage" aria-live="polite"></p>
    <a id="lien-resultats" href="../resultats/" hidden>Voir les résultats</a>
    <div class="reinitialisation">
      <label for="option-reset">Option à réinitialiser</label>
      <select id="option-reset"><option>INF</option><option>TR</option></select>
      <button type="button" class="pastille" id="btn-reset" disabled>Réinitialiser cette option</button>
    </div>
      <dialog id="confirmation-reset" aria-labelledby="titre-reset">
        <form id="form-reset">
          <h3 id="titre-reset">Réinitialiser la manche <span id="manche-reset"></span></h3>
          <p>Les associations de cette option seront effacées. Les participants resteront inscrits.</p>
          <label for="mot-de-passe-reset">Mot de passe administrateur</label>
          <input id="mot-de-passe-reset" name="mot_de_passe" type="password" autocomplete="current-password" required autofocus>
          <p id="erreur-reset" role="alert"></p>
          <div class="actions-reset">
            <button type="button" id="annuler-reset">Annuler</button>
            <button type="submit" id="valider-reset">Effacer les associations</button>
          </div>
        </form>
      </dialog>
  </main>
    </div>
    </div>
  <script src="js/tirage.js"></script>
    <script src="../shared/js/admin-nav.js"></script>
</body>
</html>
