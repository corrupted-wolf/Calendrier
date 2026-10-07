<?php

declare(strict_types=1);

require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/Services/Authentification.php';
require_once __DIR__ . '/vues/vue.php';
require_once __DIR__ . '/controleurs/erreur-controleur.php';
require_once __DIR__ . '/controleurs/ressources-controleur.php';

$authentification = new Authentification();
$vue = new Vue($authentification);
$controleurErreur = new ControleurErreur($vue);
try {
    require_once __DIR__ . '/config/database.php';

    $controleurRessources = new ControleurRessources(
        new RessourcesModele($pdo),
        new UtilisateursModele($pdo),
        $vue,
        $controleurErreur
    );
    $controleurRessources->index();

} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $controleurErreur->afficher('Impossible de charger les événements.');
}
