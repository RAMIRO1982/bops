<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Coverageable extends Model
{
    use HasFactory;

    public function coverageable(): MorphTo
    {
        return $this->morphTo();
    }

    public function scopeCountries($query)
    {
        return $query->where('coverageable_type', Country::class);
    }

    public function scopeContinents($query)
    {
        return $query->where('coverageable_type', Continent::class);
    }

    public function scopeCities($query)
    {
        return $query->where('coverageable_type', City::class);
    }

    public static function getCoverages()
    {
        $countries = Coverageable::with('coverageable')->countries()->get()->unique('coverageable_id');
        $continents = Coverageable::with('coverageable')->continents()->get()->unique('coverageable_id');
        $cities = Coverageable::with('coverageable')->cities()->get()->unique('coverageable_id');

        return $countries
            ->merge($continents)
            ->merge($cities)
            ->sortBy(function ($coverageable) {
                return $coverageable->coverageable->name;
            });
    }
}
