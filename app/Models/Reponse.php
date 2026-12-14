<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reponse extends Model
{
    use HasFactory;

    protected $fillable = ['demande_id', 'donneur_id', 'reponse', 'repondu_le'];

    protected $casts = [
        'repondu_le' => 'datetime',
    ];

    public function demande()
    {
        return $this->belongsTo(Demande::class);
    }

    public function donneur()
    {
        return $this->belongsTo(Donneur::class);
    }
}
