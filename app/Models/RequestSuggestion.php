<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RequestSuggestion extends Model
{
    use HasFactory;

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

    CONST KNOWN_TYPES = [
        'supplier' => 'I have had it as a supplier',
        'colleagues' => 'Colleagues recommended it to me',
        'ads' => 'Advertising, social networks or business fairs',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public static function getKnowTypes(): array
    {
        return self::KNOWN_TYPES;
    }

    public function supplierRequest(): BelongsTo
    {
        return $this->belongsTo(SupplierRequest::class, 'supplier_request_id');
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
