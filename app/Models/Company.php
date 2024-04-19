<?php

namespace App\Models;

use Chelout\RelationshipEvents\Concerns\HasBelongsToManyEvents;
use Chelout\RelationshipEvents\Traits\HasRelationshipObservables;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Rennokki\QueryCache\Traits\QueryCacheable;

class Company extends Model
{
    use HasFactory;
    use QueryCacheable;
    use HasBelongsToManyEvents;
    use HasRelationshipObservables;

    protected $fillable = [
        'name',
        'description',
        'public',
        'multinational',
        'user_id',
        'sales',
        'employees',
        'website',
        'type_clients',
        'foundation_year',
        'tax_id',
        'address',
        'differential',
        'video_link',
        'logo',
        'catalog',
        'confirmed',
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

    public function activities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class);
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(City::class);
    }

    public function coverages(): BelongsToMany
    {
        return $this->belongsToMany(Coverage::class);
    }

    public function segments(): BelongsToMany
    {
        return $this->belongsToMany(Segment::class);
    }

    public function certifications(): BelongsToMany
    {
        return $this->belongsToMany(Certification::class);
    }

    public function payments(): BelongsToMany
    {
        return $this->belongsToMany(Payment::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function challenges(): BelongsToMany
    {
        return $this->belongsToMany(Challenge::class);
    }

    public function businessChallenges(): BelongsToMany
    {
        return $this->belongsToMany(Challenge::class)->where('type', 'business');
    }

    public function purchasingChallenges(): BelongsToMany
    {
        return $this->belongsToMany(Challenge::class)->where('type', 'purchasing');
    }

    public function salesChallenges(): BelongsToMany
    {
        return $this->belongsToMany(Challenge::class)->where('type', 'sales');
    }

    public function products(): BelongsToMany
    {
        return $this->belongsToMany(Product::class);
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class);
    }

    public function sellers(): HasMany
    {
        return $this->hasMany(User::class)->whereHas('need', function ($query) {
            $query->where('type', 'seller');
        });
    }
    public function scopeSearch($query, $name)
    {
        if (!empty($name)) {
            $query->where('name', 'LIKE', "%$name%");
        }

        return $query;
    }

    public function ratings(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'ratings')->withPivot('rating');
    }

    /**
     * @return float|int
     */
    public function getRating(): int|float
    {
        $ratings = Rating::where('company_id', $this->id)
            ->get();

        $totalCompanyRating = 0;
        $ratings->each(function ($rating) use (&$totalCompanyRating) {
            $totalCompanyRating += $rating->rating;
        });

        if ($ratings->count() > 0) {
            return $totalCompanyRating / $ratings->count();
        }

        return 0;
    }

    function setFoundationYearAttribute($value): void
    {
        $this->attributes['foundation_year'] = empty($value) ? null : $value;
    }

    public function setPublicAttribute($value): void
    {
        if ($value === '') {
            $this->attributes['public'] = null;
            return;
        }

        $this->attributes['public'] = empty($value) ? 0 : 1;
    }

    public function setSalesAttribute($value): void
    {
        $this->attributes['sales'] = empty($value) ? 0 : $value;
    }

    public function setEmployeesAttribute($value): void
    {
        $this->attributes['employees'] = empty($value) ? 0 : $value;
    }

    public function setMultinationalAttribute($value): void
    {
        if (empty($value)) {
            $this->attributes['multinational'] = 0;
            return;
        }

        $this->attributes['multinational'] = $value;
    }

    public function companyRegistrationForms(): HasMany
    {
        return $this->hasMany(CompanyRegistrationForm::class)->orderBy('form');
    }

    public function getActiveRegistrationForm(): int|null
    {
        return $this->companyRegistrationForms()
            ->where('completed', false)
            ->whereIn('user_type', ['any', auth()->user()->need->type])
            ->first()?->form;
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
