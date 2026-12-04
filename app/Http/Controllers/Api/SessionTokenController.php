<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class SessionTokenController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'identifiant' => ['required', 'string', 'max:50'],
            'mot_de_passe' => ['required', 'string', 'max:255'],
        ]);

        // Vérifie les identifiants sans ouvrir une session web persistante.
        if (! Auth::once([
            'nomUtilisateur' => $credentials['identifiant'],
            'password' => $credentials['mot_de_passe'],
        ])) {
            throw ValidationException::withMessages([
                'identifiant' => 'Identifiants invalides.',
            ]);
        }

        // Le jeton retourné au client expire après une journée.
        $token = $request->user()->createToken('api', ['*'], now()->addDay());

        return response()->json(['token' => $token->plainTextToken]);
    }

    public function destroy(Request $request): Response
    {
        // Seul un jeton Sanctum personnel peut être révoqué ici.
        $token = $request->user()->currentAccessToken();
        abort_unless($token instanceof PersonalAccessToken, 403);

        $token->delete();

        return response()->noContent();
    }
}
