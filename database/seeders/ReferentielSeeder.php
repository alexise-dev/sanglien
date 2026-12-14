<?php

namespace Database\Seeders;

use App\Models\GroupeSanguin;
use App\Models\Ville;
use Illuminate\Database\Seeder;

class ReferentielSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['O-', 'O+', 'A-', 'A+', 'B-', 'B+', 'AB-', 'AB+'] as $libelle) {
            GroupeSanguin::firstOrCreate(['libelle' => $libelle]);
        }

        $villes = [
            // District autonome d'Abidjan
            ['nom' => 'Abidjan', 'district' => 'Abidjan'],

            // District autonome de Yamoussoukro
            ['nom' => 'Yamoussoukro', 'district' => 'Yamoussoukro'],

            // Comoé
            ['nom' => 'Abengourou', 'district' => 'Comoé'],
            ['nom' => 'Aboisso', 'district' => 'Comoé'],
            ['nom' => 'Adiaké', 'district' => 'Comoé'],
            ['nom' => 'Bonoua', 'district' => 'Comoé'],
            ['nom' => 'Grand-Bassam', 'district' => 'Comoé'],

            // Lagunes
            ['nom' => 'Dabou', 'district' => 'Lagunes'],
            ['nom' => 'Jacqueville', 'district' => 'Lagunes'],
            ['nom' => 'Sikensi', 'district' => 'Lagunes'],
            ['nom' => 'Tiassalé', 'district' => 'Lagunes'],

            // Lacs
            ['nom' => 'Dimbokro', 'district' => 'Lacs'],
            ['nom' => 'Tiébissou', 'district' => 'Lacs'],
            ['nom' => 'Toumodi', 'district' => 'Lacs'],

            // Bas-Sassandra
            ['nom' => 'San-Pédro', 'district' => 'Bas-Sassandra'],
            ['nom' => 'Sassandra', 'district' => 'Bas-Sassandra'],
            ['nom' => 'Soubré', 'district' => 'Bas-Sassandra'],
            ['nom' => 'Tabou', 'district' => 'Bas-Sassandra'],

            // Gôh-Djiboua
            ['nom' => 'Divo', 'district' => 'Gôh-Djiboua'],
            ['nom' => 'Gagnoa', 'district' => 'Gôh-Djiboua'],
            ['nom' => 'Guitry', 'district' => 'Gôh-Djiboua'],

            // Sassandra-Marahoué
            ['nom' => 'Bouaflé', 'district' => 'Sassandra-Marahoué'],
            ['nom' => 'Daloa', 'district' => 'Sassandra-Marahoué'],
            ['nom' => 'Issia', 'district' => 'Sassandra-Marahoué'],
            ['nom' => 'Sinfra', 'district' => 'Sassandra-Marahoué'],

            // Montagnes
            ['nom' => 'Biankouma', 'district' => 'Montagnes'],
            ['nom' => 'Danané', 'district' => 'Montagnes'],
            ['nom' => 'Duékoué', 'district' => 'Montagnes'],
            ['nom' => 'Man', 'district' => 'Montagnes'],

            // Vallée du Bandama
            ['nom' => 'Bouaké', 'district' => 'Vallée du Bandama'],
            ['nom' => 'Dabakala', 'district' => 'Vallée du Bandama'],
            ['nom' => 'Katiola', 'district' => 'Vallée du Bandama'],

            // Savanes
            ['nom' => 'Boundiali', 'district' => 'Savanes'],
            ['nom' => 'Ferkessédougou', 'district' => 'Savanes'],
            ['nom' => 'Korhogo', 'district' => 'Savanes'],
            ['nom' => 'Ouangolodougou', 'district' => 'Savanes'],

            // Denguélé
            ['nom' => 'Minignan', 'district' => 'Denguélé'],
            ['nom' => 'Odienné', 'district' => 'Denguélé'],

            // Woroba
            ['nom' => 'Kani', 'district' => 'Woroba'],
            ['nom' => 'Séguéla', 'district' => 'Woroba'],
            ['nom' => 'Touba', 'district' => 'Woroba'],

            // Zanzan
            ['nom' => 'Bondoukou', 'district' => 'Zanzan'],
            ['nom' => 'Bouna', 'district' => 'Zanzan'],
            ['nom' => 'Téhini', 'district' => 'Zanzan'],

            // Moronou
            ['nom' => 'Bongouanou', 'district' => 'Moronou'],
        ];

        foreach ($villes as $v) {
            Ville::firstOrCreate(['nom' => $v['nom']], $v);
        }
    }
}
