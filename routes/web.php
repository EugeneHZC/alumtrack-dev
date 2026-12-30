<?php

use App\Http\Controllers\AlumniController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\EmploymentController;
use App\Http\Controllers\InstitutionController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgrammeController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/auth', [AuthController::class, 'showAuthForm'])->name('auth.form');
    Route::get('/forgot-password', [AuthController::class, 'forgotPasswordForm'])->name('auth.forgot_password_form');

    Route::post('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/register', [AuthController::class, 'register'])->name('register');

    Route::middleware('throttle:password-recovery')->group(function () {
        Route::post('/forgot-password', [AuthController::class, 'forgotPassword'])->name('forgot_password');
        Route::post('/verify', [AuthController::class, 'verifyCode'])->name('verify_code');
        Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('reset_password');
    });
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/education-history', [EducationController::class, 'index'])->name('education_history');
    Route::get('/education-verification', [EducationController::class, 'educationVerificationIndex'])->name('education_verification');
    Route::get('/employment-journey', [EmploymentController::class, 'index'])->name('employment_journey');
    Route::get('/alumni-directory', [AlumniController::class, 'index'])->name('alumni_directory');
    Route::get('/connect-requests', [AlumniController::class, 'connectRequestsIndex'])->name('connect_requests');
    Route::get('/institutions', [InstitutionController::class, 'index'])->name('institutions');
    Route::get('/lecturers', [LecturerController::class, 'index'])->name('lecturers');
    Route::get('/programmes', [ProgrammeController::class, 'index'])->name('programmes');
    Route::get('/profile/{id}', [ProfileController::class, 'index'])->name('profile');

    Route::prefix('api')->group(function () {
        Route::get('/dashboard-statistics', [DashboardController::class, 'fetchStatisticsReturnJson'])->name('dashboard_statistics');
        Route::post('/generate-report', [DashboardController::class, 'generateReport'])->name('generate_report');

        Route::prefix('education')->group(function () {
            Route::post('/education-history', [EducationController::class, 'addEducation'])->name('education.add');
            Route::post('/approve-education/{id}', [EducationController::class, 'approveEducation'])->name('education.approve');
            Route::post('/reject-education/{id}', [EducationController::class, 'rejectEducation'])->name('education.reject');
            Route::put('/education-history/{id}', [EducationController::class, 'updateEducation'])->name('education.update');
            Route::delete('/education-history/{id}', [EducationController::class, 'deleteEducation'])->name('education.delete');
        });

        Route::prefix('employment')->group(function () {
            Route::post('/employment-journey', [EmploymentController::class, 'addEmployment'])->name('employment.add');
            Route::put('/employment-journey/{id}', [EmploymentController::class, 'updateEmployment'])->name('employment.update');
            Route::delete('/employment-journey/{id}', [EmploymentController::class, 'deleteEmployment'])->name('employment.delete');
        });

        Route::prefix('alumni')->group(function () {
            Route::get('/search', [AlumniController::class, 'searchAlumni'])->name('alumni.search');
            Route::post('/connect', [AlumniController::class, 'connect'])->name('alumni.connect');
            Route::post('/connect/accept', [AlumniController::class, 'accept'])->name('alumni.connect.accept');
            Route::post('/connect/reject', [AlumniController::class, 'reject'])->name('alumni.connect.reject');
        });

        Route::prefix('institutions')->group(function () {
            Route::post('/', [InstitutionController::class, 'addInstitution'])->name('institutions.add');
            Route::put('/{id}', [InstitutionController::class, 'updateInstitution'])->name('institutions.update');
            Route::delete('/{id}', [InstitutionController::class, 'deleteInstitution'])->name('institutions.delete');
        });

        Route::prefix('lecturers')->group(function () {
            Route::get('/get-lecturers-by-institution-id/{id}', [LecturerController::class, 'getLecturersByInstitutionId'])->name('lecturers.getLecturersByInstitutionId');
            Route::post('/', [LecturerController::class, 'addLecturer'])->name('lecturers.add');
            Route::delete('/{id}/{institutionId}', [LecturerController::class, 'removeLecturer'])->name('lecturers.remove');
        });

        Route::prefix('programmes')->group(function () {
            Route::get('/get-programmes-by-institution-id', [ProgrammeController::class, 'getAllProgrammes'])->name('programmes.getProgrammesByInstitutionId');
            Route::post('/', [ProgrammeController::class, 'addProgramme'])->name('programmes.add');
            Route::put('/{id}', [ProgrammeController::class, 'updateProgramme'])->name('programmes.update');
            Route::delete('/{id}', [ProgrammeController::class, 'deleteProgramme'])->name('programmes.delete');
        });

        Route::prefix('profile')->group(function () {
            Route::put('/', [ProfileController::class, 'updateProfile'])->name('profile.update');
        });
    });
});
