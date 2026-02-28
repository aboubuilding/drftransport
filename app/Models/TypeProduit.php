<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TypeProduit extends Model
{
    use HasFactory;

    /**
     * Nom de la table (facultatif si la table s'appelle bien type_produits)
     */
    protected $table = 'type_produits';

    /**
     * Attributs assignables en masse
     */
    protected $fillable = [
        'libelle',
        'description',
        'etat',
    ];

    /**
     * Constantes pour l'état
     */
    const ETAT_ACTIF = 1;
    const ETAT_INACTIF = 0;

    /**
     * Relation inverse : Un type de produit possède plusieurs produits
     * Exemple : $type->produits
     */
    public function produits(): HasMany
    {
        return $this->hasMany(Produit::class, 'type_produit_id');
    }

    /**
     * Scope pour ne récupérer que les types actifs
     * Utilisation : TypeProduit::active()->get();
     */
    public function scopeActive($query)
    {
        return $query->where('etat', self::ETAT_ACTIF);
    }
}