<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id', 'user_id', 'product_service_rating', 'punctuality', 'communication', 'value_for_money', 'customer_support', 'product_service_description', 'comments',
    ];

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getRating(): float
    {
        $average = ($this->product_service_rating + $this->punctuality + $this->communication + $this->value_for_money + $this->customer_support) / 5;

        return number_format($average, 1, '.', '');
    }
}
