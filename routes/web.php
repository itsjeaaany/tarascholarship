<?php

use App\Http\Controllers\ScholarshipController;
use App\Http\Controllers\Admin\ScholarshipManagementController;
use App\Http\Controllers\Admin\ApplicationReviewController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Scholarship routes for students
Route::get('/scholarships', [ScholarshipController::class, 'index'])->name('scholarships.index');
Route::get('/scholarships/{scholarship}', [ScholarshipController::class, 'show'])->name('scholarships.show');
Route::get('/scholarships/{scholarship}/dashboard', [ScholarshipController::class, 'dashboard'])->name('scholarships.dashboard');

Route::middleware('auth')->group(function () {
    // Student scholarship applications
    Route::post('/scholarships/{scholarship}/apply', [ScholarshipController::class, 'apply'])->name('scholarships.apply');
    Route::post('/scholarships/{scholarship}/review', [ScholarshipController::class, 'submitReview'])->name('scholarships.review');
    Route::get('/scholarships/{scholarship}/visit', [ScholarshipController::class, 'visit'])->name('scholarships.visit');
    Route::get('/my-applications', [ScholarshipController::class, 'myApplications'])->name('scholarships.my-applications');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    // Scholarship management
    Route::get('/scholarships', [ScholarshipManagementController::class, 'index'])->name('scholarships.index');
    Route::get('/scholarships/create', [ScholarshipManagementController::class, 'create'])->name('scholarships.create');
    Route::post('/scholarships', [ScholarshipManagementController::class, 'store'])->name('scholarships.store');
    Route::get('/scholarships/{scholarship}/edit', [ScholarshipManagementController::class, 'edit'])->name('scholarships.edit');
    Route::patch('/scholarships/{scholarship}', [ScholarshipManagementController::class, 'update'])->name('scholarships.update');
    Route::delete('/scholarships/{scholarship}', [ScholarshipManagementController::class, 'destroy'])->name('scholarships.destroy');

    // Application review
    Route::get('/applications', [ApplicationReviewController::class, 'index'])->name('applications.index');
    Route::get('/applications/{application}', [ApplicationReviewController::class, 'show'])->name('applications.show');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

require __DIR__.'/auth.php';
