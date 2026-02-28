<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DirectionRequest extends FormRequest
{
    /**
     * Autorisation
     */
    public function authorize(): bool
    {
        return true; // à adapter si tu utilises des policies
    }

    /**
     * Règles de validation
     */
    public function rules(): array
    {
        return [
            'nom_prefecture' => 'required|string|max:255',
            'nom_dp'         => 'required|string|max:255',
            'etat'           => 'nullable|in:0,1',
        ];
    }

    /**
     * Messages personnalisés
     */
    public function messages(): array
    {
        return [
            'nom_prefecture.required' => 'Le nom de la préfecture est obligatoire.',
            'nom_prefecture.string'   => 'Le nom de la préfecture doit être une chaîne valide.',
            'nom_prefecture.max'      => 'Le nom de la préfecture ne doit pas dépasser 255 caractères.',

            'nom_dp.required' => 'Le nom de la direction (DP) est obligatoire.',
            'nom_dp.string'   => 'Le nom de la direction doit être une chaîne valide.',
            'nom_dp.max'      => 'Le nom de la direction ne doit pas dépasser 255 caractères.',

            'etat.in' => 'Le statut doit être 0 (inactif) ou 1 (actif).',
        ];
    }

    /**
     * Nettoyage des données avant validation
     */
    protected function prepareForValidation()
    {
        $this->merge([
            'nom_prefecture' => trim($this->nom_prefecture),
            'nom_dp'         => trim($this->nom_dp),
        ]);
    }
}