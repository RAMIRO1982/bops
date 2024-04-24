<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Continent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function coverage(): MorphOne
    {
        return $this->morphOne(Coverage::class, 'coverageable');
    }

    public function countries(): HasMany
    {
        return $this->hasMany(Country::class);
    }
}
