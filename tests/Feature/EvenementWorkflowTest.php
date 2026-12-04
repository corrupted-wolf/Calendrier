<?php

namespace Tests\Feature;

use App\Models\Evenement;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EvenementWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_employe_peut_creer_un_evenement(): void
    {
        // Préparer
        $employe = $this->creerUtilisateur('employe', 'employe_createur');

        // Agir
        $reponse = $this->actingAs($employe)->post(route('evenements.store'), [
            'titre' => 'Atelier de programmation',
            'description' => 'Une activité de test.',
            'lieu' => 'Salle A',
            'dateDebut' => '2026-11-10 09:00',
            'statut' => 'planifie',
        ]);

        // Vérifier
        $evenement = Evenement::firstOrFail();
        $reponse->assertRedirect(route('evenements.show', $evenement->idEvenement));
        $this->assertDatabaseHas('Evenements', [
            'idEvenement' => $evenement->idEvenement,
            'titre' => 'Atelier de programmation',
            'creePar' => $employe->idUtilisateur,
        ]);
    }

    public function test_un_titre_vide_est_refuse_sans_creer_evenement(): void
    {
        // Préparer
        $employe = $this->creerUtilisateur('employe', 'employe_validation');

        // Agir
        $this->actingAs($employe)
            ->post(route('evenements.store'), [
                'titre' => '',
                'dateDebut' => '2026-11-10 09:00',
                'statut' => 'planifie',
            ])
            ->assertSessionHasErrors('titre');

        // Vérifier
        $this->assertDatabaseCount('Evenements', 0);
    }

    public function test_un_visiteur_ne_peut_pas_creer_un_evenement(): void
    {
        // Agir
        $this->post(route('evenements.store'), [
            'titre' => 'Événement interdit',
            'dateDebut' => '2026-11-10 09:00',
            'statut' => 'planifie',
        ])->assertRedirect(route('connexion'));

        // Vérifier
        $this->assertDatabaseCount('Evenements', 0);
    }

    public function test_un_client_ne_peut_pas_modifier_un_evenement(): void
    {
        // Préparer
        $employe = $this->creerUtilisateur('employe', 'employe_proprietaire');
        $client = $this->creerUtilisateur('client', 'client_sans_droit');
        $evenement = Evenement::create([
            'titre' => 'Atelier original',
            'description' => 'Description originale.',
            'lieu' => 'Salle A',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $employe->idUtilisateur,
        ]);

        // Agir
        $this->actingAs($client)
            ->put(route('evenements.update', $evenement->idEvenement), [
                'titre' => 'Modification interdite',
                'description' => 'Tentative de modification.',
                'lieu' => 'Salle B',
                'dateDebut' => '2026-11-10 09:00',
                'statut' => 'planifie',
            ])
            ->assertForbidden();

        // Vérifier
        $this->assertDatabaseHas('Evenements', [
            'idEvenement' => $evenement->idEvenement,
            'titre' => 'Atelier original',
            'description' => 'Description originale.',
            'lieu' => 'Salle A',
            'creePar' => $employe->idUtilisateur,
        ]);
    }

    private function creerUtilisateur(string $role, string $nomUtilisateur): Utilisateur
    {
        return Utilisateur::create([
            'nomUtilisateur' => $nomUtilisateur,
            'password' => Hash::make('mot-de-passe-test'),
            'nom' => 'Utilisateur test',
            'role' => $role,
        ]);
    }
}
