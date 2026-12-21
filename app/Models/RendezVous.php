<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RendezVous extends Model
{
    protected $fillable = [
        'patient_id',
        'medecin_id',
        'date',
        'heure',
        'motif',
        'statut'
    ];

    // Relation avec Patient
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Relation avec Medecin
    public function medecin()
    {
        return $this->belongsTo(Medecin::class);
    }
}