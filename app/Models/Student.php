<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'gender',
        'dob',
        'profile_picture',
        'course',
        'hobbies',
        'is_active',
    ];

    protected $casts = [
        'dob' => 'date',
        'hobbies' => 'array',
        'is_active' => 'boolean',
    ];
}
