<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class BuyerPost extends Model
{
    use HasFactory;

    protected $fillable = [
        'postable_id', 'postable_type',
    ];

    public function postable(): MorphTo
    {
        return $this->morphTo();
    }
}
