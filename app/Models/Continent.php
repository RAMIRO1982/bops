<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Continent extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    public function countries(): HasMany
    {
        return $this->hasMany(Country::class);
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
