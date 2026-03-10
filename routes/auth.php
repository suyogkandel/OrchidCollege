<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\ConfirmablePasswordController;
use App\Http\Controllers\Auth\EmailVerificationNotificationController;
use App\Http\Controllers\Auth\EmailVerificationPromptController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\Auth\VerifyEmailController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [RegisteredUserController::class, 'create'])
        ->name('register');

    Route::post('register', [RegisteredUserController::class, 'store']);

    Route::get('login', [AuthenticatedSessionController::class, 'create'])
        ->name('login');

    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [NewPasswordController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::get('verify-email', EmailVerificationPromptController::class)
        ->name('verification.notice');

    Route::get('verify-email/{id}/{hash}', VerifyEmailController::class)
        ->middleware(['signed', 'throttle:6,1'])
        ->name('verification.verify');

    Route::post('email/verification-notification', [EmailVerificationNotificationController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::get('confirm-password', [ConfirmablePasswordController::class, 'show'])
        ->name('password.confirm');

    Route::post('confirm-password', [ConfirmablePasswordController::class, 'store']);

    Route::put('password', [PasswordController::class, 'update'])->name('password.update');

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])
        ->name('logout');

});

Route::middleware(['auth'])->group(function () {

    // Notice CRUD
    Route::get('/admin/notices', [\App\Http\Controllers\NoticeController::class, 'index'])->name('notices.index');
    Route::get('/admin/notices/create', [\App\Http\Controllers\NoticeController::class, 'create'])->name('notices.create');
    Route::post('/admin/notices', [\App\Http\Controllers\NoticeController::class, 'store'])->name('notices.store');
    Route::get('/admin/notices/{id}/edit', [\App\Http\Controllers\NoticeController::class, 'edit'])->name('notices.edit');
    Route::put('/admin/notices/{id}', [\App\Http\Controllers\NoticeController::class, 'update'])->name('notices.update');
    Route::delete('/admin/notices/{id}', [\App\Http\Controllers\NoticeController::class, 'destroy'])->name('notices.delete');

});

// PDF CRUD
Route::get('/admin/pdfs', [\App\Http\Controllers\PdfController::class, 'index'])->name('pdfs.index');
Route::get('/admin/pdfs/create', [\App\Http\Controllers\PdfController::class, 'create'])->name('pdfs.create');
Route::post('/admin/pdfs', [\App\Http\Controllers\PdfController::class, 'store'])->name('pdfs.store');
Route::get('/admin/pdfs/{id}/edit', [\App\Http\Controllers\PdfController::class, 'edit'])->name('pdfs.edit');
Route::put('/admin/pdfs/{id}', [\App\Http\Controllers\PdfController::class, 'update'])->name('pdfs.update');
Route::delete('/admin/pdfs/{id}', [\App\Http\Controllers\PdfController::class, 'destroy'])->name('pdfs.delete');


