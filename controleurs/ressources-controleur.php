<?php

declare(strict_types=1);

function afficherEvenements(PDO $pdo): void
{
    $evenements = obtenirRessource($pdo);

    $titrePage = 'Événements';

    require __DIR__ . '/../Vues/ressources/index.php';
}
