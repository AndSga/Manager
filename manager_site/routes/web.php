<?php

use App\Http\Controllers\AcceptTradeController;
use App\Http\Controllers\BuySharesController;
use App\Http\Controllers\CompaniesController;
use App\Http\Controllers\CompanyController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DenyTradeController;
use App\Http\Controllers\HoldingController;
use App\Http\Controllers\HoldingPartnershipController;
use App\Http\Controllers\HoldingsController;
use App\Http\Controllers\LobbyController;
use App\Http\Controllers\NewHoldingController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\NovaMarketController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PlayerController;
use App\Http\Controllers\PlayerLobbyController;
use App\Http\Controllers\ProposalController;
use App\Http\Controllers\RankingController;
use App\Http\Controllers\RegistrationController;
use App\Http\Controllers\SellSharesController;
use App\Http\Controllers\SharesMovementController;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', [RegistrationController::class, 'create'])->name('home');

Route::get('/registration', [RegistrationController::class, 'create'])->name('registration');
Route::post('/registration', [RegistrationController::class, 'register'])->name('registration.store');

Route::get('/lobby', [LobbyController::class, 'index'])->name('lobby');
Route::post('/lobby/start', [LobbyController::class, 'start'])->name('lobby.start');
Route::post('/lobby/end', [LobbyController::class, 'end'])->name('lobby.end');
Route::get('/lobby/status', [LobbyController::class, 'status'])->name('lobby.status');

Route::get('/playerLobby', [PlayerLobbyController::class, 'index'])->name('playerLobby');

Route::get('/mainPage', [LobbyController::class, 'mainPage'])->name('mainPage');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/CompaniesDashboard', [CompaniesController::class, 'index'])->name('companies.dashboard');
Route::get('/companies', [CompaniesController::class, 'index'])->name('companies.index');
Route::get('/CompaniesDashboard/{company}', [CompanyController::class, 'show'])->name('companies.show');
Route::get('/companies/{company}', [CompanyController::class, 'show'])->name('companies.show.alias');

Route::get('/players/{player_id}', [PlayerController::class, 'show'])->name('players.show');
Route::get('/players/{player_id}/holdings', [HoldingsController::class, 'index'])->name('players.holdings');
Route::get('/players/{player_id}/holdings/{holding_id}', [HoldingController::class, 'show'])->name('players.holdings.show');

Route::get('/news', [NewsController::class, 'index'])->name('news');
Route::get('/news/feed', [NewsController::class, 'feed'])->name('news.feed');
Route::get('/events', [NewsController::class, 'index'])->name('events');
Route::get('/events/feed', [NewsController::class, 'feed'])->name('events.feed');
Route::post('/news/accept', [AcceptTradeController::class, 'accept'])->name('news.accept');
Route::post('/news/deny', [DenyTradeController::class, 'deny'])->name('news.deny');
Route::post('/new/deny', [DenyTradeController::class, 'deny']);
Route::post('/news/propose', [ProposalController::class, 'propose'])->name('news.propose');
Route::post('/news/acceptPartnership', [HoldingPartnershipController::class, 'accept'])->name('news.accept_partnership');
Route::post('/news/denypartnership', [HoldingPartnershipController::class, 'deny'])->name('news.deny_partnership');

Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::get('/notifications/check-overlay', [NotificationController::class, 'checkOverlay'])->name('notifications.check-overlay');
Route::get('/notifications/{notification}', [NotificationController::class, 'show'])->name('notifications.show');
Route::post('/notifications/{notification}/respond', [NotificationController::class, 'respond'])->name('notifications.respond');
Route::post('/notifications/{notification}/accept', function (Request $request, Notification $notification) {
    $request->merge(['action' => 'accept']);

    return app(NotificationController::class)->respond($request, $notification);
})->name('notifications.accept');
Route::post('/notifications/{notification}/decline', function (Request $request, Notification $notification) {
    $request->merge(['action' => 'decline']);

    return app(NotificationController::class)->respond($request, $notification);
})->name('notifications.decline');

Route::get('/ranking/{param?}', [RankingController::class, 'index'])->name('ranking');

Route::get('/finalRank', [RankingController::class, 'finalRank'])->name('finalRank');

Route::get('/operations', [SharesMovementController::class, 'create'])->name('operations');
Route::post('/operations/buying', [BuySharesController::class, 'buy'])->name('operations.buying');
Route::post('/operations/selling', [SellSharesController::class, 'sell'])->name('operations.selling');
Route::post('/nova/buy', [NovaMarketController::class, 'buy'])->name('nova.buy');
Route::post('/nova/sell', [NovaMarketController::class, 'sell'])->name('nova.sell');
Route::post('/operations/nova/buying', [NovaMarketController::class, 'buy'])->name('operations.nova.buying');
Route::post('/operations/nova/selling', [NovaMarketController::class, 'sell'])->name('operations.nova.selling');

Route::get('/SharesMovement', [SharesMovementController::class, 'create'])->name('shares.movement');
Route::get('/SharesMovement/{player_id}', [SharesMovementController::class, 'create']);
Route::post('/SharesMovement', [SharesMovementController::class, 'store']);
Route::post('/SharesMovement/{player_id}', [SharesMovementController::class, 'store']);
Route::get('/{player_id}/SharesMovement', [SharesMovementController::class, 'create']);
Route::post('/{player_id}/SharesMovement', [SharesMovementController::class, 'store']);

Route::get('/newHoldings', [HoldingController::class, 'newHoldings'])->name('newHoldings');
Route::post('/newHoldings/create', [HoldingController::class, 'createHolding'])->name('newHoldings.create');

Route::get('/NewHolding/{player_id?}', [NewHoldingController::class, 'create'])->name('new_holding');
Route::post('/NewHolding/{player_id?}', [NewHoldingController::class, 'store'])->name('new_holding.store');
Route::get('/{player_id}/NewHolding', [NewHoldingController::class, 'create']);
Route::post('/{player_id}/NewHolding', [NewHoldingController::class, 'store']);
