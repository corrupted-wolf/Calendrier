<?php

namespace App\Http\Controllers;

use App\Models\Evenement;
use App\Models\Participant;
use App\Models\Utilisateur;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class EvenementController extends Controller
{
    public function index(Request $request): View
    {
        $donnees = $request->validate([
            'terme' => ['sometimes', 'required', 'string', 'min:2', 'max:50'],
        ]);
        $requete = Evenement::query();

        if (isset($donnees['terme'])) {
            $this->filtrerParTerme($requete, $donnees['terme']);
        }

        $evenements = $requete
            ->orderByDesc('dateDebut')
            ->orderByDesc('idEvenement')
            ->get();

        return view('evenements.index', compact('evenements'));
    }

    public function rechercher(Request $request): JsonResponse
    {
        $donnees = $request->validate([
            'terme' => ['required', 'string', 'min:2', 'max:50'],
        ]);

        $requete = Evenement::query();
        $this->filtrerParTerme($requete, $donnees['terme']);
        $evenements = $requete
            ->orderByDesc('dateDebut')
            ->orderByDesc('idEvenement')
            ->limit(8)
            ->get();

        return response()->json($evenements->map(fn (Evenement $evenement): array => [
            'titre' => $evenement->titre,
            'lieu' => $evenement->lieu,
            'dateDebut' => $evenement->dateDebut->format('Y-m-d H:i'),
            'url' => route('evenements.show', $evenement->idEvenement),
        ])->values());
    }

    public function show(int $id): View
    {
        $evenement = Evenement::with('participants.utilisateur')->findOrFail($id);

        return view('evenements.show', compact('evenement'));
    }

    public function create(): View
    {
        return view('evenements.formulaire', [
            'evenement' => new Evenement,
            'action' => route('evenements.store'),
            'methode' => 'POST',
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $donnees = $this->validerEvenement($request);
        $fichier = $donnees['plan'] ?? null;
        unset($donnees['plan']);

        if ($fichier !== null) {
            $donnees['planFichier'] = $this->stockerPlan($fichier);
        }

        try {
            $evenement = DB::transaction(fn (): Evenement => Evenement::create([
                ...$donnees,
                'creePar' => $request->user()->idUtilisateur,
            ]));
        } catch (Throwable $exception) {
            if (isset($donnees['planFichier'])) {
                $this->supprimerFichier($donnees['planFichier']);
            }

            throw $exception;
        }

        return redirect()
            ->route('evenements.show', $evenement->idEvenement)
            ->with('status', __('ui.events.created'));
    }

    public function edit(int $id): View
    {
        return view('evenements.formulaire', [
            'evenement' => Evenement::findOrFail($id),
            'action' => route('evenements.update', $id),
            'methode' => 'PUT',
        ]);
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $evenement = Evenement::findOrFail($id);
        $donnees = $this->validerEvenement($request);
        $fichier = $donnees['plan'] ?? null;
        unset($donnees['plan']);
        $ancienPlan = $evenement->planFichier;
        $nouveauPlan = $fichier !== null ? $this->stockerPlan($fichier) : null;

        if ($nouveauPlan !== null) {
            $donnees['planFichier'] = $nouveauPlan;
        }

        try {
            DB::transaction(function () use ($evenement, $donnees): void {
                $evenementVerrouille = Evenement::query()
                    ->lockForUpdate()
                    ->findOrFail($evenement->idEvenement);
                $evenementVerrouille->fill($donnees);
                $evenementVerrouille->save();
            });
        } catch (Throwable $exception) {
            if ($nouveauPlan !== null) {
                $this->supprimerFichier($nouveauPlan);
            }

            throw $exception;
        }

        if ($nouveauPlan !== null && $ancienPlan !== null) {
            $this->supprimerFichier($ancienPlan);
        }

        return redirect()
            ->route('evenements.show', $id)
            ->with('status', __('ui.events.updated'));
    }

    public function telechargerPlan(int $id): StreamedResponse
    {
        $evenement = Evenement::findOrFail($id);
        abort_if($evenement->planFichier === null, 404);
        abort_unless(Storage::disk('public')->exists($evenement->planFichier), 404);

        return Storage::disk('public')->download(
            $evenement->planFichier,
            "resume-evenement-{$evenement->idEvenement}.txt"
        );
    }

    public function supprimerPlan(int $id): RedirectResponse
    {
        $evenement = Evenement::findOrFail($id);
        $ancienPlan = $evenement->planFichier;

        abort_if($ancienPlan === null, 404);

        DB::transaction(function () use ($evenement): void {
            $evenementVerrouille = Evenement::query()
                ->lockForUpdate()
                ->findOrFail($evenement->idEvenement);
            $evenementVerrouille->planFichier = null;
            $evenementVerrouille->save();
        });

        $this->supprimerFichier($ancienPlan);

        return redirect()
            ->route('evenements.edit', $id)
            ->with('status', __('ui.events.plan_deleted'));
    }

    public function ajouterParticipants(int $id): View
    {
        $evenement = Evenement::findOrFail($id);
        $utilisateurs = Utilisateur::query()
            ->orderBy('role')
            ->orderBy('nomUtilisateur')
            ->paginate(20);
        $participantsAssocies = $evenement->participants()
            ->whereNotNull('Participants.idUtilisateur')
            ->pluck('Participants.idUtilisateur');

        return view('evenements.participants', compact('evenement', 'utilisateurs', 'participantsAssocies'));
    }

    public function inscrireParticipant(Request $request, int $id): RedirectResponse
    {
        $donnees = $request->validate([
            'idUtilisateur' => ['required', 'integer', 'min:1', 'exists:Utilisateurs,idUtilisateur'],
        ]);

        DB::transaction(function () use ($id, $donnees): void {
            $evenement = Evenement::query()->lockForUpdate()->findOrFail($id);
            $utilisateur = Utilisateur::query()
                ->lockForUpdate()
                ->findOrFail($donnees['idUtilisateur']);
            $participant = Participant::firstOrCreate(
                ['idUtilisateur' => $utilisateur->idUtilisateur],
                [
                    'username' => $utilisateur->nomAffiche(),
                    'email' => $utilisateur->email,
                    'telephone' => $utilisateur->telephone,
                ]
            );

            $evenement->participants()->syncWithoutDetaching([$participant->idParticipant]);
        });

        return redirect()
            ->route('evenements.show', $id)
            ->with('status', __('ui.participants.added'));
    }

    public function retirerParticipant(int $id, int $idUtilisateur): RedirectResponse
    {
        DB::transaction(function () use ($id, $idUtilisateur): void {
            $evenement = Evenement::query()->lockForUpdate()->findOrFail($id);
            $utilisateur = Utilisateur::findOrFail($idUtilisateur);
            $participant = $utilisateur->participants()->first();

            if ($participant !== null) {
                $evenement->participants()->detach($participant->idParticipant);
            }
        });

        return redirect()
            ->route('evenements.show', $id)
            ->with('status', __('ui.participants.removed'));
    }

    private function filtrerParTerme(Builder $requete, string $terme): void
    {
        $requete->where(function (Builder $requete) use ($terme): void {
            $requete->where('titre', 'like', "%{$terme}%")
                ->orWhere('description', 'like', "%{$terme}%")
                ->orWhere('lieu', 'like', "%{$terme}%");
        });
    }

    private function validerEvenement(Request $request): array
    {
        return $request->validate([
            'titre' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
            'lieu' => ['nullable', 'string', 'max:100'],
            'dateDebut' => ['required', 'date'],
            'dateFin' => ['nullable', 'date', 'after_or_equal:dateDebut'],
            'statut' => ['required', Rule::in(['planifie', 'en_cours', 'termine', 'annule'])],
            'plan' => ['nullable', 'file', 'mimes:txt', 'max:1024'],
        ]);
    }

    private function stockerPlan(UploadedFile $fichier): string
    {
        $chemin = $fichier->storePublicly('plans-evenements', 'public');

        if ($chemin === false) {
            throw new RuntimeException('Le résumé de l’événement n’a pas pu être enregistré.');
        }

        return $chemin;
    }

    private function supprimerFichier(string $chemin): void
    {
        if (! Storage::disk('public')->delete($chemin)) {
            throw new RuntimeException('Le fichier du résumé n’a pas pu être supprimé.');
        }
    }
}
