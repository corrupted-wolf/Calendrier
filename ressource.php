<?php

declare(strict_types=1);

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/modeles/ressources-modele.php';
    require_once __DIR__ . '/controleurs/ressources-controleur.php';
    require_once __DIR__ . '/controleurs/utilisateur-controleur.php';

    afficherEvenements($pdo);

} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger les événements.';
    require __DIR__ . '/vues/erreur.php';
}
