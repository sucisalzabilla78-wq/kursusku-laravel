<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;

// Halaman Publik
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/login', [HomeController::class, 'showLoginForm'])->name('login');
Route::post('/login', [HomeController::class, 'login'])->name('admin.login');
Route::post('/logout', [HomeController::class, 'logout'])->name('logout');

// Halaman Terproteksi (Wajib Login)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::get('/staff', [HomeController::class, 'staff'])->name('staff.index');
    Route::post('/staff', [HomeController::class, 'storeStaff'])->name('staff.store');
    Route::delete('/staff/{id}', [HomeController::class, 'deleteStaff'])->name('staff.delete');
    Route::resource('courses', CourseController::class);
    Route::resource('enrollments', EnrollmentController::class);
});