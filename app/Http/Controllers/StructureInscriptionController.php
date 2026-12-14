<?php

namespace App\Http\Controllers;

use App\Models\Structure;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StructureInscriptionController extends Controller
{
    public function create()
    {
        return view('structure.inscription', [
            'villes' => Ville::orderBy('nom')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $request->merge([
            'telephone' => preg_replace('/[\s\-\.]/', '', (string) $request->input('telephone')),
        ]);

        $donnees = $request->validate([
            'nom_structure' => ['required', 'string', 'min:3', 'max:150'],
            'type' => ['required', Rule::in(['clinique', 'hopital', 'maternite', 'association'])],
            'ville_id' => ['required', Rule::exists('villes', 'id')],
            'contact' => ['nullable', 'string', 'max:30'],
            'referent' => ['required', 'string', 'min:3', 'max:120'],
            'telephone' => ['required', 'string', 'regex:/^\+?[0-9]{8,18}$/', Rule::unique('users', 'telephone')],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nom_structure.required' => 'Indique le nom de la structure.',
            'type.required' => 'Choisis le type de structure.',
            'ville_id.required' => 'Choisis la ville.',
            'referent.required' => 'Indique le nom du référent.',
            'telephone.unique' => 'Ce numéro possède déjà un compte.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
        ]);

        DB::transaction(function () use ($donnees) {
            $utilisateur = User::create([
                'name' => $donnees['referent'],
                'telephone' => $donnees['telephone'],
                'role' => 'structure',
                'password' => $donnees['password'],
            ]);

            Structure::create([
                'nom' => $donnees['nom_structure'],
                'type' => $donnees['type'],
                'ville_id' => $donnees['ville_id'],
                'contact' => $donnees['contact'] ?? $donnees['telephone'],
                'statut' => 'en_attente',
                'user_id' => $utilisateur->id,
            ]);
        });

        return redirect()->route('connexion')->with(
            'succes',
            'Compte structure créé. Un administrateur doit le valider avant la première publication.'
        );
    }
}
