<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = [
        'student_id',
        'profile',
        'last_name',
        'first_name',
        'gender',
        'email',
        'password',
        'generation_id'
    ];
}
