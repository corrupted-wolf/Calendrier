<?php

declare(strict_types=1);

try {
    require_once __DIR__ . '/config/database.php';
    require_once __DIR__ . '/controleurs/recits-controleur.php';

    afficherRecits();

} catch (Throwable $exception) {
    error_log($exception->getMessage());

    $titrePage = 'Erreur';
    $messageErreur = 'Impossible de charger les récits.';
    require __DIR__ . '/Vues/erreur.php';
}