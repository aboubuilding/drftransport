<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TypeProduitRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Règles de validation pour l'ajout et la modification.
     */
    public function rules(): array
    {
        // Récupérer l'ID de la ressource en cas d'update (pour la règle unique)
        // 'type_produit' correspond au nom du paramètre dans votre route
        $typeProduitId = $this->route('type_produit');

        return [
            'libelle' => [
                'required',
                'string',
                'max:255',
                Rule::unique('type_produits', 'libelle')->ignore($typeProduitId),
            ],
            'description' => 'nullable|string|max:500',
            'etat'        => 'nullable|integer|in:0,1',
        ];
    }

    /**
     * Messages d'erreur personnalisés.
     */
    public function messages(): array
    {
        return [
            'libelle.required' => 'Le libellé du type de produit est obligatoire.',
            'libelle.unique'   => 'Ce type de produit existe déjà dans la base de données.',
            'etat.in'          => 'La valeur de l\'état est invalide.',
        ];
    }
}