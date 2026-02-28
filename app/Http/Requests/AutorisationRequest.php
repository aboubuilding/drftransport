<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AutorisationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // On récupère l'ID de l'autorisation s'il existe (cas de la modification)
        $autorisationId = $this->route('autorisation') ?? $this->id;

        return [
            // La référence doit être unique, sauf pour l'enregistrement actuel en cas de modif
            'num_reference' => [
                'required',
                'string',
                Rule::unique('autorisations', 'num_reference')->ignore($autorisationId),
            ],
            'date_autorisation' => 'required|date',
            'type_autorisation' => 'required|in:1,2', // 1: Coupe, 2: Importation
            'exploitant_id'     => 'required|exists:exploitants,id',
            'direction_id'      => 'required|exists:directions,id',
            
            // source_id représente soit coupe_id soit importation_id selon le type
            'source_id'         => 'required|integer', 

            // Validation des produits (détails)
            'produits'              => 'required|array|min:1',
            'produits.*.produit_id' => 'required|exists:produits,id',
            'produits.*.quantite'   => 'required|numeric|gt:0',
        ];
    }

    public function messages(): array
    {
        return [
            'num_reference.unique' => 'Cette référence d\'autorisation existe déjà.',
            'produits.required'    => 'Vous devez ajouter au moins un produit à l\'autorisation.',
            'produits.*.quantite.gt' => 'La quantité doit être supérieure à zéro.',
        ];
    }
}