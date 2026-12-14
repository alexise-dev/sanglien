<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\Reponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReponseController extends Controller
{
    /** Un donneur répond à une publication. */
    public function store(Request $request, Demande $demande)
    {
        $donneur = auth()->user()->donneur;

        abort_unless($donneur, 403, 'Seul un donneur peut répondre.');

        if (! $demande->estOuverte()) {
            return back()->with('erreur', 'Cette publication est clôturée.');
        }

        abort_unless($demande->estPourDonneur($donneur), 403, 'Cette publication ne concerne pas ton profil.');

        $donnees = $request->validate([
            'reponse' => ['required', Rule::in(['disponible', 'indisponible'])],
        ]);

        Reponse::updateOrCreate(
            ['demande_id' => $demande->id, 'donneur_id' => $donneur->id],
            ['reponse' => $donnees['reponse'], 'repondu_le' => now()]
        );

        return back()->with('succes', $donnees['reponse'] === 'disponible'
            ? 'Merci ! La structure voit que tu es disponible et te contactera.'
            : 'Merci pour ta réponse. Ton profil reste disponible pour les prochaines demandes.');
    }
}
