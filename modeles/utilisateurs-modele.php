<?php

declare(strict_types=1);

require_once __DIR__ . '/modele.php';

class UtilisateursModele extends Modele
{
    public function obtenirUtilisateurs(): array
    {
        $requete = $this->executer(
            'SELECT idUtilisateur, nomUtilisateur, prenom, nom, email, telephone, role, dateCree, dateModifie
             FROM Utilisateurs
             ORDER BY nomUtilisateur ASC, idUtilisateur ASC'
        );

        return $requete->fetchAll();
    }

    public function obtenirUtilisateur(int $idUtilisateur): ?array
    {
        $requete = $this->executer(
            'SELECT idUtilisateur, nomUtilisateur, prenom, nom, email, telephone, role, dateCree, dateModifie
             FROM Utilisateurs
             WHERE idUtilisateur = :idUtilisateur',
            ['idUtilisateur' => $idUtilisateur]
        );

        $utilisateur = $requete->fetch();

        return $utilisateur ?: null;
    }

    public function identifiantExiste(string $identifiant): bool
    {
        $requete = $this->executer(
            'SELECT 1 FROM Utilisateurs WHERE nomUtilisateur = :identifiant',
            ['identifiant' => $identifiant]
        );

        return $requete->fetchColumn() !== false;
    }

    public function ajouterUtilisateur(
        string $nomUtilisateur,
        string $password,
        ?string $prenom,
        ?string $nom,
        ?string $email,
        ?string $telephone,
        string $role
    ): int {
        $this->executer(
            'INSERT INTO Utilisateurs (nomUtilisateur, password, prenom, nom, email, telephone, role)
             VALUES (:nomUtilisateur, :password, :prenom, :nom, :email, :telephone, :role)',
            [
                'nomUtilisateur' => $nomUtilisateur,
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'prenom' => $prenom,
                'nom' => $nom,
                'email' => $email,
                'telephone' => $telephone,
                'role' => $role,
            ]
        );

        return (int) $this->pdo->lastInsertId();
    }

    public function obtenirUtilisateursParEvenement(int $idEvenement): array
    {
        $requete = $this->executer(
            'SELECT u.idUtilisateur, u.nomUtilisateur, u.prenom, u.nom, u.email, u.telephone, u.role
             FROM ParticipantsEvenements pe
             INNER JOIN Participants p ON p.idParticipant = pe.idParticipant
             INNER JOIN Utilisateurs u ON u.idUtilisateur = p.idUtilisateur
             WHERE pe.idEvenement = :idEvenement
             ORDER BY u.nomUtilisateur ASC, u.idUtilisateur ASC',
            ['idEvenement' => $idEvenement]
        );

        return $requete->fetchAll();
    }

    public function supprimerUtilisateur(int $idUtilisateur): bool
    {
        $requete = $this->executer(
            'DELETE FROM Utilisateurs WHERE idUtilisateur = :idUtilisateur',
            ['idUtilisateur' => $idUtilisateur]
        );

        return $requete->rowCount() === 1;
    }

    public function compterEvenementsCrees(int $idUtilisateur): int
    {
        $requete = $this->executer(
            'SELECT COUNT(*) FROM Evenements WHERE creePar = :idUtilisateur',
            ['idUtilisateur' => $idUtilisateur]
        );

        return (int) $requete->fetchColumn();
    }
}
