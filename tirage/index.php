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
<?php $pageAdmin = 'tirage'; $titreAdmin = 'Tirage'; require __DIR__ . '/../php/includes/navigation-admin.php'; ?>
  <main id="contenu-admin" tabindex="-1" class="tirage">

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
      <h1>Conduite de la cérémonie</h1>
      <div class="action">
        <button type="button" class="pastille" id="ouvrir-projection" disabled>Préparer la projection</button>
        <a id="lien-projection" target="_blank" rel="noopener noreferrer" hidden>Ouvrir la projection</a>
      </div>
    </div>
    <p class="compteurs"><strong id="nb-tires">0</strong> / <strong id="nb-total">0</strong> associations révélées</p>
    <div class="progression" aria-hidden="true"><div id="barre"></div></div>
    <div class="bilan-options" id="bilan-options"></div>
    <div class="action" role="group" aria-label="Commandes du tirage">
      <button type="button" class="btn-tirage" id="btn-suivant" data-csrf="<?= jetonSession() ?>" disabled>Présenter le filleul</button>
      <button type="button" class="pastille" id="btn-pause" disabled>Pause</button>
      <button type="button" class="pastille" id="btn-rejouer" disabled>Rejouer</button>
    </div>
    <form id="parametres-tirage" class="parametres-tirage">
      <fieldset id="reglages-tirage" disabled>
        <legend>Mode automatique et son</legend>
        <div class="delais-tirage">
          <div class="delai-tirage">
            <label for="delai-revelation">Du filleul au parrain ou à la marraine</label>
            <div><input id="delai-revelation" type="number" min="1" max="10" step="1" value="3" aria-describedby="unite-revelation" required> <span id="unite-revelation">secondes</span></div>
          </div>
          <div class="delai-tirage">
            <label for="delai-paires">Entre deux paires</label>
            <div><input id="delai-paires" type="number" min="1" max="10" step="1" value="5" aria-describedby="unite-paires" required> <span id="unite-paires">secondes</span></div>
          </div>
        </div>
        <label class="reglage-son"><input type="checkbox" id="son-revelation"> Jouer un son à chaque révélation</label>
        <div class="reglages-audio" id="reglages-audio" hidden>
          <label for="fichier-son">Son personnalisé (facultatif)</label>
          <input id="fichier-son" type="file" accept="audio/mpeg,audio/wav,audio/ogg,.mp3,.wav,.ogg">
          <button type="button" class="pastille" id="ecouter-son">Écouter le son</button>
          <p id="etat-son" role="status">Carillon intégré</p>
        </div>
        <button type="submit" class="pastille">Enregistrer les réglages</button>
      </fieldset>
      <button type="button" class="btn-tirage" id="btn-auto" disabled>Lancer le tirage automatique</button>
    </form>
    <dialog id="lancement-tirage" aria-labelledby="titre-lancement">
      <h2 id="titre-lancement">Lancer le tirage</h2>
      <p id="resume-lancement"></p>
      <p id="erreur-lancement" role="alert"></p>
      <div class="action">
        <button type="button" class="btn-tirage" id="lancer-avec-projection">Lancer et ouvrir la projection</button>
        <button type="button" class="pastille" id="lancer-sans-projection">Lancer sans projection</button>
        <button type="button" class="pastille" id="annuler-lancement">Annuler</button>
      </div>
    </dialog>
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
