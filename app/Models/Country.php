<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class Country extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'continent_id'
    ];

    public function cities(): HasMany
    {
        return $this->hasMany(City::class);
    }

    public function continent(): BelongsTo
    {
        return $this->belongsTo(Continent::class);
    }

    /**
     * @param  array  $continentIds
     * @return Collection
     */
    public static function getCountriesInContinents(array $continentIds): Collection
    {
        return self::whereIn('continent_id', $continentIds)
            ->pluck('id');
    }
}
