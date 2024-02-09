<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'public',
        'multinational',
        'email',
        'user_id',
        'experience_id',
        'sale_id',
        'employee_id',
        'registration_reminder',
        'active_registration_form',
        'foundation_id',
        'website',
        'type_clients',
    ];

    protected $casts = [
        'registration_reminder' => 'datetime:Y-m-d H:i:s',
    ];

    public function experience(): BelongsTo
    {
        return $this->belongsTo(Experience::class);
    }

    public function foundation(): BelongsTo
    {
        return $this->belongsTo(Foundation::class);
    }

    public function locations(): BelongsToMany
    {
        return $this->belongsToMany(City::class);
    }

    public function cities(): MorphToMany
    {
        return $this->morphedByMany(City::class, 'coverageable');
    }

    public function countries(): MorphToMany
    {
        return $this->morphedByMany(Country::class, 'coverageable');
    }

    public function continents(): MorphToMany
    {
        return $this->morphedByMany(Continent::class, 'coverageable');
    }

    public function segments(): BelongsToMany
    {
        return $this->belongsToMany(Segment::class);
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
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

    public function scopeSearch($query, $name)
    {
        if (!empty($name)) {
            $query->where('name', 'LIKE', "%$name%");
        }

        return $query;
    }

    public function keywords(): BelongsToMany
    {
        return $this->belongsToMany(Keyword::class);
    }

    public function ratings(): HasMany
    {
        return $this->hasMany(Rating::class);
    }

    /**
     * @return float|int
     */
    public function getRating(): int|float
    {
        if ($this->ratings->count() > 0) {
            $totalRating = $this->ratings
                ->map(function ($rating) {
                    return $rating->rating;
                })
                ->sum();

            $companyRating = $totalRating / $this->ratings->count();
        }

        return $companyRating ?? 0;
    }

    public function showRegistrationReminder(): bool
    {
        return $this->registration_reminder->diffInHours(now()) >= 24 && !is_null($this->active_registration_form);
    }
}
