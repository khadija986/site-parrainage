# Site de parrainage 2026-2027

Le **Département Génie informatique (DGI)** compte deux options, **INF** (Informatique, pages `inf-inf`) et **TR** (Télécommunications et Réseaux, pages `inf-tr`). Dans la base, `sous_departement` vaut `INF` ou `TR`.

Le site inscrit les participants, organise le tirage en direct et donne à chaque filleul un parrain ou une marraine de la même option. Consulter le [cahier des charges d’origine](docs/cahier-des-charges.pdf) et le [guide de la cérémonie](tirage/README.md) pour le fonctionnement actuel.

Les parcours participant et administrateur utilisent PHP et MariaDB. Le compte administrateur et les participants fictifs servent aux essais locaux.

## Structure

Un dossier par page, avec `index.php` ou `index.html`, `css/` et `js/`. Les quatre inscriptions ont deux pages, `accueil/index.php` et `inscription/index.php`, accessibles avec le code de la classe. Le style et les scripts communs sont dans `shared/`.

| Dossier | Page | Design |
|---|---|---|
| `inscription-filleul-inf-inf/`, `inscription-filleul-inf-tr/` | Accueil + inscription filleul (option INF / TR) | public |
| `inscription-parrain-inf-inf/`, `inscription-parrain-inf-tr/` | Accueil + inscription parrain ou marraine (option INF / TR) | public |
| `connexion/` | Connexion (téléphone + mot de passe) | public |
| `mot-de-passe-oublie/` | Enregistre une demande et ouvre WhatsApp si le numéro de l’administration est configuré | public |
| `espace/` | **Accueil de l'utilisateur connecté** : son parrain ou ses filleuls, photo en haut, barre de navigation en bas (Accueil / Profil / Déconnexion) | participant |
| `profil/` | Modifier nom, prénom, téléphone, photo, mot de passe | participant |
| `resultats/` | Tous les parrains et filleuls avec photos, CSV / impression PDF | **admin** |
| `admin-login/`, `admin-login/compte.php` | Connexion administrateur et modification de son mot de passe | admin |
| `gestion-utilisateurs/` | CRUD des participants | admin |
| `gestion-mots-de-passe/` | Demandes de mot de passe oublié : mot de passe temporaire + envoi WhatsApp en un clic | admin |
| `tirage/`, `tirage/projection.html` | Pupitre de tirage et écran de projection sur le même ordinateur | admin et projection |
| `shared/` | `css/theme.css` + `css/formulaire.css` (design commun), `js/formulaire.js` (validation, photo, œil), `js/config.js` (réglages) | |
| `database/` · `docs/` | Base SQL · cahier des charges | |

Design : les pages publiques suivent le design marron/pêche (Lora + Poppins), **mobile-first** (la mise en page s'élargit à 600 px puis 1024 px). L'espace admin garde son design rose.
`index.html` redirige vers la connexion. Il n'y a volontairement **pas** de page qui liste les 4 inscriptions : chaque classe reçoit uniquement son lien.

### À régler avant la mise en ligne

- Renseigner le numéro WhatsApp de l’administration dans `shared/js/config.js` si le formulaire doit ouvrir une conversation.
- Créer un vrai compte administrateur, générer quatre codes d’inscription distincts et réserver les données fictives à la base locale.

## Base de données

Base `site_de_parrainage` — fichier `database/site_de_parrainage.sql` (à importer dans phpMyAdmin / MySQL). **Tout le monde s'identifie par son numéro de téléphone** (pas d'e-mail).

- `participant(telephone UNIQUE, nom, prenom, sous_departement ENUM('INF','TR'), role ENUM('parrain','marraine','filleul'), mot_de_passe varchar(255), photo varchar(255))`
- `association(telephone_filleul PK, telephone_parrain, date_tirage TIMESTAMP DEFAULT CURRENT_TIMESTAMP)` — clés étrangères vers `participant.telephone`, `ON DELETE CASCADE`.
- `participant.mot_de_passe_temporaire` : mis à 1 quand l'admin réinitialise un mot de passe ; à remettre à 0 quand l'utilisateur en choisit un nouveau.
- `demande_mot_de_passe(id, telephone → participant, date_demande, traitee)` — demandes affichées dans `gestion-mots-de-passe/`.
- `administrateur(telephone PK, mot_de_passe varchar(255))` — l'admin se connecte avec son téléphone ; le premier compte est à insérer à la main avec un hash `password_hash()`.
- `revelation` — ordre des passages et état de publication de chaque association.
- `ceremonie` — phase actuelle, version de concurrence, pause, intervalles, échéance automatique et empreinte du lien privé de projection.

La clé primaire d'un filleul dans `association` garantit « un seul parrain par filleul » ; un parrain peut apparaître 0, 1 ou plusieurs fois.
Les mots de passe doivent être enregistrés avec `password_hash()` (colonnes en 255 caractères pour cela).

## Documentation et repères techniques

