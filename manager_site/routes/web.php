<?php

use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('home');
Route::get('/registration', [RegistrationController::class, 'create'])->name('registration');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/companies', [CompaniesController::class, 'index'])->name('companies.index');
Route::get('/CompaniesDashboard', [CompaniesController::class, 'index'])->name('companies.dashboard');
Route::get('/companies/{company}', [CompaniesController::class, 'show'])->name('companies.show');
