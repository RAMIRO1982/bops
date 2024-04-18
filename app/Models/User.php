<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Chelout\RelationshipEvents\Concerns\HasBelongsToManyEvents;
use Chelout\RelationshipEvents\Traits\HasRelationshipObservables;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Ramsey\Collection\Collection;
use Rennokki\QueryCache\Traits\QueryCacheable;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;
    use HasBelongsToManyEvents;
    use HasRelationshipObservables;
    use QueryCacheable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'company_id',
        'need_id',
        'city_id',
        'position_id',
        'department_id',
        'whatsapp',
        'phone',
        'sales_email',
        'registration_reminder',
        'completed_registration_form',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'registration_reminder' => 'datetime:Y-m-d H:i:s',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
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

    public function ratings(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'ratings')->withPivot('rating');
    }

    public function supplierRequests(): HasMany
    {
        return $this->hasMany(SupplierRequest::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function ownerCompanies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    public function need(): BelongsTo
    {
        return $this->belongsTo(Need::class);
    }

    public function city(): BelongsTo
    {
        return $this->belongsTo(City::class);
    }

    public function purchasingSegments(): BelongsToMany
    {
        return $this->belongsToMany(Segment::class, 'segment_user');
    }

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    public function position(): BelongsTo
    {
        return $this->belongsTo(Position::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
//        return str_ends_with($this->email, '@yourdomain.com') && $this->hasVerifiedEmail();
        return in_array($this->email, ['ramirorimoldi@gmail.com', 'andresf.rojasl@gmail.com']);
    }

    public static function getCompanyRating(Company $company): mixed
    {
        if (auth()->check()) {
            $rating = Rating::where('company_id', $company->id)
                ->where('user_id', auth()->id())
                ->first();
        }

        return isset($rating) ? $rating->rating : null;
    }

    public function receivedSupplierRequests(): \Illuminate\Database\Eloquent\Collection
    {
        return User::with('supplierRequests')
            ->whereHas('supplierRequests', function ($query) {
                $query->whereNot('user_id', $this->id)
                    ->where('segment_user.created_at', '>=', now()->subDays(7));
            })
            ->get();
    }

    public function sentSupplierRequests(): \Illuminate\Database\Eloquent\Collection
    {
        return $this->supplierRequests()
            ->where('segment_user.created_at', '>=', now()->subDays(7))
            ->get();
    }

    public function setPositionIdAttribute($value): void
    {
        $this->attributes['position_id'] = empty($value) ? null : $value;
    }

    public function setDepartmentIdAttribute($value): void
    {
        $this->attributes['department_id'] = empty($value) ? null : $value;
    }

    public function isBuyer(): bool
    {
        return $this->need->type == 'buyer';
    }

    public function isSupplier(): bool
    {
        return $this->need->type == 'seller';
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
