<?php

namespace App\Http\Controllers;

use App\Models\Donneur;
use App\Models\GroupeSanguin;
use App\Models\User;
use App\Models\Ville;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class InscriptionController extends Controller
{
    /** Affiche le formulaire d'inscription. */
    public function create()
    {
        return view('auth.inscription', [
            'villes' => Ville::orderBy('nom')->get(),
            'groupes' => GroupeSanguin::orderBy('libelle')->get(),
        ]);
    }

    /** Enregistre le compte et le profil donneur dans une seule transaction. */
    public function store(Request $request)
    {
        // Téléphone stocké sans espaces ni tirets, pour que la connexion le retrouve.
        $request->merge([
            'telephone' => preg_replace('/[\s\-\.]/', '', (string) $request->input('telephone')),
        ]);

        $donnees = $request->validate([
            'nom' => ['required', 'string', 'min:3', 'max:120'],
            'telephone' => ['required', 'string', 'regex:/^\+?[0-9]{8,18}$/', Rule::unique('users', 'telephone')],
            'ville_id' => ['required', Rule::exists('villes', 'id')],
            'quartier' => ['nullable', 'string', 'max:120'],
            'groupe_id' => ['required', Rule::exists('groupes_sanguins', 'id')],
            'dernier_don' => ['nullable', 'date', 'before_or_equal:today'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'consentement' => ['accepted'],
        ], [
            'nom.required' => 'Le nom est obligatoire.',
            'telephone.regex' => 'Numéro invalide : utilise le format +225 07 00 00 00 00.',
            'telephone.unique' => 'Ce numéro possède déjà un compte.',
            'ville_id.required' => 'Choisis ta ville.',
            'groupe_id.required' => 'Choisis ton groupe sanguin.',
            'dernier_don.before_or_equal' => 'La date du dernier don ne peut pas être dans le futur.',
            'password.min' => 'Le mot de passe doit contenir au moins 8 caractères.',
            'password.confirmed' => 'Les deux mots de passe ne correspondent pas.',
            'consentement.accepted' => 'Tu dois accepter l\'enregistrement de tes données.',
        ]);

        // Le dernier don ne peut pas être antérieur à 2000 (garde-fou de saisie).
        if (! empty($donnees['dernier_don']) && $donnees['dernier_don'] < '2000-01-01') {
            return back()->withErrors(['dernier_don' => 'Date du dernier don trop ancienne.'])
                ->withInput();
        }

        $utilisateur = DB::transaction(function () use ($donnees) {
            $utilisateur = User::create([
                'name' => $donnees['nom'],
                'telephone' => $donnees['telephone'],
                'role' => 'donneur',
                'password' => $donnees['password'],
            ]);

            Donneur::create([
                'user_id' => $utilisateur->id,
                'nom' => $donnees['nom'],
                'telephone' => $donnees['telephone'],
                'ville_id' => $donnees['ville_id'],
                'quartier' => $donnees['quartier'] ?? null,
                'groupe_id' => $donnees['groupe_id'],
                'dernier_don' => $donnees['dernier_don'] ?? null,
                'consentement' => true,
                'actif' => true,
            ]);

            return $utilisateur;
        });

        Auth::login($utilisateur);

        return redirect()->route('espace')
            ->with('succes', 'Bienvenue ' . $utilisateur->name . ' ! Ton compte donneur est créé.');
    }
}
