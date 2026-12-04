<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PreventSelfAccountManagement
{
    public function handle(Request $request, Closure $next): Response
    {
        $idUtilisateur = $request->user()?->getAuthIdentifier();
        // Les anciennes et nouvelles routes transmettent l'identifiant par URL ou formulaire.
        $idCible = $request->route('id') ?? $request->input('id');

        abort_if(
            $idUtilisateur !== null && (string) $idCible === (string) $idUtilisateur,
            403,
            __('ui.accounts.cannot_manage_self')
        );

        return $next($request);
    }
}
