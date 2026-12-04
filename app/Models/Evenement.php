<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Evenement extends Model
{
    // Ces noms correspondent au schéma historique de la base de calendrier.
    protected $table = 'Evenements';

    protected $primaryKey = 'idEvenement';

    public $timestamps = false;

    protected $fillable = [
        'titre',
        'description',
        'lieu',
        'dateDebut',
        'dateFin',
        'statut',
        'creePar',
        'planFichier',
    ];

    protected function casts(): array
    {
        return [
            'dateDebut' => 'datetime',
            'dateFin' => 'datetime',
        ];
    }

    public function createur(): BelongsTo
    {
        return $this->belongsTo(Utilisateur::class, 'creePar', 'idUtilisateur');
    }

    public function statutTraduit(): string
    {
        // Convertit les valeurs enregistrées en clés de traduction lisibles.
        $statut = match ($this->statut) {
            'planifie' => 'planned',
            'en_cours' => 'in_progress',
            'termine' => 'completed',
            'annule' => 'cancelled',
        };

        return __("ui.events.status_{$statut}");
    }

    public function participants(): BelongsToMany
    {
        return $this->belongsToMany(
            Participant::class,
            'ParticipantsEvenements',
            'idEvenement',
            'idParticipant',
            'idEvenement',
            'idParticipant'
        )->withPivot('dateAjout');
    }
}
