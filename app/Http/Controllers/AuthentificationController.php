<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthentificationController extends Controller
{
    public function formulaireConnexion(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('evenements.index');
        }

        return view('auth.connexion');
    }

    public function connecter(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'identifiant' => ['required', 'string', 'max:50'],
            'mot_de_passe' => ['required', 'string', 'max:255'],
        ]);

        if (! Auth::attempt([
            'nomUtilisateur' => $donnees['identifiant'],
            'password' => $donnees['mot_de_passe'],
        ])) {
            return back()
                ->withErrors(['identifiant' => 'Identifiant ou mot de passe invalide.'])
                ->onlyInput('identifiant');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('evenements.index'));
    }

    public function formulaireInscription(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('evenements.index');
        }

        return view('auth.inscription');
    }

    public function inscrire(Request $request): RedirectResponse
    {
        $donnees = $request->validate([
            'nom' => ['required', 'string', 'max:50'],
            'identifiant' => [
                'required',
                'string',
                'max:50',
                Rule::unique('Utilisateurs', 'nomUtilisateur'),
            ],
            'mot_de_passe' => ['required', 'string', 'max:255', 'confirmed'],
        ]);

        $utilisateur = Utilisateur::create([
            'nomUtilisateur' => $donnees['identifiant'],
            'password' => Hash::make($donnees['mot_de_passe']),
            'nom' => $donnees['nom'],
            'role' => 'client',
        ]);

        Auth::login($utilisateur);
        $request->session()->regenerate();

        return redirect()->route('evenements.index');
    }

    public function deconnecter(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('evenements.index');
    }
}
