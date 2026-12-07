<a class="aller-contenu" href="#contenu-admin">Aller au contenu</a>
<div class="app">
    <aside class="sidebar" id="sidebar">
      <button class="burger fermer-menu" id="fermer-menu" type="button" aria-label="Fermer le menu"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="m6 6 12 12M18 6 6 18"/></svg></button>
      <div class="marque"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg><span>Parrainage</span></div>
      <?php
        $introsAdmin = [
          'gestion-utilisateurs' => ['Tableau de bord', 'Garde un œil sur les inscrits : parrains et filleuls, option par option.'],
          'tirage' => ['Cérémonie', 'Lance le tirage en direct et suis chaque révélation depuis le pupitre.'],
          'resultats' => ['Résultats', 'Chaque filleul avec son parrain ou sa marraine, prêt à exporter.'],
          'gestion-mots-de-passe' => ['Mots de passe', 'Traite les demandes et envoie un mot de passe temporaire en un clic.'],
          'admin-login/compte.php' => ['Mon compte', 'Change ton mot de passe administrateur en toute sécurité.'],
        ];
        $introAdmin = $introsAdmin[$pageAdmin] ?? ['Espace administration', 'Pilote le programme de parrainage.'];
      ?>
      <div class="intro-page"><p class="oeil"><?= htmlspecialchars($introAdmin[0], ENT_QUOTES, 'UTF-8') ?></p><p class="texte"><?= htmlspecialchars($introAdmin[1], ENT_QUOTES, 'UTF-8') ?></p></div>
      <nav aria-label="Navigation admin">
        <a href="<?= baseUrl() ?>/gestion-utilisateurs/"<?= $pageAdmin === 'gestion-utilisateurs' ? ' aria-current="page"' : '' ?>><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="9"/><rect x="14" y="3" width="7" height="5"/><rect x="14" y="12" width="7" height="9"/><rect x="3" y="16" width="7" height="5"/></svg>Tableau de bord</a>
        <a href="<?= baseUrl() ?>/tirage/"<?= $pageAdmin === 'tirage' ? ' aria-current="page"' : '' ?>><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><polyline points="16 3 21 3 21 8"/><line x1="4" y1="20" x2="21" y2="3"/><polyline points="21 16 21 21 16 21"/><line x1="15" y1="15" x2="21" y2="21"/><line x1="4" y1="4" x2="9" y2="9"/></svg>Tirage</a>
        <a href="<?= baseUrl() ?>/resultats/"<?= $pageAdmin === 'resultats' ? ' aria-current="page"' : '' ?>><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="8" y1="6" x2="21" y2="6"/><line x1="8" y1="12" x2="21" y2="12"/><line x1="8" y1="18" x2="21" y2="18"/><line x1="3" y1="6" x2="3.01" y2="6"/><line x1="3" y1="12" x2="3.01" y2="12"/><line x1="3" y1="18" x2="3.01" y2="18"/></svg>Résultats</a>
        <a href="<?= baseUrl() ?>/gestion-mots-de-passe/"<?= $pageAdmin === 'gestion-mots-de-passe' ? ' aria-current="page"' : '' ?>><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="7.5" cy="15.5" r="5.5"/><path d="m21 2-9.6 9.6"/><path d="m15.5 7.5 3 3L22 7l-3-3"/></svg>Mots de passe</a>
      </nav>
      <div class="bas">
        <nav aria-label="Compte">
          <a href="<?= baseUrl() ?>/admin-login/compte.php"<?= $pageAdmin === 'admin-login/compte.php' ? ' aria-current="page"' : '' ?>><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><circle cx="12" cy="8" r="4"/><path d="M4 22v-2a8 8 0 0 1 16 0v2"/></svg>Mon compte</a>
          <form action="<?= baseUrl() ?>/php/deconnexion.php" method="post" class="form-deconnexion"><input type="hidden" name="csrf" value="<?= jetonSession() ?>"><input type="hidden" name="espace" value="admin"><button type="submit" class="sortie"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>Déconnexion</button></form>
        </nav>
      </div>
    </aside>
    <div class="fond-menu" id="fond-menu" aria-hidden="true"></div>
    <div class="zone">
    <div class="topbar">
      <button type="button" class="burger" id="burger" aria-label="Ouvrir le menu" aria-controls="sidebar" aria-expanded="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg></button>
      <span class="titre"><?= htmlspecialchars($titreAdmin, ENT_QUOTES, 'UTF-8') ?></span>
    </div>

