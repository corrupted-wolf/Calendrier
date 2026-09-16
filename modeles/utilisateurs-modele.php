<?php

declare(strict_types=1);

function obtenirUtilisateurs(PDO $pdo): array
{
    $requete = $pdo->prepare(
        'SELECT idUtilisateur, nomUtilisateur, prenom, nom, email, telephone, role, dateCree, dateModifie
         FROM Utilisateurs
         ORDER BY nomUtilisateur ASC, idUtilisateur ASC'
    );
    $requete->execute();

    return $requete->fetchAll();
}

function obtenirUtilisateur(PDO $pdo, int $idUtilisateur): ?array
{
    $requete = $pdo->prepare(
        'SELECT idUtilisateur, nomUtilisateur, prenom, nom, email, telephone, role, dateCree, dateModifie
         FROM Utilisateurs
         WHERE idUtilisateur = :idUtilisateur'
    );
    $requete->execute(['idUtilisateur' => $idUtilisateur]);

    $utilisateur = $requete->fetch();

    return $utilisateur ?: null;
}
