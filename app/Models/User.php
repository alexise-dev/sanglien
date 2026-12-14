<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'telephone', 'role', 'actif', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
        ];
    }

    /** Profil donneur rattaché à ce compte (si rôle = donneur). */
    public function donneur()
    {
        return $this->hasOne(Donneur::class);
    }

    /** Structure rattachee a ce compte (si role = structure). */
    public function structure()
    {
        return $this->hasOne(Structure::class);
    }

    public function estDonneur(): bool
    {
        return $this->role === 'donneur';
    }

    public function estStructure(): bool
    {
        return $this->role === 'structure';
    }

    public function estAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
