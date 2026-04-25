<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\OfferController;
use App\Http\Controllers\ApplicationController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// ── Landing ────────────────────────────────────────────────────────────────────
Route::get('/', fn () => view('landing'))->name('home');

// ── Auth ───────────────────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ── Admin ──────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard',                      [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/students',                       [AdminController::class, 'students'])->name('students');
    Route::get('/students/{student}',             [AdminController::class, 'showStudent'])->name('students.show');
    Route::get('/applications',                   [AdminController::class, 'applications'])->name('applications');
    Route::put('/applications/{application}',     [AdminController::class, 'updateApplication'])->name('applications.update');
    Route::get('/analytics',                      [AdminController::class, 'analytics'])->name('analytics');

    Route::resource('offers', OfferController::class);
});

// ── Student ────────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {

    Route::get('/dashboard',                      [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/offers',                         [StudentController::class, 'offers'])->name('offers');
    Route::get('/offers/{offer}',                 [StudentController::class, 'showOffer'])->name('offers.show');
    Route::post('/offers/{offer}/apply',          [ApplicationController::class, 'apply'])->name('apply');
    Route::get('/applications',                   [ApplicationController::class, 'myApplications'])->name('applications');
    Route::get('/profile',                        [StudentController::class, 'profile'])->name('profile');
    Route::put('/profile',                        [StudentController::class, 'updateProfile'])->name('profile.update');
});
