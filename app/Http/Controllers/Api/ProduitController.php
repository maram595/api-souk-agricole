<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\AnnonceResource;
use App\Http\Resources\ProduitResource;
use App\Models\Produit;

class ProduitController extends Controller
{
    public function index()
    {
        $produits = Produit::query()
            ->withCount('annonces')
            ->orderBy('nom')
            ->paginate(10);

        return ProduitResource::collection($produits);
    }

    public function show(Produit $produit)
    {
        $produit->loadCount('annonces');

        return new ProduitResource($produit);
    }

    public function annonces(Produit $produit)
    {
        $annonces = $produit->annonces()
            ->where('disponible', true)
            ->with(['user', 'produit', 'regions'])
            ->latest()
            ->paginate(10);

        return AnnonceResource::collection($annonces);
    }
}