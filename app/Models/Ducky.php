<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ducky extends Model
{
    protected $fillable = [
        'title',
        'description',
        'difficulty',
        'time_spent_minutes'
    ];
}
