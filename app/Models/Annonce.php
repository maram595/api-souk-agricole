<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Annonce extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'produit_id',
        'titre',
        'description',
        'prix',
        'quantite',
        'unite',
        'date_recolte',
        'disponible',
    ];

    protected function casts(): array
    {
        return [
            'prix' => 'decimal:2',
            'quantite' => 'decimal:2',
            'date_recolte' => 'date',
            'disponible' => 'boolean',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function produit(): BelongsTo
    {
        return $this->belongsTo(Produit::class);
    }

    public function regions(): BelongsToMany
    {
        return $this->belongsToMany(Region::class)
            ->withTimestamps();
    }
}