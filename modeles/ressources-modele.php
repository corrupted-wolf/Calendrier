<?php

declare(strict_types=1);

function obtenirRessources(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT idEvenement, titre, description, lieu, dateDebut, dateFin, statut
         FROM evenements
         ORDER BY dateDebut DESC, idEvenement DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}
function obtenirRessource(PDO $pdo, int $idEvenement): ?array
{
    $requete = $pdo->prepare(
        'SELECT idEvenement, titre, description, lieu, dateDebut, dateFin, statut
         FROM evenements
         WHERE idEvenement = :idEvenement
         ORDER BY dateDebut DESC, idEvenement DESC'
    );
    $requete->execute(['idEvenement' => $idEvenement]);

    $evenement = $requete->fetch();

    return $evenement ?: null;
}