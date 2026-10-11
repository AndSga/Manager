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
        $playerHoldings = $player->holdings()->with(['members', 'companyShares'])->get();
        /** @var list<array{id: int, name: string, capital: float|int, formatted_capital: string, partners_name: string, total_shares: int, total_nova_tokens: int}> $holdings */
        $holdings = [];

        foreach ($playerHoldings as $h) {
            $partners = $h->members->pluck('name')->implode(', ');
            $totalShares = (int) $h->companyShares->sum('quantity');

            $holdings[] = [
                'id' => $h->id,
                'name' => $h->name,
                'capital' => (float) $h->capital,
                'formatted_capital' => '€'.number_format((float) $h->capital, 0, ',', '.'),
                'partners_name' => $partners !== '' ? $partners : $player->name,
                'total_shares' => $totalShares,
                'total_nova_tokens' => $h->nova_tokens,
            ];
        }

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
        return app(HoldingController::class)->show($request, $player_id, $holding);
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
