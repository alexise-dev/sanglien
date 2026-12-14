<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = ['donneur_id', 'demande_id', 'canal', 'contenu', 'statut', 'envoye_le'];

    protected $casts = [
        'envoye_le' => 'datetime',
    ];

    public function donneur()
    {
        return $this->belongsTo(Donneur::class);
    }

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function scopeNonLues($query)
    {
        return $query->where('statut', 'envoye');
    }
}
