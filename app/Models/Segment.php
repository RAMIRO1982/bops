<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Segment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'industry_id'
    ];

    public function industry(): BelongsTo
    {
        return $this->belongsTo(Industry::class);
    }

    public function companies(): BelongsToMany
    {
        return $this->belongsToMany(Company::class);
    }

    public function keywords(): HasMany
    {
        return $this->hasMany(Keyword::class);
    }

    public function scopeIndustries($query, $industries)
    {
        if (count($industries) > 0) {
            $query->whereIn('industry_id', $industries);
        }

        return $query;
    }

    public function scopeIndustry($query, $industryId)
    {
        if (!empty($industryId)) {
            $query->where('industry_id', $industryId);
        }

        return $query;
    }

    public function scopeId($query, $id)
    {
        if ($id) {
            $query->where('id', $id);
        }

        return $query;
    }
}
