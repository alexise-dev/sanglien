<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Don extends Model
{
    use HasFactory;

    protected $fillable = ['donneur_id', 'structure_id', 'date_don'];

    protected $casts = [
        'date_don' => 'date',
    ];

    public function donneur()
    {
        return $this->belongsTo(Donneur::class);
    }

    public function structure()
    {
        return $this->belongsTo(Structure::class);
    }
}
