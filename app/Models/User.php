<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'actif'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // Les différents rôles possibles
    public const ROLE_ADMIN = 'ADMIN';
    public const ROLE_SECRETAIRE = 'SECRETAIRE';
    public const ROLE_MEDECIN = 'MEDECIN';

    // Un utilisateur peut être associé à un profil médecin
    public function medecin(): HasOne
    {
        return $this->hasOne(Medecin::class);
    }

    // Vérifier si l'utilisateur est administrateur
    public function estAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    // Vérifier si l'utilisateur est secrétaire
    public function estSecretaire(): bool
    {
        return $this->role === self::ROLE_SECRETAIRE;
    }

    // Vérifier si l'utilisateur est médecin
    public function estMedecin(): bool
    {
        return $this->role === self::ROLE_MEDECIN;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
        ];
    }
}
