<?php

declare(strict_types=1);

require_once __DIR__ . '/../Modeles/evenement-modele.php';
require_once __DIR__ . '/../Modeles/utilisateurs-modele.php';

function afficherEvenements(PDO $pdo): void
{
    $evenements = obtenirRessources($pdo);

    $titrePage = 'Événements';

    require __DIR__ . '/../Vues/ressources/index.php';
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
    require __DIR__ . '/../Vues/ressources/afficher.php';
}
