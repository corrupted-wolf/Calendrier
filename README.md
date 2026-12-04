# Calendrier

Application de calendrier construite avec Laravel 12, Blade, Eloquent et MySQL. La structure Docker, les routes, les contrôleurs et les migrations suivent les principes du [chapitre 6 du cours](https://coursinfo.ca/420-5H6/chapitres/chapitre-06/theorie/).

## Reconstruire et démarrer avec Docker

Prérequis : Docker Desktop doit être installé et démarré.

Depuis la racine du projet, dans PowerShell :

1. Préparer le fichier d’environnement s’il n’existe pas encore, puis vérifier les paramètres de `.env` :

   ```powershell
   if (-not (Test-Path .env)) { Copy-Item .env.example .env }
   ```

   Pour Docker, `DB_HOST` doit être `db` et `DB_PORT` doit être `3306`. Ajustez au besoin le nom de la base et ses identifiants.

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

Les employés et administrateurs peuvent ajouter ou modifier un événement et joindre un résumé de plan facultatif au format `.txt` (maximum 1 Mo). Le détail de l’événement fournit son téléchargement. Le fichier est conservé sur le disque public et seule sa clé de chemin est enregistrée dans `Evenements.planFichier`. Le formulaire de suppression du résumé utilise une requête `DELETE` séparée; il ne supprime pas l’événement.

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

Le CI installe les dépendances Node, compile les ressources React/Vite, puis construit l'image Laravel et conserve l'exécution complète des tests PHP.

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



Requête AI: 
crée moi un test pour mes pages react - copilot  eventpages.test.jsx commit: ajout de l'Api/frontend
