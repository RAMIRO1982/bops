<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'country_id'
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function getNameWithCountry(): string
    {
        $cityWithCountry = $this->name;

        if (isset($this->country)) {
            $cityWithCountry .= " ({$this->country->name})";
        }

        return $cityWithCountry;
    }

    /**
     * @param  array  $countryIds
     * @param  array  $continentIds
     * @return Collection
     */
    public static function getCitiesInCountriesAndContinents(array $countryIds, array $continentIds): Collection
    {
        return self::whereIn('country_id', $countryIds)
            ->orWhereHas('country', function ($query) use ($continentIds) {
                $query->whereIn('continent_id', $continentIds);
            })
            ->pluck('id');
    }
}
