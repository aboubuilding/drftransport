<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class EssenceRequest extends FormRequest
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
        $essenceId = $this->route('essence');

        return [
            'libelle' => [
                'required',
                'string',
                'max:150',
                // Empêche les doublons de noms, tout en ignorant l'ID actuel en cas de modification
                Rule::unique('essences', 'libelle')->ignore($essenceId),
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000'
            ],
            'etat' => [
                'nullable',
                'integer',
                'in:0,1'
            ],
        ];
    }

    /**
     * Messages de validation personnalisés.
     */
    public function messages(): array
    {
        return [
            'libelle.required' => 'Le nom de l\'essence est obligatoire.',
            'libelle.unique'   => 'Cette essence de bois est déjà répertoriée dans le système.',
            'etat.in'          => 'Le statut doit être soit Actif (1) soit Inactif (0).',
        ];
    }
}