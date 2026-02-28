<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Schedule extends Model
{
    protected $fillable = ['class_grade', 'data', 'academic_year'];

    protected $casts = [
        'data'        => 'array',
        'class_grade' => 'integer',
    ];
}
