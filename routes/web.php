<?php

use App\Http\Controllers\AdminConcernController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ConcernController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\FacultyAccountController;
use App\Http\Controllers\MyConcernController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('home');
})->middleware('history-page-cache')->name('home');

Route::middleware(['history-page-cache', 'guest'])->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:8,1')->name('login.store');
    Route::get('/forgot-password', [PasswordResetController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'send'])->middleware('throttle:3,10')->name('password.email');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->middleware('throttle:5,1')->name('register.store');
});

Route::middleware('history-page-cache')->group(function (): void {
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'edit'])
        ->middleware('throttle:6,1')
        ->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'update'])
        ->middleware('throttle:5,10')
        ->name('password.update');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware(['history-page-cache', 'auth'])->name('logout');

Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])
    ->whereNumber('id')
    ->middleware(['history-page-cache', 'signed', 'throttle:6,1'])
    ->name('verification.verify');

Route::middleware(['history-page-cache', 'auth'])->group(function (): void {
    Route::get('/email/verify', [EmailVerificationController::class, 'notice'])->name('verification.notice');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])
        ->middleware('throttle:6,1')
        ->name('verification.send');

    Route::middleware('verified')->group(function (): void {
        Route::get('/settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::patch('/settings/profile', [SettingsController::class, 'updateProfile'])->name('settings.profile.update');
        Route::post('/settings/email/code', [SettingsController::class, 'sendEmailChangeCode'])->middleware('throttle:3,10')->name('settings.email.code');
        Route::put('/settings/email', [SettingsController::class, 'updateEmail'])->middleware('throttle:5,10')->name('settings.email.update');
        Route::post('/settings/password/code', [SettingsController::class, 'sendPasswordChangeCode'])->middleware('throttle:3,10')->name('settings.password.code');
        Route::put('/settings/password', [SettingsController::class, 'updatePassword'])->middleware('throttle:5,10')->name('settings.password.update');

        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/all-reports', [AdminConcernController::class, 'index'])->name('all-reports');
        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::post('/notifications/{notification}/open', [NotificationController::class, 'open'])->name('notifications.open');
        Route::get('/my-reports', [MyConcernController::class, 'index'])->name('my-reports');
        Route::get('/concerns/create', [ConcernController::class, 'create'])->name('concerns.create');
        Route::post('/concerns', [ConcernController::class, 'store'])->middleware('throttle:10,1')->name('concerns.store');
        Route::get('/concerns/{concern}', [ConcernController::class, 'show'])->name('concerns.show');
        Route::get('/concerns/{concern}/photo', [ConcernController::class, 'photo'])->name('concerns.photo');

        Route::prefix('admin')->name('admin.')->middleware('admin')->group(function (): void {
            Route::get('/concerns', [AdminConcernController::class, 'index'])->name('concerns.index');
            Route::patch('/concerns/{concern}', [AdminConcernController::class, 'update'])->name('concerns.update');
            Route::get('/faculty', [FacultyAccountController::class, 'index'])->name('faculty.index');
            Route::post('/faculty', [FacultyAccountController::class, 'store'])->middleware('throttle:5,10')->name('faculty.store');
            Route::post('/faculty/{faculty}/setup-link', [FacultyAccountController::class, 'resendSetupLink'])
                ->middleware('throttle:5,10')
                ->name('faculty.setup-link');
        });
    });
});
