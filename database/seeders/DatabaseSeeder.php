<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Données de base + jeu de démonstration.
     */
    public function run(): void
    {
        $this->call([
            ReferentielSeeder::class,
            DemoSeeder::class,
        ]);
    }
}
