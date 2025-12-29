<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evenement extends Model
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
     * Un événement appartient à un bovin
     */
    public function boeuf()
    {
        return $this->belongsTo(Boeuf::class);
    }
}
