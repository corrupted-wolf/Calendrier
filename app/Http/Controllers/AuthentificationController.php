<?php

namespace App\Http\Controllers;

use App\Models\Utilisateur;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AuthentificationController extends Controller
{
    private const MAX_TENTATIVES_CONNEXION = 3;

    private const DELAI_BLOCAGE_CONNEXION = 60;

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
        $cleLimite = $this->cleLimiteConnexion($request, $donnees['identifiant']);

        if (RateLimiter::tooManyAttempts($cleLimite, self::MAX_TENTATIVES_CONNEXION)) {
            return back()
                ->withErrors([
                    'identifiant' => __('ui.auth.login_locked', [
                        'seconds' => RateLimiter::availableIn($cleLimite),
                    ]),
                ])
                ->onlyInput('identifiant');
        }

        if (! Auth::attempt([
            'nomUtilisateur' => $donnees['identifiant'],
            'password' => $donnees['mot_de_passe'],
        ])) {
            RateLimiter::hit($cleLimite, self::DELAI_BLOCAGE_CONNEXION);

            $message = RateLimiter::tooManyAttempts($cleLimite, self::MAX_TENTATIVES_CONNEXION)
                ? __('ui.auth.login_locked', [
                    'seconds' => RateLimiter::availableIn($cleLimite),
                ])
                : __('ui.auth.login_invalid');

            return back()
                ->withErrors(['identifiant' => $message])
                ->onlyInput('identifiant');
        }

        RateLimiter::clear($cleLimite);
        $request->session()->regenerate();

        return redirect()->intended(route('evenements.index'));
    }

    private function cleLimiteConnexion(Request $request, string $identifiant): string
    {
        return 'connexion:'.hash(
            'sha256',
            Str::lower($identifiant).'|'.$request->ip()
        );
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
            'courriel' => ['required', 'email', 'max:100'],
            'mot_de_passe' => ['required', 'string', 'max:255', 'confirmed'],
        ]);

        $utilisateur = Utilisateur::create([
            'nomUtilisateur' => $donnees['identifiant'],
            'password' => Hash::make($donnees['mot_de_passe']),
            'nom' => $donnees['nom'],
            'email' => $donnees['courriel'],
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
