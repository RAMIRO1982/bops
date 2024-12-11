<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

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
        'slug',
        'email',
        'whatsapp',
        'suggested',
    ];

    protected $casts = [
        'confirmed' => 'boolean',
    ];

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

    public function buyerPaymentTerms(): BelongsToMany
    {
        return $this->belongsToMany(Payment::class, 'company_buyer_payment');
    }

    public function sellerPaymentTerms(): BelongsToMany
    {
        return $this->belongsToMany(Payment::class, 'company_seller_payment');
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

    public function companyRegistrationForms(): HasMany
    {
        return $this->hasMany(CompanyRegistrationForm::class)->orderBy('form');
    }

    public function sellers(): HasMany
    {
        return $this->hasMany(User::class)->where('type', 'seller');
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function scopeSearch($query, $name)
    {
        if (! empty($name)) {
            $query->where('name', 'LIKE', "%$name%");
        }

        return $query;
    }

    public function getRating($type = 'general'): int|float
    {
        $reviews = $this->reviews;
        if ($reviews->count() === 0) {
            return 0;
        }

        if ($type === 'product_service') {
            return number_format($reviews->avg('product_service_rating'), 1, '.', '');
        }

        if ($type === 'punctuality') {
            return number_format($reviews->avg('punctuality'), 1, '.', '');
        }

        if ($type === 'communication') {
            return number_format($reviews->avg('communication'), 1, '.', '');
        }

        if ($type === 'value_for_money') {
            return number_format($reviews->avg('value_for_money'), 1, '.', '');
        }

        if ($type === 'customer_support') {
            return number_format($reviews->avg('customer_support'), 1, '.', '');
        }

        $rating = ($reviews->avg('product_service_rating') + $reviews->avg('punctuality') + $reviews->avg('communication') + $reviews->avg('value_for_money') + $reviews->avg('customer_support')) / 5;

        return number_format($rating, 1, '.', '');
    }

    public function setFoundationYearAttribute($value): void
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

    public function getActiveRegistrationForm(): ?int
    {
        return $this->companyRegistrationForms()
            ->where('completed', false)
            ->whereIn('user_type', ['any', auth()->user()->type])
            ->first()?->form;
    }

    public function getCustomerSupportRating()
    {
        return number_format($this->reviews()->avg('customer_support'), 1, '.', '');
    }

    public function getValueForMoneyRating()
    {
        return number_format($this->reviews()->avg('value_for_money'), 1, '.', '');
    }

    public function getCommunicationRating()
    {
        return number_format($this->reviews()->avg('communication'), 1, '.', '');
    }

    public function getPunctualityRating()
    {
        return number_format($this->reviews()->avg('punctuality'), 1, '.', '');
    }

    public function contactingCompanies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_contacts', 'contacted_company_id', 'contacting_company_id')
            ->withPivot('created_at');
    }

    public function contactedCompanies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'company_contacts', 'contacting_company_id', 'contacted_company_id')
            ->withPivot('contacted_at');
    }

    public function visitors(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'company_visitors')->withTimestamps();
    }
}
