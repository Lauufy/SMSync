<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('login.auth');

Route::get('/signup', [AuthController::class, 'registration'])->name('signup');
Route::post('/signup', [AuthController::class, 'register'])->name('signup.store');

/*
|--------------------------------------------------------------------------
| DASHBOARD
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [StudentController::class, 'dashboard'])
    ->name('dashboard.index');


/*
|--------------------------------------------------------------------------
| STUDENTS
|--------------------------------------------------------------------------
*/
Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::post('/students', [StudentController::class, 'store'])->name('student.store');
Route::put('/students/{student}', [StudentController::class, 'update'])->name('student.update');
Route::delete('/students/{student}', [StudentController::class, 'destroy'])->name('student.destroy');

/*
|--------------------------------------------------------------------------
| TEACHERS
|--------------------------------------------------------------------------
*/
Route::get('/teachers', [TeacherController::class, 'index'])->name('teacher.index');
Route::post('/teachers', [TeacherController::class, 'store'])->name('teacher.store');
Route::put('/teachers/{teacher}', [TeacherController::class, 'update'])->name('teacher.update');
Route::delete('/teachers/{teacher}', [TeacherController::class, 'destroy'])->name('teacher.destroy');

// /*
// |--------------------------------------------------------------------------
// | COURSES
// |--------------------------------------------------------------------------
// */
// Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
// Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
// Route::put('/courses/{course}', [CourseController::class, 'update'])->name('courses.update');
// Route::delete('/courses/{course}', [CourseController::class, 'destroy'])->name('courses.destroy');

// /*
// |--------------------------------------------------------------------------
// | ENROLLMENT
// |--------------------------------------------------------------------------
// */
// Route::get('/enrollment', [EnrollmentController::class, 'index'])->name('enrollment.index');
// Route::post('/enrollment', [EnrollmentController::class, 'store'])->name('enrollment.store');
// Route::put('/enrollment/{enrollment}', [EnrollmentController::class, 'update'])->name('enrollment.update');
// Route::delete('/enrollment/{enrollment}', [EnrollmentController::class, 'destroy'])->name('enrollment.destroy');

// /*
// |--------------------------------------------------------------------------
// | PAYMENT
// |--------------------------------------------------------------------------s
// */
// Route::get('/payment', [PaymentController::class, 'index'])->name('payment.index');
// Route::post('/payment', [PaymentController::class, 'store'])->name('payment.store');
// Route::put('/payment/{payment}', [PaymentController::class, 'update'])->name('payment.update');
// Route::delete('/payment/{payment}', [PaymentController::class, 'destroy'])->name('payment.destroy');