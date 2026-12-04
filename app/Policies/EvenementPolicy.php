<?php

namespace App\Policies;

use App\Models\Evenement;
use App\Models\Utilisateur;

class EvenementPolicy
{
    // Employés et administrateurs peuvent créer; chaque événement reste lié à son créateur.
    public function create(Utilisateur $utilisateur): bool
    {
        return in_array($utilisateur->role, ['employe', 'administrateur'], true);
    }

    public function update(Utilisateur $utilisateur, Evenement $evenement): bool
    {
        // Seul le compte indiqué comme créateur peut modifier l'événement.
        return (int) $evenement->creePar === $utilisateur->idUtilisateur;
    }

    public function delete(Utilisateur $utilisateur, Evenement $evenement): bool
    {
        // La même règle de propriété s'applique à la suppression.
        return (int) $evenement->creePar === $utilisateur->idUtilisateur;
    }
}
