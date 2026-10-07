<?php

declare(strict_types=1);

require_once __DIR__ . '/utilisateurs-modele.php';

class Utilisateur extends UtilisateursModele
{
    public function trouverParIdentifiant(string $identifiant): ?array
    {
        $requete = $this->executer(
            'SELECT idUtilisateur AS id,
                    COALESCE(nom, nomUtilisateur) AS nom,
                    nomUtilisateur AS identifiant,
                    password AS mot_de_passe
             FROM Utilisateurs
             WHERE nomUtilisateur = :identifiant',
            ['identifiant' => $identifiant]
        );

        $utilisateur = $requete->fetch();

        return $utilisateur ?: null;
    }
}
