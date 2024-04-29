<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Illuminate\Support\Collection;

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

    public static function getRelatedContinentsToCitiesAndCountries(array $cityIds, array $countryIds): Collection
    {
        return self::whereHas('countries', function ($query) use ($countryIds, $cityIds) {
                $query->whereIn('id', $countryIds)
                    ->orWhereHas('cities', function ($query) use ($cityIds) {
                        $query->whereIn('id', $cityIds);
                    });
            })
            ->get();
    }
}
