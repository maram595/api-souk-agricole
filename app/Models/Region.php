<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
class Region extends Model
{
    use HasFactory;
    protected $fillable = [
        'nom',
        'slug',
    ];

    public function annonces(): BelongsToMany
    {
        return $this->belongsToMany(Annonce::class)
            ->withTimestamps();
    }
}