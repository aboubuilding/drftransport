<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TransportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'autorisation_id' => 'required|exists:autorisations,id',
            'date_transport'  => 'required|date|before_or_equal:today',
            
            // Validation des détails du transport
            'details'                          => 'required|array|min:1',
            'details.*.detail_autorisation_id' => 'required|exists:detail_autorisations,id',
            'details.*.produit_id'             => 'required|exists:produits,id',
            'details.*.quantite'               => 'required|numeric|gt:0',
        ];
    }

    public function messages(): array
    {
        return [
            'date_transport.before_or_equal' => 'La date de transport ne peut pas être dans le futur.',
            'details.*.quantite.numeric'     => 'La quantité transportée doit être un nombre.',
        ];
    }
}