<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donneur extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nom', 'telephone', 'ville_id', 'quartier',
        'groupe_id', 'dernier_don', 'consentement', 'actif',
    ];

    protected $casts = [
        'dernier_don' => 'date',
        'consentement' => 'boolean',
        'actif' => 'boolean',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    public function groupe()
    {
        return $this->belongsTo(GroupeSanguin::class, 'groupe_id');
    }

    public function reponses()
    {
        return $this->hasMany(Reponse::class);
    }

    public function dons()
    {
        return $this->hasMany(Don::class);
    }

    /** Un donneur est disponible s'il n'a pas donné depuis 90 jours. */
    public function estDisponible(): bool
    {
        if (! $this->actif) {
            return false;
        }

        if (! $this->dernier_don) {
            return true;
        }

        return $this->dernier_don->diffInDays(now()) >= 90;
    }

    /** Date à laquelle il pourra donner de nouveau. */
    public function prochainDon(): ?\Carbon\Carbon
    {
        return $this->dernier_don?->copy()->addDays(90);
    }

    public function scopeDisponibles($query)
    {
        return $query->where('actif', true)
            ->where(function ($q) {
                $q->whereNull('dernier_don')
                  ->orWhere('dernier_don', '<=', now()->subDays(90));
            });
    }
}
