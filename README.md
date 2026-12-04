# Calendrier

Application de calendrier construite avec Laravel 12, Blade, Eloquent et MySQL. La structure Docker, les routes, les contrôleurs et les migrations suivent les principes des [chapitres 6](https://coursinfo.ca/420-5H6/chapitres/chapitre-06/theorie/) et [13 du cours](https://coursinfo.ca/420-5H6/chapitres/chapitre-13/theorie/).

## Reconstruire et démarrer avec Docker

Prérequis : Docker Desktop doit être installé et démarré.

Depuis la racine du projet, dans PowerShell :

1. Préparer le fichier d’environnement s’il n’existe pas encore, puis vérifier les paramètres de `.env` :

   ```powershell
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   ```

   Pour la base locale Docker, `DB_HOST` doit être `db` et `DB_PORT` doit être `3306`. Pour un serveur MySQL externe, saisissez son hôte, son port, le nom de base et ses identifiants dans `.env`; les identifiants `LOCAL_DB_*` ne servent qu'au conteneur MySQL local.

   Les informations de connexion fournies pour ce projet sont configurées dans votre `.env` local, jamais dans Git. Pour un déploiement Render, créez les variables `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME` et `DB_PASSWORD` dans les paramètres du service Render. Le CI conserve sa base SQLite de test et ne se connecte pas à la base persistante.

2. Installer les dépendances frontend et compiler les ressources React/Vite :

   ```powershell
   docker compose run --rm node npm ci
   docker compose run --rm node npm run build
   ```

3. Construire l’image et démarrer les services :

   ```powershell
   docker compose up -d --build
   ```

4. Lors de la toute première installation, générer la clé Laravel puis recréer le conteneur pour qu’il recharge `.env` :

   ```powershell
   docker compose exec app php artisan key:generate
   docker compose up -d --force-recreate app
   ```

   Ne régénérez pas cette clé lors des redémarrages normaux.

5. Appliquer les migrations :

   ```powershell
   docker compose exec app php artisan migrate
   ```

   Une fois les migrations appliquées, vérifiez leur état avec `docker compose exec app php artisan migrate:status`. Avant de les lancer, confirmez toujours qu'il s'agit de la bonne base et que son contenu peut être modifié.

6. Vérifier les conteneurs et ouvrir [http://localhost:8080](http://localhost:8080) :

   ```powershell
   docker compose ps
   ```

Pour redémarrer l’application plus tard, utilisez `docker compose up -d`. Après une modification du `Dockerfile` ou des dépendances Composer, reconstruisez avec `docker compose up -d --build`.

Les migrations sont nécessaires : elles créent les tables de support Laravel et reconnaissent le schéma historique (`Utilisateurs`, `Evenements`, etc.). Si ce schéma existe déjà, elles le conservent et ne suppriment pas les comptes ni les données. Sur une base neuve, elles créent également les tables du calendrier. Le volume `mysql_data` conserve la base entre les redémarrages; n’utilisez pas `docker compose down -v` si vous souhaitez garder les données.

Les données de démonstration peuvent être ajoutées de façon répétable avec :

```powershell
docker compose exec app php artisan db:seed
```

Le seeder attribue le rôle administrateur au compte `admin` s’il existe, sans changer son mot de passe. Il crée au plus cinq comptes de démonstration (`demo_calendrier`, `alex_martin`, `camille_roy`, `sam_taylor` et `morgan_lee`), sans leur attribuer le rôle administrateur ni les inscrire à un événement. Leur mot de passe local est `CalendrierDemo2026!`.

Une fois connecté avec un compte administrateur, utilisez **Gestion des comptes** dans la barre de navigation pour créer, modifier et supprimer d’autres comptes. La page est réservée aux administrateurs; elle ne permet pas de modifier ou supprimer son propre compte, ni de supprimer le dernier compte ayant créé des événements.

Chaque utilisateur connecté peut consulter ses propres informations avec le lien **Compte**, servi par la route `compte.compte` (`/compte/compte`).

Les employés et administrateurs peuvent créer, modifier et supprimer les événements. La suppression demande une confirmation et supprime aussi le résumé associé.

Depuis le détail d’un événement, **Ajouter un participant** permet d’inscrire un compte existant ou une personne sans compte. Les employés et administrateurs peuvent modifier les coordonnées du participant ou le retirer de l’événement sans supprimer son compte. Les coordonnées ne sont affichées qu’aux employés et administrateurs.

La liste des événements comprend aussi une recherche par titre, description ou lieu. La recherche JavaScript utilise `GET /evenements/recherche?terme=...` et retourne au plus huit résultats JSON; le terme doit contenir de 2 à 50 caractères. Sans JavaScript, le formulaire recherche directement dans la liste serveur rendue et les liens vers les détails restent fonctionnels.

L’interface est disponible en français et en anglais. Le sélecteur de langue du gabarit commun conserve le choix dans la session; les contenus saisis (titres, descriptions et noms) ne sont pas traduits. Les textes de l’interface se trouvent dans `lang/fr/ui.php` et `lang/en/ui.php`. Les styles responsives sont dans `public/css/app.css`.

Les employés et administrateurs peuvent joindre un résumé `.txt` (maximum 1 Mo) à un événement. Seul son chemin est enregistré dans `Evenements.planFichier`. Le disque choisi par `UPLOADS_DISK` sert à téléverser, télécharger, remplacer et supprimer le fichier. En local, le disque `public` est utilisé; sur Render, les fichiers vont dans Supabase Storage pour survivre aux redémarrages et redéploiements.

## Organisation

- `app/Http/Controllers` : contrôleurs des événements, utilisateurs et connexions
- `app/Http/Controllers/Api` : API JSON et émission/révocation des jetons Sanctum
- `app/Http/Requests` : validation et autorisation des écritures API
- `app/Http/Middleware` : langue et protection contre la gestion de son propre compte
- `app/Models` : modèles Eloquent adaptés au schéma existant
- `routes/web.php` : routes regroupées par accès (`guest`, `auth` et rôles)
- `routes/api.php` : routes JSON publiques et écritures protégées par Sanctum
- `app/Http/Resources` et `app/Policies` : format JSON exposé et autorisations par ressource
- `resources/views` : gabarits Blade en français
- `database/migrations` et `database/seeders` : schéma et données de démonstration
- `docker` : configuration Apache du conteneur

## API des événements

L'API utilise `http://localhost:8080/api`. La collection Postman se trouve dans `postman/Calendrier-API.postman_collection.json`; renseignez ses variables `identifiant` et `motDePasse` avec un compte employé ou administrateur et exécutez les requêtes dans l'ordre. La connexion renvoie un jeton Bearer valable un jour, automatiquement réutilisé pour les écritures.

| Méthode | Route | Accès | Réponse |
| --- | --- | --- | --- |
| `GET` | `/evenements` | Public, paginé (`per_page` jusqu'à 50) | `200` |
| `GET` | `/evenements/{id}` | Public | `200` ou `404` |
| `POST` | `/evenements` | Employé ou administrateur avec jeton | `201`, `401`, `403` ou `422` |
| `PUT` | `/evenements/{id}` | Propriétaire avec jeton | `200`, `401`, `403`, `404` ou `422` |
| `DELETE` | `/evenements/{id}` | Propriétaire avec jeton | `204`, `401`, `403` ou `404` |
| `POST` | `/login` | Public, limité à 6 requêtes/minute | `200` ou `422` |
| `POST` | `/logout` | Jeton Sanctum | `204` |

Les autres routes API sont limitées à 60 requêtes par minute. Les erreurs des routes API sont retournées en JSON en envoyant `Accept: application/json`. Le propriétaire est toujours assigné par le serveur à partir du compte authentifié; les champs de chemin de fichier ne sont pas exposés par cette API.

## Interface React

Deux pages React consultent l'API en lecture seule : `/app` affiche la liste paginée et `/app/evenements/{id}` affiche le détail. Elles présentent les états de chargement, erreur et absence de résultats; une erreur 404 du détail affiche un message dédié. Les anciennes pages Blade restent disponibles.

Pour compiler les ressources lors du développement avec Docker :

```powershell
docker compose run --rm node npm ci
docker compose run --rm node npm run build
```

Le CI installe les dépendances Node, teste React, compile les ressources, exécute les tests Laravel et construit les images Docker locale et de production.

## Déployer avec Render

Le Blueprint [render.yaml](./render.yaml) configure le service Web Render à partir de la branche `main`. Le déploiement automatique attend la réussite du CI. L'image de production [Dockerfile.prod](./Dockerfile.prod) compile React avant la construction de l'image PHP; [docker/entrypoint-prod.sh](./docker/entrypoint-prod.sh) configure le port, applique les migrations et démarre Apache. Render fournit HTTPS et `/up` sert de vérification de santé.

### Configuration du stockage persistant

Le disque du conteneur Render gratuit est éphémère. Le service utilise donc Supabase Storage, séparément de la base MySQL :

1. Créez un projet Supabase et un bucket public destiné aux fichiers du calendrier.
2. Dans **Storage → S3**, activez l’accès S3 et créez une paire de clés. Notez l’endpoint et la région indiqués pour le projet.
3. Dans Render, créez le Blueprint depuis ce dépôt. Ajoutez les variables `AWS_ACCESS_KEY_ID`, `AWS_SECRET_ACCESS_KEY`, `AWS_DEFAULT_REGION`, `AWS_BUCKET`, `AWS_ENDPOINT` et `AWS_URL` aux variables secrètes du service. Le Blueprint configure `UPLOADS_DISK=s3` et `AWS_USE_PATH_STYLE_ENDPOINT=true`.
4. Utilisez l’identifiant et le secret S3 Supabase pour les deux premières variables. `AWS_BUCKET` est le nom exact du bucket. `AWS_ENDPOINT` est l’endpoint S3 affiché par Supabase (habituellement `https://<project-ref>.storage.supabase.co/storage/v1/s3`). `AWS_URL` est l’URL publique des objets, sans barre oblique finale (habituellement `https://<project-ref>.supabase.co/storage/v1/object/public/<bucket>`). La valeur de région doit correspondre à Supabase.
5. Ne mettez jamais ces clés dans Git ou dans `.env.example`. En local, gardez `UPLOADS_DISK=public`. Les tests simulent les deux disques et ne contactent pas Supabase.

### Déploiement et variables Render

1. Protégez `main` pour exiger le succès du workflow CI avant une fusion. Le Blueprint déploie seulement les commits de `main`.
2. Dans Render, saisissez les secrets et valeurs qui portent `sync: false` dans [render.yaml](./render.yaml) : `APP_KEY`, `APP_URL`, les cinq variables `DB_*` et les six variables `AWS_*` ci-dessus. `APP_URL` doit être l’adresse HTTPS fournie par Render. Utilisez une base MySQL persistante.
3. Générez la clé Laravel avec `docker compose exec app php artisan key:generate --show`. Conservez la clé existante lors des redéploiements; ne la régénérez pas.
4. Vérifiez le déploiement avec `/up`, `/liste`, puis `/compte/compte` en visiteur (redirection vers la connexion) et après connexion. Téléversez et téléchargez un résumé, puis redéployez et vérifiez de nouveau le fichier.
5. Une fois le commit présent sur `main` et les vérifications CI réussies, identifiez-le avec le tag de version `projet-final` :

   ```powershell
   git tag -a projet-final -m "Version finale validée par le CI"
   git push origin projet-final
   ```

Render doit fournir l’URL publique HTTPS après création du service; inscrivez cette adresse dans la remise du projet. Les secrets, `APP_DEBUG=false`, les cookies de session sécurisés et les journaux `stderr` au niveau `warning` sont configurés par le Blueprint.

## Vérification

Les tests fonctionnels couvrent notamment la création d’un événement, le refus d’une donnée invalide et l’absence d’effet lors d’une action non autorisée. Ils utilisent SQLite en mémoire et sont aussi exécutés par le pipeline CI.

Pour lancer uniquement ces scénarios :

```powershell
docker compose exec app php artisan test tests/Feature/EvenementWorkflowTest.php
```

Pour lancer toute la suite :

```powershell
docker compose exec app php artisan test
```

Pour lancer uniquement les tests de l'API :

```powershell
docker compose exec app php artisan test tests/Feature/Api/EvenementApiTest.php
```

Pour lancer les tests React et compiler le frontend :

```powershell
docker compose run --rm node npm ci
docker compose run --rm node npm test
docker compose run --rm node npm run build
```


Requête AI: 
crée moi un test pour mes pages react - copilot  eventpages.test.jsx commit: ajout de l'Api/frontend
