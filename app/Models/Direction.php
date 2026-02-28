<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Direction extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'nom_prefecture',
        'nom_dp',
        'etat',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'etat' => 'integer',
    ];

    /**
     * Obtenir toutes les autorisations délivrées par cette direction.
     */
    public function autorisations(): HasMany
    {
        return $this->hasMany(Autorisation::class, 'direction_id');
    }


     /**
     * Obtenir toutes les coupes  délivrées par cette direction.
     */
    public function coupes(): HasMany
    {
        return $this->hasMany(Coupe::class, 'direction_id');
    }


    
     /**
     * Obtenir toutes les importations  délivrées par cette direction.
     */
    public function importations(): HasMany
    {
        return $this->hasMany(Importation::class, 'direction_id');
    }

    /**
     * Scope pour filtrer les directions actives.
     */
    public function scopeActive($query)
    {
        return $query->where('etat', 1);
    }
}