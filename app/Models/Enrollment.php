<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enrollment extends Model
{
    protected $fillable = [

        'student_id',

        'first_name',
        'middle_name',
        'last_name',

        'course',
        'year_level',

        'school_year',
        'semester',

        'enrollment_date',

        'tuition_fee',
        'payment',
        'balance',

        'payment_proof',

        'status',

    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($enrollment) {

            $enrollment->balance =
                $enrollment->tuition_fee - $enrollment->payment;

            $enrollment->status =
                $enrollment->balance <= 0
                ? 'Enrolled'
                : 'Pending';

            $enrollment->enrollment_date = now();

        });

        static::updating(function ($enrollment) {

            $enrollment->balance =
                $enrollment->tuition_fee - $enrollment->payment;

            $enrollment->status =
                $enrollment->balance <= 0
                ? 'Enrolled'
                : 'Pending';

        });
    }
}