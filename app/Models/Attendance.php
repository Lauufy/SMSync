<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Attendance extends Model
{
    use HasFactory;

    protected $table = 'attendances';

    protected $fillable = [

        'student_name',

        'student_id',

        'course',

        'subject',

        'teacher',

        'date',

        'time_in',

        'time_out',

        'status',

        'remarks',

    ];
}