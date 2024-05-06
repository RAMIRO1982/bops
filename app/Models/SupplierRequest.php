<?php

namespace App\Models;

use AshAllenDesign\ShortURL\Models\ShortURL;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class SupplierRequest extends Model
{
    use HasFactory;

    protected $table = 'supplier_requests';

    protected $fillable = [
        'user_id',
        'description',
        'required_product',
        'purchase_email',
        'request_type',
        'network_buyers',
        'related_suppliers',
        'sos',
    ];

    CONST REQUEST_TYPE = [
        'bidding_process' => 'Bidding process',
        'market_quotation' => 'Market price quotation',
        'priority_purchase' => 'Priority purchase',
        'regular_purchase' => 'Regular purchase',
        'supplier_prospecting' => 'Supplier prospecting',
        'urgent_purchase' => 'Urgent purchase',
    ];

    public function segments(): BelongsToMany
    {
        return $this->belongsToMany(Segment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function coverages(): BelongsToMany
    {
        return $this->belongsToMany(Coverage::class, 'coverage_supplier_request');
    }

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class, 'activity_supplier_request');
    }

    public function suggestions(): HasMany
    {
        return $this->hasMany(RequestSuggestion::class);
    }

    public static function getRequestTypes(): array
    {
        return self::REQUEST_TYPE;
    }

    public static function getShortUrl($url): string
    {
        $shortUrl = ShortURL::where('destination_url', $url)->first();

        if ($shortUrl) {
            return $shortUrl->default_short_url;
        }

        $shortURLObject = app(\AshAllenDesign\ShortURL\Classes\Builder::class)
            ->destinationUrl($url)
            ->make();

        return $shortURLObject->default_short_url;
    }
}
