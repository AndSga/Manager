<?php

use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/registration', [RegistrationController::class, 'register'])->name('api.v1.registration');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('api.v1.dashboard');
    Route::get('/CompaniesDashboard', [CompaniesController::class, 'index'])->name('api.v1.companies_dashboard');
    Route::get('/companies/{company}', [CompaniesController::class, 'show'])->name('api.v1.companies.show');
});
