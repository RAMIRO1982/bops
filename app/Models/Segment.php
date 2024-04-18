<?php

namespace App\Models;

use Chelout\RelationshipEvents\Concerns\HasBelongsToManyEvents;
use Chelout\RelationshipEvents\Traits\HasRelationshipObservables;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Rennokki\QueryCache\Traits\QueryCacheable;

class Segment extends Model
{
    use HasFactory;
    use QueryCacheable;
    use HasBelongsToManyEvents;
    use HasRelationshipObservables;

    protected $fillable = [
        'name', 'industry_id'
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

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    public function keywords() : BelongsToMany
    {
        return $this->belongsToMany(Keyword::class);
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function supplierRequests(): BelongsToMany
    {
        return $this->belongsToMany(SupplierRequest::class);
    }

    public function scopeIndustries($query, $industries)
    {
        if (count($industries) > 0) {
            $query->whereIn('industry_id', $industries);
        }

        return $query;
    }

    public function scopeIndustry($query, $industryId)
    {
        if (!empty($industryId)) {
            $query->where('industry_id', $industryId);
        }

        return $query;
    }

    public function scopeId($query, $id)
    {
        if ($id) {
            $query->where('id', $id);
        }

        return $query;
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
