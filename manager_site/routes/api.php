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

Route::prefix('v1')->group(function () {
    Route::post('/registration', [RegistrationController::class, 'register'])->name('api.v1.registration');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('api.v1.dashboard');
    Route::get('/CompaniesDashboard', [CompaniesController::class, 'index'])->name('api.v1.companies_dashboard');
    Route::get('/CompaniesDashboard/{company}', [CompanyController::class, 'show'])->name('api.v1.companies_dashboard.show');
    Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('api.v1.companies.show');
    Route::get('/{player_id}/holdings', [HoldingsController::class, 'index'])->name('api.v1.holdings.index');
    Route::get('/{player_id}/holdings/{holding}', [HoldingController::class, 'show'])->name('api.v1.holdings.show');
    Route::get('/events', [NewsController::class, 'index'])->name('api.v1.events');
    Route::get('/ranking/{param?}', [RankingController::class, 'index'])->name('api.v1.ranking');
    Route::get('/{player_id}', [PlayerController::class, 'show'])->name('api.v1.player.portfolio');
});
