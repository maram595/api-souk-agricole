<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateAnnonceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'produit_id' => ['sometimes', 'required', 'exists:produits,id'],
            'titre' => ['sometimes', 'required', 'string', 'max:150'],
            'description' => ['sometimes', 'required', 'string'],
            'prix' => ['sometimes', 'required', 'numeric', 'min:0'],
            'quantite' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'unite' => ['sometimes', 'required', 'string', 'max:30'],
            'date_recolte' => ['sometimes', 'nullable', 'date'],
            'disponible' => ['sometimes', 'boolean'],
            'regions' => ['sometimes', 'required', 'array', 'min:1'],
            'regions.*' => ['required', 'integer', 'distinct', 'exists:regions,id'],
        ];
    }
}