<?php

declare(strict_types=1);

require_once __DIR__ . '/modele.php';

class RessourcesModele extends Modele
{
    public function obtenirRessources(): array
    {
        $requete = $this->executer(
            'SELECT idEvenement, titre, description, lieu, dateDebut, dateFin, statut
             FROM evenements
             ORDER BY dateDebut DESC, idEvenement DESC'
        );

        return $requete->fetchAll();
    }

    public function obtenirRessource(int $idEvenement): ?array
    {
        $requete = $this->executer(
            'SELECT idEvenement, titre, description, lieu, dateDebut, dateFin, statut
             FROM evenements
             WHERE idEvenement = :idEvenement
             ORDER BY dateDebut DESC, idEvenement DESC',
            ['idEvenement' => $idEvenement]
        );

        $evenement = $requete->fetch();

        return $evenement ?: null;
    }
}