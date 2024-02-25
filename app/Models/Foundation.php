<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Foundation extends Model
{
    use HasFactory;

    protected $fillable = [
        'description',
        'order',
    ];

    public function companies(): HasMany
    {
        return $this->hasMany(Company::class);
    }

    public function searchConditions(): MorphMany
    {
        return $this->morphMany(SearchCondition::class, 'conditionable');
    }
}
