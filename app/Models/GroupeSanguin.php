<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GroupeSanguin extends Model
{
    use HasFactory;

    protected $table = 'groupes_sanguins';

    protected $fillable = ['libelle'];

    public function donneurs()
    {
        return $this->hasMany(Donneur::class, 'groupe_id');
    }

    public function demandes()
    {
        return $this->hasMany(Demande::class, 'groupe_id');
    }
}
