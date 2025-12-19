<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ferme extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nom',
        'commune',
        'ville',
        'departement',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
    ];

    /**
     * Relation avec l'utilisateur
     * Une ferme appartient à un utilisateur
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
