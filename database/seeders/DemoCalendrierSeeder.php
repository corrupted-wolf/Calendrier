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
        $createur = Utilisateur::firstOrCreate(
            ['nomUtilisateur' => 'demo_calendrier'],
            [
                'password' => Hash::make('CalendrierDemo2026!'),
                'nom' => 'Compte démo',
                'role' => 'client',
            ]
        );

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

        $participants = [
            ['username' => 'Alex Martin', 'email' => 'alex.martin@example.test', 'telephone' => '555-0101'],
            ['username' => 'Camille Roy', 'email' => 'camille.roy@example.test', 'telephone' => '555-0102'],
            ['username' => 'Sam Taylor', 'email' => 'sam.taylor@example.test', 'telephone' => '555-0103'],
            ['username' => 'Morgan Lee', 'email' => 'morgan.lee@example.test', 'telephone' => '555-0104'],
        ];

        foreach ($participants as $donnees) {
            Participant::firstOrCreate(
                ['username' => $donnees['username']],
                $donnees
            );
        }

        $affectations = [
            ['Atelier de planification', 'Alex Martin'],
            ['Atelier de planification', 'Camille Roy'],
            ['Déjeuner d’équipe', 'Alex Martin'],
            ['Déjeuner d’équipe', 'Sam Taylor'],
            ['Réunion de projet', 'Camille Roy'],
            ['Réunion de projet', 'Morgan Lee'],
        ];

        foreach ($affectations as [$titre, $nomParticipant]) {
            $evenement = Evenement::where('titre', $titre)->firstOrFail();
            $participant = Participant::where('username', $nomParticipant)->firstOrFail();
            $evenement->participants()->syncWithoutDetaching([$participant->idParticipant]);
        }

        foreach (['2026-11-10', '2026-11-12', '2026-11-17'] as $date) {
            DB::table('Dates')->updateOrInsert(
                ['date' => $date],
                ['jours' => Carbon::parse($date)->locale('fr')->dayName]
            );
        }
    }
}
