<?php

namespace Tests\Feature;

use App\Models\Evenement;
use App\Models\Participant;
use App\Models\Utilisateur;
use Database\Seeders\DemoCalendrierSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CalendrierTest extends TestCase
{
    use RefreshDatabase;

    // Les tests utilisent une base mémoire réinitialisée pour chaque scénario.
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
            ->assertSee('Planifié')
            ->assertSee('Salle A');
    }

    public function test_un_evenement_inexistant_retourne_404(): void
    {
        $this->get(route('evenements.show', 999))
            ->assertNotFound();

        $this->get(route('evenements.plan.download', 999))
            ->assertNotFound();
    }

    public function test_un_utilisateur_connecte_peut_consulter_son_compte(): void
    {
        $utilisateur = Utilisateur::create([
            'nomUtilisateur' => 'compte_personnel',
            'password' => Hash::make('mot-de-passe-test'),
            'prenom' => 'Camille',
            'nom' => 'Roy',
            'email' => 'camille@example.test',
            'telephone' => '555-0188',
            'role' => 'client',
        ]);

        $this->actingAs($utilisateur)
            ->get(route('compte.compte'))
            ->assertOk()
            ->assertSeeInOrder(['Identifiant', 'compte_personnel', 'Nom', 'Roy', 'Courriel', 'camille@example.test'])
            ->assertDontSee('Camille')
            ->assertDontSee('555-0188')
            ->assertDontSee('Téléphone');
    }

    public function test_la_navigation_connectee_affiche_le_theme_et_les_actions_du_compte(): void
    {
        $utilisateur = $this->creerUtilisateur('client', 'client_navigation');

        $this->actingAs($utilisateur)
            ->get(route('evenements.index'))
            ->assertOk()
            ->assertSee('id="theme-toggle"', false)
            ->assertSee('class="account-actions"', false)
            ->assertSee('Utilisateur test')
            ->assertSee(__('ui.app.logout'));
    }

    public function test_un_client_inscrit_avec_un_courriel_le_conserve_dans_son_compte(): void
    {
        $reponse = $this->post(route('inscription.store'), [
            'nom' => 'Camille Roy',
            'identifiant' => 'camille_roy',
            'courriel' => 'camille@example.test',
            'mot_de_passe' => 'mot-de-passe-test',
            'mot_de_passe_confirmation' => 'mot-de-passe-test',
        ]);

        $reponse->assertRedirect(route('evenements.index'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('Utilisateurs', [
            'nomUtilisateur' => 'camille_roy',
            'nom' => 'Camille Roy',
            'email' => 'camille@example.test',
            'role' => 'client',
        ]);

        $this->get(route('compte.compte'))
            ->assertOk()
            ->assertSee('camille@example.test');
    }

    public function test_le_compte_n_affiche_pas_une_ligne_courriel_sans_adresse(): void
    {
        $utilisateur = Utilisateur::create([
            'nomUtilisateur' => 'compte_sans_courriel',
            'password' => Hash::make('mot-de-passe-test'),
            'prenom' => 'Alex',
            'nom' => 'Martin',
            'role' => 'client',
        ]);

        $this->actingAs($utilisateur)
            ->get(route('compte.compte'))
            ->assertOk()
            ->assertSeeInOrder(['Identifiant', 'compte_sans_courriel', 'Nom', 'Martin'])
            ->assertDontSee('Alex')
            ->assertDontSee('Courriel')
            ->assertDontSee('Téléphone');
    }

    public function test_un_visiteur_non_connecte_ne_peut_pas_consulter_un_compte(): void
    {
        $this->get(route('compte.compte'))
            ->assertRedirect(route('connexion'));
    }

    public function test_la_langue_est_traduite_et_conservee_en_session(): void
    {
        $createur = $this->creerUtilisateur();
        Evenement::create([
            'titre' => 'Contenu saisi en français',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ]);

        $this->from('/liste')
            ->post(route('locale.update'), ['locale' => 'en'])
            ->assertRedirect('/liste')
            ->assertSessionHas('locale', 'en');

        $this->get('/liste')
            ->assertOk()
            ->assertSee('<html lang="en"', false)
            ->assertSee('Search events')
            ->assertSee('Search')
            ->assertSee('Contenu saisi en français');

        $this->from('/liste')
            ->post(route('locale.update'), ['locale' => 'fr'])
            ->assertRedirect('/liste')
            ->assertSessionHas('locale', 'fr');

        $this->get('/liste')
            ->assertOk()
            ->assertSee('<html lang="fr"', false)
            ->assertSee('Rechercher un événement');
    }

    public function test_les_fichiers_de_traduction_partagent_les_memes_cles(): void
    {
        $francais = require lang_path('fr/ui.php');
        $anglais = require lang_path('en/ui.php');

        $aplatir = function (array $traductions, string $prefixe = '') use (&$aplatir): array {
            $cles = [];

            foreach ($traductions as $cle => $valeur) {
                $nom = $prefixe === '' ? $cle : "{$prefixe}.{$cle}";
                $cles = array_merge(
                    $cles,
                    is_array($valeur) ? $aplatir($valeur, $nom) : [$nom]
                );
            }

            sort($cles);

            return $cles;
        };

        $this->assertSame($aplatir($francais), $aplatir($anglais));
    }

    public function test_la_recherche_json_valide_le_terme_et_limite_les_resultats_a_huit(): void
    {
        $createur = $this->creerUtilisateur();

        for ($numero = 1; $numero <= 9; $numero++) {
            Evenement::create([
                'titre' => "Atelier de recherche {$numero}",
                'lieu' => 'Salle de recherche',
                'dateDebut' => '2026-11-10 09:00:00',
                'statut' => 'planifie',
                'creePar' => $createur->idUtilisateur,
            ]);
        }

        $this->getJson(route('evenements.search', ['terme' => 'recherche']))
            ->assertOk()
            ->assertJsonCount(8)
            ->assertJsonPath('0.titre', 'Atelier de recherche 9')
            ->assertJsonPath('0.url', route('evenements.show', 9));

        $this->getJson(route('evenements.search', ['terme' => 'x']))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('terme');

        $this->getJson(route('evenements.search', ['terme' => str_repeat('a', 51)]))
            ->assertUnprocessable()
            ->assertJsonValidationErrors('terme');
    }

    public function test_la_liste_et_sa_recherche_restent_utilisables_sans_javascript(): void
    {
        $createur = $this->creerUtilisateur();
        Evenement::create([
            'titre' => 'Atelier côté serveur',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ]);
        Evenement::create([
            'titre' => 'Réunion sans correspondance',
            'dateDebut' => '2026-11-11 09:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ]);

        $this->get('/liste')
            ->assertOk()
            ->assertSee('action="'.route('evenements.index').'"', false)
            ->assertSee(route('evenements.show', 1))
            ->assertSee('Atelier côté serveur')
            ->assertSee('Réunion sans correspondance');

        $this->get('/liste?terme=Atelier')
            ->assertOk()
            ->assertSee('Atelier côté serveur')
            ->assertDontSee('Réunion sans correspondance');
    }

    public function test_la_recherche_json_retourne_une_liste_vide_sans_correspondance(): void
    {
        $this->getJson(route('evenements.search', ['terme' => 'inexistant']))
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_un_employe_peut_televerser_et_telecharger_un_resume(): void
    {
        Storage::fake('public');
        $employe = $this->creerUtilisateur('employe', 'employe_test');

        $this->actingAs($employe)
            ->get(route('evenements.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false);

        $this->post(route('evenements.store'), [
            'titre' => 'Événement avec résumé',
            'description' => 'Description conservée.',
            'lieu' => 'Salle A',
            'dateDebut' => '2026-11-10T09:00',
            'dateFin' => null,
            'statut' => 'planifie',
            'plan' => UploadedFile::fake()->createWithContent('plan.txt', 'Voici le plan initial.'),
        ])->assertRedirect();

        $evenement = Evenement::firstOrFail();
        Storage::disk('public')->assertExists($evenement->planFichier);

        $this->get(route('evenements.show', $evenement->idEvenement))
            ->assertOk()
            ->assertSee(__('ui.events.download_plan'));

        $this->get(route('evenements.plan.download', $evenement->idEvenement))
            ->assertOk()
            ->assertDownload("resume-evenement-{$evenement->idEvenement}.txt");
    }

    public function test_le_disque_de_televersement_configure_est_utilise(): void
    {
        config(['filesystems.uploads' => 's3']);
        Storage::fake('s3');
        $employe = $this->creerUtilisateur('employe', 'employe_disque_s3');

        $this->actingAs($employe)
            ->post(route('evenements.store'), [
                'titre' => 'Résumé stocké sur le disque configuré',
                'dateDebut' => '2026-11-10T09:00',
                'statut' => 'planifie',
                'plan' => UploadedFile::fake()->createWithContent('plan.txt', 'Contenu persistant.'),
            ])
            ->assertRedirect();

        $evenement = Evenement::firstOrFail();
        Storage::disk('s3')->assertExists($evenement->planFichier);

        $this->get(route('evenements.plan.download', $evenement->idEvenement))
            ->assertOk()
            ->assertDownload("resume-evenement-{$evenement->idEvenement}.txt");
    }

    public function test_modifier_un_evenement_sans_nouveau_resume_conserve_le_fichier(): void
    {
        Storage::fake('public');
        $employe = $this->creerUtilisateur('employe', 'employe_resume_conserve');
        $evenement = $this->creerEvenementAvecResume($employe);

        $this->actingAs($employe)
            ->get(route('evenements.edit', $evenement->idEvenement))
            ->assertOk()
            ->assertSee($evenement->titre)
            ->assertSee(__('ui.events.delete_plan'))
            ->assertSee('id="formulaire-suppression-plan"', false)
            ->assertSee('form="formulaire-suppression-plan"', false);

        $this->put(route('evenements.update', $evenement->idEvenement), [
            'titre' => 'Événement modifié',
            'description' => 'Description modifiée.',
            'lieu' => 'Salle B',
            'dateDebut' => '2026-11-10T10:00',
            'dateFin' => null,
            'statut' => 'en_cours',
        ])->assertRedirect(route('evenements.show', $evenement->idEvenement));

        $evenement->refresh();
        $this->assertSame('plans-evenements/plan.txt', $evenement->planFichier);
        Storage::disk('public')->assertExists($evenement->planFichier);
    }

    public function test_un_employe_peut_remplacer_un_resume(): void
    {
        Storage::fake('public');
        $employe = $this->creerUtilisateur('employe', 'employe_resume_remplace');
        $evenement = $this->creerEvenementAvecResume($employe);
        $ancienPlan = $evenement->planFichier;

        $this->actingAs($employe)
            ->put(route('evenements.update', $evenement->idEvenement), [
                'titre' => 'Événement remplacé',
                'dateDebut' => '2026-11-10T11:00',
                'dateFin' => null,
                'statut' => 'planifie',
                'plan' => UploadedFile::fake()->createWithContent('nouveau-plan.txt', 'Voici le nouveau plan.'),
            ])->assertRedirect(route('evenements.show', $evenement->idEvenement));

        $evenement->refresh();
        $this->assertNotSame($ancienPlan, $evenement->planFichier);
        Storage::disk('public')->assertMissing($ancienPlan);
        Storage::disk('public')->assertExists($evenement->planFichier);
    }

    public function test_un_employe_peut_supprimer_un_resume(): void
    {
        Storage::fake('public');
        $employe = $this->creerUtilisateur('employe', 'employe_resume_supprime');
        $evenement = $this->creerEvenementAvecResume($employe);
        $plan = $evenement->planFichier;

        $this->actingAs($employe)
            ->delete(route('evenements.plan.destroy', $evenement->idEvenement))
            ->assertRedirect(route('evenements.edit', $evenement->idEvenement));

        $evenement->refresh();
        $this->assertNull($evenement->planFichier);
        Storage::disk('public')->assertMissing($plan);
    }

    public function test_une_modification_invalide_est_refusee_sans_alterer_evenement(): void
    {
        $employe = $this->creerUtilisateur('employe', 'employe_validation_evenement');
        $evenement = Evenement::create([
            'titre' => 'Événement conservé',
            'description' => 'Description originale.',
            'lieu' => 'Salle A',
            'dateDebut' => '2026-11-10 09:00:00',
            'dateFin' => '2026-11-10 10:00:00',
            'statut' => 'planifie',
            'creePar' => $employe->idUtilisateur,
        ]);

        $this->actingAs($employe)
            ->put(route('evenements.update', $evenement->idEvenement), [
                'titre' => 'Titre qui ne doit pas être enregistré',
                'description' => 'Nouvelle description.',
                'lieu' => 'Salle B',
                'dateDebut' => '2026-11-10T09:00',
                'dateFin' => '2026-11-10T08:00',
                'statut' => 'en_cours',
            ])
            ->assertSessionHasErrors('dateFin');

        $this->assertDatabaseHas('Evenements', [
            'idEvenement' => $evenement->idEvenement,
            'titre' => 'Événement conservé',
            'description' => 'Description originale.',
            'lieu' => 'Salle A',
            'dateFin' => '2026-11-10 10:00:00',
            'statut' => 'planifie',
        ]);
        $this->assertDatabaseHas('Evenements', ['idEvenement' => $evenement->idEvenement]);
    }

    public function test_les_coordonnees_des_participants_ne_sont_pas_publiques(): void
    {
        $employe = $this->creerUtilisateur('employe', 'employe_test');
        $utilisateur = $this->creerUtilisateur('client', 'client_test');
        $evenement = $this->creerEvenement($employe, ['titre' => 'Événement pour les participants']);
        $participant = Participant::create([
            'idUtilisateur' => $utilisateur->idUtilisateur,
            'username' => 'Nom initial',
            'email' => 'initial@example.test',
            'telephone' => '555-0101',
        ]);
        $evenement->participants()->attach($participant->idParticipant);

        $this->get(route('evenements.show', $evenement->idEvenement))
            ->assertOk()
            ->assertSee('Nom initial')
            ->assertDontSee('initial@example.test')
            ->assertDontSee('555-0101');

        $this->get(route('utilisateurs.show', $utilisateur->idUtilisateur))
            ->assertOk()
            ->assertDontSee('initial@example.test')
            ->assertDontSee('555-0101');

        $this->actingAs($utilisateur)
            ->get(route('evenements.participants.edit', [$evenement->idEvenement, $participant->idParticipant]))
            ->assertForbidden();
    }

    public function test_un_employe_peut_modifier_et_retirer_un_participant_sans_supprimer_son_compte(): void
    {
        $employe = $this->creerUtilisateur('employe', 'employe_gestion_participant');
        $utilisateur = $this->creerUtilisateur('client', 'client_gestion_participant');
        $evenement = $this->creerEvenement($employe);
        $participant = Participant::create([
            'idUtilisateur' => $utilisateur->idUtilisateur,
            'username' => 'Nom initial',
            'email' => 'initial@example.test',
            'telephone' => '555-0101',
        ]);
        $evenement->participants()->attach($participant->idParticipant);

        $this->actingAs($employe)
            ->get(route('evenements.participants.edit', [$evenement->idEvenement, $participant->idParticipant]))
            ->assertOk()
            ->assertSee('initial@example.test');

        $this->put(route('evenements.participants.update', [$evenement->idEvenement, $participant->idParticipant]), [
            'username' => 'Nom modifié',
            'email' => 'modifie@example.test',
            'telephone' => '555-0198',
        ])->assertRedirect(route('evenements.show', $evenement->idEvenement));

        $this->assertDatabaseHas('Participants', [
            'idParticipant' => $participant->idParticipant,
            'username' => 'Nom modifié',
            'email' => 'modifie@example.test',
            'telephone' => '555-0198',
        ]);

        $this->delete(route('evenements.participants.destroy', [
            $evenement->idEvenement,
            $participant->idParticipant,
        ]))->assertRedirect(route('evenements.show', $evenement->idEvenement));

        $this->assertDatabaseHas('Utilisateurs', ['idUtilisateur' => $utilisateur->idUtilisateur]);
        $this->assertDatabaseHas('Participants', ['idParticipant' => $participant->idParticipant]);
        $this->assertDatabaseMissing('ParticipantsEvenements', [
            'idEvenement' => $evenement->idEvenement,
            'idParticipant' => $participant->idParticipant,
        ]);
    }

    public function test_un_employe_peut_inscrire_un_invite_et_eviter_les_doublons(): void
    {
        $employe = $this->creerUtilisateur('employe', 'employe_invite');
        $evenement = $this->creerEvenement($employe);
        $donneesInvite = [
            'username' => 'Invité',
            'email' => 'invite@example.test',
            'telephone' => '555-0111',
        ];

        $this->actingAs($employe)
            ->post(route('evenements.participants.store', $evenement->idEvenement), $donneesInvite)
            ->assertRedirect(route('evenements.show', $evenement->idEvenement))
            ->assertSessionHas('status', __('ui.participants.added'));

        $invite = Participant::where('username', 'Invité')->firstOrFail();
        $this->post(route('evenements.participants.store', $evenement->idEvenement), $donneesInvite)
            ->assertSessionHas('status', __('ui.participants.already_added'));

        $this->assertSame(1, $evenement->participants()->count());
        $this->delete(route('evenements.participants.destroy', [
            $evenement->idEvenement,
            $invite->idParticipant,
        ]))->assertRedirect(route('evenements.show', $evenement->idEvenement));
        $this->assertDatabaseHas('Participants', ['idParticipant' => $invite->idParticipant]);
    }

    public function test_une_modification_de_participant_invalide_ou_non_autorisee_ne_change_rien(): void
    {
        $employe = $this->creerUtilisateur('employe', 'employe_participant_validation');
        $client = $this->creerUtilisateur('client', 'client_participant_refus');
        $evenement = Evenement::create([
            'titre' => 'Événement avec participant',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $employe->idUtilisateur,
        ]);
        $participant = Participant::create([
            'username' => 'Nom initial',
            'email' => 'initial@example.test',
            'telephone' => '555-0101',
        ]);
        $evenement->participants()->attach($participant->idParticipant);

        $this->actingAs($employe)
            ->put(route('evenements.participants.update', [
                $evenement->idEvenement,
                $participant->idParticipant,
            ]), [
                'username' => 'Nom invalide',
                'email' => 'adresse invalide',
                'telephone' => '555-0199',
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseHas('Participants', [
            'idParticipant' => $participant->idParticipant,
            'username' => 'Nom initial',
            'email' => 'initial@example.test',
            'telephone' => '555-0101',
        ]);

        $this->actingAs($client)
            ->put(route('evenements.participants.update', [
                $evenement->idEvenement,
                $participant->idParticipant,
            ]), [
                'username' => 'Modification interdite',
                'email' => 'interdit@example.test',
                'telephone' => '555-0198',
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('Participants', [
            'idParticipant' => $participant->idParticipant,
            'username' => 'Nom initial',
            'email' => 'initial@example.test',
            'telephone' => '555-0101',
        ]);
    }

    public function test_un_employe_peut_supprimer_un_evenement_et_son_resume(): void
    {
        Storage::fake('public');
        $employe = $this->creerUtilisateur('employe', 'employe_test');
        $participant = Participant::create(['username' => 'Participant conservé']);
        $evenement = Evenement::create([
            'titre' => 'Événement à supprimer',
            'dateDebut' => '2027-01-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $employe->idUtilisateur,
            'planFichier' => 'plans-evenements/plan.txt',
        ]);
        $evenement->participants()->attach($participant->idParticipant);
        Storage::disk('public')->put($evenement->planFichier, 'Plan de test');

        $this->actingAs($employe)
            ->get(route('evenements.confirm-delete', $evenement->idEvenement))
            ->assertOk()
            ->assertSee('Événement à supprimer');

        $this->delete(route('evenements.destroy', $evenement->idEvenement))
            ->assertRedirect(route('evenements.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('Evenements', ['idEvenement' => $evenement->idEvenement]);
        $this->assertDatabaseMissing('ParticipantsEvenements', [
            'idEvenement' => $evenement->idEvenement,
            'idParticipant' => $participant->idParticipant,
        ]);
        $this->assertDatabaseHas('Participants', ['idParticipant' => $participant->idParticipant]);
        Storage::disk('public')->assertMissing('plans-evenements/plan.txt');
    }

    public function test_le_resume_refuse_les_fichiers_invalides_et_trop_volumineux(): void
    {
        Storage::fake('public');
        $employe = $this->creerUtilisateur('employe', 'employe_test');

        $this->actingAs($employe)
            ->post(route('evenements.store'), [
                'titre' => 'Fichier invalide',
                'dateDebut' => '2026-11-10T09:00',
                'statut' => 'planifie',
                'plan' => UploadedFile::fake()->createWithContent('document.pdf', 'Ce n’est pas un texte.'),
            ])
            ->assertSessionHasErrors('plan');

        $this->post(route('evenements.store'), [
            'titre' => 'Fichier trop volumineux',
            'dateDebut' => '2026-11-10T09:00',
            'statut' => 'planifie',
            'plan' => UploadedFile::fake()->create('plan.txt', 1025, 'text/plain'),
        ])->assertSessionHasErrors('plan');

        $this->assertDatabaseMissing('Evenements', ['titre' => 'Fichier invalide']);
        $this->assertDatabaseMissing('Evenements', ['titre' => 'Fichier trop volumineux']);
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

    public function test_les_routes_de_connexion_et_inscription_sont_reservees_aux_visiteurs(): void
    {
        $utilisateur = $this->creerUtilisateur();

        $this->actingAs($utilisateur)
            ->get(route('connexion'))
            ->assertRedirect(route('evenements.index'));

        $this->get(route('inscription'))
            ->assertRedirect(route('evenements.index'));

        $this->post(route('authentifier'), [
            'identifiant' => 'inconnu',
            'mot_de_passe' => 'incorrect',
        ])->assertRedirect(route('evenements.index'));

        $this->post(route('inscription.store'), [
            'nom' => 'Compte inattendu',
            'identifiant' => 'compte_inattendu',
            'courriel' => 'inattendu@example.test',
            'mot_de_passe' => 'mot-de-passe-test',
            'mot_de_passe_confirmation' => 'mot-de-passe-test',
        ])->assertRedirect(route('evenements.index'));

        $this->assertAuthenticatedAs($utilisateur);
        $this->assertDatabaseMissing('Utilisateurs', ['nomUtilisateur' => 'compte_inattendu']);
    }

    public function test_un_compte_peut_etre_cree_avec_un_mot_de_passe_hache(): void
    {
        $this->post('/inscription', [
            'nom' => 'Nouvelle personne',
            'identifiant' => 'nouveau_compte',
            'courriel' => 'nouvelle@example.test',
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

    public function test_la_connexion_est_bloquee_apres_trois_tentatives_echouees(): void
    {
        $this->creerUtilisateur('client', 'compte_limite');

        foreach (range(1, 3) as $tentative) {
            $reponse = $this->from('/connexion')->post('/authentifier', [
                'identifiant' => 'compte_limite',
                'mot_de_passe' => 'mauvais-mot-de-passe',
            ]);

            $reponse->assertRedirect('/connexion')
                ->assertSessionHasErrors('identifiant');
        }

        $this->from('/connexion')
            ->post('/authentifier', [
                'identifiant' => 'compte_limite',
                'mot_de_passe' => 'mot-de-passe-test',
            ])
            ->assertRedirect('/connexion')
            ->assertSessionHasErrors('identifiant');

        $this->assertGuest();

        $this->travel(61)->seconds();

        $this->post('/authentifier', [
            'identifiant' => 'compte_limite',
            'mot_de_passe' => 'mot-de-passe-test',
        ])->assertRedirect('/liste');

        $this->assertAuthenticated();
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
        $administrateur = $this->creerUtilisateur('administrateur', 'admin_test');
        $createur = $this->creerUtilisateur();
        Evenement::create([
            'titre' => 'Événement conservé',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ]);

        $this->actingAs($administrateur)
            ->post('/utilisateur-supprimer', ['id' => $createur->idUtilisateur])
            ->assertStatus(409);

        $this->assertDatabaseHas('Utilisateurs', [
            'idUtilisateur' => $createur->idUtilisateur,
        ]);
    }

    public function test_un_administrateur_peut_creer_un_compte_avec_un_mot_de_passe_hache(): void
    {
        $administrateur = $this->creerUtilisateur('administrateur', 'admin_test');
        $motDePasse = 'mot-de-passe-test';

        $this->actingAs($administrateur)
            ->get(route('admin.comptes.index'))
            ->assertOk()
            ->assertSee('Gestion des comptes')
            ->assertSee('Créer un compte');

        $this->post(route('admin.comptes.store'), [
            'nomUtilisateur' => 'compte_a_gerer',
            'password' => $motDePasse,
            'password_confirmation' => $motDePasse,
            'role' => 'client',
        ])->assertRedirect(route('admin.comptes.index'));

        $compte = Utilisateur::where('nomUtilisateur', 'compte_a_gerer')->firstOrFail();
        $this->assertTrue(Hash::check($motDePasse, $compte->password));
    }

    public function test_un_administrateur_peut_modifier_un_compte_sans_changer_son_mot_de_passe(): void
    {
        $administrateur = $this->creerUtilisateur('administrateur', 'admin_modifier');
        $compte = $this->creerUtilisateur('client', 'compte_a_modifier');
        $hachageInitial = $compte->password;

        $this->actingAs($administrateur)
            ->get(route('admin.comptes.edit', $compte->idUtilisateur))
            ->assertOk()
            ->assertSee('compte_a_modifier');

        $this->put(route('admin.comptes.update', $compte->idUtilisateur), [
            'nomUtilisateur' => 'compte_a_modifier',
            'prenom' => 'Après',
            'nom' => 'Modification',
            'email' => 'compte@example.test',
            'telephone' => '555-0199',
            'role' => 'employe',
        ])->assertRedirect(route('admin.comptes.index'));

        $compte->refresh();
        $this->assertSame('Après', $compte->prenom);
        $this->assertSame('employe', $compte->role);
        $this->assertSame($hachageInitial, $compte->password);
    }

    public function test_un_administrateur_peut_supprimer_un_compte(): void
    {
        $administrateur = $this->creerUtilisateur('administrateur', 'admin_supprimer');
        $compte = $this->creerUtilisateur('client', 'compte_a_supprimer');

        $this->actingAs($administrateur)
            ->get(route('admin.comptes.confirm-delete', $compte->idUtilisateur))
            ->assertOk()
            ->assertSee('Cette action est irréversible.');

        $this->delete(route('admin.comptes.destroy', $compte->idUtilisateur))
            ->assertRedirect(route('admin.comptes.index'));

        $this->assertDatabaseMissing('Utilisateurs', ['idUtilisateur' => $compte->idUtilisateur]);
    }

    public function test_un_compte_admin_invalide_est_refuse_sans_creation(): void
    {
        $administrateur = $this->creerUtilisateur('administrateur', 'admin_validation');

        $this->actingAs($administrateur)
            ->post(route('admin.comptes.store'), [
                'nomUtilisateur' => 'compte_invalide',
                'password' => 'mot-de-passe-test',
                'password_confirmation' => 'mot-de-passe-test',
                'email' => 'adresse invalide',
                'role' => 'client',
            ])
            ->assertSessionHasErrors('email');

        $this->assertDatabaseMissing('Utilisateurs', [
            'nomUtilisateur' => 'compte_invalide',
        ]);
    }

    public function test_la_gestion_des_comptes_est_reservee_aux_administrateurs(): void
    {
        $client = $this->creerUtilisateur();

        $this->actingAs($client)
            ->get(route('admin.comptes.index'))
            ->assertForbidden();

        $this->post('/utilisateur-ajouter', [
            'nomUtilisateur' => 'compte_interdit',
            'password' => 'mot-de-passe-test',
            'role' => 'administrateur',
        ])->assertForbidden();

        $this->assertDatabaseMissing('Utilisateurs', ['nomUtilisateur' => 'compte_interdit']);
    }

    public function test_un_administrateur_ne_peut_pas_modifier_ou_supprimer_son_propre_compte(): void
    {
        $administrateur = $this->creerUtilisateur('administrateur', 'admin_test');

        $this->actingAs($administrateur)
            ->get(route('admin.comptes.edit', $administrateur->idUtilisateur))
            ->assertForbidden();

        $this->get(route('admin.comptes.confirm-delete', $administrateur->idUtilisateur))
            ->assertForbidden();

        $this->put(route('admin.comptes.update', $administrateur->idUtilisateur), [])
            ->assertForbidden();

        $this->delete(route('admin.comptes.destroy', $administrateur->idUtilisateur))
            ->assertForbidden();

        $this->get(route('utilisateurs.confirm-delete', $administrateur->idUtilisateur))
            ->assertForbidden();

        $this->post(route('utilisateurs.destroy'), ['id' => $administrateur->idUtilisateur])
            ->assertForbidden();

        $this->assertDatabaseHas('Utilisateurs', [
            'idUtilisateur' => $administrateur->idUtilisateur,
            'role' => 'administrateur',
        ]);
    }

    public function test_le_seeder_attribue_le_role_admin_sans_remplacer_son_mot_de_passe(): void
    {
        $administrateur = $this->creerUtilisateur('client', 'admin');
        $hachageInitial = $administrateur->password;
        $evenement = Evenement::create([
            'titre' => 'Événement avant seeder',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $administrateur->idUtilisateur,
        ]);
        $ancienParticipant = Participant::create(['username' => 'Alex Martin']);
        $evenement->participants()->attach($ancienParticipant->idParticipant);

        $this->seed(DemoCalendrierSeeder::class);

        $administrateur->refresh();
        $this->assertSame('administrateur', $administrateur->role);
        $this->assertSame($hachageInitial, $administrateur->password);
        $this->assertDatabaseMissing('Participants', ['idParticipant' => $ancienParticipant->idParticipant]);
        $this->assertDatabaseMissing('ParticipantsEvenements', [
            'idEvenement' => $evenement->idEvenement,
            'idParticipant' => $ancienParticipant->idParticipant,
        ]);

        foreach (['alex_martin', 'camille_roy', 'sam_taylor', 'morgan_lee', 'demo_calendrier'] as $nomUtilisateur) {
            $compte = Utilisateur::where('nomUtilisateur', $nomUtilisateur)->firstOrFail();
            $this->assertNotSame('administrateur', $compte->role);
            $this->assertDatabaseMissing('Participants', ['idUtilisateur' => $compte->idUtilisateur]);
        }

        $this->assertSame(5, Utilisateur::query()
            ->whereIn('nomUtilisateur', [
                'alex_martin',
                'camille_roy',
                'sam_taylor',
                'morgan_lee',
                'demo_calendrier',
            ])
            ->count());
    }

    public function test_un_administrateur_peut_ajouter_et_retirer_un_compte_comme_participant(): void
    {
        $administrateur = $this->creerUtilisateur('administrateur', 'admin_test');
        $utilisateur = $this->creerUtilisateur('employe', 'employe_test');
        $client = $this->creerUtilisateur('client', 'client_test');
        $evenement = Evenement::create([
            'titre' => 'Événement participants',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $administrateur->idUtilisateur,
        ]);

        $this->actingAs($administrateur)
            ->get(route('evenements.participants', $evenement->idEvenement))
            ->assertOk()
            ->assertSee('employe_test')
            ->assertSee('Employé')
            ->assertSee('client_test')
            ->assertSee('Client')
            ->assertSee('Administrateur');

        $this->post(route('evenements.participants.store', $evenement->idEvenement), [
            'idUtilisateur' => $utilisateur->idUtilisateur,
        ])->assertRedirect(route('evenements.show', $evenement->idEvenement));

        $participant = Participant::where('idUtilisateur', $utilisateur->idUtilisateur)->firstOrFail();
        $this->assertDatabaseHas('ParticipantsEvenements', [
            'idEvenement' => $evenement->idEvenement,
            'idParticipant' => $participant->idParticipant,
        ]);

        $this->post(route('evenements.participants.store', $evenement->idEvenement), [
            'idUtilisateur' => $utilisateur->idUtilisateur,
        ])->assertRedirect(route('evenements.show', $evenement->idEvenement));
        $this->assertSame(1, $evenement->participants()->count());

        $this->delete(route('evenements.participants.destroy', [
            $evenement->idEvenement,
            $participant->idParticipant,
        ]))->assertRedirect(route('evenements.show', $evenement->idEvenement));

        $this->assertDatabaseMissing('ParticipantsEvenements', [
            'idEvenement' => $evenement->idEvenement,
            'idParticipant' => $participant->idParticipant,
        ]);
        $this->assertDatabaseHas('Utilisateurs', ['idUtilisateur' => $utilisateur->idUtilisateur]);
        $this->assertDatabaseHas('Participants', ['idParticipant' => $participant->idParticipant]);
    }

    private function creerUtilisateur(string $role = 'client', string $nomUtilisateur = 'testeur'): Utilisateur
    {
        // Fournit un utilisateur valide sans répéter les champs communs dans chaque test.
        return Utilisateur::create([
            'nomUtilisateur' => $nomUtilisateur,
            'password' => Hash::make('mot-de-passe-test'),
            'nom' => 'Utilisateur test',
            'role' => $role,
        ]);
    }

    private function creerEvenement(Utilisateur $createur, array $donnees = []): Evenement
    {
        // Les données particulières d'un scénario remplacent les valeurs de base.
        return Evenement::create(array_replace([
            'titre' => 'Événement de test',
            'dateDebut' => '2026-11-10 09:00:00',
            'statut' => 'planifie',
            'creePar' => $createur->idUtilisateur,
        ], $donnees));
    }

    private function creerEvenementAvecResume(Utilisateur $createur): Evenement
    {
        $evenement = $this->creerEvenement($createur, [
            'titre' => 'Événement avec résumé',
            'planFichier' => 'plans-evenements/plan.txt',
        ]);
        Storage::disk('public')->put($evenement->planFichier, 'Plan de test.');

        return $evenement;
    }
}
