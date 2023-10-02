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
}
