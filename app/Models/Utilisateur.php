<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class Utilisateur extends Authenticatable
{
    use HasApiTokens;

    // Le modèle conserve les noms de table et de clé du schéma historique.
    protected $table = 'Utilisateurs';

    protected $primaryKey = 'idUtilisateur';

    public $timestamps = false;

    protected $fillable = [
        'nomUtilisateur',
        'password',
        'prenom',
        'nom',
        'email',
        'telephone',
        'role',
    ];

    // Le mot de passe ne doit jamais apparaître dans les réponses sérialisées.
    protected $hidden = [
        'password',
    ];

    public function evenementsCrees(): HasMany
    {
        return $this->hasMany(Evenement::class, 'creePar', 'idUtilisateur');
    }

    public function participants(): HasMany
    {
        return $this->hasMany(Participant::class, 'idUtilisateur', 'idUtilisateur');
    }

    public function nomAffiche(): string
    {
        // Les comptes sans nom complet restent identifiables dans la navigation.
        return $this->nom ?: $this->nomUtilisateur;
    }
}
