<?php

namespace App\Models;

use Chelout\RelationshipEvents\Concerns\HasBelongsToManyEvents;
use Chelout\RelationshipEvents\Traits\HasRelationshipObservables;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Rennokki\QueryCache\Traits\QueryCacheable;

class City extends Model
{
    use HasFactory;
    use QueryCacheable;
    use HasBelongsToManyEvents;
    use HasRelationshipObservables;

    protected $fillable = [
        'name', 'country_id'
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

    /**
     * The cache driver to be used.
     *
     * @return string
     */
    protected function cacheDriverValue(): string
    {
        return env('CACHE_DRIVER', 'file');
    }
}
