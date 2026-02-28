<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Autorisation extends Model
{
    use HasFactory;

    protected $fillable = [
        'num_reference',
        'date_autorisation',
        'type_autorisation',
        'exploitant_id',
        'coupe_id',
        'importation_id',
        'direction_id',
        'etat',
    ];

    /**
     * Constantes pour le type d'autorisation
     */
    const TYPE_COUPE = 1;
    const TYPE_IMPORTATION = 2;

    /**
     * Constantes pour l'état du dossier
     */
    const ETAT_VALIDE = 1;
    const ETAT_SUSPENDU = 0;
    const ETAT_EXPIRE = 2;

    // --- RELATIONS ---

    /**
     * L'exploitant forestier détenteur de l'autorisation
     */
    public function exploitant(): BelongsTo
    {
        return $this->belongsTo(Exploitant::class, 'exploitant_id');
    }

    /**
     * Détails si l'autorisation concerne une coupe
     */
    public function coupe(): BelongsTo
    {
        return $this->belongsTo(Coupe::class, 'coupe_id');
    }

    /**
     * Détails si l'autorisation concerne une importation
     */
    public function importation(): BelongsTo
    {
        return $this->belongsTo(Importation::class, 'importation_id');
    }

    /**
     * La direction régionale ou centrale ayant délivré l'acte
     */
    public function direction(): BelongsTo
    {
        return $this->belongsTo(Direction::class, 'direction_id');
    }

    // --- ACCESSEURS ---

    /**
     * Retourne le libellé du type d'autorisation
     */
    public function getTypeLabelAttribute(): string
    {
        return match($this->type_autorisation) {
            self::TYPE_COUPE => 'Permis de Coupe',
            self::TYPE_IMPORTATION => 'Certificat d\'Importation',
            default => 'Inconnu',
        };
    }
}