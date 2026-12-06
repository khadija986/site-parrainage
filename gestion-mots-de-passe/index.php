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
<?php $pageAdmin = 'gestion-mots-de-passe'; $titreAdmin = 'Mots de passe'; require __DIR__ . '/../php/includes/navigation-admin.php'; ?>
  <main id="contenu-admin" tabindex="-1">
        <h1>Mots de passe oubliés</h1>
        <p class="aide">Un utilisateur te contacte sur WhatsApp ? Ajoute son numéro, vérifie le mot de passe temporaire proposé, puis envoie-le-lui d'un clic. Il pourra le changer dans son profil.</p>

        <div class="ajout">
            <input id="telephone" type="tel" aria-label="Numéro de téléphone du participant" placeholder="Ex. 77 123 45 67" maxlength="20">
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
