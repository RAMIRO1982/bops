<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Collection;

class Coverage extends Model
{
    use HasFactory;

    protected $table = 'coverages';

    protected $fillable = [
        'coverageable_id',
        'coverageable_type',
        'priority',
    ];

    public function coverageable(): MorphTo
    {
        return $this->morphTo();
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    public function supplierRequests(): BelongsToMany
    {
        return $this->belongsToMany(SupplierRequest::class);
    }

    public function scopeCountry(Builder $query): Builder
    {
        return $query->where('coverageable_type', Country::class);
    }

    public function scopeCity(Builder $query): Builder
    {
        return $query->where('coverageable_type', City::class);
    }

    public function scopeContinent(Builder $query): Builder
    {
        return $query->where('coverageable_type', Continent::class);
    }

    public static function getCountries(): Collection
    {
        return Coverage::with('coverageable')
            ->country()
            ->get()
            ->sortBy('coverageable.name');
    }

    public static function getCities(): Collection
    {
        return self::with('coverageable.country')
            ->city()
            ->get()
            ->sortBy('coverageable.name');
    }

    public static function getContinents(): Collection
    {
        return self::with('coverageable')
            ->continent()
            ->get()
            ->sortBy('coverageable.name');
    }

    public static function getAllSortedForFilter(): Collection
    {
        $countries = self::getCountries();
        $cities = self::getCities();

        $coverages = [];
        self::getContinents()
            ->each(function ($continent) use ($countries, $cities, &$coverages) {
                $coverages[] = $continent;
                $countries->where('coverageable.continent_id', $continent->coverageable_id)
                    ->each(function ($country) use ($cities, &$coverages) {
                        $coverages[] = $country;
                        $coverages[] = $cities->where('coverageable.country_id', $country->coverageable_id);
                    });
            });

        return collect($coverages)->flatten(1)->sortByDesc('priority');
    }

    public function getCustomName(): string
    {
        if(isset($this->coverageable)) {
            return ($this->coverage_type == \App\Models\City::class) ? $this->coverageable->getNameWithCountry() : $this->coverageable->name;
        }

        return '';
    }

    public static function getCoveragesWithRelatedCoverages(array $coverageIds): array
    {
        $cityIds = $countryIds = $continentIds = [];
        self::whereIn('id', $coverageIds)
            ->get()
            ->each(function ($coverage) use (&$cityIds, &$countryIds, &$continentIds) {
                if ($coverage->coverageable_type === Country::class) {
                    $countryIds[] = $coverage->coverageable_id;
                } elseif ($coverage->coverageable_type === Continent::class) {
                    $continentIds[] = $coverage->coverageable_id;
                } elseif ($coverage->coverageable_type === City::class) {
                    $cityIds[] = $coverage->coverageable_id;
                }
            });

        $cities = City::getCitiesInCountriesAndContinents($countryIds, $continentIds);
        $countries = Country::getRelatedCountriesToCitiesAndContinents($cityIds, $continentIds);
        $continents = Continent::getRelatedContinentsToCitiesAndCountries($cityIds, $countryIds);
        $relatedCoverages = self::getCoveragesByCitiesAndCountriesAndContinents($cities, $countries, $continents);

        return array_merge($coverageIds, $relatedCoverages);
    }

    public static function getCoveragesByCitiesAndCountriesAndContinents($cities, $countries, $continents): array
    {
        return self::where(function($query) use ($cities) {
                return $query->whereIn('coverageable_id', $cities->pluck('id')->toArray())
                    ->city();
            })
            ->orWhere(function($query) use ($countries) {
                return $query->whereIn('coverageable_id', $countries->pluck('id')->toArray())
                    ->country();
            })
            ->orWhere(function($query) use ($continents) {
                return $query->whereIn('coverageable_id', $continents->pluck('id')->toArray())
                    ->continent();
            })
            ->pluck('id')
            ->toArray();
    }
}
