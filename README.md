# Calendrier

Application PHP de calendrier permettant d'assigner des personnes à des événements et de gérer les événements enregistrés dans MySQL.

---

## Prérequis

- Apache 2.4 ou une stack AMP compatible (par exemple AMPPS)
- PHP 8.x avec les extensions `pdo` et `pdo_mysql` activées
- MySQL 8.x.x
- Accès en écriture à la configuration Apache pour déclarer l'alias et les variables d'environnement

Le projet n'utilise pas Composer et ne nécessite aucune compilation.

---

## Installation

### 1. Configurer l'alias Apache

Dans `httpd.conf`, ajouter l'alias en remplaçant `[chemin-absolu]` par le chemin local du projet :

```apache
Alias /projet "[chemin-absolu]/projet"

<Directory "[chemin-absolu]/projet">
  Options FollowSymLinks Indexes
  AllowOverride All
  Require all granted
</Directory>
```

### 2. Reconstruire la base de données

Le script complet de création se trouve dans `database/creationcalendrier.sql`. Pour reconstruire la base depuis zéro :

1. Supprimer la base `calendrier` si elle existe déjà.
2. Exécuter le script dans MySQL Workbench ou avec le client MySQL :

   ```bash
   mysql -u root -p < database/creationcalendrier.sql
   ```

Le script crée le schéma `calendrier` ainsi que les tables `Utilisateurs`, `Participants`, `Evenements`, `ParticipantsEvenements` et `Dates`.

### 3. Configurer la connexion PDO

Le fichier `config/database.php` lit les variables d'environnement. Avec Apache, déclarer ces variables dans la configuration Apache, avant de redémarrer le serveur :

```apache
SetEnv DB_HOST "[your value]"
SetEnv DB_PORT "[your value]"
SetEnv DB_DATABASE "[your value]"
SetEnv DB_USERNAME "[your value]"
SetEnv DB_PASSWORD "[your value]"
```

### 3.2 Configurer xdebug

Activer php_xdebug.dll dans les paramètre php d'Apache et ajoutez :

```{
  "version": "0.2.0",
  "configurations": [
    {
      "name": "Écouter Xdebug avec AMPPS",
      "type": "php",
      "request": "launch",
      "port": 9003
    }
  ]
}```

dans le fichier de configuration de php dans la section xdebug

### 4. Redémarrer Apache

Redémarrer Apache après toute modification de `httpd.conf` ou des variables `SetEnv`.

---

## Démarrage

1. Démarrer le service MySQL.
2. Vérifier que la base `calendrier` a été reconstruite et que les variables `DB_*` sont configurées.
3. Démarrer ou redémarrer Apache.
4. Ouvrir l'application à l'adresse suivante : [http://localhost/projet/](http://localhost/projet/).

Les pages principales sont accessibles via les points d'entrée `index.php`, `recit.php` et `ressource.php`.

---

## Fonctionnalités principales

- Assignation de personnes à des événements à des dates spécifiques
- Ajout, modification et suppression d'événements

---

## Support

Pour toute question ou problème, merci d'ouvrir une issue sur ce dépôt.
