<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProduitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // Règles communes
        $rules = [
            'description'     => 'nullable|string|max:1000',
            'type_produit_id' => 'required|exists:type_produits,id',
            'etat'            => 'nullable|integer|in:0,1',
        ];

        // Ajustement pour le libellé (Exemple : unique sauf pour le produit actuel en cas d'update)
        if ($this->isMethod('post')) {
            // Règles spécifiques à l'ajout
            $rules['libelle'] = 'required|string|max:255|unique:produits,libelle';
        } else {
            // Règles spécifiques à la modification
            $produitId = $this->route('produit'); // Récupère l'ID du produit depuis l'URL
            $rules['libelle'] = [
                'required',
                'string',
                'max:255',
                Rule::unique('produits', 'libelle')->ignore($produitId),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'libelle.required' => 'Le nom du produit est obligatoire.',
            'libelle.unique'   => 'Ce nom de produit existe déjà.',
            'type_produit_id.required' => 'Veuillez choisir une catégorie.',
        ];
    }
}