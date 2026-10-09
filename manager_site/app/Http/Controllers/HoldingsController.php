<?php

namespace App\Http\Controllers;

use App\Models\Player;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class HoldingsController extends Controller
{
    /**
     * Display the list of holdings of which the player is a partner.
     */
    public function index(Request $request, mixed $player_id = null): View|Response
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
            return response('Holdings data not found', 400, [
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

        // 4. Extract only few informations about the holdings which has the player as partner:
        // the capital, partners name, total shares owned, total nova token owned.
        $holdings = $player->getHoldingsDetails();

        return response()->view('holdings.dashboard', [
            'player' => $player,
            'holdings' => $holdings,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Display every detail of a specific holding.
     */
    public function show(Request $request, mixed $player_id, mixed $holding): View|Response
    {
        $activePlayer = $this->resolveActivePlayer($request);

        if (! $activePlayer instanceof Player) {
            return response('Player not registered', 401, [
                'Location' => '/',
            ]);
        }

        if (! is_numeric($player_id) || (int) $player_id <= 0 || (string) (int) $player_id !== (string) $player_id) {
            return response('Holdings data not found', 400, [
                'Location' => '/dashboard',
            ]);
        }

        $player = Player::find((int) $player_id);

        if (! $player instanceof Player) {
            return response('Page not found', 404, [
                'Location' => '/dashboard',
            ]);
        }

        $holdings = $player->getHoldingsDetails();
        $selectedHolding = null;

        foreach ($holdings as $h) {
            if ((string) $h['id'] === (string) $holding || (string) $h['name'] === (string) $holding) {
                $selectedHolding = $h;
                break;
            }
        }

        if (! $selectedHolding) {
            return response('Holding not found', 404, [
                'Location' => '/api/v1/'.$player->id.'/holdings',
            ]);
        }

        return response()->view('holdings.show', [
            'player' => $player,
            'holding' => $selectedHolding,
        ], 200, [
            'Content-Type' => 'text/html',
        ]);
    }

    /**
     * Support __invoke or alias.
     */
    public function __invoke(Request $request, mixed $player_id = null): View|Response
    {
        return $this->index($request, $player_id);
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
