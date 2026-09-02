# Calendrier
Application web de Calendrier permettant d'assigner des gens à des événements aux dates voulues ainsi qu'ajouter des événements etc

Logiciels requis: AMPPS, Apache, PHP et MySQL v8.x.x

fichier httpd.conf modifié: alias /project "[path]/projet" Directory: 
```<Directory "[path]/projet">
    Options FollowSymLinks Indexes
	 AllowOverride All
    Require all granted
</Directory>```
ne pas oublier de redémarrer Apache après modification

adresse locale : https://localhost/projet/

aucune compilation nécéssaire