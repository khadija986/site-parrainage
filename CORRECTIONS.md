# Corrections et nouveau design

## À faire une fois (dans cet ordre)
1. Démarrer **MySQL** dans XAMPP (Apache n'est pas nécessaire).
2. Double-cliquer sur **`reparer-base.bat`** : il crée les tables et colonnes manquantes, **hache les mots de passe en clair** (admin et participants) et crée le compte `770000000` / `admin1234` si aucun admin n'existe. Pour les mots de passe de la base de test, voir `database/donnees-de-test.sql`.
3. Double-cliquer sur **`lancer-site.bat`** : le site s'ouvre sur `http://127.0.0.1:8000/connexion/` (attention : `127.0.0.1`, pas `127.0.0.0`).
4. Connexion admin : `http://127.0.0.1:8000/admin-login/`, puis changer le mot de passe dans « Mon compte ».
5. Liens d'inscription : voir `docs/liens-inscription.txt` (les codes sont dans `php/config/codes.php`, ignoré par Git).

## Ce qui a changé
- **Design** : panneau marine à gauche (texte turquoise), partie blanche à droite, champs arrondis, boutons marine. Appliqué aux 8 pages d'inscription, à la connexion, au mot de passe oublié, à l'espace et au profil participant, et à tout l'espace admin (connexion, tableau de bord, tirage, résultats, mots de passe, mon compte). Polices Google retirées (Segoe UI / Inter).
- **`php/config/codes.php`** créé avec 4 codes distincts. Sans lui (ou avec `A_REMPLACER`), les inscriptions affichaient une erreur.
- **`php/dev/reparer-base.php`** : voir l'étape 2. Les colonnes `mot_de_passe` passent en `VARCHAR(255)` pour accepter un hash complet.
- **Résultats** : les photos s'affichent maintenant depuis `/resultats/` (chemin `uploads/...` complété par `/`). L'erreur « Erreur lors du chargement des résultats » venait des tables manquantes (`revelation`) : corrigée par l'étape 2.
- **`lancer-site.bat`** lance le serveur à la racine, ce qui évite les « Not Found » dus aux liens commençant par `/`.
- Menu admin : une phrase d'accroche par page dans le panneau marine (`php/includes/navigation-admin.php`).
