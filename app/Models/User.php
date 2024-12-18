<?php

namespace App\Models;

use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements FilamentUser, HasAvatar, MustVerifyEmail
{
    use HasApiTokens;
    use HasFactory;
    use HasProfilePhoto;
    use Notifiable;
    use TwoFactorAuthenticatable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'lastname',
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
        'locale',
        'type',
        'community_id',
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
        'password' => 'hashed',
    ];

    /**
     * The accessors to append to the model's array form.
     *
     * @var array<int, string>
     */
    protected $appends = [
        'profile_photo_url',
    ];

    public function supplierRequests(): HasMany
    {
        return $this->hasMany(SupplierRequest::class);
    }

    public function requestSuggestions(): HasMany
    {
        return $this->hasMany(RequestSuggestion::class);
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

    public function chats(): BelongsToMany
    {
        return $this->belongsToMany(Chat::class);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        //        return str_ends_with($this->email, '@yourdomain.com') && $this->hasVerifiedEmail();
        return in_array($this->email, ['ramirorimoldi@gmail.com', 'andresf.rojasl@gmail.com', 'dolmusm@gmail.com', 'joragar_av@hotmail.com']);
        //        return in_array($this->email, User::where('admin', true)->get()->pluck('email')->toArray());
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
        return $this->type == 'buyer';
    }

    public function isSeller(): bool
    {
        return $this->type == 'seller';
    }

    public function leftReview($companyId): bool
    {
        return Review::where('company_id', $companyId)
            ->where('user_id', $this->id)
            ->exists();
    }

    public function getRating($companyId): ?float
    {
        $review = Review::where('company_id', $companyId)
            ->where('user_id', $this->id)
            ->first();

        return $review?->getRating();
    }

    public function unreadMessages()
    {
        return ChatMessage::whereHas('chat', function ($query) {
            $query->whereHas('users', function ($query) {
                $query->where('users.id', $this->id);
            });
        })
            ->whereNull('read_at')
            ->where('user_id', '!=', $this->id)
            ->get();
    }

    public function fullName(): Attribute
    {
        return Attribute::make(
            get: function () {
                $fullUserName = $this->name;
                if ($this->lastname) {
                    $fullUserName .= ' '.$this->lastname;
                }

                return $fullUserName;
            }
        );
    }

    protected function defaultProfilePhotoUrl(): string
    {
        $name = mb_substr($this->name, 0, 1);

        if (isset($this->lastname)) {
            $name .= ' '.mb_substr($this->lastname, 0, 1);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($name).'&color=FFFFFF&background=336699';
    }

    public function getFilamentAvatarUrl(): ?string
    {
        $name = mb_substr($this->name, 0, 1);

        if (isset($this->lastname)) {
            $name .= ' '.mb_substr($this->lastname, 0, 1);
        }

        return 'https://ui-avatars.com/api/?name='.urlencode($name).'&color=FFFFFF&background=336699';
    }

    public function publications(): HasMany
    {
        return $this->hasMany(BuyerPublication::class);
    }

    public function community(): BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function stopNotifications(): MorphMany
    {
        return $this->morphMany(StopNotification::class, 'notifiable');
    }

    public function visitors(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_visitors')->withTimestamps();
    }

    public function scopeIsBops(Builder $query): Builder
    {
        return $query->whereIn('email', ['ramirorimoldi@gmail.com', 'andresf.rojasl@gmail.com', 'dolmusm@gmail.com', 'joragar_av@hotmail.com']);
    }
}
