<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Rennokki\QueryCache\Traits\QueryCacheable;

class Activity extends Model
{
    use HasFactory, QueryCacheable;

    protected $fillable = [
        'description',
        'order',
    ];

    /**
     * Specify the amount of time to cache queries.
     * Do not specify or set it to null to disable caching.
     *
     * @var int|\DateTime
     */
    public int|\DateTime $cacheFor = 3600;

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
