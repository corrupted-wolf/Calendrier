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
    public function index(): View
    {
        $utilisateurs = Utilisateur::query()
            ->orderBy('nomUtilisateur')
            ->paginate(15);

        return view('admin.comptes.index', compact('utilisateurs'));
    }

    public function create(): View
    {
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
        $this->refuserModificationDeSoiMeme($utilisateur);

        return view('admin.comptes.formulaire', [
            'utilisateur' => $utilisateur,
            'action' => route('admin.comptes.update', $id),
            'methode' => 'PUT',
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $utilisateur = Utilisateur::findOrFail($id);
        $this->refuserModificationDeSoiMeme($utilisateur);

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

        DB::transaction(function () use ($utilisateur, $donnees): void {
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
        $this->refuserModificationDeSoiMeme($utilisateur);

        return view('admin.comptes.confirmer-suppression', compact('utilisateur'));
    }

    public function destroy(int $id): RedirectResponse
    {
        $utilisateur = Utilisateur::findOrFail($id);
        $this->refuserModificationDeSoiMeme($utilisateur);

        DB::transaction(function () use ($utilisateur): void {
            $utilisateur = Utilisateur::query()
                ->whereKey($utilisateur->idUtilisateur)
                ->lockForUpdate()
                ->firstOrFail();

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

    private function refuserModificationDeSoiMeme(Utilisateur $utilisateur): void
    {
        abort_if(
            $utilisateur->is(auth()->user()),
            403,
            __('ui.accounts.cannot_manage_self')
        );
    }
}
