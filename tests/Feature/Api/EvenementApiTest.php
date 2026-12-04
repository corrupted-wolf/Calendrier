<?php

namespace Tests\Feature\Api;

use App\Models\Evenement;
use App\Models\Utilisateur;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class EvenementApiTest extends TestCase
{
    use RefreshDatabase;

    // Ces tests couvrent les réponses HTTP ainsi que l'état persistant en base.
    public function test_un_employe_peut_se_connecter_et_obtenir_un_jeton_api(): void
    {
        $employe = $this->creerUtilisateur('employe', 'employe_api');

        $reponse = $this->postJson('/api/login', [
            'identifiant' => 'employe_api',
            'mot_de_passe' => 'mot-de-passe-test',
        ])->assertOk()
            ->assertJsonStructure(['token']);

        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id' => $employe->idUtilisateur,
            'name' => 'api',
        ]);
        $this->assertNotEmpty($reponse->json('token'));
    }

    public function test_des_identifiants_invalides_ne_delivrent_pas_de_jeton(): void
    {
        $this->creerUtilisateur('employe', 'employe_connexion_api');

        $this->postJson('/api/login', [
            'identifiant' => 'employe_connexion_api',
            'mot_de_passe' => 'mauvais-mot-de-passe',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('identifiant');

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_la_connexion_api_limite_les_tentatives_abusives(): void
    {
        foreach (range(1, 6) as $tentative) {
            $this->postJson('/api/login', [
                'identifiant' => 'identifiant_inconnu',
                'mot_de_passe' => 'incorrect',
            ])->assertUnprocessable();
        }

        $this->postJson('/api/login', [
            'identifiant' => 'identifiant_inconnu',
            'mot_de_passe' => 'incorrect',
        ])->assertTooManyRequests();

        $this->assertDatabaseCount('personal_access_tokens', 0);
    }

    public function test_la_liste_est_json_paginee_et_le_detail_retourne_404_si_absent(): void
    {
        $createur = $this->creerUtilisateur('employe', 'employe_lecture_api');
        $premier = $this->creerEvenement($createur, 'Atelier API 1');
        $second = $this->creerEvenement($createur, 'Atelier API 2');

        $this->getJson('/api/evenements?per_page=1')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.titre', 'Atelier API 2')
            ->assertJsonStructure(['data', 'links', 'meta'])
            ->assertJsonMissingPath('data.0.creePar')
            ->assertJsonMissingPath('data.0.planFichier');

        $this->getJson("/api/evenements/{$premier->idEvenement}")
            ->assertOk()
            ->assertJsonPath('data.id', $premier->idEvenement)
            ->assertJsonPath('data.titre', 'Atelier API 1')
            ->assertJsonPath('data.createur.identifiant', 'employe_lecture_api');

        $this->getJson('/api/evenements/999999')
            ->assertNotFound();

        $this->assertNotSame($premier->idEvenement, $second->idEvenement);
    }

    public function test_un_employe_cree_un_evenement_avec_son_compte_comme_proprietaire(): void
    {
        $proprietaire = $this->creerUtilisateur('employe', 'employe_createur_api');
        $usurpateur = $this->creerUtilisateur('administrateur', 'admin_usurpe_api');

        // Les champs envoyés pour usurper le propriétaire ou le chemin interne sont ignorés.
        $this->avecJeton($proprietaire)
            ->postJson('/api/evenements', [
                ...$this->donneesEvenement('Création API'),
                'creePar' => $usurpateur->idUtilisateur,
                'planFichier' => 'chemin-interne-interdit.txt',
            ])
            ->assertCreated()
            ->assertJsonPath('data.titre', 'Création API')
            ->assertJsonPath('data.createur.id', $proprietaire->idUtilisateur);

        $this->assertDatabaseHas('Evenements', [
            'titre' => 'Création API',
            'creePar' => $proprietaire->idUtilisateur,
            'planFichier' => null,
        ]);
    }

    public function test_une_ecriture_sans_jeton_est_refusee_sans_creer_de_donnee(): void
    {
        // Vérifie le refus HTTP et l'absence de changement en base.
        $this->postJson('/api/evenements', $this->donneesEvenement('Sans jeton'))
            ->assertUnauthorized();

        $this->assertDatabaseCount('Evenements', 0);
    }

    public function test_un_client_ne_peut_pas_creer_et_un_non_proprietaire_ne_peut_pas_modifier_ou_supprimer(): void
    {
        $client = $this->creerUtilisateur('client', 'client_api');
        $proprietaire = $this->creerUtilisateur('employe', 'employe_proprietaire_api');
        $evenement = $this->creerEvenement($proprietaire, 'Événement protégé');
        $jetonClient = $this->avecJeton($client);

        $jetonClient->postJson('/api/evenements', $this->donneesEvenement('Création refusée'))
            ->assertForbidden();

        $jetonClient->putJson("/api/evenements/{$evenement->idEvenement}", $this->donneesEvenement('Modification refusée'))
            ->assertForbidden();

        $jetonClient->deleteJson("/api/evenements/{$evenement->idEvenement}")
            ->assertForbidden();

        $this->assertDatabaseHas('Evenements', [
            'idEvenement' => $evenement->idEvenement,
            'titre' => 'Événement protégé',
            'creePar' => $proprietaire->idUtilisateur,
        ]);
        $this->assertDatabaseCount('Evenements', 1);
    }

    public function test_le_proprietaire_peut_modifier_et_supprimer_son_evenement(): void
    {
        $proprietaire = $this->creerUtilisateur('employe', 'employe_crud_api');
        $evenement = $this->creerEvenement($proprietaire, 'Titre avant');
        $api = $this->avecJeton($proprietaire);

        $api->putJson("/api/evenements/{$evenement->idEvenement}", $this->donneesEvenement('Titre après'))
            ->assertOk()
            ->assertJsonPath('data.titre', 'Titre après')
            ->assertJsonPath('data.createur.id', $proprietaire->idUtilisateur);

        $this->assertDatabaseHas('Evenements', [
            'idEvenement' => $evenement->idEvenement,
            'titre' => 'Titre après',
            'creePar' => $proprietaire->idUtilisateur,
        ]);

        $api->deleteJson("/api/evenements/{$evenement->idEvenement}")
            ->assertNoContent();

        $this->assertDatabaseMissing('Evenements', [
            'idEvenement' => $evenement->idEvenement,
        ]);
    }

    public function test_une_modification_invalide_est_refusee_sans_alterer_evenement(): void
    {
        $proprietaire = $this->creerUtilisateur('employe', 'employe_validation_api');
        $evenement = $this->creerEvenement($proprietaire, 'Événement intact');

        // Une fin avant le début doit être refusée sans enregistrer le nouveau titre.
        $this->avecJeton($proprietaire)
            ->putJson("/api/evenements/{$evenement->idEvenement}", [
                ...$this->donneesEvenement('Titre invalide'),
                'dateFin' => '2026-11-10 08:00:00',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('dateFin');

        $this->assertDatabaseHas('Evenements', [
            'idEvenement' => $evenement->idEvenement,
            'titre' => 'Événement intact',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
        ]);
    }

    public function test_une_ecriture_sur_un_evenement_absent_retourne_404(): void
    {
        $proprietaire = $this->creerUtilisateur('employe', 'employe_absent_api');
        $api = $this->avecJeton($proprietaire);

        $api->putJson('/api/evenements/999999', $this->donneesEvenement('Événement absent'))
            ->assertNotFound();

        $api->deleteJson('/api/evenements/999999')
            ->assertNotFound();

        $this->assertDatabaseCount('Evenements', 0);
    }

    public function test_un_jeton_peut_etre_revoque_et_ne_permet_plus_decriture(): void
    {
        $proprietaire = $this->creerUtilisateur('employe', 'employe_logout_api');
        $evenement = $this->creerEvenement($proprietaire, 'Événement après déconnexion');
        $token = $proprietaire->createToken('api')->plainTextToken;

        $this->withToken($token)->postJson('/api/logout')
            ->assertNoContent();

        Auth::forgetGuards();
        $this->withToken($token)
            ->deleteJson("/api/evenements/{$evenement->idEvenement}")
            ->assertUnauthorized();

        $this->assertDatabaseHas('Evenements', [
            'idEvenement' => $evenement->idEvenement,
            'titre' => 'Événement après déconnexion',
        ]);
    }

    private function avecJeton(Utilisateur $utilisateur): static
    {
        // Chaque requête protégée utilise le format Bearer attendu par Sanctum.
        return $this->withToken($utilisateur->createToken('api')->plainTextToken);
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

    private function creerEvenement(Utilisateur $createur, string $titre): Evenement
    {
        return Evenement::create([
            'titre' => $titre,
            'description' => 'Description de test.',
            'lieu' => 'Salle API',
            'dateDebut' => '2026-11-10 09:00:00',
            'dateFin' => '2026-11-10 10:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ]);
    }

    private function donneesEvenement(string $titre): array
    {
        return [
            'titre' => $titre,
            'description' => 'Description API.',
            'lieu' => 'Salle API',
            'dateDebut' => '2026-11-10 09:00:00',
            'dateFin' => '2026-11-10 10:00:00',
            'statut' => 'planifie',
        ];
    }
}
