<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:login');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');

    Route::get('/forgot-password', [PasswordResetController::class, 'showPasswordResetRequestForm'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetController::class, 'sendPasswordResetEmail'])->name('password.email')->middleware('throttle:password-reset-request');

    Route::get('/reset-password/{token}', [PasswordResetController::class, 'showPasswordResetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'resetPassword'])->name('password.store')->middleware('throttle:password-reset');
});
Route::middleware('auth')->group(function () {
    Route::get('/email/verify', [EmailVerificationController::class, 'index'])->name('verification.notice');
    Route::get('/email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware(['signed', 'throttle:10,1'])->name('verification.verify');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resent'])->middleware('throttle:5,1')->name('verification.send');
});
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');
    Route::resource('categories', CategoryController::class)
        ->except(['show'])
        ->middlewareFor(['edit', 'update', 'destroy'], 'can:manage,category');

    Route::resource('tasks',TaskController::class)->except('show')
        ->except(['show'])
        ->middlewareFor(['edit','update','destroy'],'can:manage,task');
    
    Route::patch('/task/{task}/toggle-completion',[TaskController::class,'toggleCompletion'])
        ->name('task.toggle-completion')
        ->middleware('can:manage,task');
    Route::redirect('/', '/dashboard');

});
