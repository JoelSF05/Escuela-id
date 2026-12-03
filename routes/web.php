<?php

use App\Http\Controllers\CertificateSimulationController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', HomeController::class)->name('home');
Route::post('/certificados/simulacion', CertificateSimulationController::class)->name('certificates.simulation');
