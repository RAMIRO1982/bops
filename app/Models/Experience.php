<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Experience extends Model
{
    use HasFactory;

    protected $fillable = [
        'detail', 'order'
    ];

    public function companies()
    {
        return $this->hasMany(Company::class);
    }
}
