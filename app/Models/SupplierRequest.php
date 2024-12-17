<?php

namespace App\Models;

use App\Enums\SupplierRequestType;
use AshAllenDesign\ShortURL\Models\ShortURL;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;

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
        'rated',
    ];

    protected $casts = [
        'closed_at' => 'datetime',
        'request_type' => SupplierRequestType::class,
        'network_buyers' => 'boolean',
        'related_suppliers' => 'boolean',
        'sos' => 'boolean',
    ];

    const STATE = ['active', 'finished'];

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
        return $this->hasOne(ShortURL::class, 'id', 'buyer_community_short_url_id');
    }

    public function sellerCommunityShortUrl(): HasOne
    {
        return $this->hasOne(ShortURL::class, 'id', 'seller_community_short_url_id');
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
        $this->update([
            'state' => 'finished',
            'closed_at' => now(),
        ]);
    }

    public function isFinished(): bool
    {
        return $this->state === 'finished';
    }

    public function buyerPost(): MorphOne
    {
        return $this->morphOne(BuyerPost::class, 'postable')
            ->with([
                'segments', 'coverages.coverageable', 'activities', 'buyerCommunityShortUrl',
                'user' => ['position', 'department', 'company'],
            ])
            ->where('network_buyers', 1);
    }

    public function getLinkedInMessage(): string
    {
        $title = self::toBold($this->required_product);

        if ($this->coverages->count() > 0) {
            $title .= ' '.__('in').' '.implode(', ', $this->coverages->map(fn($coverage
                ) => SupplierRequest::toBold($coverage->coverageable->name))->toArray());
        }

        $activity = '';
        if ($this->activities->count() > 0) {
            $activity = "\n📌 ".__('Seeking').': ';
            $activity .= implode(', ', $this->activities->map(fn($activity
            ) => SupplierRequest::toBold($activity->description))->toArray());
        }

        $segments = '';
        if ($this->segments->count() > 0) {
            $segments = "\n🔖 ".__('Categories').': ';
            $segments .= implode(', ',
                $this->segments->map(fn($segment) => SupplierRequest::toBold($segment->name))->toArray());
        }

        $deadline = '⏳ '.__('Ends').': '.SupplierRequest::toBold($this->closed_at->format('d/m/Y'));

        $hashtags = '';
        if ($this->coverages->count() > 0) {
            $hashtags .= '#'.implode(' #',
                    $this->coverages->map(fn($coverage) => ucfirst(\Str::camel(\Str::replace(' ', '',
                        ucwords($coverage->coverageable->name)))))->toArray());
        }

        if ($this->segments->count() > 0) {
            $hashtags .= ' #'.implode(' #',
                    $this->segments->map(fn($segment) => ucfirst(\Str::camel(\Str::replace(' ', '',
                        ucwords($segment->name)))))->toArray());
        }

        if ($this->activities->count() > 0) {
            $hashtags .= ' #'.implode(' #',
                    $this->activities->map(fn($activity) => ucfirst(\Str::camel(\Str::replace(' ', '',
                        ucwords($activity->description)))))->toArray());
        }

        $message = "
                🔍 {$title}
                {$activity}
                {$segments}

                {$deadline}

                🚀 ".__('Apply now').": {$this->sellerCommunityShortUrl->default_short_url}

                {$hashtags}
            ";
        return $message;
    }

    public static function toBold($text): string
    {
        $alphabet = [
            'A' => '𝐀', 'B' => '𝐁', 'C' => '𝐂', 'D' => '𝐃', 'E' => '𝐄',
            'F' => '𝐅', 'G' => '𝐆', 'H' => '𝐇', 'I' => '𝐈', 'J' => '𝐉',
            'K' => '𝐊', 'L' => '𝐋', 'M' => '𝐌', 'N' => '𝐍', 'O' => '𝐎',
            'P' => '𝐏', 'Q' => '𝐐', 'R' => '𝐑', 'S' => '𝐒', 'T' => '𝐓',
            'U' => '𝐔', 'V' => '𝐕', 'W' => '𝐖', 'X' => '𝐗', 'Y' => '𝐘',
            'Z' => '𝐙',
            'a' => '𝐚', 'b' => '𝐛', 'c' => '𝐜', 'd' => '𝐝', 'e' => '𝐞',
            'f' => '𝐟', 'g' => '𝐠', 'h' => '𝐡', 'i' => '𝐢', 'j' => '𝐣',
            'k' => '𝐤', 'l' => '𝐥', 'm' => '𝐦', 'n' => '𝐧', 'o' => '𝐨',
            'p' => '𝐩', 'q' => '𝐪', 'r' => '𝐫', 's' => '𝐬', 't' => '𝐭',
            'u' => '𝐮', 'v' => '𝐯', 'w' => '𝐰', 'x' => '𝐱', 'y' => '𝐲',
            'z' => '𝐳', '0' => '𝟎', '1' => '𝟏', '2' => '𝟐', '3' => '𝟑',
            '4' => '𝟒', '5' => '𝟓', '6' => '𝟔', '7' => '𝟕', '8' => '𝟖',
            '9' => '𝟗',
            'á' => 'á', 'é' => 'é', 'í' => 'í', 'ó' => 'ó', 'ú' => 'ú',
            'ñ' => 'ñ', 'ü' => 'ü',
            'Á' => 'Á', 'É' => 'É', 'Í' => 'Í', 'Ó' => 'Ó', 'Ú' => 'Ú',
            'Ñ' => 'Ñ', 'Ü' => 'Ü',
        ];

        return strtr($text, $alphabet);
    }
}
