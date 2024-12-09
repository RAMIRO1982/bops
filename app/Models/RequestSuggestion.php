<?php

namespace App\Models;

use App\Enums\RequestSuggestionType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Notifications\Notifiable;

class RequestSuggestion extends Model
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'supplier_request_id',
        'user_id',
        'company_id',
        'phone',
        'email',
        'website',
        'known',
        'description',
        'contact_supplier',
    ];

    protected $casts = [
        'known' => RequestSuggestionType::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function supplierRequest(): BelongsTo
    {
        return $this->belongsTo(SupplierRequest::class, 'supplier_request_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function stopNotifications(): MorphMany
    {
        return $this->morphMany(StopNotification::class, 'notifiable');
    }
}
