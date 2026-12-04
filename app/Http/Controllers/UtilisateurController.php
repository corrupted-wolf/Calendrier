<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UtilisateurController extends Controller
{
    // Profil public et parcours historique d'ajout/suppression d'utilisateurs.
    public function show(Request $request, int $id): View
    {
        $donnees = $request->validate([
            'evenement' => ['sometimes', 'integer', 'min:1'],
        ]);
        $utilisateur = Utilisateur::findOrFail($id);
        $idEvenement = isset($donnees['evenement']) ? (int) $donnees['evenement'] : null;

        return view('utilisateurs.show', compact('utilisateur', 'idEvenement'));
    }

    public function create(): View
    {
        return view('utilisateurs.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'nomUtilisateur' => [
                'required',
                'string',
                'max:50',
                Rule::unique('Utilisateurs', 'nomUtilisateur'),
            ],
            'password' => ['required', 'string', 'max:255'],
            'prenom' => ['nullable', 'string', 'max:50'],
            'nom' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['client', 'employe', 'administrateur'])],
        ]);

        $donnees['password'] = Hash::make($donnees['password']);
        Utilisateur::create($donnees);

        return redirect()
            ->route('evenements.index')
            ->with('status', 'L’utilisateur a été ajouté.');
    }

    public function confirmDelete(int $id): View
    {
        $utilisateur = Utilisateur::findOrFail($id);

        return view('utilisateurs.confirmer-suppression', compact('utilisateur'));
    }

    public function destroy(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'id' => ['required', 'integer', 'min:1'],
        ]);
        $utilisateur = Utilisateur::findOrFail($donnees['id']);
        $nombreEvenements = $utilisateur->evenementsCrees()->count();

        if ($nombreEvenements > 0) {
            abort(
                409,
                "Impossible de supprimer l’utilisateur. Il a créé {$nombreEvenements} événement(s)."
            );
        }

        $utilisateur->delete();

        return redirect()
            ->route('evenements.index')
            ->with('status', 'L’utilisateur a été supprimé.');
    }
}
