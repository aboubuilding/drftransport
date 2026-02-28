<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailAutorisation extends Model
{
    use HasFactory;

    protected $table = 'detail_autorisations';

    protected $fillable = [
        'quantite_a_transporte',
        'autorisation_id',
        'coupe_id',
        'importation_id',
        'produit_id',
        'produit_scillage_id',
        'etat',
    ];

    /**
     * L'autorisation parente à laquelle ce détail est rattaché
     */
    public function autorisation(): BelongsTo
    {
        return $this->belongsTo(Autorisation::class, 'autorisation_id');
    }

    /**
     * Le produit concerné (ex: Grumes, Charbon, etc.)
     */
    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'produit_id');
    }

    /**
     * Si le produit est issu d'un sciage spécifique
     */
    public function produitScillage(): BelongsTo
    {
        return $this->belongsTo(Produit::class, 'produit_scillage_id');
    }

    /**
     * Lien avec la coupe spécifique si nécessaire
     */
    public function coupe(): BelongsTo
    {
        return $this->belongsTo(Coupe::class, 'coupe_id');
    }

    /**
     * Lien avec l'importation spécifique si nécessaire
     */
    public function importation(): BelongsTo
    {
        return $this->belongsTo(Importation::class, 'importation_id');
    }
}