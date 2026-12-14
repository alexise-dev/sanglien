<?php

namespace App\Services;

use App\Models\Demande;
use App\Models\Donneur;
use App\Models\GroupeSanguin;
use App\Models\Notification;
use App\Support\Compatibilite;

class DiffusionDemande
{
    /** Nombre maximum de personnes prévenues pour une seule publication. */
    public const MAX_NOTIFICATIONS = 50;

    /**
     * Prévient les donneurs compatibles, disponibles et de la même ville.
     * Retourne le nombre de notifications créées.
     */
    public function diffuser(Demande $demande): int
    {
        $donneurs = $this->donneursCibles($demande);

        $contenu = $this->redigerMessage($demande);
        $creees = 0;

        foreach ($donneurs as $donneur) {
            Notification::create([
                'donneur_id' => $donneur->id,
                'demande_id' => $demande->id,
                'canal' => 'whatsapp',
                'contenu' => $contenu,
                'statut' => 'envoye',
                'envoye_le' => now(),
            ]);

            $creees++;
        }

        return $creees;
    }

    /** Requête des donneurs à prévenir. */
    protected function donneursCibles(Demande $demande)
    {
        $requete = Donneur::query()
            ->where('actif', true)
            ->where('ville_id', $demande->ville_id)
            ->disponibles()
            ->with(['groupe', 'ville']);

        if ($demande->groupe_id) {
            $groupes = $demande->groupe->libelle;
            $ids = GroupeSanguin::whereIn('libelle', Compatibilite::donneursPour($groupes))->pluck('id');
            $requete->whereIn('groupe_id', $ids);
        }

        return $requete->orderBy('id')->limit(self::MAX_NOTIFICATIONS)->get();
    }

    /** Texte du message envoyé (format WhatsApp). */
    public function redigerMessage(Demande $demande): string
    {
        $ville = $demande->ville?->nom ?? 'ta ville';
        $structure = $demande->structure?->nom ?? 'une structure de santé';

        if ($demande->type === 'collecte') {
            $date = $demande->date_collecte?->format('d/m/Y à H\hi');

            return "SangLien — Journée de don à {$ville} ({$structure})"
                . ($date ? " le {$date}" : '')
                . ". Tu peux donner si ton dernier don date de plus de 3 mois.";
        }

        if ($demande->type === 'info') {
            return "SangLien — Information de {$structure} ({$ville}) : {$demande->message}";
        }

        $groupe = $demande->groupe?->libelle ?? 'sang';
        $delai = $demande->delai?->format('d/m/Y à H\hi');

        return "SangLien — URGENT : {$structure} ({$ville}) cherche {$groupe}"
            . " — {$demande->nombre} donneur(s)"
            . ($delai ? " avant le {$delai}" : '')
            . ". Réponds dans l'application pour dire si tu es disponible.";
    }
}
