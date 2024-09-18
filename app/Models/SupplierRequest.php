<?php

namespace App\Models;

use AshAllenDesign\ShortURL\Models\ShortURL;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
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
        'buyer_community_short_url_id',
        'seller_community_short_url_id',
        'state',
        'closed_at',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
    ];

    CONST REQUEST_TYPE = [
        'urgent_purchase' => 'Urgent purchase',
        'regular_purchase' => 'Regular purchase',
        'supplier_prospecting' => 'Supplier prospecting',
        'market_quotation' => 'Price quote (RFQ)',
        'bidding_process' => 'Bidding process (RFP)',
    ];

    CONST STATE = ['active', 'finished'];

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

    public function buyerCommunityShortUrl(): HasOne
    {
        return $this->hasOne(ShortURL::class, 'id','buyer_community_short_url_id');
    }

    public function sellerCommunityShortUrl(): HasOne
    {
        return $this->hasOne(ShortURL::class, 'id','seller_community_short_url_id');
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

    public function finalize(): void
    {
        $this->update(['state' => 'finished']);
    }

    public function toggleState(): void
    {
        $this->state = $this->state === 'active' ? 'finished' : 'active';
        $this->save();
    }
}
