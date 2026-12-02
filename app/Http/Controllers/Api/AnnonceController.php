<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnnonceRequest;
use App\Http\Requests\UpdateAnnonceRequest;
use App\Http\Resources\AnnonceResource;
use App\Models\Annonce;
use Illuminate\Support\Facades\Gate;

class AnnonceController extends Controller
{
    public function index()
    {
        $annonces = Annonce::where('disponible', true)
            ->with(['user', 'produit', 'regions'])
            ->withCount('regions')
            ->latest()
            ->paginate(10);

        return AnnonceResource::collection($annonces);
    }

    public function show(Annonce $annonce)
    {
        $annonce->load(['user', 'produit', 'regions']);

        return new AnnonceResource($annonce);
    }

    public function store(StoreAnnonceRequest $request)
    {
        $data = $request->validated();

        $regionIds = $data['regions'];
        unset($data['regions']);

        $annonce = $request->user()
            ->annonces()
            ->create($data);

        $annonce->regions()->sync($regionIds);

        $annonce->load(['user', 'produit', 'regions']);

        return (new AnnonceResource($annonce))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdateAnnonceRequest $request, Annonce $annonce)
    {
        Gate::authorize('update', $annonce);

        $data = $request->validated();

        if (array_key_exists('regions', $data)) {
            $annonce->regions()->sync($data['regions']);
            unset($data['regions']);
        }

        $annonce->update($data);
        $annonce->load(['user', 'produit', 'regions']);

        return new AnnonceResource($annonce);
    }

    public function destroy(Annonce $annonce)
    {
        Gate::authorize('delete', $annonce);

        $annonce->regions()->detach();
        $annonce->delete();

        return response()->json([
            'message' => 'Annonce supprimée avec succès.',
        ]);
    }
}