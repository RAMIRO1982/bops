<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RequestSuggestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_request_id',
        'company',
        'phone',
        'email',
        'website',
        'known',
        'description',
    ];
}
