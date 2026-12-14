<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Structure extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom', 'type', 'ville_id', 'contact', 'statut', 'user_id',
    ];

    public function ville()
    {
        return $this->belongsTo(Ville::class);
    }

    public function utilisateur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class);
    }

    public function dons()
    {
        return $this->hasMany(Don::class);
    }

    public function estValide(): bool
    {
        return $this->statut === 'valide';
    }
}
