<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use Rennokki\QueryCache\Traits\QueryCacheable;

class Continent extends Model
{
    use HasFactory, QueryCacheable;

    protected $fillable = [
        'name',
    ];

    /**
     * Specify the amount of time to cache queries.
     * Do not specify or set it to null to disable caching.
     *
     * @var int|\DateTime
     */
    public int|\DateTime $cacheFor = 3600;

    public function coverage(): MorphOne
    {
        return $this->morphOne(Coverage::class, 'coverageable');
    }

    public function countries(): HasMany
    {
        return $this->hasMany(Country::class);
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
