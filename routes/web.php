<?php

use App\Http\Controllers\ApplicantController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\FacultyController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\StudentController;
use Illuminate\Foundation\Configuration\ApplicationBuilder;
use Illuminate\Support\Facades\Route;

/* ===================== AUTH ROUTES ===================== */
Route::get('/', [AuthController::class, 'signinView'])->name('signin');
Route::post('/signin', [AuthController::class, 'signinRequest']);
Route::get('/signup', [AuthController::class, 'signupView'])->name('signup');
Route::post('/signup', [AuthController::class, 'signupRequest']);

/* ===================== ADMIN ROUTES ===================== */
Route::middleware(['role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

        Route::get('/dashboard', function () {
            return view('pages.dashboard');
        })->name('dashboard');

        Route::get('/applicants', [ApplicantController::class, 'index'])->name('applicants');
        Route::get('/students', [StudentController::class, 'index'])->name('students');
        Route::get('/courses', [CourseController::class, 'index'])->name('courses');
        // Route::get('/department', [DepartmentController::class, 'index'])->name('department');
        Route::get('/faculty', [FacultyController::class, 'index'])->name('faculty');
        Route::get('/programs', [ProgramController::class, 'index'])->name('programs');
    });

/* ===================== USER/APPLICANT ROUTES ===================== */
Route::middleware(['role:applicant'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {
        Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
        /* ## VIEWS ## */
        Route::get('/dashboard', function () {
            return view('pages.users.user_dashboard');
        })->name('dashboard');
        Route::get('/academic_info', function () {
            return view('application.academic-info');
        })->name('academic_info');
        Route::get('/program_info', function () {
            return view('application.program-info');
        })->name('program_info');
        Route::get('/personal_info', function () {
            return view('application.personal-info');
        })->name('personal_info');
        Route::get('/review_application', function () {
            return view('application.review');
        })->name('review_application');
        /* ## VIEWS END ## */

        Route::post('/applicant_create', [ApplicationController::class, 'create']);
    });
