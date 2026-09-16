<?php

declare(strict_types=1);

require_once __DIR__ . '/../modeles/ressources-modele.php';
require_once __DIR__ . '/../modeles/utilisateurs-modele.php';

function afficherEvenements(PDO $pdo): void
{
    $evenements = obtenirRessources($pdo);

    $titrePage = 'Événements';

    require __DIR__ . '/../vues/ressources/evenements.php';
}

function afficherEvenement(PDO $pdo, int $idEvenement): void
{
    $evenement = obtenirRessource($pdo, $idEvenement);
    if ($evenement === null) {
        afficherErreur('Événement introuvable.', 404);
        return;
    }

    $utilisateurs = obtenirUtilisateursParEvenement($pdo, $idEvenement);

    $titrePage = $evenement['titre'] ?? 'Événement';
    require __DIR__ . '/../vues/ressources/afficher.php';
}

