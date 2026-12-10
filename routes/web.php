<?php

use Illuminate\Support\Facades\Route;
use App\Models\Course;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\ParticipantController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuditLogController;

// ==========================================
// HALAMAN PUBLIK
// ==========================================

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/pendaftaran', [EnrollmentController::class, 'createVisitor'])
    ->name('enrollment.visitor');

Route::post('/pendaftaran', [EnrollmentController::class, 'registerVisitor'])
    ->name('enrollment.register');

// ==========================================
// LOGIN DAN LUPA PASSWORD
// ==========================================

Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'login'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'authenticate'])
        ->name('login.process');

    Route::get('/forgot-password', function () {
        return view('auth.forgot-password');
    })->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

});

// ==========================================
// LOGOUT
// ==========================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// ==========================================
// HALAMAN SETELAH LOGIN
// ==========================================

Route::middleware(['auth', 'role:admin,operator'])->group(function () {

    Route::get('/dashboard', function () {
        $totalCourses = \App\Models\Course::count();
        $totalParticipants = \App\Models\Participant::count();
        $totalEnrollments = \App\Models\Enrollment::count();
        $openCourses = \App\Models\Course::where('status', 'open')->count();

        $courses = \App\Models\Course::withCount('enrollments')->get();

        $enrollmentTrend = \App\Models\Enrollment::selectRaw(
            'MONTH(created_at) as month, COUNT(*) as total'
        )
            ->whereYear('created_at', date('Y'))
            ->groupBy('month')
            ->orderBy('month')
            ->get();

        return view('dashboard', compact(
            'totalCourses',
            'totalParticipants',
            'totalEnrollments',
            'openCourses',
            'courses',
            'enrollmentTrend'
        ));
    })->name('dashboard');

    Route::resource('courses', CourseController::class);

    Route::resource('participants', ParticipantController::class)
        ->except(['show']);

    Route::resource('enrollments', EnrollmentController::class)
        ->except(['show', 'create']);

    Route::get('/audit-logs', [AuditLogController::class, 'index'])
        ->name('audit-logs.index');
});