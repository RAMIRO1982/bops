<?php

namespace App\Models;

use Chelout\RelationshipEvents\Concerns\HasBelongsToManyEvents;
use Chelout\RelationshipEvents\Traits\HasRelationshipObservables;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Support\Collection;
use Rennokki\QueryCache\Traits\QueryCacheable;

class Coverage extends Model
{
    use HasFactory;
    use QueryCacheable;
    use HasBelongsToManyEvents;
    use HasRelationshipObservables;

    protected $table = 'coverages';

    protected $fillable = [
        'coverageable_id',
        'coverageable_type',
    ];

    /**
     * Specify the amount of time to cache queries.
     * Do not specify or set it to null to disable caching.
     *
     * @var int|\DateTime
     */
    public int|\DateTime $cacheFor = 3600;

    /**
     * Invalidate the cache automatically
     * upon update in the database.
     *
     * @var bool
     */
    protected static bool $flushCacheOnUpdate = true;

    public function coverageable(): MorphTo
    {
        return $this->morphTo();
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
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

        return collect($coverages)->flatten(1);
    }

    /**
     * The cache driver to be used.
     *
     * @return string
     */
    protected function cacheDriverValue(): string
    {
        return env('CACHE_DRIVER', 'file');
    }

    public function getCustomName(): string
    {
        if(isset($this->coverageable)) {
            return ($this->coverage_type == \App\Models\City::class) ? $this->coverageable->getNameWithCountry() : $this->coverageable->name;
        }

        return '';
    }

    public static function getCoveragesInsideCoverages(array $coverageIds): array
    {
        $countryIds = $continentIds = [];
        self::whereIn('id', $coverageIds)
            ->get()
            ->each(function ($coverage) use (&$countryIds, &$continentIds) {
                if ($coverage->coverageable_type === Country::class) {
                    $countryIds[] = $coverage->coverageable_id;
                } elseif ($coverage->coverageable_type === Continent::class) {
                    $continentIds[] = $coverage->coverageable_id;
                }
            });

        $cities = City::getCitiesInCountriesAndContinents($countryIds, $continentIds);

        $coverageCities = self::getCoveragesByCities($cities);

        $countries = Country::getCountriesInContinents($continentIds);

        $coverageCountry = self::getCoveragesByCountries($countries);

        return array_merge($coverageIds, $coverageCities, $coverageCountry);
    }

    public static function getCoveragesByCities($cityIds): array
    {
        return self::whereIn('coverageable_id', $cityIds)
            ->city()
            ->pluck('id')
            ->toArray();
    }

    public static function getCoveragesByCountries($countryIds): array
    {
        return self::whereIn('coverageable_id', $countryIds)
            ->country()
            ->pluck('id')
            ->toArray();
    }
}
