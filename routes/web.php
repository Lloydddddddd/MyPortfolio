<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SkillController;
use App\Http\Controllers\ProjectController;

// Public landing page
Route::get('/', [SkillController::class, 'landing'])->name('landing');

// Extra public pages
Route::view('/about', 'about')->name('about');
Route::view('/education', 'education')->name('education');

// Public Skills Showcase (guests can view)
Route::get('/skills-showcase', [SkillController::class, 'public'])->name('skills.public');

// Dashboard (protected)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile routes (protected)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Skills CRUD (protected)
Route::middleware(['auth'])->group(function () {
    Route::resource('skills', SkillController::class);
});

// Auth scaffolding
require __DIR__.'/auth.php';

// Projects routes
// Public routes (guests can view projects)
Route::get('projects', [ProjectController::class, 'index'])->name('projects.index');

// Authenticated routes (CRUD for logged-in users)
Route::middleware(['auth'])->group(function () {
    Route::get('projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('projects/{project}/edit', [ProjectController::class, 'edit'])->name('projects.edit');
    Route::put('projects/{project}', [ProjectController::class, 'update'])->name('projects.update');
    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])->name('projects.destroy');
});

// IMPORTANT: show route LAST so it doesn’t override 'create'
Route::get('projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// Test route (optional, remove later)
Route::get('/test-create', function () {
    return view('projects.create');
});