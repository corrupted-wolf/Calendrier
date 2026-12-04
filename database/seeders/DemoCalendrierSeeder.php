<?php

namespace Database\Seeders;

use App\Models\Evenement;
use App\Models\Participant;
use App\Models\Utilisateur;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DemoCalendrierSeeder extends Seeder
{
    public function run(): void
    {
        // Le seeder peut être relancé sans remplacer les identifiants existants.
        Utilisateur::query()
            ->where('nomUtilisateur', 'admin')
            ->update(['role' => 'administrateur']);

        $anciensParticipantsDemo = Participant::query()
            ->whereNull('idUtilisateur')
            ->whereIn('username', ['Alex Martin', 'Camille Roy', 'Sam Taylor', 'Morgan Lee'])
            ->pluck('idParticipant');

        // Nettoie uniquement les invités de démonstration créés par les anciennes versions.
        if ($anciensParticipantsDemo->isNotEmpty()) {
            DB::table('ParticipantsEvenements')
                ->whereIn('idParticipant', $anciensParticipantsDemo)
                ->delete();
            Participant::query()->whereIn('idParticipant', $anciensParticipantsDemo)->delete();
        }

        $createur = Utilisateur::firstOrCreate(
            ['nomUtilisateur' => 'demo_calendrier'],
            [
                'password' => Hash::make('CalendrierDemo2026!'),
                'nom' => 'Compte démo',
                'role' => 'client',
            ]
        );

        $comptesDemo = [
            [
                'nomUtilisateur' => 'alex_martin',
                'prenom' => 'Alex',
                'nom' => 'Martin',
                'email' => 'alex.martin@example.test',
                'telephone' => '555-0101',
                'role' => 'client',
            ],
            [
                'nomUtilisateur' => 'camille_roy',
                'prenom' => 'Camille',
                'nom' => 'Roy',
                'email' => 'camille.roy@example.test',
                'telephone' => '555-0102',
                'role' => 'client',
            ],
            [
                'nomUtilisateur' => 'sam_taylor',
                'prenom' => 'Sam',
                'nom' => 'Taylor',
                'email' => 'sam.taylor@example.test',
                'telephone' => '555-0103',
                'role' => 'employe',
            ],
            [
                'nomUtilisateur' => 'morgan_lee',
                'prenom' => 'Morgan',
                'nom' => 'Lee',
                'email' => 'morgan.lee@example.test',
                'telephone' => '555-0104',
                'role' => 'employe',
            ],
        ];

        foreach ($comptesDemo as $donnees) {
            Utilisateur::firstOrCreate(
                ['nomUtilisateur' => $donnees['nomUtilisateur']],
                [
                    ...$donnees,
                    'password' => Hash::make('CalendrierDemo2026!'),
                ]
            );
        }

        $evenements = [
            [
                'titre' => 'Atelier de planification',
                'description' => 'Planification des activités et objectifs de la semaine.',
                'lieu' => 'Salle des érables',
                'dateDebut' => '2026-11-10 09:00:00',
                'dateFin' => '2026-11-10 10:30:00',
            ],
            [
                'titre' => 'Déjeuner d’équipe',
                'description' => 'Un moment convivial pour échanger en équipe.',
                'lieu' => 'Café du Vieux-Port',
                'dateDebut' => '2026-11-12 12:00:00',
                'dateFin' => '2026-11-12 13:30:00',
            ],
            [
                'titre' => 'Réunion de projet',
                'description' => 'Suivi des tâches et prochaines étapes du projet.',
                'lieu' => 'Salle de réunion A',
                'dateDebut' => '2026-11-17 14:00:00',
                'dateFin' => '2026-11-17 15:00:00',
            ],
        ];

        foreach ($evenements as $donnees) {
            Evenement::firstOrCreate(
                ['titre' => $donnees['titre']],
                [...$donnees, 'statut' => 'planifie', 'creePar' => $createur->idUtilisateur]
            );
        }

        foreach (['2026-11-10', '2026-11-12', '2026-11-17'] as $date) {
            DB::table('Dates')->updateOrInsert(
                ['date' => $date],
                ['jours' => Carbon::parse($date)->locale('fr')->dayName]
            );
        }
    }
}
