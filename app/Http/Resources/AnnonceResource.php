<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AnnonceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'titre' => $this->titre,
            'description' => $this->description,
            'prix' => $this->prix,
            'quantite' => $this->quantite,
            'unite' => $this->unite,
            'date_recolte' => $this->date_recolte?->format('Y-m-d'),
            'disponible' => $this->disponible,

            'user' => $this->whenLoaded('user', fn () => [
                'id' => $this->user->id,
                'name' => $this->user->name,
            ]),

            'produit' => new ProduitResource(
                $this->whenLoaded('produit')
            ),

            'regions' => RegionResource::collection(
                $this->whenLoaded('regions')
            ),

            'created_at' => $this->created_at,
        ];
    }
}