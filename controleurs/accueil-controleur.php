<?php

declare(strict_types=1);

function afficherAccueil(): void
{
    $nomProjet = 'Calendrier';
    $auteur = 'Charles Daigle';
    $versionPhp = "8.4";

    require __DIR__ . '/../Vues/accueil.php';
}
