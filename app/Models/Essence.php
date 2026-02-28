<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Essence extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être assignés en masse.
     */
    protected $fillable = [
        'libelle',
        'description',
        'etat',
    ];

    /**
     * Les attributs qui doivent être castés.
     */
    protected $casts = [
        'etat' => 'integer',
    ];

    /**
     * Relation avec les produits.
     * Une essence (ex: Chêne) peut se retrouver dans plusieurs produits (ex: madriers, planches).
     */
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class, 'essence_id');
    }


    /**
     * RELATION 1 : Détails techniques de la coupe (Essences, pieds, volumes)
     * Table : detail_coupes
     */
    public function detailCoupes(): HasMany
    {
        return $this->hasMany(DetailCoupe::class, 'essence_id');
    }

    /**
     * Scope pour ne récupérer que les essences autorisées à l'exploitation.
     */
    public function scopeActives($query)
    {
        return $query->where('etat', 1);
    }
}