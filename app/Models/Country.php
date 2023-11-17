<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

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

    public function companies(): MorphToMany
    {
        return $this->morphToMany(Company::class, 'coverageable');
    }

    public function delete(): void
    {
        $this->companies()->detach();
        parent::delete();
    }
}
