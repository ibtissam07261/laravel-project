<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Medecin extends Model
{
    protected $fillable = [
        'user_id',
        'specialite',
        'telephone'
    ];

    // Un médecin peut avoir plusieurs rendez-vous
    public function rendezVous(): HasMany
    {
        return $this->hasMany(RendezVous::class);
    }

    // Un médecin est lié à un seul utilisateur
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
