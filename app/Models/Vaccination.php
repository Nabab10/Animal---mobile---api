<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vaccination extends Model
{
    use HasFactory;

    // Champs autorisés pour l'insertion en masse
    protected $fillable = [
        'bovin_id',
        'date_vaccination',
        'details',
    ];

    // Si tu veux Laravel traitera automatiquement 'date_vaccination' comme un objet Carbon
    protected $dates = [
        'date_vaccination',
    ];

    // Relation avec le bovin
    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}
