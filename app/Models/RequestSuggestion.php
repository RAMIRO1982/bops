<?php

namespace App\Models;

use Chelout\RelationshipEvents\Concerns\HasBelongsToManyEvents;
use Chelout\RelationshipEvents\Traits\HasRelationshipObservables;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Rennokki\QueryCache\Traits\QueryCacheable;

class RequestSuggestion extends Model
{
    use HasFactory;
    use QueryCacheable;
    use HasBelongsToManyEvents;
    use HasRelationshipObservables;

    protected $fillable = [
        'supplier_request_id',
        'user_id',
        'company',
        'phone',
        'email',
        'website',
        'known',
        'description',
    ];

    CONST KNOWN_TYPES = [
        'supplier' => 'I have had it as a supplier',
        'colleagues' => 'Colleagues recommended it to me',
        'ads' => 'Advertising, social networks or business fairs',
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

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function getKnowTypes(): array
    {
        return self::KNOWN_TYPES;
    }

    public function supplierRequest(): BelongsTo
    {
        return $this->belongsTo(SupplierRequest::class, 'supplier_request_id');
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
