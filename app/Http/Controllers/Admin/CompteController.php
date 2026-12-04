<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Utilisateur;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class CompteController extends Controller
{
    // Parcours d'administration : liste et création.
    public function index(): View
    {
        $utilisateurs = Utilisateur::query()
            ->orderBy('nomUtilisateur')
            ->paginate(15);

        return view('admin.comptes.index', compact('utilisateurs'));
    }

    public function create(): View
    {
        // Le même formulaire sert à la création et à la modification.
        return view('admin.comptes.formulaire', [
            'utilisateur' => new Utilisateur,
            'action' => route('admin.comptes.store'),
            'methode' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'nomUtilisateur' => ['required', 'string', 'max:50', Rule::unique('Utilisateurs', 'nomUtilisateur')],
            'password' => ['required', 'string', 'min:4', 'max:255', 'confirmed'],
            'prenom' => ['nullable', 'string', 'max:50'],
            'nom' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['client', 'employe', 'administrateur'])],
        ]);

        $donnees['password'] = Hash::make($donnees['password']);
        Utilisateur::create($donnees);

        return redirect()
            ->route('admin.comptes.index')
            ->with('status', __('ui.accounts.create_success'));
    }

    public function edit(int $id): View
    {
        $utilisateur = Utilisateur::findOrFail($id);

        return view('admin.comptes.formulaire', [
            'utilisateur' => $utilisateur,
            'action' => route('admin.comptes.update', $id),
            'methode' => 'PUT',
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $utilisateur = Utilisateur::findOrFail($id);

        $donnees = $request->validate([
            'nomUtilisateur' => [
                'required',
                'string',
                'max:50',
                Rule::unique('Utilisateurs', 'nomUtilisateur')->ignore($utilisateur->idUtilisateur, 'idUtilisateur'),
            ],
            'password' => ['nullable', 'string', 'min:8', 'max:255', 'confirmed'],
            'prenom' => ['nullable', 'string', 'max:50'],
            'nom' => ['nullable', 'string', 'max:50'],
            'email' => ['nullable', 'email', 'max:100'],
            'telephone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(['client', 'employe', 'administrateur'])],
        ]);

        // Le verrou évite que deux requêtes retirent en même temps le dernier rôle admin.
        DB::transaction(function () use ($utilisateur, $donnees): void {
            // Le verrou protège la règle qui interdit de rétrograder le dernier administrateur.
            $utilisateur = Utilisateur::query()
                ->whereKey($utilisateur->idUtilisateur)
                ->lockForUpdate()
                ->firstOrFail();

            if ($utilisateur->role === 'administrateur'
                && $donnees['role'] !== 'administrateur'
                && Utilisateur::query()->where('role', 'administrateur')->lockForUpdate()->count() <= 1) {
                throw ValidationException::withMessages([
                    'role' => __('ui.accounts.last_admin_role'),
                ]);
            }

            // Un champ vide signifie que le mot de passe existant doit rester inchangé.
            $motDePasse = $donnees['password'] ?? null;
            unset($donnees['password']);
            $utilisateur->fill($donnees);

            if ($motDePasse !== null && $motDePasse !== '') {
                $utilisateur->password = Hash::make($motDePasse);
            }

            $utilisateur->save();
        });

        return redirect()
            ->route('admin.comptes.index')
            ->with('status', __('ui.accounts.update_success'));
    }

    public function confirmDelete(int $id): View
    {
        $utilisateur = Utilisateur::findOrFail($id);

        return view('admin.comptes.confirmer-suppression', compact('utilisateur'));
    }

    // Suppression protégée des comptes créateurs d'événements et du dernier administrateur.
    public function destroy(int $id): RedirectResponse
    {
        $utilisateur = Utilisateur::findOrFail($id);

        DB::transaction(function () use ($utilisateur): void {
            $utilisateur = Utilisateur::query()
                ->whereKey($utilisateur->idUtilisateur)
                ->lockForUpdate()
                ->firstOrFail();

            // L'événement conserve une référence obligatoire vers son créateur.
            if ($utilisateur->evenementsCrees()->exists()) {
                throw ValidationException::withMessages([
                    'compte' => __('ui.accounts.created_by_events'),
                ]);
            }

            if ($utilisateur->role === 'administrateur'
                && Utilisateur::query()->where('role', 'administrateur')->lockForUpdate()->count() <= 1) {
                throw ValidationException::withMessages([
                    'compte' => __('ui.accounts.last_admin_delete'),
                ]);
            }

            $utilisateur->delete();
        });

        return redirect()
            ->route('admin.comptes.index')
            ->with('status', __('ui.accounts.delete_success'));
    }
}
