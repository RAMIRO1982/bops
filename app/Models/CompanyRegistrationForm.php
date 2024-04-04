<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyRegistrationForm extends Model
{
    protected $fillable = [
        'company_id',
        'form',
        'user_type',
        'completed',
    ];
}
