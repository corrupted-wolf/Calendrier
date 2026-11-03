<?php

namespace Tests\Feature;

use App\Models\Evenement;
use App\Models\Participant;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CalendrierTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_liste_affiche_les_evenements(): void
    {
        $createur = $this->creerUtilisateur();
        Evenement::create([
            'titre' => 'Réunion de test',
            'description' => 'Description du test',
            'lieu' => 'Salle A',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ]);

        $this->get('/liste')
            ->assertOk()
            ->assertSee('Réunion de test')
            ->assertSee('Salle A');
    }

    public function test_ancienne_page_recits_redirige_vers_sa_vue_blade(): void
    {
        $this->get('/recit.php')->assertRedirect('/recits');

        $this->get('/recits')
            ->assertOk()
            ->assertSee('Récits utilisateurs');
    }

    public function test_un_utilisateur_existant_peut_se_connecter(): void
    {
        $this->creerUtilisateur();

        $this->post('/authentifier', [
            'identifiant' => 'testeur',
            'mot_de_passe' => 'mot-de-passe-test',
        ])->assertRedirect('/liste');

        $this->assertAuthenticated();
    }

    public function test_un_compte_peut_etre_cree_avec_un_mot_de_passe_hache(): void
    {
        $this->post('/inscription', [
            'nom' => 'Nouvelle personne',
            'identifiant' => 'nouveau_compte',
            'mot_de_passe' => 'mot-de-passe-test',
            'mot_de_passe_confirmation' => 'mot-de-passe-test',
        ])->assertRedirect('/liste');

        $utilisateur = Utilisateur::where('nomUtilisateur', 'nouveau_compte')->firstOrFail();

        $this->assertAuthenticatedAs($utilisateur);
        $this->assertTrue(Hash::check('mot-de-passe-test', $utilisateur->password));
    }

    public function test_un_identifiant_invalide_ne_permet_pas_la_connexion(): void
    {
        $this->from('/connexion')
            ->post('/authentifier', [
                'identifiant' => 'inconnu',
                'mot_de_passe' => 'incorrect',
            ])
            ->assertRedirect('/connexion')
            ->assertSessionHasErrors('identifiant');

        $this->assertGuest();
    }

    public function test_le_detail_d_un_evenement_affiche_ses_participants(): void
    {
        $createur = $this->creerUtilisateur();
        $evenement = Evenement::create([
            'titre' => 'Événement avec participant',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ]);
        $participant = Participant::create(['username' => 'Alex Martin']);
        $evenement->participants()->attach($participant->idParticipant);

        $this->get('/ressource/'.$evenement->idEvenement)
            ->assertOk()
            ->assertSee('Événement avec participant')
            ->assertSee('Alex Martin');
    }

    public function test_un_utilisateur_qui_a_cree_un_evenement_ne_peut_pas_etre_supprime(): void
    {
        $createur = $this->creerUtilisateur();
        Evenement::create([
            'titre' => 'Événement conservé',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ]);

        $this->post('/utilisateur-supprimer', ['id' => $createur->idUtilisateur])
            ->assertStatus(409);

        $this->assertDatabaseHas('Utilisateurs', [
            'idUtilisateur' => $createur->idUtilisateur,
        ]);
    }

    private function creerUtilisateur(): Utilisateur
    {
        return Utilisateur::create([
            'nomUtilisateur' => 'testeur',
            'password' => Hash::make('mot-de-passe-test'),
            'nom' => 'Utilisateur test',
            'role' => 'client',
        ]);
    }
}
