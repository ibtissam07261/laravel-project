<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $fillable = [
        'nom',
        'prenom',
        'telephone',
        'email',
        'date_naissance'
    ];

    // Relation avec RendezVous
    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }
}