<?php

declare(strict_types=1);

function obtenirRessource(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT idEvenement, titre, description, lieu, dateDebut, dateFin, statut
         FROM evenements
         ORDER BY dateDebut DESC, idEvenement DESC'
    );
    $requete->execute();

    return $requete->fetchAll();
}