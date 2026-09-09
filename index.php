<?php

declare(strict_types=1);

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/controleurs/accueil-controleur.php';

    afficherAccueil();

} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger l\'accueil.';
    require __DIR__ . '/Vues/erreur.php';
}