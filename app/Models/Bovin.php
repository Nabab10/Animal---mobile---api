<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bovin extends Model
{
    use HasFactory;

    protected $fillable = [
        'ferme_id',
        'parent_id',
        'nom',
        'numero_identification',
        'age',
        'race',
        'date_naissance',
        'sexe',
    ];

    protected $casts = [
        'date_naissance' => 'date',
    ];

    protected $appends = ['age_years', 'age_months', 'age_days', 'age_formatted'];

    /**
     * Calculer les années complètes de l'âge
     */
    public function getAgeYearsAttribute()
    {
        if (!$this->date_naissance) {
            return 0;
        }
        return (int) Carbon::parse($this->date_naissance)->diffInYears(Carbon::now());
    }

    /**
     * Calculer les mois restants après les années complètes
     */
    public function getAgeMonthsAttribute()
    {
        if (!$this->date_naissance) {
            return 0;
        }
        $dateNaissance = Carbon::parse($this->date_naissance);
        $annees = $dateNaissance->diffInYears(Carbon::now());
        $dateAnniversaire = $dateNaissance->copy()->addYears($annees);
        return (int) $dateAnniversaire->diffInMonths(Carbon::now());
    }

    /**
     * Calculer les jours restants après les années et mois complets
     */
    public function getAgeDaysAttribute()
    {
        if (!$this->date_naissance) {
            return 0;
        }
        $dateNaissance = Carbon::parse($this->date_naissance);
        $annees = $dateNaissance->diffInYears(Carbon::now());
        $dateAnniversaire = $dateNaissance->copy()->addYears($annees);
        $mois = $dateAnniversaire->diffInMonths(Carbon::now());
        $dateAvecMois = $dateAnniversaire->copy()->addMonths($mois);
        return (int) $dateAvecMois->diffInDays(Carbon::now());
    }

    /**
     * Formater l'âge en format lisible (ex: "1 an 3 mois 5 jours", "7 mois 12 jours", "15 jours")
     */
    public function getAgeFormattedAttribute()
    {
        $years = $this->age_years;
        $months = $this->age_months;
        $days = $this->age_days;

        $parts = [];

        if ($years > 0) {
            $parts[] = "{$years} an" . ($years > 1 ? 's' : '');
        }
        if ($months > 0) {
            $parts[] = "{$months} mois";
        }
        if ($days > 0) {
            $parts[] = "{$days} jour" . ($days > 1 ? 's' : '');
        }

        if (empty($parts)) {
            return "0 jour";
        }

        return implode(' ', $parts);
    }

    /**
     * Relation avec la ferme
     * Un bovin appartient à une ferme
     */
    public function ferme()
    {
        return $this->belongsTo(Ferme::class);
    }

    /**
     * Relation avec les mouvements
     * Un bovin a plusieurs mouvements
     */
    public function mouvements()
    {
        return $this->hasMany(Mouvement::class);
    }

    /**
     * Relation avec le parent (auto-référence)
     */
    public function parent()
    {
        return $this->belongsTo(Bovin::class, 'parent_id');
    }

    /**
     * Relation avec les enfants (auto-référence)
     */
    public function enfants()
    {
        return $this->hasMany(Bovin::class, 'parent_id');
    }
}
