<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetailCoupe extends Model
{
    use HasFactory;

    /**
     * Nom de la table.
     */
    protected $table = 'detail_coupes';

    /**
     * Attributs assignables en masse.
     */
    protected $fillable = [
        'coupe_id',
        'essence_id',
        'nombre_pied',
        'volume',
        'etat',
    ];

    /**
     * Conversion automatique des types.
     */
    protected $casts = [
        'nombre_pied' => 'float',
        'volume' => 'float',
    ];

    // --- RELATIONS ---

    /**
     * La coupe parente à laquelle ces détails appartiennent.
     */
    public function coupe(): BelongsTo
    {
        return $this->belongsTo(Coupe::class, 'coupe_id');
    }

    /**
     * L'essence de bois concernée par cette ligne de détail.
     */
    public function essence(): BelongsTo
    {
        return $this->belongsTo(Essence::class, 'essence_id');
    }

    // --- LOGIQUE MÉTIER ---

    /**
     * Scope pour filtrer les détails actifs.
     */
    public function scopeActive($query)
    {
        return $query->where('etat', 1);
    }
}