| Document | Contenu |
|---|---|
| [docs/roadmap.md](docs/roadmap.md) | Feuille de route d’origine et répartition des travaux |
| [docs/php-pour-debutants.md](docs/php-pour-debutants.md) | Le PHP minimum, avec exemples |
| [docs/xampp.md](docs/xampp.md) | Installer XAMPP, importer la base, lancer le site |
| [docs/contrat-commun.md](docs/contrat-commun.md) | Règles pour travailler chacun dans son dossier, session, sécurité |
| [docs/guide-inscription.md](docs/guide-inscription.md) | Squelette complet des 4 inscriptions |
| `<dossier>/README.md` | Étapes précises et checklist de la page concernée |

- `php/includes/auth.php` gère les sessions et les jetons CSRF. `php/includes/navigation-admin.php` est utilisé par les cinq écrans protégés. `php/routeur-local.php` filtre les chemins privés du serveur PHP local.
- `tirage/php/api.php` accepte les commandes administrateur. `tirage/php/ceremonie.php` choisit et enregistre les associations côté serveur. `tirage/php/projection.php` diffuse l’état de la scène en lecture seule.
- `tirage/js/tirage.js` pilote les étapes automatiques, joue le son et transmet la scène à la fenêtre de projection du même navigateur via BroadcastChannel. `tirage/js/projection.js` affiche la scène et son animation.

## Lancer le site en local

1. Démarrer MariaDB ou MySQL. Créer la base `site_de_parrainage` en `utf8mb4` si elle n’existe pas.
2. **Base neuve** — importer dans l’ordre `database/site_de_parrainage.sql`, `database/ceremonie.sql`, puis `database/tirage-automatique.sql`.
3. **Base existante** — faire une sauvegarde. Si les tables `ceremonie` et `revelation` existent déjà, importer uniquement **`database/tirage-automatique.sql`**. Sinon, importer `database/ceremonie.sql` avant. Éviter de réimporter le schéma initial dans une base utilisée.
4. Pour un essai local avec les données fictives, importer `database/donnees-de-test.sql` une seule fois. Ce fichier crée le compte admin de démonstration **`770000000` / `admin1234`**. Depuis `/admin-login/`, se connecter puis ouvrir **Mon compte** pour changer ce mot de passe. En production, utiliser un compte propre à l’environnement.
5. Copier `php/config/db.example.php` et `php/config/codes.example.php` vers `db.php` et `codes.php` dans le même dossier. Renseigner l’hôte, le port et le compte SQL, puis générer quatre codes d’inscription distincts. Utiliser PHP 8.1+ avec `pdo_mysql` et `mbstring`.
6. Depuis la racine du dépôt, lancer la commande suivante et ouvrir [localhost:8000](http://127.0.0.1:8000/).

```bash
php -S 127.0.0.1:8000 php/routeur-local.php
```

Ne pas ouvrir les fichiers en double-cliquant (`file://`) : voir `docs/xampp.md`.

La configuration modèle utilise le port MySQL habituel. Pour une installation locale de MariaDB sur le port 3307, inclure `port=3307` dans le DSN de `db.php` ou définir `PARRAINAGE_DSN`. Le modèle accepte également `PARRAINAGE_DB_USER` et `PARRAINAGE_DB_PASSWORD`.

## Conduire le tirage

1. Dans `/tirage/`, vérifier les effectifs et la capacité de chaque option. Régler de **1 à 10 secondes** le délai de révélation et le délai entre deux paires.
2. Choisir éventuellement un son de suspense MP3, WAV ou OGG dans le pupitre. Il joue dès l’apparition du filleul et s’arrête à la révélation de son parrain ou de sa marraine. Le son sort de la machine du pupitre.
3. Lancer en manuel ou en automatique. Au lancement, choisir **Lancer et ouvrir la projection** ou **Lancer sans projection**. En mode automatique, le pupitre enchaîne jusqu’à la clôture. Garder l’onglet du pupitre ouvert.
4. Pour reprendre, rouvrir le pupitre. Pour effacer les associations INF ou TR, choisir l’option et saisir le mot de passe admin en vigueur. La remise à zéro conserve les inscriptions et les associations de l’autre option.

Le [guide de la cérémonie](tirage/README.md) détaille la projection, la répétition isolée, les contrôles d’accès et la restauration.

### Points à noter

- `resultats/` est réservé aux administrateurs. La page affiche les familles enregistrées en base et permet l’export CSV ou l’impression PDF. Dans `espace/`, chaque participant voit son parrainage une fois sa manche terminée.
- Les pages d'accueil des inscriptions sont dans `accueil/index.php` (URL sans nom de fichier).
- L'espace admin garde ses couleurs roses, avec une barre latérale à icônes (`shared/css/admin.css`).

## Workflow Git

- `develop` reçoit les mises à jour intégrées de l’application.
- `main` est la branche principale du dépôt. Les anciennes branches de fonctionnalités ont été intégrées à `develop`.
- Les fichiers `php/config/db.php`, `php/config/codes.php` et les portraits téléversés restent locaux. Les modèles de configuration et les scripts SQL versionnés sont les points de départ pour installer une nouvelle instance.
