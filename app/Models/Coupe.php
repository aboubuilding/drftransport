<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupe extends Model
{
    use HasFactory;

    protected $fillable = [
        'num_reference',
        'date_coupe',
        'lieu_coupe',
        'superficie',
        'exploitant_id',
        'direction_id',
        'type_coupe',
        'etat',
    ];

    protected $casts = [
        'date_coupe' => 'date',
        'superficie' => 'float',
    ];

    // --- CONSTANTES ---
    const TYPE_FEU_NU = 1;     // Coupe rase
    const TYPE_SELECTIF = 2;   // Coupe jardinée / sélective
    const TYPE_ECLAIRCIE = 3;  // Coupe d'amélioration

    // --- RELATIONS ---

    public function exploitant(): BelongsTo
    {
        return $this->belongsTo(Exploitant::class, 'exploitant_id');
    }

    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    /**
     * Accès aux autorisations de transport liées
     */
    public function autorisations(): HasMany
    {
        return $this->hasMany(Autorisation::class, 'coupe_id');
    }

    /**
     * RELATION 1 : Détails techniques de la coupe (Essences, pieds, volumes)
     * Table : detail_coupes
     */
    public function detailCoupes(): HasMany
    {
        return $this->hasMany(DetailCoupe::class, 'coupe_id');
    }

    /**
     * RELATION 2 : Détails liés aux autorisations (Produits transformés/transportés)
     * Table : detail_autorisations
     */
    public function detailAutorisations(): HasMany
    {
        return $this->hasMany(DetailAutorisation::class, 'coupe_id');
    }

    public function produitScillages(): HasMany
    {
        // On précise bien la clé étrangère si elle ne suit pas la convention
        return $this->hasMany(ProduitScillage::class, 'coupe_id');
    }

    // --- ACCESSEURS ---

    
}