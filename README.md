# Calendrier

Application web de calendrier permettant d'assigner des personnes à des événements aux dates souhaitées, ainsi que d'ajouter des événements.

---

## Prérequis

- AMPPS (ou autre stack AMP compatible)
- Apache
- PHP
- MySQL v8.x.x

---

## Installation et configuration

1. Modifier le fichier `httpd.conf` d'Apache pour ajouter l'alias vers le projet :

    ```apache
    Alias /project "[path]/projet"

    <Directory "[path]/projet">
        Options FollowSymLinks Indexes
        AllowOverride All
        Require all granted
    </Directory>
    ```

2. Remplacer `[path]/projet` par le chemin absolu vers votre dossier projet.

3. Redémarrer Apache pour appliquer les modifications.

---

## Utilisation

- Accéder à l'application via l'adresse locale :  
  [https://localhost/projet/](https://localhost/projet/)

- Aucune compilation n'est nécessaire, le projet est prêt à l'emploi.

---

## Fonctionnalités principales

- Assignation de personnes à des événements à des dates spécifiques
- Ajout, modification et suppression d'événements

---

## Support

Pour toute question ou problème, merci d'ouvrir une issue sur ce dépôt.

---
