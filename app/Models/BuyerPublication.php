<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class BuyerPublication extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'buyer_publication_id',
        'content',
    ];

    public function buyerPost(): MorphOne
    {
        return $this->morphOne(BuyerPost::class, 'postable')
            ->with([
                'user' => ['position', 'department', 'company'],
                'parentPublication' => ['user' => ['position', 'department', 'company']],
            ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(BuyerPublication::class)->where('buyer_publication_id', $this->id);
    }

    public function parentPublication(): BelongsTo
    {
        return $this->belongsTo(BuyerPublication::class, 'buyer_publication_id');
    }
}
