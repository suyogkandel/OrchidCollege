<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdmissionController;
use App\Http\Controllers\Admin\AdmissionController as AdminAdmissionController;
use App\Http\Controllers\FrontendAdmissionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/', [\App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/about', function() {
    return view('frontend.about');
})->name('about');


Route::get('/notices', [\App\Http\Controllers\HomeController::class, 'notices'])->name('notices');
// Public Gallery page
Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/downloads', [HomeController::class, 'pdfs'])->name('downloads');
Route::get('/admission', [AdmissionController::class, 'create'])->name('admission.form');
Route::post('/admission', [AdmissionController::class, 'store'])->name('admission.store');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gallery CRUD
Route::get('/admin/gallery', [\App\Http\Controllers\GalleryController::class, 'index'])->name('gallery.index');
Route::get('/admin/gallery/create', [\App\Http\Controllers\GalleryController::class, 'create'])->name('gallery.create');
Route::post('/admin/gallery', [\App\Http\Controllers\GalleryController::class, 'store'])->name('gallery.store');
Route::get('/admin/gallery/{id}/edit', [\App\Http\Controllers\GalleryController::class, 'edit'])->name('gallery.edit');
Route::put('/admin/gallery/{id}', [\App\Http\Controllers\GalleryController::class, 'update'])->name('gallery.update');
Route::delete('/admin/gallery/{id}', [\App\Http\Controllers\GalleryController::class, 'destroy'])->name('gallery.delete');

// Admissions View
Route::get('/admin/admissions', [\App\Http\Controllers\AdmissionController::class, 'index'])->name('admissions.index');
Route::delete('/admin/admissions/{id}', [\App\Http\Controllers\AdmissionController::class, 'destroy'])->name('admissions.delete');

Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/admissions', [AdminAdmissionController::class, 'index']);
    Route::delete('/admissions/{id}', [AdminAdmissionController::class, 'destroy'])->name('admin.admissions.destroy');
});

Route::get('/admission', [FrontendAdmissionController::class, 'create'])->name('admission.form');
Route::post('/admission', [FrontendAdmissionController::class, 'store'])->name('admission.store');

});

require __DIR__.'/auth.php';
