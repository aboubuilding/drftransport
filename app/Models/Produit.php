<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Produit extends Model
{
    use HasFactory;

    /**
     * Nom de la table associée (optionnel si respecte la convention Laravel)
     */
    protected $table = 'produits';

    /**
     * Champs assignables en masse
     */
    protected $fillable = [
        'libelle',
        'description',
        'type_produit_id', // Clé étrangère
        'forme_id',
        'sous_categorie_id',
        'nature_id',
        'type_autorisation',
        'etat',
    ];

    // --- SECTION : LISTES RESTREINTES (CONSTANTES) ---

    // Nature : Rouge ou Blanc
    const NATURE_ROUGE = 1;
    const NATURE_BLANC = 2;

    // Type Autorisation : Coupe ou Importation
    const AUTORISATION_COUPE = 1;
    const AUTORISATION_IMPORTATION = 2;

    // État
    const ETAT_ACTIF = 1;
    const ETAT_INACTIF = 0;

    // --- SECTION : RELATIONS ---

    /**
     * Relation avec la table TypeProduit
     * (type_produit_id est la clé étrangère)
     */
    public function typeProduit(): BelongsTo
    {
        return $this->belongsTo(TypeProduit::class, 'type_produit_id');
    }

    // --- SECTION : ACCESSEURS (LOGIQUE MÉTIER) ---

    /**
     * Retourne le libellé textuel de la nature
     */
    public function getNatureLabelAttribute(): string
    {
        return match($this->nature_id) {
            self::NATURE_ROUGE => 'Rouge',
            self::NATURE_BLANC => 'Blanc',
            default => 'Non spécifié',
        };
    }

    /**
     * Retourne le libellé textuel de l'autorisation
     */
    public function getAutorisationLabelAttribute(): string
    {
        return match($this->type_autorisation) {
            self::AUTORISATION_COUPE => 'Coupe',
            self::AUTORISATION_IMPORTATION => 'Importation',
            default => 'Non spécifié',
        };
    }
}