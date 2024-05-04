<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks';

    protected $fillable = [
        'subject',
        'description',
        'email',
    ];

    const SUBJECTS = [
        'troubles' => 'I have trouble with',
        'improvements' => 'Make improvements with',
        'features' => 'It would be good if you had',
        'advertise' => 'I want to advertise on BOPS',
    ];
}
