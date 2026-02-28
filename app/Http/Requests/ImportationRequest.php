<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ImportationRequest extends FormRequest
{
    /**
     * Détermine si l'utilisateur est autorisé à effectuer cette requête.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Obtenir les règles de validation qui s'appliquent à la requête.
     */
    public function rules(): array
    {
        $importationId = $this->route('importation');

        return [
            'num_reference' => [
                'required',
                'string',
                'max:255',
                Rule::unique('importations', 'num_reference')->ignore($importationId),
            ],
            'date_importation' => [
                'required', 
                'date'
            ],
            'origine' => [
                'required', 
                'string', 
                'max:100'
            ], // Ex: Pays de provenance
            'exploitant_id' => [
                'required', 
                'exists:exploitants,id'
            ],
            'direction_id' => [
                'required', 
                'exists:directions,id'
            ],
            'etat' => [
                'integer', 
                'in:0,1'
            ],
        ];
    }

    /**
     * Messages personnalisés.
     */
    public function messages(): array
    {
        return [
            'num_reference.unique' => 'Ce numéro de dossier d\'importation existe déjà.',
            'origine.required'     => 'Le pays d\'origine du bois doit être renseigné.',
            'exploitant_id.exists' => 'L\'exploitant sélectionné n\'est pas valide.',
            'direction_id.exists'  => 'La direction de contrôle n\'existe pas.',
        ];
    }
}