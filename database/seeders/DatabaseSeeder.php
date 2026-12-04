<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Garde les données de démonstration regroupées dans un seul seeder spécialisé.
        $this->call(DemoCalendrierSeeder::class);
    }
}
