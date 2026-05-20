<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\EnrollmentController;

//------------ LOGIN & REGISTRATION ---------------------------------

Route::get('/', function () {
    return redirect('/login');
});

Route::controller(AuthController::class)->group(function () {

    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'authenticate')->name('login.auth');

    Route::get('/signup', 'registration')->name('signup');
    Route::post('/signup', 'register')->name('signup.store');
});

//------------ DASHBOARD (FIXED) ------------------------------------

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard.index');

// optional logout-safe redirect
Route::get('/home', function () {
    return redirect()->route('dashboard.index');
});

//------------ STUDENTS --------------------------------------------

Route::resource('students', StudentController::class);

//------------ TEACHERS --------------------------------------------

Route::resource('teachers', TeacherController::class);

//------------ COURSES ---------------------------------------------

Route::resource('courses', CourseController::class);

//------------ ATTENDANCES -----------------------------------------

Route::resource('attendances', AttendanceController::class);

//------------ ENROLLMENTS -----------------------------------------

Route::resource('enrollments', EnrollmentController::class);