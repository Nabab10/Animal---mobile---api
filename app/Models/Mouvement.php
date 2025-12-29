<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mouvement extends Model
{
    use HasFactory;

    protected $fillable = [
        'bovin_id',
        'type',
        'date',
        'description',
    ];

    protected $casts = [
        'date' => 'date',
    ];

    /**
     * Relation avec le bovin
     * Un mouvement appartient à un bovin
     */
    public function bovin()
    {
        return $this->belongsTo(Bovin::class);
    }
}

