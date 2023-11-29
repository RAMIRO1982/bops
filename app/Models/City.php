<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class City extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'country_id'
    ];

    public function country(): BelongsTo
    {
        return $this->belongsTo(Country::class);
    }

    public function locatedCompanies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class, 'city_company');
    }

    public function companies(): MorphToMany
    {
        return $this->morphToMany(Company::class, 'coverageable');
    }

    public function getNameWithCountry()
    {
        $cityWithCountry = $this->name;
        if (isset($this->country)) {
            $cityWithCountry .= " ({$this->country->name})";
        }
        return $cityWithCountry;
    }
}
