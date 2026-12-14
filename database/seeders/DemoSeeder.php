<?php

namespace Database\Seeders;

use App\Models\Demande;
use App\Models\Donneur;
use App\Models\GroupeSanguin;
use App\Models\Structure;
use App\Models\User;
use App\Models\Ville;
use App\Services\DiffusionDemande;
use Illuminate\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        $motDePasse = 'Sanglien2026';

        $admin = User::firstOrCreate(
            ['telephone' => '+2250700000001'],
            ['name' => 'Administrateur SangLien', 'email' => 'admin@sanglien.ci', 'role' => 'admin', 'password' => $motDePasse]
        );

        $operateur = User::firstOrCreate(
            ['telephone' => '+2250700000002'],
            ['name' => 'Opérateur SangLien', 'role' => 'operateur', 'password' => $motDePasse]
        );

        $referent = User::firstOrCreate(
            ['telephone' => '+2250700000003'],
            ['name' => 'Dr Konan', 'role' => 'structure', 'password' => $motDePasse]
        );

        $bassam = Ville::where('nom', 'Grand-Bassam')->firstOrFail();
        $abidjan = Ville::where('nom', 'Abidjan')->firstOrFail();

        $structure = Structure::firstOrCreate(
            ['nom' => 'Clinique Espoir de Grand-Bassam'],
            ['type' => 'clinique', 'ville_id' => $bassam->id, 'contact' => '+2252700000000', 'statut' => 'valide', 'user_id' => $referent->id]
        );

        $donneesDonneurs = [
            ['nom' => 'ETCHIEN Yasmine', 'groupe' => 'O-', 'ville' => $bassam, 'quartier' => 'Quartier France', 'dernier_don' => null],
            ['nom' => 'Aya Kouadio', 'groupe' => 'O+', 'ville' => $bassam, 'quartier' => 'Moossou', 'dernier_don' => now()->subMonths(5)],
            ['nom' => 'Yao Koffi', 'groupe' => 'A+', 'ville' => $bassam, 'quartier' => 'Quartier France', 'dernier_don' => now()->subMonths(2)],
            ['nom' => 'Fatou Diallo', 'groupe' => 'B+', 'ville' => $bassam, 'quartier' => 'Impérial', 'dernier_don' => null],
            ['nom' => 'Ibrahim Traoré', 'groupe' => 'AB+', 'ville' => $bassam, 'quartier' => 'Mockey', 'dernier_don' => now()->subMonths(4)],
            ['nom' => 'Awa Coulibaly', 'groupe' => 'O-', 'ville' => $bassam, 'quartier' => 'Petit Paris', 'dernier_don' => now()->subMonths(6)],
            ['nom' => 'Serge Gnahoré', 'groupe' => 'A-', 'ville' => $bassam, 'quartier' => 'Quartier France', 'dernier_don' => null],
            ['nom' => 'Marie Assi', 'groupe' => 'O-', 'ville' => $abidjan, 'quartier' => 'Cocody', 'dernier_don' => null],
            ['nom' => 'Kouassi Ange', 'groupe' => 'O+', 'ville' => $bassam, 'quartier' => 'Moossou', 'dernier_don' => null],
        ];

        $compteur = 10;

        foreach ($donneesDonneurs as $donnee) {
            $telephone = '+22507000000' . $compteur++;
            $groupe = GroupeSanguin::where('libelle', $donnee['groupe'])->firstOrFail();

            $utilisateur = User::firstOrCreate(
                ['telephone' => $telephone],
                ['name' => $donnee['nom'], 'role' => 'donneur', 'password' => $motDePasse]
            );

            Donneur::firstOrCreate(
                ['telephone' => $telephone],
                [
                    'user_id' => $utilisateur->id,
                    'nom' => $donnee['nom'],
                    'ville_id' => $donnee['ville']->id,
                    'quartier' => $donnee['quartier'],
                    'groupe_id' => $groupe->id,
                    'dernier_don' => $donnee['dernier_don'],
                    'consentement' => true,
                    'actif' => true,
                ]
            );
        }

        if (Demande::count() > 0) {
            return;
        }

        $diffusion = app(DiffusionDemande::class);
        $groupeOPos = GroupeSanguin::where('libelle', 'O+')->firstOrFail();

        $demande = Demande::create([
            'type' => 'demande',
            'structure_id' => $structure->id,
            'groupe_id' => $groupeOPos->id,
            'ville_id' => $bassam->id,
            'nombre' => 2,
            'delai' => now()->addHours(6),
            'message' => 'Patient en anémie sévère à la Clinique Espoir. Merci de vous présenter avant 18 h.',
            'statut' => 'ouverte',
            'source' => 'structure',
            'saisie_par' => $referent->id,
        ]);

        $diffusion->diffuser($demande);

        $collecte = Demande::create([
            'type' => 'collecte',
            'structure_id' => $structure->id,
            'ville_id' => $bassam->id,
            'lieu' => 'Clinique Espoir de Grand-Bassam, salle de prélèvement',
            'date_collecte' => now()->addDays(5)->setTime(8, 0),
            'message' => 'Journée de collecte : tous les groupes sont bienvenus. Petit déjeuner offert.',
            'statut' => 'ouverte',
            'source' => 'structure',
            'saisie_par' => $referent->id,
        ]);

        $diffusion->diffuser($collecte);

        $this->command?->info('Demo : admin +2250700000001, structure +2250700000003, donneuse +2250700000010 — mot de passe ' . $motDePasse);
    }
}
