<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Importation extends Model
{
    use HasFactory;

    /**
     * Les attributs assignables en masse.
     */
    protected $fillable = [
        'num_reference',
        'date_importation',
        'origine',
        'exploitant_id',
        'direction_id',
        'etat',
    ];

    /**
     * Constantes pour l'état du dossier d'importation
     */
    const ETAT_VALIDE = 1;
    const ETAT_EN_ATTENTE = 2;
    const ETAT_REJETE = 0;

    // --- RELATIONS ---

    /**
     * L'exploitant (importateur) qui fait entrer le produit
     */
    public function exploitant(): BelongsTo
    {
        return $this->belongsTo(Exploitant::class, 'exploitant_id');
    }

    /**
     * La direction forestière qui valide l'entrée sur le territoire
     */
    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    /**
     * Les autorisations liées spécifiquement à cette importation
     */
    public function autorisations(): HasMany
    {
        return $this->hasMany(Autorisation::class, 'importation_id');
    }

    /**
     * Les détails techniques des produits importés (essences, volumes)
     */
    public function details(): HasMany
    {
        return $this->hasMany(DetailAutorisation::class, 'importation_id');
    }

    public function produitScillages()
{
    // Relation vers la table produit_scillages
    return $this->hasMany(ProduitScillage::class, 'importation_id');
}



}