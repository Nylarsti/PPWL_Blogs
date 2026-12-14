<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ProjectGalleryController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\ContactAdminController;
use App\Http\Controllers\ExperienceController;
use App\Http\Controllers\EducationController;
use App\Http\Controllers\CategoryController;

Route::get('/projects', [ProjectController::class, 'index'])->name('projects.index');
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');

// Halaman Experience dan Education
Route::get('/experience', [ExperienceController::class, 'index'])
    ->name('experience.index');

Route::get('/education', [EducationController::class, 'index'])
    ->name('education.index');

// Menghapus Cache
Route::delete('/experience/cache', [ExperienceController::class, 'clearCache'])
    ->middleware(['auth', 'admin'])
    ->name('experience.cache.clear');

Route::delete('/education/cache', [EducationController::class, 'clearCache'])
    ->middleware(['auth', 'admin'])
    ->name('education.cache.clear');

// Halaman utama
Route::get('/', function () {
    return redirect()->route('post.index');
});

// Dashboard setelah login
Route::get('/dashboard', function () {
    return redirect()->route('post.index');
})->middleware('auth')->name('dashboard');

Route::get('/post/profile-saya', function () {
    return view('post.profile-saya');
})->middleware('auth')->name('post.profile-saya');

Route::prefix('post')->name('post.')->middleware('auth')->group(function () {
    Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('projects', [ProjectController::class, 'index'])
        ->middleware('admin')
        ->name('projects.index');

    Route::get('projects/create', [ProjectController::class, 'create'])->name('projects.create');
    Route::post('projects', [ProjectController::class, 'store'])->name('projects.store');
    Route::get('projects/{project}/edit', [ProjectController::class, 'edit'])
        ->middleware('admin')
        ->name('projects.edit');

    Route::put('projects/{project}', [ProjectController::class, 'update'])
        ->middleware('admin')
        ->name('projects.update');

    Route::delete('projects/{project}', [ProjectController::class, 'destroy'])
        ->middleware('admin')
        ->name('projects.destroy');

    Route::post('projects/{project}/gallery', [ProjectGalleryController::class, 'store'])
        ->middleware('admin')
        ->name('projects.gallery.store');

    Route::put('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'update'])
        ->middleware('admin')
        ->name('projects.gallery.update');

    
    Route::delete('projects/{project}/gallery/{image}', [ProjectGalleryController::class, 'destroy'])
        ->middleware('admin')
        ->name('projects.gallery.destroy');

    // Admin Contacts
    Route::get('/contacts', [ContactAdminController::class, 'index'])
        ->middleware('admin')
        ->name('contacts.index');

    Route::get('/contacts/{contact}', [ContactAdminController::class, 'show'])
        ->middleware('admin')
        ->name('contacts.show');

    // Admin Categories
    Route::get('categories', [CategoryController::class, 'index'])
        ->middleware('admin')
        ->name('categories.index');
    Route::post('categories', [CategoryController::class, 'store'])
        ->middleware('admin')
        ->name('categories.store');
    Route::get('categories/{category}/edit', [CategoryController::class, 'edit'])
        ->middleware('admin')
        ->name('categories.edit');
    Route::put('categories/{category}', [CategoryController::class, 'update'])
        ->middleware('admin')
        ->name('categories.update');
    Route::delete('categories/{category}', [CategoryController::class, 'destroy'])
        ->middleware('admin')
        ->name('categories.destroy');
});

// Halaman daftar dan detail post bisa diakses tanpa login
Route::resource('post', PostController::class)->only(['index', 'show']);

// Halaman pengelolaan post tetap membutuhkan login
Route::resource('post', PostController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

// Route Profile dari Laravel Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::patch('/profile/photo', [ProfileController::class, 'updatePhoto'])
        ->name('profile.photo.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::get('/contact', [ContactController::class, 'create'])
    ->name('contact');

Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:contact')
    ->name('contact.store');

Route::get('/admin-only', function () {
    return 'Selamat datang, Admin!';
})->middleware(['auth', 'admin']);

// Route Authentication
require __DIR__.'/auth.php';
