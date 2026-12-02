<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Produit extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'slug',
        'description',
    ];

    public function annonces(): HasMany
    {
        return $this->hasMany(Annonce::class);
    }
}