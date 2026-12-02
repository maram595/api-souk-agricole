<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAnnonceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'produit_id' => ['required', 'exists:produits,id'],
            'titre' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string'],
            'prix' => ['required', 'numeric', 'min:0'],
            'quantite' => ['required', 'numeric', 'gt:0'],
            'unite' => ['required', 'string', 'max:30'],
            'date_recolte' => ['nullable', 'date'],
            'disponible' => ['sometimes', 'boolean'],
            'regions' => ['required', 'array', 'min:1'],
            'regions.*' => ['required', 'integer', 'distinct', 'exists:regions,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'produit_id.required' => 'Le produit est obligatoire.',
            'produit_id.exists' => 'Le produit sélectionné est invalide.',
            'titre.required' => 'Le titre est obligatoire.',
            'description.required' => 'La description est obligatoire.',
            'prix.required' => 'Le prix est obligatoire.',
            'prix.min' => 'Le prix doit être positif ou nul.',
            'quantite.required' => 'La quantité est obligatoire.',
            'quantite.gt' => 'La quantité doit être supérieure à zéro.',
            'unite.required' => "L'unité est obligatoire.",
            'regions.required' => 'Choisissez au moins une région.',
            'regions.*.exists' => 'Une région sélectionnée est invalide.',
        ];
    }
}