<?php

declare(strict_types=1);

require_once __DIR__ . '/config/securite.php';
require_once __DIR__ . '/Services/Authentification.php';
require_once __DIR__ . '/modeles/ressources-modele.php';
require_once __DIR__ . '/modeles/utilisateurs-modele.php';
require_once __DIR__ . '/modeles/utilisateur.php';
require_once __DIR__ . '/vues/vue.php';
require_once __DIR__ . '/controleurs/erreur-controleur.php';
require_once __DIR__ . '/controleurs/ressources-controleur.php';
require_once __DIR__ . '/controleurs/utilisateur-controleur.php';
require_once __DIR__ . '/routage/routeur.php';

$authentification = new Authentification();
$vue = new Vue($authentification);
$controleurErreur = new ControleurErreur($vue);

try {
    require_once __DIR__ . '/config/database.php';

    $utilisateurs = new Utilisateur($pdo);
    $controleurRessources = new ControleurRessources(
        new RessourcesModele($pdo),
        $utilisateurs,
        $vue,
        $controleurErreur
    );
    $controleurUtilisateur = new ControleurUtilisateur(
        $utilisateurs,
        $authentification,
        $vue
    );
    $routeur = new Routeur(
        $controleurRessources,
        $controleurUtilisateur,
        $controleurErreur
    );

    $routeur->router();
} catch (Throwable $exception) {
    $statut = in_array($exception->getCode(), [400, 403, 404, 405, 409], true)
        ? $exception->getCode()
        : 500;
    $message = $statut === 500
        ? 'Une erreur empêche le traitement de la demande.'
        : $exception->getMessage();

    if ($statut === 500) {
        error_log($exception->getMessage());
    }

    $controleurErreur->afficher($message, $statut);
}
