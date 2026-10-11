<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Player;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SharesMovementController extends Controller
{
    /**
     * Display the Buy/Sell Shares movement page.
     */
    public function create(Request $request, mixed $player_id = null): View|Response
    {
        // 1. Fetch active player and verify registration
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        if ($player_id === null) {
            $player_id = $activePlayer->id;
        }

        // 2. Validate player_id is a valid positive integer
        if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
            return response('Shares movement data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        // 3. Find player or 404
        $player = Player::find((int) $player_id);

        if (! $player instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        // 4. Gather companies, other players, and player's owned shares
        $companies = Company::orderBy('name')->get();
        $players = Player::where('id', '!=', $player->id)->orderBy('name')->get();
        $playerShares = $player->companyShares()->with('company')->get();

        return response()->view('shares_movement', [
            'player' => $player,
            'companies' => $companies,
            'players' => $players,
            'playerShares' => $playerShares,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Store and execute the shares movement (Buy or Sell).
     */
    public function store(Request $request, mixed $player_id = null): RedirectResponse|JsonResponse|Response
    {
        $actionType = strtoupper((string) ($request->input('action_type') ?? $request->input('type', 'BUY')));

        if ($actionType === 'SELL') {
            return app(SellSharesController::class)->sell($request, $player_id);
        }

        return app(BuySharesController::class)->buy($request, $player_id);
    }

    /**
     * Support invokable controller call.
     */
    public function __invoke(Request $request, mixed $player_id = null): View|Response|RedirectResponse|JsonResponse
    {
        if ($request->isMethod('post')) {
            return $this->store($request, $player_id);
        }

        return $this->create($request, $player_id);
    }

    /**
     * Resolve the active authenticated player from session or headers/query.
     */
    private function resolveActivePlayer(Request $request): ?Player
    {
        $playerId = null;

        if ($request->hasSession()) {
            $playerId = $request->session()->get('player_id');
        }

        if (! $playerId) {
            $playerId = $request->header('X-Player-Id') ?? $request->query('player_id');
        }

        if (! $playerId) {
            return null;
        }

        $player = Player::find($playerId);

        return $player instanceof Player ? $player : null;
    }
}
