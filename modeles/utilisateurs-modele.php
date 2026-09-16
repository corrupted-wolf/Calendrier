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

function ajouterUtilisateur(
    PDO $pdo,
    string $nomUtilisateur,
    string $password,
    ?string $prenom,
    ?string $nom,
    ?string $email,
    ?string $telephone,
    string $role
): int {
    $requete = $pdo->prepare(
        'INSERT INTO Utilisateurs (nomUtilisateur, password, prenom, nom, email, telephone, role)
         VALUES (:nomUtilisateur, :password, :prenom, :nom, :email, :telephone, :role)'
    );

    $requete->execute([
        'nomUtilisateur' => $nomUtilisateur,
        'password' => $password,
        'prenom' => $prenom,
        'nom' => $nom,
        'email' => $email,
        'telephone' => $telephone,
        'role' => $role,
    ]);

    return (int) $pdo->lastInsertId();
}

function obtenirUtilisateursParEvenement(PDO $pdo, int $idEvenement): array
{
    $requete = $pdo->prepare(
        'SELECT u.idUtilisateur, u.nomUtilisateur, u.prenom, u.nom, u.email, u.telephone, u.role
         FROM ParticipantsEvenements pe
         INNER JOIN Participants p ON p.idParticipant = pe.idParticipant
         INNER JOIN Utilisateurs u ON u.idUtilisateur = p.idUtilisateur
         WHERE pe.idEvenement = :idEvenement
         ORDER BY u.nomUtilisateur ASC, u.idUtilisateur ASC'
    );
    $requete->execute(['idEvenement' => $idEvenement]);

    return $requete->fetchAll();
}
