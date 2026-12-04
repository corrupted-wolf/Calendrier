<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LocaleController extends Controller
{
    public function update(Request $request): RedirectResponse
    {
        // Seules les langues réellement traduites par l'application sont acceptées.
        $donnees = $request->validate([
            'locale' => ['required', 'string', Rule::in(['fr', 'en'])],
        ]);

        // SetLocale lira cette valeur aux requêtes suivantes.
        $request->session()->put('locale', $donnees['locale']);

        return back();
    }
}
