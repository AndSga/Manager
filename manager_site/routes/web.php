<?php

use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HoldingsController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('home');
Route::get('/registration', [RegistrationController::class, 'create'])->name('registration');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/companies', [CompaniesController::class, 'index'])->name('companies.index');
Route::get('/CompaniesDashboard', [CompaniesController::class, 'index'])->name('companies.dashboard');
Route::get('/CompaniesDashboard/{company}', [CompanyController::class, 'show']);
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');

Route::get('/portfolio/{player_id?}', [PlayerController::class, 'show'])->name('player.portfolio');
Route::get('/api/v1/{player_id}', [PlayerController::class, 'show']);

Route::get('/holdings/{player_id?}', [HoldingsController::class, 'index'])->name('holdings.index');
Route::get('/api/v1/{player_id}/holdings', [HoldingsController::class, 'index']);
Route::get('/api/v1/{player_id}/holdings/{holding}', [HoldingsController::class, 'show']);
