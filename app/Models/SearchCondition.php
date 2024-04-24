<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class SearchCondition extends Model
{
    use HasFactory;

    protected $fillable = [
        'conditionable_id',
        'conditionable_type',
        'condition',
    ];

    public function conditionable(): MorphTo
    {
        return $this->morphTo();
    }
}
