<?php

namespace App\Models;

use Chelout\RelationshipEvents\Concerns\HasBelongsToManyEvents;
use Chelout\RelationshipEvents\Traits\HasRelationshipObservables;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;
use Rennokki\QueryCache\Traits\QueryCacheable;

class Country extends Model
{
    use HasFactory;
    use QueryCacheable;
    use HasBelongsToManyEvents;
    use HasRelationshipObservables;

    protected $fillable = [
        'name', 'continent_id'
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

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function continent(): BelongsTo
    {
        return $this->belongsTo(Continent::class);
    }

    /**
     * @param  array  $continentIds
     * @return Collection
     */
    public static function getCountriesInContinents(array $continentIds): Collection
    {
        return self::whereIn('continent_id', $continentIds)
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
