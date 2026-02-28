<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProduitScillage extends Model
{
    use HasFactory;

    /**
     * Nom de la table (nécessaire car l'orthographe "scillages" 
     * avec deux 'l' doit être respectée ici)
     */
    protected $table = 'produit_scillages';

    /**
     * Attributs assignables en masse.
     */
    protected $fillable = [
        'quantite_initiale',
        'importation_id',
        'coupe_id',
        'produit_id',
        'etat',
    ];

    /**
     * Conversion des types.
     */
    protected $casts = [
        'quantite_initiale' => 'float',
    ];

    // --- RELATIONS ---

    /**
     * Le type de produit fini (ex: Planche, Chevron, Madrier)
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    /**
     * La coupe d'origine (si source locale)
     */
    public function coupe(): BelongsTo
    {
        return $this->belongsTo(Coupe::class, 'coupe_id');
    }

    /**
     * L'importation d'origine (si source externe)
     */
    public function importation(): BelongsTo
    {
        return $this->belongsTo(Importation::class, 'importation_id');
    }

    // --- LOGIQUE MÉTIER ---

    /**
     * Détermine la provenance du sciage (Texte)
     */
    public function getProvenanceAttribute(): string
    {
        if ($this->coupe_id) {
            return "Coupe locale n° " . ($this->coupe->num_reference ?? $this->coupe_id);
        }
        
        if ($this->importation_id) {
            return "Importation n° " . ($this->importation->num_reference ?? $this->importation_id);
        }

        return "Origine inconnue";
    }
}