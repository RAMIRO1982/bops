<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SupplierRequest extends Model
{
    use HasFactory;

    protected $table = 'segment_user';

    protected $fillable = [
        'user_id',
        'segment_id',
        'phone',
        'description',
    ];

    public function segment()
    {
        return $this->belongsTo(Segment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
