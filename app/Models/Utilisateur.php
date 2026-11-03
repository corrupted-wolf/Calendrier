<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

class Utilisateur extends Authenticatable
{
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
        return $this->nom ?: $this->nomUtilisateur;
    }
}
