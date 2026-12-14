<?php

namespace App\Http\Controllers;

use App\Models\Demande;
use App\Models\GroupeSanguin;
use App\Models\Ville;
use App\Services\DiffusionDemande;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DemandeController extends Controller
{
    /** Fil public des publications en cours. */
    public function index()
    {
        $demandes = Demande::ouvertes()
            ->with(['structure', 'groupe', 'ville', 'saisiePar'])
            ->orderByDesc('created_at')
            ->paginate(9);

        $stats = [
            'donneurs' => \App\Models\Donneur::where('actif', true)->count(),
            'disponibles' => \App\Models\Donneur::where('actif', true)->disponibles()->count(),
            'demandes' => Demande::ouvertes()->count(),
            'villes' => \App\Models\Ville::count(),
        ];

        return view('demandes.index', compact('demandes', 'stats'));
    }

    /** Formulaire de publication. */
    public function create()
    {
        $utilisateur = auth()->user();
        $structure = $utilisateur->structure;

        if ($utilisateur->estStructure() && ! $structure?->estValide()) {
            return redirect()->route('espace')
                ->with('erreur', 'Ton compte structure doit être validé par un administrateur avant de publier.');
        }

        return view('demandes.creer', [
            'villes' => Ville::orderBy('nom')->get(),
            'groupes' => GroupeSanguin::orderBy('libelle')->get(),
            'structure' => $structure,
        ]);
    }

    /** Enregistre la publication et prévient les donneurs compatibles. */
    public function store(Request $request, DiffusionDemande $diffusion)
    {
        $utilisateur = auth()->user();
        $structure = $utilisateur->structure;

        $donnees = $request->validate([
            'type' => ['required', Rule::in(array_keys(Demande::TYPES))],
            'ville_id' => ['required', Rule::exists('villes', 'id')],
            'groupe_id' => ['required_if:type,demande', 'nullable', Rule::exists('groupes_sanguins', 'id')],
            'nombre' => ['required_if:type,demande', 'nullable', 'integer', 'min:1', 'max:20'],
            'delai' => ['required_if:type,demande', 'nullable', 'date', 'after:now'],
            'date_collecte' => ['required_if:type,collecte', 'nullable', 'date', 'after:now'],
            'lieu' => ['required_if:type,collecte', 'nullable', 'string', 'max:150'],
            'message' => ['required_if:type,info', 'nullable', 'string', 'max:600'],
        ], [
            'type.required' => 'Choisis le type de publication.',
            'ville_id.required' => 'Choisis la ville concernée.',
            'groupe_id.required_if' => 'Indique le groupe sanguin recherché.',
            'nombre.required_if' => 'Indique combien de donneurs sont recherchés.',
            'delai.required_if' => 'Indique une date limite.',
            'delai.after' => 'La date limite doit être dans le futur.',
            'date_collecte.required_if' => 'Indique la date de la collecte.',
            'date_collecte.after' => 'La collecte doit être planifiée dans le futur.',
            'lieu.required_if' => 'Indique le lieu de la collecte.',
            'message.required_if' => 'Écris le texte de l\'information.',
        ]);

        $demande = Demande::create([
            'type' => $donnees['type'],
            'structure_id' => $structure?->id,
            'groupe_id' => $donnees['groupe_id'] ?? null,
            'ville_id' => $donnees['ville_id'],
            'lieu' => $donnees['lieu'] ?? null,
            'date_collecte' => $donnees['date_collecte'] ?? null,
            'nombre' => $donnees['nombre'] ?? 1,
            'delai' => $donnees['delai'] ?? null,
            'message' => $donnees['message'] ?? null,
            'statut' => 'ouverte',
            'source' => $utilisateur->estStructure() ? 'structure' : ($utilisateur->estAdmin() ? 'admin' : 'operateur'),
            'saisie_par' => $utilisateur->id,
        ]);

        $nombre = $diffusion->diffuser($demande);

        return redirect()->route('publications.montrer', $demande)
            ->with('succes', $nombre === 0
                ? 'Publication en ligne. Aucun donneur compatible disponible pour le moment.'
                : "Publication en ligne. {$nombre} donneur(s) compatible(s) prévenu(s).");
    }

    /** Détail d'une publication. */
    public function show(Demande $demande)
    {
        $utilisateur = auth()->user();

        $peutGerer = $utilisateur && (
            $utilisateur->estAdmin()
            || $utilisateur->id === $demande->saisie_par
            || ($utilisateur->structure && $utilisateur->structure->id === $demande->structure_id)
        );

        $demande->load(['structure', 'groupe', 'ville', 'saisiePar', 'reponses.donneur']);

        $donneur = $utilisateur?->donneur;
        $maReponse = $donneur
            ? $demande->reponses->firstWhere('donneur_id', $donneur->id)
            : null;

        return view('demandes.montrer', compact('demande', 'peutGerer', 'donneur', 'maReponse'));
    }

    /** Clôture une publication. */
    public function cloturer(Demande $demande)
    {
        $utilisateur = auth()->user();

        $autorise = $utilisateur->estAdmin()
            || $utilisateur->id === $demande->saisie_par
            || ($utilisateur->structure && $utilisateur->structure->id === $demande->structure_id);

        abort_unless($autorise, 403);

        $demande->update(['statut' => 'close']);

        return back()->with('succes', 'Publication clôturée.');
    }
}
