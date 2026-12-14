<?php

namespace App\Http\Controllers;

use App\Models\Demande;

class EspaceController extends Controller
{
    public function index()
    {
        $utilisateur = auth()->user();

        if ($utilisateur->estDonneur()) {
            $donneur = $utilisateur->donneur;

            if (! $donneur) {
                return redirect()->route('inscription')
                    ->with('erreur', 'Ton compte n\'a pas encore de profil donneur.');
            }

            $aRepondre = Demande::pourDonneur($donneur)
                ->ouvertes()
                ->whereDoesntHave('reponses', fn ($q) => $q->where('donneur_id', $donneur->id))
                ->count();

            $dernieres = Demande::pourDonneur($donneur)
                ->ouvertes()
                ->with(['groupe', 'ville', 'structure'])
                ->orderByDesc('created_at')
                ->limit(3)
                ->get();

            return view('donneur.espace', compact('donneur', 'aRepondre', 'dernieres'));
        }

        // Structure, opérateur ou administrateur : on montre ses publications.
        $structure = $utilisateur->structure;

        $publications = Demande::with(['groupe', 'ville'])
            ->withCount('reponses')
            ->where(function ($q) use ($utilisateur, $structure) {
                $q->where('saisie_par', $utilisateur->id);

                if ($structure) {
                    $q->orWhere('structure_id', $structure->id);
                }
            })
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return view('structure.espace', compact('utilisateur', 'structure', 'publications'));
    }
}
