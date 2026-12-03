<?php

use App\Http\Controllers\CertificateSimulationController;
use App\Http\Controllers\AccountRegistrationController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminLoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserAccountController;
use App\Http\Controllers\UserLoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/certificados/simulacion', CertificateSimulationController::class)->name('certificates.simulation');

Route::post('/registro', AccountRegistrationController::class)
    ->middleware('throttle:5,1')
    ->name('account.register');
Route::post('/iniciar-sesion', UserLoginController::class)
    ->middleware('throttle:5,1')
    ->name('account.login');
Route::middleware('auth:web')->group(function (): void {
    Route::get('/perfil', [UserAccountController::class, 'card'])->name('account.card');
    Route::patch('/perfil/datos', [UserAccountController::class, 'updateProfile'])->name('account.profile.update');
    Route::post('/perfil/avatar', [UserAccountController::class, 'updateAvatar'])->name('account.avatar.update');
    Route::patch('/perfil/seguridad', [UserAccountController::class, 'updatePassword'])->name('account.password.update');
    Route::post('/cerrar-sesion', [UserAccountController::class, 'destroy'])->name('account.logout');
});

Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/login', [AdminLoginController::class, 'create'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::middleware('auth:admin')->group(function (): void {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::patch('/usuarios/{user}/estado', [AdminDashboardController::class, 'updateStatus'])->name('users.status');
        Route::post('/logout', [AdminLoginController::class, 'destroy'])->name('logout');
    });
});
