<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicRegistrationController;


// ========================================
// ROUTE BERANDA
// ========================================

Route::get('/', [HomeController::class, 'index'])
    ->name('home');


// ========================================
// ROUTE LOGIN
// ========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

});


// ========================================
// ROUTE COURSE PUBLIK
// ========================================

Route::get('/courses', [CourseController::class, 'index'])
    ->name('courses.index');


Route::get('/courses/{course}/availability', function (int $course) {

    $availability = [
        1 => ['course' => 'Web Dasar', 'remaining' => 12],
        2 => ['course' => 'PHP Dasar', 'remaining' => 8],
        3 => ['course' => 'Laravel Dasar', 'remaining' => 4],
    ];

    abort_unless(isset($availability[$course]), 404);

    return response()->json($availability[$course]);

})->whereNumber('course')
  ->name('courses.availability');


// ========================================
// ROUTE PENDAFTARAN VISITOR
// TANPA LOGIN
// ========================================

Route::get('/pendaftaran', [
    PublicRegistrationController::class,
    'create'
])->name('public.registration.create');

Route::post('/pendaftaran', [
    PublicRegistrationController::class,
    'store'
])->name('public.registration.store');


// ========================================
// DASHBOARD ADMIN
// ========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/admin/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

});


// ========================================
// DASHBOARD OPERATOR
// ========================================

Route::middleware(['auth', 'role:operator'])->group(function () {

    Route::get('/operator/dashboard', function () {
        return view('operator.dashboard');
    })->name('operator.dashboard');

});


// ========================================
// ROUTE ADMIN DAN OPERATOR
// ========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    // MENAMBAHKAN COURSE

    Route::get('/courses/create', [CourseController::class, 'create'])
        ->name('courses.create');

    Route::post('/courses', [CourseController::class, 'store'])
        ->name('courses.store');


    // MENGEDIT COURSE

    Route::get('/courses/{course}/edit', [CourseController::class, 'edit'])
        ->whereNumber('course')
        ->name('courses.edit');

    Route::put('/courses/{course}', [CourseController::class, 'update'])
        ->whereNumber('course')
        ->name('courses.update');


    // MELIHAT DATA ENROLLMENT

    Route::get('/enrollments', [EnrollmentController::class, 'index'])
        ->name('enrollments.index');

});


// ========================================
// ROUTE KHUSUS ADMIN
// HANYA ADMIN YANG BOLEH MENGHAPUS COURSE
// ========================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::delete('/courses/{course}', [CourseController::class, 'destroy'])
        ->whereNumber('course')
        ->name('courses.destroy');

});


// ========================================
// ROUTE DETAIL COURSE PUBLIK
// ========================================

Route::get('/courses/{course}', [CourseController::class, 'show'])
    ->whereNumber('course')
    ->name('courses.show');


// ========================================
// ROUTE AKUN SETELAH LOGIN
// ========================================

Route::middleware('auth')->group(function () {

    Route::get('/akun', [AuthController::class, 'profile'])
        ->name('account.profile');

    Route::put('/akun/password', [AuthController::class, 'changePassword'])
        ->name('account.password');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
