<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Boeuf extends Model
{
    use HasFactory;

    protected $fillable = [
        'ferme_id',
        'nom',
        'numero_identification',
        'age',
        'race',
        'statut',
        'date_naissance',
        'sexe',
        'poids',
        'maladie',
        'date_derniere_vaccination',
        'date_prochaine_vaccination',
        'medicaments',
        'date_derniere_insemination',
        'date_accouchement_prevu',
        'nombre_veaux',
        'regime_alimentaire',
        'supplements',
        'production_laitiere',
        'duree_lactation',
        'date_acquisition',
        'origine',
        'notes',
    ];

    protected $casts = [
        'date_naissance' => 'date',
        'date_derniere_vaccination' => 'date',
        'date_prochaine_vaccination' => 'date',
        'date_derniere_insemination' => 'date',
        'date_accouchement_prevu' => 'date',
        'date_acquisition' => 'date',
        'poids' => 'decimal:2',
        'production_laitiere' => 'decimal:2',
    ];

    /**
     * Relation avec la ferme
     * Un bovin appartient à une ferme
     */
    public function ferme()
    {
        return $this->belongsTo(Ferme::class);
    }

    /**
     * Relation avec les événements
     * Un bovin a plusieurs événements
     */
    public function evenements()
    {
        return $this->hasMany(Evenement::class, 'boeuf_id');
    }
}
