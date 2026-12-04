<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Participant extends Model
{
    // Un participant peut être lié à un compte ou représenter un invité.
    protected $table = 'Participants';

    protected $primaryKey = 'idParticipant';

    public $timestamps = false;

    protected $fillable = [
        'idUtilisateur',
        'username',
        'email',
        'telephone',
    ];

    public function utilisateur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'idUtilisateur', 'idUtilisateur');
    }

    public function evenements(): BelongsToMany
    {
        // La date d'inscription est stockée sur la table de liaison.
        return $this->belongsToMany(
            Evenement::class,
            'ParticipantsEvenements',
            'idParticipant',
            'idEvenement',
            'idParticipant',
            'idEvenement'
        )->withPivot('dateAjout');
    }
}
