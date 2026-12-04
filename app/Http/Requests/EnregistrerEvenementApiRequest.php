<?php

namespace App\Http\Requests;

use App\Models\Evenement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class EnregistrerEvenementApiRequest extends FormRequest
{
    public function authorize(): bool
    {
        // La création dépend du rôle; la modification dépend de la propriété de l'événement.
        if ($this->isMethod('POST')) {
            return Gate::allows('create', Evenement::class);
        }

        $evenement = $this->route('evenement');

        return $evenement instanceof Evenement
            && Gate::allows('update', $evenement);
    }

    public function rules(): array
    {
        return [
            'titre' => ['required', 'string', 'max:100'],
            'description' => ['present', 'nullable', 'string'],
            'lieu' => ['present', 'nullable', 'string', 'max:100'],
            'dateDebut' => ['required', 'date'],
            'dateFin' => ['present', 'nullable', 'date', 'after_or_equal:dateDebut'],
            'statut' => ['required', Rule::in(['planifie', 'en_cours', 'termine', 'annule'])],
        ];
    }
}
