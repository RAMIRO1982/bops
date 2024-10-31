<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Need extends Model
{
    use HasFactory;

    protected $fillable = [
        'description', 'type',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
