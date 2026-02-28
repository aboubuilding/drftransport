<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CoupeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'num_reference' => 'required|string|max:50',
            'date_coupe'    => 'required|date',
            'type_coupe'    => 'required|integer',
            'exploitant_id' => 'required|exists:exploitants,id',
            'direction_id'  => 'required|exists:directions,id',
            'superficie'    => 'nullable|numeric',
            
            // Validation des tableaux (Détails essences)
            'details'                     => 'nullable|array',
            'details.*.essence_id'        => 'required_with:details|exists:essences,id',
            'details.*.nombre_pied'       => 'nullable|integer|min:0', // Optionnel
            'details.*.volume'            => 'nullable|numeric|min:0',  // Optionnel
            
            // Validation des sciages
            'sciages'                    => 'nullable|array',
            'sciages.*.produit_id'       => 'required_with:sciages|exists:produits,id',
            'sciages.*.quantite'         => 'required_with:sciages|numeric|min:0',
        ];
    }

    /**
     * Personnalisation des noms de champs (attributs)
     */
    public function attributes(): array
    {
        return [
            'num_reference' => 'référence',
            'date_coupe'    => 'date de coupe',
            'type_coupe'    => 'type de coupe',
            'exploitant_id' => 'exploitant',
            'direction_id'  => 'direction',
            'details.*.essence_id'  => 'essence',
            'sciages.*.produit_id'  => 'produit de sciage',
        ];
    }

    /**
     * Personnalisation des messages d'erreur en français
     */
    public function messages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'date'     => 'La :attribute n’est pas une date valide.',
            'exists'   => 'La valeur sélectionnée pour :attribute est invalide.',
            'integer'  => 'Le champ :attribute doit être un nombre entier.',
            'numeric'  => 'Le champ :attribute doit être un nombre.',
            'min'      => 'Le champ :attribute doit être au moins de :min.',
            'required_with' => 'Vous devez préciser le/la :attribute si vous ajoutez une ligne.',
        ];
    }
}