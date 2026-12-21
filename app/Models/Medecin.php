<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medecin extends Model
{
    protected $fillable = [
        'user_id',
        'specialite',
        'telephone'
    ];

    public function rendezVous()
    {
        return $this->hasMany(RendezVous::class);
    }
}