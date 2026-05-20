<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\Enrollment;

class DashboardController extends Controller
{
    public function index()
    {
        return view('index', [
            // for table display
            'students' => Student::latest()->get(),

            // for stats (SAFE - no collection errors)
            'studentCount' => Student::count(),
            'teacherCount' => Teacher::count(),
            'enrollmentCount' => Enrollment::count(),
        ]);
    }
}