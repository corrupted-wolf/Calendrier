<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnregistrerEvenementApiRequest;
use App\Http\Resources\EvenementResource;
use App\Models\Evenement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Gate;

class EvenementController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        // La taille de page est plafonnée afin de limiter le coût des listes.
        $donnees = $request->validate([
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:50'],
        ]);

        $evenements = Evenement::query()
            ->with('createur:idUtilisateur,nomUtilisateur')
            ->orderByDesc('dateDebut')
            ->orderByDesc('idEvenement')
            ->paginate($donnees['per_page'] ?? 10);

        return EvenementResource::collection($evenements);
    }

    public function show(Evenement $evenement): EvenementResource
    {
        return new EvenementResource($evenement->load('createur:idUtilisateur,nomUtilisateur'));
    }

    public function store(EnregistrerEvenementApiRequest $request): JsonResponse
    {
        // Le propriétaire vient de la session Sanctum, jamais du corps de la requête.
        $evenement = Evenement::create([
            ...$request->validated(),
            'creePar' => $request->user()->idUtilisateur,
        ]);

        return (new EvenementResource($evenement->load('createur:idUtilisateur,nomUtilisateur')))
            ->response()
            ->setStatusCode(201);
    }

    public function update(EnregistrerEvenementApiRequest $request, Evenement $evenement): EvenementResource
    {
        // La FormRequest vérifie à la fois les données et le droit de modifier l'événement.
        $evenement->update($request->validated());

        return new EvenementResource($evenement->load('createur:idUtilisateur,nomUtilisateur'));
    }

    public function destroy(Evenement $evenement): Response
    {
        // La policy n'autorise la suppression qu'au propriétaire de l'événement.
        Gate::authorize('delete', $evenement);
        $evenement->delete();

        return response()->noContent();
    }
}
