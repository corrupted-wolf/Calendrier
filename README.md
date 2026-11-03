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

2. Construire l’image et démarrer les services :

   ```powershell
   docker compose up -d --build
   ```

3. Lors de la toute première installation, générer la clé Laravel puis recréer le conteneur pour qu’il recharge `.env` :

   ```powershell
   docker compose exec app php artisan key:generate
   docker compose up -d --force-recreate app
   ```

   Ne régénérez pas cette clé lors des redémarrages normaux.

4. Appliquer les migrations :

   ```powershell
   docker compose exec app php artisan migrate
   ```

5. Vérifier les conteneurs et ouvrir [http://localhost:8080](http://localhost:8080) :

   ```powershell
   docker compose ps
   ```

Pour redémarrer l’application plus tard, utilisez `docker compose up -d`. Après une modification du `Dockerfile` ou des dépendances Composer, reconstruisez avec `docker compose up -d --build`.

Les migrations sont nécessaires : elles créent les tables de support Laravel et reconnaissent le schéma historique (`Utilisateurs`, `Evenements`, etc.). Si ce schéma existe déjà, elles le conservent et ne suppriment pas les comptes ni les données. Sur une base neuve, elles créent également les tables du calendrier. Le volume `mysql_data` conserve la base entre les redémarrages; n’utilisez pas `docker compose down -v` si vous souhaitez garder les données.

Les données de démonstration peuvent être ajoutées de façon répétable avec :

```powershell
docker compose exec app php artisan db:seed
```

Le compte local de démonstration est `demo_calendrier` / `CalendrierDemo2026!`.

## Organisation

- `app/Http/Controllers` : contrôleurs des événements, utilisateurs et connexions
- `app/Models` : modèles Eloquent adaptés au schéma existant
- `routes/web.php` : routes Web et protection CSRF Laravel
- `resources/views` : gabarits Blade en français
- `database/migrations` et `database/seeders` : schéma et données de démonstration
- `docker` : configuration Apache du conteneur

## Vérification

```powershell
docker compose exec app php artisan test
```
