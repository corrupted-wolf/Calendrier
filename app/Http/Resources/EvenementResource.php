<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class EvenementResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Expose seulement les champs utilisés par le client, avec des noms API stables.
        return [
            'id' => $this->idEvenement,
            'titre' => $this->titre,
            'description' => $this->description,
            'lieu' => $this->lieu,
            'date_debut' => $this->dateDebut?->toISOString(),
            'date_fin' => $this->dateFin?->toISOString(),
            'statut' => $this->statut,
            'createur' => $this->whenLoaded('createur', fn (): array => [
                'id' => $this->createur->idUtilisateur,
                'identifiant' => $this->createur->nomUtilisateur,
            ]),
        ];
    }
}
