<?php

use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HoldingController;
use App\Http\Controllers\HoldingsController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('home');
Route::get('/registration', [RegistrationController::class, 'create'])->name('registration');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/companies', [CompaniesController::class, 'index'])->name('companies.index');
Route::get('/CompaniesDashboard', [CompaniesController::class, 'index'])->name('companies.dashboard');
Route::get('/CompaniesDashboard/{company}', [CompanyController::class, 'show']);
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show');

Route::get('/ranking', [RankingController::class, 'index'])->name('ranking.index');
Route::get('/api/v1/ranking/{param?}', [RankingController::class, 'index']);

Route::get('/portfolio/{player_id?}', [PlayerController::class, 'show'])->name('player.portfolio');
Route::get('/api/v1/{player_id}', [PlayerController::class, 'show']);

Route::get('/holdings/{player_id?}', [HoldingsController::class, 'index'])->name('holdings.index');
Route::get('/api/v1/{player_id}/holdings', [HoldingsController::class, 'index']);
Route::get('/api/v1/{player_id}/holdings/{holding}', [HoldingController::class, 'show'])->name('api.v1.holdings.show');
Route::get('/holdings/{player_id}/{holding}', [HoldingController::class, 'show'])->name('holdings.show');

Route::get('/events', [NewsController::class, 'index'])->name('events.index');
Route::get('/api/v1/events', [NewsController::class, 'index'])->name('api.v1.events');
