<?php

namespace App\Models;

use App\Support\Compatibilite;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Demande extends Model
{
    use HasFactory;

    protected $fillable = [
        'type', 'structure_id', 'groupe_id', 'ville_id', 'lieu', 'date_collecte',
        'nombre', 'delai', 'message', 'statut', 'source', 'saisie_par',
    ];

    protected $casts = [
        'delai' => 'datetime',
        'date_collecte' => 'datetime',
        'nombre' => 'integer',
    ];

    public const TYPES = [
        'demande' => 'Demande urgente',
        'collecte' => 'Journée de collecte',
        'info' => 'Information',
    ];

    public function structure()
    {
        return $this->belongsTo(Structure::class);
    }

    public function groupe()
    {
        return $this->belongsTo(GroupeSanguin::class, 'groupe_id');
    }

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    public function reponses()
    {
        return $this->hasMany(Reponse::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function saisiePar()
    {
        return $this->belongsTo(User::class, 'saisie_par');
    }

    /** Publications en cours (délai non dépassé). */
    public function scopeOuvertes($query)
    {
        return $query->where('statut', 'ouverte')
            ->where(function ($q) {
                $q->whereNull('delai')->orWhere('delai', '>', now());
            });
    }

    /** Publications concernant un donneur : sa ville, son groupe, et sa disponibilité. */
    public function scopePourDonneur($query, Donneur $donneur)
    {
        $libelle = $donneur->groupe?->libelle;
        $receveurs = $libelle ? Compatibilite::receveursPour($libelle) : [];
        $groupesIds = GroupeSanguin::whereIn('libelle', $receveurs)->pluck('id');

        return $query->where('ville_id', $donneur->ville_id)
            ->where(function ($q) use ($groupesIds) {
                $q->whereNull('groupe_id')->orWhereIn('groupe_id', $groupesIds);
            });
    }

    public function estOuverte(): bool
    {
        return $this->statut === 'ouverte'
            && ($this->delai === null || $this->delai->isFuture());
    }

    public function estPourDonneur(Donneur $donneur): bool
    {
        if ($donneur->ville_id !== $this->ville_id) {
            return false;
        }

        if ($this->groupe_id === null) {
            return true;
        }

        $receveurs = Compatibilite::receveursPour($donneur->groupe->libelle);

        return in_array($this->groupe->libelle, $receveurs, true);
    }

    public function libelleType(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    /** Nom affiché : la structure, ou l'auteur de la saisie. */
    public function auteur(): string
    {
        return $this->structure?->nom
            ?? $this->saisiePar?->name
            ?? 'SangLien';
    }
}
